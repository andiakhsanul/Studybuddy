@extends('layouts.admin')

@section('page-title', 'Tugas Siswa')

@section('content')
    <div class="sb-page-head">
        <div>
            <h2 class="sb-page-heading">Ringkasan Tugas Siswa</h2>
            <p class="sb-page-lead">
                Pantau <span class="sb-mono" style="font-weight: 600;">{{ $tugasCount }}</span> tugas yang dicatat oleh siswa beserta pengguna paling aktif.
            </p>
        </div>
    </div>

    <div class="sb-admin-grid">
        <section class="sb-card" aria-label="Siswa paling aktif">
            <div class="sb-card-header">
                <div>
                    <h3 class="sb-card-title">Siswa Paling Aktif</h3>
                    <p class="sb-card-subtitle">3 siswa dengan catatan tugas terbanyak</p>
                </div>
            </div>
            @if ($topUsers->isNotEmpty())
                <div class="sb-list">
                    @foreach ($topUsers as $index => $user)
                        <div class="sb-list-item">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span class="sb-badge sb-badge-neutral sb-mono">#{{ $index + 1 }}</span>
                                <span style="font-weight: 600;">{{ $user->nama_user }}</span>
                            </div>
                            <x-badge variant="accent" class="sb-mono">{{ $user->total_tugas }} tugas</x-badge>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="users" title="Belum ada data aktivitas tugas" />
            @endif
        </section>

        <section class="sb-card" aria-label="Topik tugas yang sering dicatat">
            <div class="sb-card-header">
                <div>
                    <h3 class="sb-card-title">Tugas Sering Dicatat</h3>
                    <p class="sb-card-subtitle">Deskripsi tugas yang paling sering muncul</p>
                </div>
            </div>
            @if ($topPhrases->isNotEmpty())
                <div class="sb-list">
                    @foreach ($topPhrases as $phrase)
                        <div class="sb-list-item">
                            <span style="font-weight: 500; word-break: break-word;">{{ $phrase->DESK_TUGAS }}</span>
                            <x-badge variant="neutral" class="sb-mono">{{ $phrase->total }}x</x-badge>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="list-checks" title="Belum ada data tugas" />
            @endif
        </section>
    </div>

    <section class="sb-card" aria-label="Semua data tugas siswa">
        <div class="sb-card-header">
            <div>
                <h3 class="sb-card-title">Daftar Seluruh Tugas</h3>
                <p class="sb-card-subtitle">Data tugas terbaru beserta jadwal dan tenggat waktu</p>
            </div>
            <x-badge variant="neutral" class="sb-mono">{{ $tugasData->count() }} entri</x-badge>
        </div>

        @if ($tugasData->isNotEmpty())
            <div class="sb-table-wrap">
                <table class="sb-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Siswa</th>
                            <th>Deskripsi Tugas</th>
                            <th>Tanggal Jadwal</th>
                            <th>Tenggat Waktu</th>
                            <th>Prioritas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tugasData as $row)
                            <tr>
                                <td class="sb-mono" style="color: var(--sb-ink-muted);">#{{ $row->no }}</td>
                                <td style="font-weight: 600;">{{ $row->nama_user }}</td>
                                <td>{{ $row->nama_tugas }}</td>
                                <td class="sb-mono">{{ \Carbon\Carbon::parse($row->nama_jadwal)->format('d M Y') }}</td>
                                <td class="sb-mono">{{ \Carbon\Carbon::parse($row->tenggat_waktu)->format('d M Y, H:i') }}</td>
                                <td>
                                    <x-badge :variant="(int) $row->skala_prioritas === 1 ? 'warning' : 'neutral'">
                                        {{ (int) $row->skala_prioritas === 1 ? 'Penting' : 'Normal' }}
                                    </x-badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state icon="list-checks" title="Belum ada tugas tercatat"
                description="Daftar tugas akan terisi otomatis saat siswa menambahkan tugas ke jadwal harian mereka." />
        @endif
    </section>
@endsection
