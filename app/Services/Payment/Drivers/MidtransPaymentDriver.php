<?php

namespace App\Services\Payment\Drivers;

use App\Contracts\PaymentGatewayInterface;
use App\Models\DonationPayment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MidtransPaymentDriver implements PaymentGatewayInterface
{
    protected array $config;
    protected string $serverKey;
    protected bool $isProduction;
    protected string $baseUrl;

    public function __construct(array $config = [])
    {
        $this->config = $config ?: config('payment.midtrans', []);
        $this->serverKey = $this->config['server_key'] ?? '';
        $this->isProduction = (bool) ($this->config['is_production'] ?? false);
        $this->baseUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    public function charge(DonationPayment $payment, array $options = []): array
    {
        $donation = $payment->donation;
        $orderId = $donation ? $donation->donation_code : ('DON-'.strtoupper(Str::random(10)));
        $amount = (int) round((float) $payment->total_amount);

        // Batas Midtrans Snap API: item_details name maksimal 50 karakter
        $rawProgramTitle = $donation?->program?->title ?? 'Program Sosial SocialCare';
        $itemName = mb_substr('Donasi: ' . $rawProgramTitle, 0, 50, 'UTF-8');
        $itemId = Str::limit('DON-'.($donation?->id ?? 'PAY'), 50, '');

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => Str::limit($donation?->donor_name ?? 'Donatur Peduli', 50, ''),
                'email' => $donation?->donor_email ?? 'donatur@example.com',
                'phone' => Str::limit($donation?->donor_phone ?? '081234567890', 19, ''),
            ],
            'item_details' => [
                [
                    'id' => $itemId,
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => $itemName,
                ],
            ],
            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => 60,
            ],
        ];

        // Jika kredensial server_key belum diatur (misal di lokal), fallback ke mock response
        if (empty($this->serverKey)) {
            $mockToken = 'midtrans_snap_token_'.Str::random(16);
            $mockUrl = "https://app.sandbox.midtrans.com/snap/v2/vtweb/{$mockToken}";

            $payment->update([
                'payment_gateway' => 'midtrans',
                'gateway_reference' => $orderId,
                'gateway_payload' => [
                    'token' => $mockToken,
                    'redirect_url' => $mockUrl,
                    'order_id' => $orderId,
                ],
            ]);

            return [
                'gateway' => 'midtrans',
                'reference' => $orderId,
                'token' => $mockToken,
                'payment_url' => $mockUrl,
            ];
        }

        $client = Http::withBasicAuth($this->serverKey, '')->acceptJson();
        if (! $this->isProduction) {
            $client = $client->withoutVerifying();
        }

        $response = $client->post("{$this->baseUrl}/transactions", $params);

        $data = $response->json() ?? [];

        $payment->update([
            'payment_gateway' => 'midtrans',
            'gateway_reference' => $orderId,
            'gateway_payload' => $data,
        ]);

        return [
            'gateway' => 'midtrans',
            'reference' => $orderId,
            'token' => $data['token'] ?? null,
            'payment_url' => $data['redirect_url'] ?? null,
            'raw' => $data,
        ];
    }

    public function checkStatus(string $gatewayReference): array
    {
        if (empty($this->serverKey)) {
            $payment = DonationPayment::where('gateway_reference', $gatewayReference)->first();
            return [
                'status' => $payment?->payment_status ?? 'pending',
                'paid_at' => $payment?->paid_at?->toIso8601String(),
                'reference' => $gatewayReference,
            ];
        }

        $apiUrl = $this->isProduction
            ? "https://api.midtrans.com/v2/{$gatewayReference}/status"
            : "https://api.sandbox.midtrans.com/v2/{$gatewayReference}/status";

        $client = Http::withBasicAuth($this->serverKey, '')->acceptJson();
        if (! $this->isProduction) {
            $client = $client->withoutVerifying();
        }

        $response = $client->get($apiUrl);
        $data = $response->json() ?? [];
        $transactionStatus = $data['transaction_status'] ?? 'pending';

        $status = 'pending';
        if (in_array($transactionStatus, ['capture', 'settlement'], true)) {
            $status = 'paid';
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {
            $status = ($transactionStatus === 'expire') ? 'expired' : 'failed';
        }

        return [
            'status' => $status,
            'paid_at' => ($status === 'paid') ? now()->toIso8601String() : null,
            'reference' => $gatewayReference,
            'raw' => $data,
        ];
    }

    public function verifyWebhookSignature(array $payload, string $signature): bool
    {
        $orderId = $payload['order_id'] ?? '';
        $statusCode = $payload['status_code'] ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';
        $serverKey = $this->serverKey ?: 'midtrans_secret';

        $calculated = hash('sha512', "{$orderId}{$statusCode}{$grossAmount}{$serverKey}");

        if (hash_equals($calculated, $signature)) {
            return true;
        }

        $signatureKey = $this->config['signature_key'] ?? '';
        if (! empty($signatureKey)) {
            $calculatedWithSecret = hash('sha512', "{$orderId}{$statusCode}{$grossAmount}{$signatureKey}");
            if (hash_equals($calculatedWithSecret, $signature)) {
                return true;
            }
        }

        return false;
    }

    public function handleWebhook(array $payload): array
    {
        $orderId = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? 'pending';

        $status = 'pending';
        if (in_array($transactionStatus, ['capture', 'settlement'], true)) {
            $status = 'paid';
        } elseif ($transactionStatus === 'expire') {
            $status = 'expired';
        } elseif (in_array($transactionStatus, ['deny', 'cancel'], true)) {
            $status = 'failed';
        }

        return [
            'reference' => $orderId,
            'status' => $status,
            'amount' => (float) ($payload['gross_amount'] ?? 0),
            'paid_at' => ! empty($payload['settlement_time']) ? Carbon::parse($payload['settlement_time']) : now(),
            'raw_payload' => $payload,
        ];
    }
}

