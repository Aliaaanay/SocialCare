@extends('layouts.app')

@php
    $pageTitle = 'Dashboard ' . $roleName;
    $pageSubtitle = 'Selamat datang kembali, ' . ($user->name ?? 'Pengguna') . '. Pantau operasional sistem sesuai tanggung jawab peran Anda.';
    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => '']
    ];
@endphp

@section('dashboard-content')
<div class="space-y-6">
    @if ($user->hasRole(\App\Enums\RoleEnum::SUPER_ADMIN_PLATFORM->value) || $user->isSuperAdmin())
        @include('dashboard.roles.super-admin')
    @elseif ($user->hasRole(\App\Enums\RoleEnum::FINANCE->value))
        @include('dashboard.roles.finance')
    @elseif ($user->hasRole(\App\Enums\RoleEnum::VERIFIKATOR_DONASI->value))
        @include('dashboard.roles.verifikator')
    @elseif ($user->hasRole(\App\Enums\RoleEnum::MANAJER_PROGRAM->value))
        @include('dashboard.roles.manajer-program')
    @elseif ($user->hasRole(\App\Enums\RoleEnum::PETUGAS_SOSIAL->value))
        @include('dashboard.roles.petugas-sosial')
    @elseif ($user->hasRole(\App\Enums\RoleEnum::AUDITOR->value))
        @include('dashboard.roles.auditor')
    @elseif ($user->hasRole(\App\Enums\RoleEnum::RELAWAN->value))
        @include('dashboard.roles.relawan')
    @elseif ($user->hasRole(\App\Enums\RoleEnum::DONATUR->value))
        @include('dashboard.roles.donatur')
    @elseif ($user->hasRole(\App\Enums\RoleEnum::PENERIMA_BANTUAN->value))
        @include('dashboard.roles.mustahik')
    @else
        @include('dashboard.roles.admin-organisasi')
    @endif
</div>

{{-- Script Chart.js Helper Functions --}}
<script>
function dashboardTrendChart() {
    return {
        chart: null,
        init() {
            this.$nextTick(() => {
                const canvas = this.$refs.trendCanvas;
                if (!canvas || typeof window.Chart === 'undefined') return;

                const labels = @json($monthlyTrends['labels'] ?? []);
                const donations = @json($monthlyTrends['donations'] ?? []);
                const distributions = @json($monthlyTrends['distributions'] ?? []);

                const ctx = canvas.getContext('2d');
                this.chart = new window.Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Pemasukan Donasi (Rp)',
                                data: donations,
                                borderColor: '#059669',
                                backgroundColor: 'rgba(5, 150, 105, 0.08)',
                                fill: true,
                                tension: 0.35,
                                pointBackgroundColor: '#059669',
                                pointRadius: 4,
                            },
                            {
                                label: 'Penyaluran Bantuan (Rp)',
                                data: distributions,
                                borderColor: '#0284c7',
                                backgroundColor: 'rgba(2, 132, 199, 0.08)',
                                fill: true,
                                tension: 0.35,
                                pointBackgroundColor: '#0284c7',
                                pointRadius: 4,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    boxWidth: 12,
                                    font: { size: 11, weight: '600', family: 'inherit' }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) { label += ': '; }
                                        label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                        return label;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    font: { size: 10 },
                                    callback: function(value) {
                                        if (value >= 1000000) {
                                            return 'Rp ' + (value / 1000000).toFixed(1) + ' Jt';
                                        }
                                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                    }
                                },
                                grid: { color: 'rgba(226, 232, 240, 0.6)' }
                            },
                            x: {
                                ticks: { font: { size: 11 } },
                                grid: { display: false }
                            }
                        }
                    }
                });
            });
        }
    };
}

function dashboardCategoryChart() {
    return {
        chart: null,
        init() {
            this.$nextTick(() => {
                const canvas = this.$refs.categoryCanvas;
                if (!canvas || typeof window.Chart === 'undefined') return;
                const labels = @json($categoryDistribution['labels'] ?? []);
                const counts = @json($categoryDistribution['counts'] ?? []);
                if (!labels || labels.length === 0) return;

                const ctx = canvas.getContext('2d');
                this.chart = new window.Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: counts,
                            backgroundColor: ['#059669', '#0284c7', '#f59e0b', '#8b5cf6', '#ec4899', '#64748b'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 10,
                                    font: { size: 10, weight: '600' }
                                }
                            }
                        },
                        cutout: '68%'
                    }
                });
            });
        }
    };
}
</script>
@endsection
