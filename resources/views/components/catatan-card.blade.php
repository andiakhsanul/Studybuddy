@props(['catatan', 'kategoris'])

@php
    $dateObj = \Carbon\Carbon::parse($catatan->HARI);
    $isToday = $dateObj->isToday();
    $tasks = $catatan->tugas ?? collect();
    $doneCount = $tasks->where('STATUS', 1)->count();
    $totalCount = $tasks->count();
@endphp

<article class="sb-catatan-card" data-catatan-id="{{ $catatan->id }}">
    <div class="sb-catatan-head">
        <div style="min-width: 0; flex: 1;">
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 4px;">
                <span class="sb-catatan-date sb-mono">
                    <x-icon name="calendar" :size="14" />
                    {{ $dateObj->translatedFormat('D, d M Y') }}
                </span>
                @if ($isToday)
                    <x-badge variant="accent">Hari ini</x-badge>
                @endif
            </div>
            <h3 class="sb-catatan-title">{{ $catatan->KEGIATAN }}</h3>
        </div>
        <div class="sb-table-actions">
            <button type="button" class="sb-btn sb-btn-secondary sb-btn-sm"
                data-sb-add-tugas="{{ $catatan->id }}" data-catatan-title="{{ $catatan->KEGIATAN }}"
                title="Tambah tugas pada jadwal ini">
                <x-icon name="plus" :size="15" />
                <span>Tugas</span>
            </button>
            <button type="button" class="sb-btn sb-btn-ghost sb-btn-icon-sm"
                data-sb-edit-catatan="{{ $catatan->id }}"
                data-kegiatan="{{ $catatan->KEGIATAN }}"
                data-hari="{{ $dateObj->format('Y-m-d') }}"
                data-kategori="{{ $catatan->kategori_id }}"
                title="Edit jadwal" aria-label="Edit jadwal {{ $catatan->KEGIATAN }}">
                <x-icon name="edit" :size="16" />
            </button>
            <button type="button" class="sb-btn sb-btn-danger-ghost sb-btn-icon-sm"
                data-sb-delete-catatan="{{ $catatan->id }}"
                data-title="{{ $catatan->KEGIATAN }}"
                title="Hapus jadwal" aria-label="Hapus jadwal {{ $catatan->KEGIATAN }}">
                <x-icon name="trash" :size="16" />
            </button>
        </div>
    </div>

    <div class="sb-catatan-toolbar">
        <div class="sb-catatan-cat-wrap">
            <x-icon name="tag" :size="14" />
            <label for="cat-select-{{ $catatan->id }}" class="sb-sr-only">Kategori</label>
            <select id="cat-select-{{ $catatan->id }}" class="sb-select sb-select-sm"
                data-sb-catatan-kategori="{{ $catatan->id }}">
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ (int) $kategori->id === (int) $catatan->kategori_id ? 'selected' : '' }}>
                        {{ $kategori->Nama_Kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <span class="sb-mono" style="font-size: 0.78rem; color: var(--sb-ink-muted);">
            {{ $doneCount }}/{{ $totalCount }} selesai
        </span>
    </div>

    <div class="sb-catatan-body">
        @forelse ($tasks as $tugass)
            @php
                $isDone = (int) $tugass->STATUS === 1;
                $isHigh = (int) $tugass->Skala_Prioritas === 1;
                $deadline = \Carbon\Carbon::parse($tugass->TENGGAT_WAKTU);
                $isOverdue = !$isDone && $deadline->isPast();
                $isDueSoon = !$isDone && !$isOverdue && $deadline->diffInHours(now()) <= 24;
            @endphp
            <div class="sb-task-row {{ $isDone ? 'is-done' : '' }}" data-tugas-id="{{ $tugass->id }}">
                <button type="button" class="sb-task-check {{ $isDone ? 'is-checked' : '' }}"
                    data-sb-toggle-tugas="{{ $tugass->id }}"
                    data-desk="{{ $tugass->DESK_TUGAS }}"
                    data-tenggat="{{ $deadline->format('Y-m-d\TH:i') }}"
                    data-status="{{ (int) $tugass->STATUS }}"
                    data-prioritas="{{ (int) $tugass->Skala_Prioritas }}"
                    title="{{ $isDone ? 'Tandai belum selesai' : 'Tandai selesai' }}"
                    aria-label="{{ $isDone ? 'Tandai belum selesai' : 'Tandai selesai' }}">
                    @if ($isDone)
                        <x-icon name="check" :size="12" />
                    @endif
                </button>

                <div class="sb-task-main">
                    <p class="sb-task-title">{{ $tugass->DESK_TUGAS }}</p>
                    @if (!empty($tugass->CATATAN))
                        <p style="margin: 0 0 6px; font-size: 0.8rem; color: var(--sb-ink-muted);">
                            {{ $tugass->CATATAN }}
                        </p>
                    @endif
                    <div class="sb-task-meta">
                        <x-badge :variant="$isOverdue ? 'danger' : ($isDueSoon ? 'warning' : 'neutral')" class="sb-mono">
                            <x-icon name="clock" :size="12" />
                            {{ $deadline->format('d M, H:i') }}
                        </x-badge>
                        @if ($isHigh)
                            <x-badge variant="warning">Penting</x-badge>
                        @endif
                        @if ($isDone)
                            <x-badge variant="success">Selesai</x-badge>
                        @elseif ($isOverdue)
                            <x-badge variant="danger">Terlambat</x-badge>
                        @endif
                    </div>
                </div>

                <div class="sb-task-actions">
                    <button type="button" class="sb-btn sb-btn-ghost sb-btn-icon-sm"
                        data-sb-edit-tugas="{{ $tugass->id }}"
                        data-desk="{{ $tugass->DESK_TUGAS }}"
                        data-tenggat="{{ $deadline->format('Y-m-d\TH:i') }}"
                        data-status="{{ (int) $tugass->STATUS }}"
                        data-prioritas="{{ (int) $tugass->Skala_Prioritas }}"
                        data-catatan="{{ $tugass->CATATAN ?? '' }}"
                        title="Edit tugas" aria-label="Edit tugas">
                        <x-icon name="edit" :size="15" />
                    </button>
                    <button type="button" class="sb-btn sb-btn-danger-ghost sb-btn-icon-sm"
                        data-sb-delete-tugas="{{ $tugass->id }}"
                        data-title="{{ $tugass->DESK_TUGAS }}"
                        title="Hapus tugas" aria-label="Hapus tugas">
                        <x-icon name="trash" :size="15" />
                    </button>
                </div>
            </div>
        @empty
            <div style="padding: 14px 8px; text-align: center; font-size: 0.84rem; color: var(--sb-ink-muted);">
                Belum ada tugas di jadwal ini.
            </div>
        @endforelse
    </div>
</article>
