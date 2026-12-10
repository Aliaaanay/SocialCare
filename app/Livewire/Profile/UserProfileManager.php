<?php

namespace App\Livewire\Profile;

use App\Models\ActivityLog;
use App\Models\UserProfile;
use App\Services\AuditLogService;
use App\Services\AuthService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;
use Livewire\WithFileUploads;

class UserProfileManager extends Component
{
    use WithFileUploads;

    /**
     * Tab aktif: 'profile', 'security', 'preferences'.
     */
    public string $activeTab = 'profile';

    /**
     * Data Biodata Profil.
     */
    public string $name = '';
    public string $email = '';
    public string $phone_number = '';
    public string $nik = '';
    public string $gender = '';
    public string $birth_date = '';
    public string $address = '';
    public string $city = '';
    public string $province = '';
    public string $postal_code = '';
    public string $bio = '';
    public mixed $avatar = null;
    public ?string $currentAvatarUrl = null;

    /**
     * Data Pengubahan Kata Sandi.
     */
    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';

    /**
     * Preferensi Privasi & Notifikasi.
     */
    public bool $is_anonymous_default = false;
    public bool $notify_email_donation = true;
    public bool $notify_email_assistance = true;

    public function mount(): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load(['profile', 'organization']);

        $this->name = (string) $user->name;
        $this->email = (string) $user->email;

        if ($user->profile) {
            $this->phone_number = (string) ($user->profile->phone_number ?? '');
            $this->nik = (string) ($user->profile->nik ?? '');
            $this->gender = (string) ($user->profile->gender ?? '');
            $this->birth_date = $user->profile->birth_date ? $user->profile->birth_date->format('Y-m-d') : '';
            $this->address = (string) ($user->profile->address ?? '');
            $this->city = (string) ($user->profile->city ?? '');
            $this->province = (string) ($user->profile->province ?? '');
            $this->postal_code = (string) ($user->profile->postal_code ?? '');
            $this->bio = (string) ($user->profile->bio ?? '');
            $this->is_anonymous_default = (bool) $user->profile->is_anonymous_default;
            $this->currentAvatarUrl = $user->profile->avatar_url;

            $prefs = $user->profile->preferences ?? [];
            $this->notify_email_donation = (bool) ($prefs['notify_email_donation'] ?? true);
            $this->notify_email_assistance = (bool) ($prefs['notify_email_assistance'] ?? true);
        }
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['profile', 'security', 'preferences'], true)) {
            $this->activeTab = $tab;
            $this->resetErrorBag();
        }
    }

    public function saveProfile(): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'nik' => ['nullable', 'string', 'size:16'],
            'gender' => ['nullable', 'in:male,female'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'avatar.max' => 'Ukuran avatar maksimal 2MB.',
        ]);

        app(AuthService::class)->updateProfile($user, [
            'name' => $this->name,
            'email' => $this->email,
        ]);

        $avatarPath = $user->profile?->avatar_path;
        if ($this->avatar instanceof UploadedFile) {
            $avatarPath = $this->avatar->store("avatars/{$user->id}", 'public');
        }

        $profile = UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone_number' => ! empty($this->phone_number) ? $this->phone_number : null,
                'nik' => ! empty($this->nik) ? $this->nik : null,
                'gender' => ! empty($this->gender) ? $this->gender : null,
                'birth_date' => ! empty($this->birth_date) ? $this->birth_date : null,
                'address' => ! empty($this->address) ? $this->address : null,
                'city' => ! empty($this->city) ? $this->city : null,
                'province' => ! empty($this->province) ? $this->province : null,
                'postal_code' => ! empty($this->postal_code) ? $this->postal_code : null,
                'bio' => ! empty($this->bio) ? $this->bio : null,
                'avatar_path' => $avatarPath,
            ]
        );

        $this->currentAvatarUrl = $profile->avatar_url;
        $this->avatar = null;

        app(AuditLogService::class)->log(
            'update',
            "Pengguna {$user->name} memperbarui biodata akun.",
            $user,
            ['email' => $user->email],
            $user
        );

        session()->flash('success', 'Biodata profil Anda berhasil diperbarui.');
    }

    public function savePassword(): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $this->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', Password::defaults(), 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'Kata sandi saat ini tidak sesuai dengan catatan sistem.');
            return;
        }

        $user->forceFill([
            'password' => Hash::make($this->new_password),
        ])->save();

        $this->current_password = '';
        $this->new_password = '';
        $this->new_password_confirmation = '';

        app(AuditLogService::class)->log(
            'update',
            "Pengguna {$user->name} berhasil mengubah kata sandi akun.",
            $user,
            ['action_type' => 'password_change'],
            $user
        );

        session()->flash('success', 'Kata sandi akun Anda berhasil diperbarui.');
    }

    public function savePreferences(): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'is_anonymous_default' => $this->is_anonymous_default,
                'preferences' => [
                    'notify_email_donation' => $this->notify_email_donation,
                    'notify_email_assistance' => $this->notify_email_assistance,
                ],
            ]
        );

        session()->flash('success', 'Preferensi akun berhasil disimpan.');
    }

    public function render()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load(['profile', 'organization']);

        // Riwayat audit login terakhir pengguna ini
        $loginHistory = ActivityLog::where('user_id', $user->id)
            ->whereIn('action', ['login', 'logout'])
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('livewire.profile.user-profile-manager', [
            'user' => $user,
            'loginHistory' => $loginHistory,
        ]);
    }
}

