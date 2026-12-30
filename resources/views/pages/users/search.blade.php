@extends('layouts.app')

@section('page-title', 'Pencarian')

@section('topbar-actions')
    <button type="button" class="sb-btn sb-btn-primary" data-sb-modal-open="sb-create-catatan-modal">
        <x-icon name="plus" :size="16" />
        <span>Jadwal Baru</span>
    </button>
@endsection

@section('content')
    <div class="sb-page-head">
        <div>
            <h2 class="sb-page-heading">Cari Jadwal &amp; Tugas</h2>
            <p class="sb-page-lead">Temukan catatan harian Anda berdasarkan kata kunci, kategori, status, atau skala prioritas.</p>
        </div>
    </div>

    <div class="sb-card" style="margin-bottom: 20px;">
        <div class="sb-card-body">
            <form action="{{ route('search') }}" method="GET" class="sb-filter-bar">
                <div class="sb-field" style="margin-bottom: 0;">
                    <label for="search-q" class="sb-label">Kata Kunci</label>
                    <input type="text" id="search-q" name="q" class="sb-input"
                        placeholder="Judul jadwal atau deskripsi tugas..." value="{{ $keyword ?? '' }}">
                </div>

                <div class="sb-field" style="margin-bottom: 0;">
                    <label for="kategoriFilter" class="sb-label">Kategori</label>
                    <select id="kategoriFilter" name="kategoriFilter" class="sb-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ (string) ($selectedKategori ?? '') === (string) $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->Nama_Kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sb-field" style="margin-bottom: 0;">
                    <label for="statusFilter" class="sb-label">Status Tugas</label>
                    <select id="statusFilter" name="statusFilter" class="sb-select">
                        <option value="">Semua Status</option>
                        <option value="0" {{ (string) ($selectedStatus ?? '') === '0' ? 'selected' : '' }}>Belum Selesai</option>
                        <option value="1" {{ (string) ($selectedStatus ?? '') === '1' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="sb-field" style="margin-bottom: 0;">
                    <label for="prioritasFilter" class="sb-label">Prioritas</label>
                    <select id="prioritasFilter" name="prioritasFilter" class="sb-select">
                        <option value="">Semua Prioritas</option>
                        <option value="1" {{ (string) ($selectedPrioritas ?? '') === '1' ? 'selected' : '' }}>Penting</option>
                        <option value="0" {{ (string) ($selectedPrioritas ?? '') === '0' ? 'selected' : '' }}>Normal</option>
                    </select>
                </div>

                <div style="display: flex; gap: 6px;">
                    <button type="submit" class="sb-btn sb-btn-primary">
                        <x-icon name="search" :size="15" />
                        <span>Cari</span>
                    </button>
                    @if ($hasSearched ?? false)
                        <a href="{{ route('search') }}" class="sb-btn sb-btn-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if (!($hasSearched ?? false))
        <div class="sb-card">
            <x-empty-state icon="search" title="Mulai pencarian catatan Anda"
                description="Masukkan kata kunci atau pilih kombinasi kategori, status, dan prioritas di atas untuk menampilkan jadwal yang sesuai." />
        </div>
    @elseif ($filteredData->isEmpty())
        <div class="sb-card">
            <x-empty-state icon="inbox" title="Tidak ada hasil yang cocok"
                description="Coba ubah kata kunci pencarian atau reset filter untuk melihat jadwal lain.">
                <x-slot:action>
                    <a href="{{ route('search') }}" class="sb-btn sb-btn-secondary">Reset Filter</a>
                </x-slot:action>
            </x-empty-state>
        </div>
    @else
        <div class="sb-section-head">
            <h3 class="sb-section-title">Hasil Pencarian</h3>
            <x-badge variant="accent" class="sb-mono">{{ $filteredData->count() }} jadwal ditemukan</x-badge>
        </div>
        <div class="sb-catatan-grid">
            @foreach ($filteredData as $catatan)
                <x-catatan-card :catatan="$catatan" :kategoris="$kategoris" />
            @endforeach
        </div>
    @endif
@endsection

@push('modals')
    @include('partials.user-modals', ['kategoris' => $kategoris])
@endpush
