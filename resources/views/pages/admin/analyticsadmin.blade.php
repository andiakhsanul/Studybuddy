@extends('layouts.admin')

@section('page-title', 'Analitik Sistem')

@section('topbar-actions')
    <a href="{{ route('usersadmin') }}" class="sb-btn sb-btn-secondary">
        <x-icon name="users" :size="15" />
        <span>Kelola Pengguna</span>
    </a>
@endsection

@section('content')
    <div class="sb-page-head">
        <div>
            <h2 class="sb-page-heading">Ringkasan Aktivitas StudyBuddy</h2>
            <p class="sb-page-lead">Statistik akun siswa, catatan jadwal harian, tugas, dan distribusi kategori aktif.</p>
        </div>
    </div>

    <section class="sb-kpi-grid" aria-label="Metrik sistem">
        <div class="sb-kpi">
            <div class="sb-kpi-top">
                <span>Akun Siswa</span>
                <x-icon name="users" :size="16" />
            </div>
            <div class="sb-kpi-value sb-mono">{{ $userCount }}</div>
            <div class="sb-kpi-meta">Pengguna aktif terdaftar (Role Siswa)</div>
        </div>

        <div class="sb-kpi">
            <div class="sb-kpi-top">
                <span>Total Jadwal Harian</span>
                <x-icon name="calendar" :size="16" />
            </div>
            <div class="sb-kpi-value sb-mono">{{ $catatanCount }}</div>
            <div class="sb-kpi-meta">Catatan agenda dibuat siswa</div>
        </div>

        <div class="sb-kpi">
            <div class="sb-kpi-top">
                <span>Total Tugas</span>
                <x-icon name="list-checks" :size="16" />
            </div>
            <div class="sb-kpi-value sb-mono">{{ $tugasCount }}</div>
            <div class="sb-kpi-meta">Item tugas tercatat di seluruh jadwal</div>
        </div>

        <div class="sb-kpi">
            <div class="sb-kpi-top">
                <span>Kategori Aktif</span>
                <x-icon name="tag" :size="16" />
            </div>
            <div class="sb-kpi-value sb-mono">{{ $kategoriCount }}</div>
            <div class="sb-kpi-meta">Klasifikasi catatan tersedia</div>
        </div>
    </section>

    <div class="sb-admin-grid">
        <section class="sb-card" aria-label="Distribusi penggunaan kategori">
            <div class="sb-card-header">
                <div>
                    <h3 class="sb-card-title">Distribusi Penggunaan Kategori</h3>
                    <p class="sb-card-subtitle">Jumlah jadwal harian per kategori</p>
                </div>
                <a href="{{ route('kategoriadmin') }}" class="sb-btn sb-btn-ghost sb-btn-sm">
                    <span>Kelola</span>
                    <x-icon name="arrow-right" :size="14" />
                </a>
            </div>
            <div class="sb-card-body">
                @if ($kategoriUsage->isNotEmpty())
                    <div class="sb-chart-box">
                        <canvas id="kategoriChart" aria-label="Grafik penggunaan kategori"></canvas>
                    </div>
                @else
                    <x-empty-state icon="bar-chart" title="Belum ada data penggunaan kategori"
                        description="Grafik akan tampil otomatis setelah siswa mulai membuat jadwal harian." />
                @endif
            </div>
        </section>

        <section class="sb-card" aria-label="Pengguna terbaru">
            <div class="sb-card-header">
                <div>
                    <h3 class="sb-card-title">Pengguna Terbaru</h3>
                    <p class="sb-card-subtitle">5 akun terakhir yang terdaftar</p>
                </div>
                <a href="{{ route('usersadmin') }}" class="sb-btn sb-btn-ghost sb-btn-sm">
                    <span>Semua</span>
                    <x-icon name="arrow-right" :size="14" />
                </a>
            </div>
            @if ($allUsers->isNotEmpty())
                <div class="sb-table-wrap">
                    <table class="sb-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NIS</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allUsers as $item)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600;">{{ $item->NAMA }}</div>
                                        <div style="font-size: 0.78rem; color: var(--sb-ink-muted);">{{ $item->EMAIL }}</div>
                                    </td>
                                    <td class="sb-mono">{{ $item->NIS }}</td>
                                    <td>
                                        <x-badge :variant="(int) $item->Role === 1 ? 'accent' : 'neutral'">
                                            {{ (int) $item->Role === 1 ? 'Admin' : 'Siswa' }}
                                        </x-badge>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty-state icon="users" title="Belum ada pengguna" />
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    @if ($kategoriUsage->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const canvas = document.getElementById('kategoriChart');
                if (!canvas || typeof Chart === 'undefined') return;

                const labels = @json($kategoriUsage->pluck('nama_kategori'));
                const values = @json($kategoriUsage->pluck('total'));

                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            label: 'Jumlah Jadwal',
                            data: values,
                            backgroundColor: '#0f766e',
                            borderRadius: 6,
                            maxBarThickness: 28,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: {
                            padding: { right: 10 },
                        },
                        plugins: {
                            legend: { display: false },
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { precision: 0, color: '#64748b' },
                                grid: { color: '#f1f5f9' },
                            },
                            y: {
                                ticks: { color: '#334155' },
                                grid: { display: false },
                            },
                        },
                    },
                });
            });
        </script>
    @endif
@endpush
