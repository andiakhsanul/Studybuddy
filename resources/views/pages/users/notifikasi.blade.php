@extends('layouts.app')

@section('page-title', 'Pengingat & Tenggat')

@section('topbar-actions')
    <a href="{{ route('home') }}" class="sb-btn sb-btn-secondary">
        <x-icon name="calendar" :size="15" />
        <span>Lihat Jadwal</span>
    </a>
@endsection

@section('content')
    <div class="sb-page-head">
        <div>
            <h2 class="sb-page-heading">Pengingat &amp; Tenggat Tugas</h2>
            <p class="sb-page-lead">Pantau pengingat pribadi dan daftar tugas aktif yang mendekati batas pengumpulan.</p>
        </div>
    </div>

    <div class="sb-dashboard-split">
        {{-- Personal Reminders Table --}}
        <section class="sb-card" aria-label="Pengingat pribadi">
            <div class="sb-card-header">
                <div>
                    <h3 class="sb-card-title">Pengingat Pribadi</h3>
                    <p class="sb-card-subtitle">Catatan pengingat terjadwal milik Anda</p>
                </div>
                <x-badge variant="neutral" class="sb-mono">{{ $pengingat->count() }} item</x-badge>
            </div>

            @if ($pengingat->isNotEmpty())
                <div class="sb-table-wrap">
                    <table class="sb-table">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Judul &amp; Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengingat as $item)
                                @php
                                    $remTime = \Carbon\Carbon::parse($item->TANGGAL_PENGINGAT);
                                    $isPast = $remTime->isPast();
                                @endphp
                                <tr>
                                    <td style="white-space: nowrap;">
                                        <x-badge :variant="$isPast ? 'neutral' : 'accent'" class="sb-mono">
                                            {{ $remTime->format('d M Y, H:i') }}
                                        </x-badge>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--sb-ink);">{{ $item->JUDUL_PENGINGAT }}</div>
                                        <div style="font-size: 0.84rem; color: var(--sb-ink-secondary); margin-top: 2px;">
                                            {{ $item->KETERANGAN }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty-state icon="bell" title="Belum ada pengingat"
                    description="Pengingat pribadi Anda akan muncul di sini sesuai jadwal yang ditetapkan." />
            @endif
        </section>

        {{-- Upcoming Task Deadlines --}}
        <section class="sb-card" aria-label="Tenggat tugas aktif">
            <div class="sb-card-header">
                <div>
                    <h3 class="sb-card-title">Tenggat Tugas Aktif</h3>
                    <p class="sb-card-subtitle">Tugas belum selesai diurutkan dari yang paling mendesak</p>
                </div>
                <x-badge variant="warning" class="sb-mono">{{ $upcomingTugas->count() }} aktif</x-badge>
            </div>

            @if ($upcomingTugas->isNotEmpty())
                <div class="sb-list">
                    @foreach ($upcomingTugas as $task)
                        @php
                            $dl = \Carbon\Carbon::parse($task->TENGGAT_WAKTU);
                            $isOverdue = $dl->isPast();
                            $isSoon = !$isOverdue && $dl->diffInHours(now()) <= 24;
                        @endphp
                        <div class="sb-list-item">
                            <div style="min-width: 0; flex: 1;">
                                <div style="font-weight: 600; font-size: 0.88rem; color: var(--sb-ink); word-break: break-word;">
                                    {{ $task->DESK_TUGAS }}
                                </div>
                                @if ($task->jadwalHarian)
                                    <div style="font-size: 0.78rem; color: var(--sb-ink-muted); margin-top: 2px;">
                                        Jadwal: {{ $task->jadwalHarian->KEGIATAN }}
                                    </div>
                                @endif
                                <div style="display: flex; align-items: center; gap: 6px; margin-top: 6px; flex-wrap: wrap;">
                                    <x-badge :variant="$isOverdue ? 'danger' : ($isSoon ? 'warning' : 'neutral')" class="sb-mono">
                                        <x-icon name="clock" :size="12" />
                                        {{ $dl->format('d M Y, H:i') }}
                                    </x-badge>
                                    @if ($isOverdue)
                                        <x-badge variant="danger">Terlambat</x-badge>
                                    @elseif ((int) $task->Skala_Prioritas === 1)
                                        <x-badge variant="warning">Penting</x-badge>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="check-circle" title="Semua tugas sudah selesai"
                    description="Tidak ada tenggat tugas yang perlu dikejar saat ini." />
            @endif
        </section>
    </div>
@endsection
