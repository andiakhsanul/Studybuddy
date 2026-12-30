@extends('layouts.app')

@section('page-title', 'Beranda & Jadwal')

@section('topbar-actions')
    <button type="button" class="sb-btn sb-btn-primary" data-sb-modal-open="sb-create-catatan-modal">
        <x-icon name="plus" :size="16" />
        <span>Jadwal Baru</span>
    </button>
@endsection

@section('content')
    <div class="sb-page-head">
        <div>
            <h2 class="sb-page-heading">Halo, {{ $namaUser }}</h2>
            <p class="sb-page-lead">
                Ringkasan agenda belajar dan tenggat tugas Anda hari ini,
                <span class="sb-mono">{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</span>.
            </p>
        </div>
    </div>

    {{-- Functional Summary KPIs --}}
    <section class="sb-kpi-grid" aria-label="Ringkasan belajar">
        <div class="sb-kpi">
            <div class="sb-kpi-top">
                <span>Total Jadwal</span>
                <x-icon name="calendar" :size="16" />
            </div>
            <div class="sb-kpi-value sb-mono">{{ $stats['totalJadwal'] }}</div>
            <div class="sb-kpi-meta">{{ $todaySchedules->count() }} agenda terjadwal hari ini</div>
        </div>

        <div class="sb-kpi">
            <div class="sb-kpi-top">
                <span>Tugas Aktif</span>
                <x-icon name="list-checks" :size="16" />
            </div>
            <div class="sb-kpi-value sb-mono">{{ $stats['tugasAktif'] }}</div>
            <div class="sb-kpi-meta">Belum diselesaikan</div>
        </div>

        <div class="sb-kpi">
            <div class="sb-kpi-top">
                <span>Mendekati Tenggat</span>
                <x-icon name="clock" :size="16" />
            </div>
            <div class="sb-kpi-value sb-mono"
                style="{{ $stats['tugasMendekati'] > 0 ? 'color: var(--sb-warning);' : '' }}">
                {{ $stats['tugasMendekati'] }}
            </div>
            <div class="sb-kpi-meta">Jatuh tempo &le; 48 jam / lewat</div>
        </div>

        <div class="sb-kpi">
            <div class="sb-kpi-top">
                <span>Tugas Selesai</span>
                <x-icon name="check-circle" :size="16" />
            </div>
            <div class="sb-kpi-value sb-mono" style="color: var(--sb-success);">{{ $stats['tugasSelesai'] }}</div>
            <div class="sb-kpi-meta">Sudah ditandai tuntas</div>
        </div>
    </section>

    {{-- Actionable Focus Split: Today's Schedule + Upcoming Deadlines --}}
    <section class="sb-dashboard-split" aria-label="Fokus hari ini">
        <div class="sb-card">
            <div class="sb-card-header">
                <div>
                    <h3 class="sb-card-title">Jadwal Hari Ini</h3>
                    <p class="sb-card-subtitle">Agenda belajar yang dijadwalkan untuk tanggal hari ini</p>
                </div>
                <button type="button" class="sb-btn sb-btn-secondary sb-btn-sm"
                    data-sb-modal-open="sb-create-catatan-modal">
                    <x-icon name="plus" :size="14" />
                    <span>Tambah</span>
                </button>
            </div>
            @if ($todaySchedules->isNotEmpty())
                <div class="sb-list">
                    @foreach ($todaySchedules as $sched)
                        <div class="sb-list-item">
                            <div style="min-width: 0;">
                                <div style="font-weight: 600; font-size: 0.9rem; color: var(--sb-ink);">
                                    {{ $sched->KEGIATAN }}
                                </div>
                                <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px; flex-wrap: wrap;">
                                    @if ($sched->kategori)
                                        <x-badge variant="neutral">{{ $sched->kategori->Nama_Kategori }}</x-badge>
                                    @endif
                                    <span class="sb-mono" style="font-size: 0.78rem; color: var(--sb-ink-muted);">
                                        {{ $sched->tugas->where('STATUS', 1)->count() }}/{{ $sched->tugas->count() }} tugas selesai
                                    </span>
                                </div>
                            </div>
                            <button type="button" class="sb-btn sb-btn-secondary sb-btn-sm"
                                data-sb-add-tugas="{{ $sched->id }}" data-catatan-title="{{ $sched->KEGIATAN }}">
                                <x-icon name="plus" :size="14" />
                                <span>Tugas</span>
                            </button>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="calendar" title="Belum ada jadwal untuk hari ini"
                    description="Tambahkan rencana belajar atau kelas hari ini agar progres tugas lebih terarah." />
            @endif
        </div>

        <div class="sb-card">
            <div class="sb-card-header">
                <div>
                    <h3 class="sb-card-title">Tenggat Terdekat</h3>
                    <p class="sb-card-subtitle">Tugas aktif berdasarkan batas waktu paling awal</p>
                </div>
                <a href="{{ route('notifikasi') }}" class="sb-btn sb-btn-ghost sb-btn-sm">
                    <span>Semua</span>
                    <x-icon name="arrow-right" :size="14" />
                </a>
            </div>
            @if ($upcomingTugas->isNotEmpty())
                <div class="sb-list">
                    @foreach ($upcomingTugas as $upTask)
                        @php
                            $dl = \Carbon\Carbon::parse($upTask->TENGGAT_WAKTU);
                            $late = $dl->isPast();
                            $soon = !$late && $dl->diffInHours(now()) <= 24;
                        @endphp
                        <div class="sb-list-item">
                            <div style="display: flex; align-items: flex-start; gap: 10px; min-width: 0; flex: 1;">
                                <button type="button" class="sb-task-check"
                                    data-sb-toggle-tugas="{{ $upTask->id }}"
                                    data-desk="{{ $upTask->DESK_TUGAS }}"
                                    data-tenggat="{{ $dl->format('Y-m-d\TH:i') }}"
                                    data-status="0"
                                    data-prioritas="{{ (int) $upTask->Skala_Prioritas }}"
                                    title="Tandai selesai" aria-label="Tandai tugas selesai">
                                </button>
                                <div style="min-width: 0;">
                                    <div style="font-weight: 600; font-size: 0.875rem; color: var(--sb-ink); word-break: break-word;">
                                        {{ $upTask->DESK_TUGAS }}
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 6px; margin-top: 4px; flex-wrap: wrap;">
                                        <x-badge :variant="$late ? 'danger' : ($soon ? 'warning' : 'neutral')" class="sb-mono">
                                            {{ $dl->format('d M, H:i') }}
                                        </x-badge>
                                        @if ((int) $upTask->Skala_Prioritas === 1)
                                            <x-badge variant="warning">Penting</x-badge>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="check-circle" title="Tidak ada tugas tertunda"
                    description="Semua tugas Anda telah selesai. Anda bisa menambahkan tugas baru di salah satu jadwal." />
            @endif
        </div>
    </section>

    {{-- All Schedules & Tasks Section --}}
    <section aria-label="Semua jadwal harian">
        <div class="sb-section-head">
            <h3 class="sb-section-title">Semua Jadwal &amp; Catatan ({{ $jadwalharian->count() }})</h3>
            <div class="sb-chips" role="navigation" aria-label="Filter kategori">
                <a href="{{ route('home') }}"
                    class="sb-chip {{ empty($selectedKategori) ? 'is-active' : '' }}">Semua</a>
                @foreach ($kategoris as $kat)
                    <a href="{{ route('home', ['kategoriFilter' => $kat->id]) }}"
                        class="sb-chip {{ (string) $selectedKategori === (string) $kat->id ? 'is-active' : '' }}">
                        {{ $kat->Nama_Kategori }}
                    </a>
                @endforeach
            </div>
        </div>

        @if ($jadwalharian->isNotEmpty())
            <div class="sb-catatan-grid">
                @foreach ($jadwalharian as $catatan)
                    <x-catatan-card :catatan="$catatan" :kategoris="$kategoris" />
                @endforeach
            </div>
        @else
            <div class="sb-card">
                <x-empty-state icon="book" title="Belum ada jadwal ditemukan"
                    description="{{ empty($selectedKategori) ? 'Mulai dengan membuat jadwal harian pertama Anda untuk mengelompokkan tugas dan tenggat belajar.' : 'Belum ada jadwal harian pada kategori yang dipilih.' }}">
                    <x-slot:action>
                        @if (empty($selectedKategori))
                            <button type="button" class="sb-btn sb-btn-primary"
                                data-sb-modal-open="sb-create-catatan-modal">
                                <x-icon name="plus" :size="16" />
                                <span>Buat Jadwal Pertama</span>
                            </button>
                        @else
                            <a href="{{ route('home') }}" class="sb-btn sb-btn-secondary">Lihat Semua Jadwal</a>
                        @endif
                    </x-slot:action>
                </x-empty-state>
            </div>
        @endif
    </section>
@endsection

@push('modals')
    @include('partials.user-modals', ['kategoris' => $kategoris])
@endpush
