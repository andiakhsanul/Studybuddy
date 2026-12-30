@extends('layouts.admin')

@section('page-title', 'Kategori')

@section('topbar-actions')
    <button type="button" class="sb-btn sb-btn-primary" data-sb-modal-open="sb-admin-create-kategori-modal">
        <x-icon name="plus" :size="16" />
        <span>Tambah Kategori</span>
    </button>
@endsection

@section('content')
    @php
        $usageMap = $kategoriUsage->pluck('total', 'kategori_id');
    @endphp

    <div class="sb-page-head">
        <div>
            <h2 class="sb-page-heading">Kategori Catatan</h2>
            <p class="sb-page-lead">
                Kelola <span class="sb-mono" style="font-weight: 600;">{{ $kategoriCount }}</span> kategori untuk membantu siswa mengelompokkan jadwal harian.
            </p>
        </div>
    </div>

    <div class="sb-dashboard-split">
        <section class="sb-card" aria-label="Daftar kategori">
            <div class="sb-card-header">
                <h3 class="sb-card-title">Daftar Kategori</h3>
                <x-badge variant="neutral" class="sb-mono">{{ $kategoriCount }} total</x-badge>
            </div>

            @if ($kategori->isNotEmpty())
                <div class="sb-table-wrap">
                    <table class="sb-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Kategori</th>
                                <th>Dipakai</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategori as $kat)
                                @php $usedCount = (int) ($usageMap[$kat->id] ?? 0); @endphp
                                <tr>
                                    <td class="sb-mono" style="color: var(--sb-ink-muted);">#{{ $kat->id }}</td>
                                    <td style="font-weight: 600;">{{ $kat->Nama_Kategori }}</td>
                                    <td>
                                        <x-badge :variant="$usedCount > 0 ? 'accent' : 'neutral'" class="sb-mono">
                                            {{ $usedCount }} jadwal
                                        </x-badge>
                                    </td>
                                    <td style="text-align: right;">
                                        <div class="sb-table-actions">
                                            <button type="button" class="sb-btn sb-btn-secondary sb-btn-sm"
                                                data-admin-edit-kategori="{{ $kat->id }}"
                                                data-nama="{{ $kat->Nama_Kategori }}">
                                                <x-icon name="edit" :size="14" />
                                                <span>Edit</span>
                                            </button>
                                            <button type="button" class="sb-btn sb-btn-danger-ghost sb-btn-sm"
                                                data-admin-delete-kategori="{{ $kat->id }}"
                                                data-nama="{{ $kat->Nama_Kategori }}">
                                                <x-icon name="trash" :size="14" />
                                                <span>Hapus</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty-state icon="tag" title="Belum ada kategori"
                    description="Tambahkan kategori seperti Akademik, Praktikum, atau Ujian agar jadwal siswa lebih rapi." />
            @endif
        </section>

        <section class="sb-card" aria-label="Grafik penggunaan kategori">
            <div class="sb-card-header">
                <div>
                    <h3 class="sb-card-title">Statistik Penggunaan</h3>
                    <p class="sb-card-subtitle">Frekuensi kategori dipilih oleh siswa</p>
                </div>
            </div>
            <div class="sb-card-body">
                @if ($kategoriUsage->isNotEmpty())
                    <div class="sb-chart-box">
                        <canvas id="kategoriUsageChart" aria-label="Grafik statistik kategori"></canvas>
                    </div>
                @else
                    <x-empty-state icon="bar-chart" title="Belum ada data statistik"
                        description="Belum ada jadwal harian yang menggunakan kategori ini." />
                @endif
            </div>
        </section>
    </div>
@endsection

@push('modals')
    <x-modal id="sb-admin-create-kategori-modal" title="Tambah Kategori Baru" size="sm">
        <form id="sb-admin-create-kategori-form" action="{{ route('tambahKategori') }}" method="POST">
            @csrf
            <div class="sb-modal-body">
                <div class="sb-field">
                    <label for="namaKategori" class="sb-label">Nama Kategori</label>
                    <input type="text" id="namaKategori" name="namaKategori" class="sb-input"
                        placeholder="Contoh: Tugas Akhir" maxlength="50" required>
                </div>
            </div>
            <div class="sb-modal-footer">
                <button type="button" class="sb-btn sb-btn-secondary" data-sb-modal-close>Batal</button>
                <button type="submit" class="sb-btn sb-btn-primary">Simpan</button>
            </div>
        </form>
    </x-modal>

    <x-modal id="sb-admin-edit-kategori-modal" title="Edit Kategori" size="sm">
        <form id="sb-admin-edit-kategori-form" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="sb-modal-body">
                <div class="sb-field">
                    <label for="edit_namaKategori" class="sb-label">Nama Kategori</label>
                    <input type="text" id="edit_namaKategori" name="edit_namaKategori" class="sb-input" maxlength="50"
                        required>
                </div>
            </div>
            <div class="sb-modal-footer">
                <button type="button" class="sb-btn sb-btn-secondary" data-sb-modal-close>Batal</button>
                <button type="submit" class="sb-btn sb-btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </x-modal>
@endpush

@push('scripts')
    @if ($kategoriUsage->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const canvas = document.getElementById('kategoriUsageChart');
                if (!canvas || typeof Chart === 'undefined') return;
                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: @json($kategoriUsage->pluck('nama_kategori')),
                        datasets: [{
                            label: 'Jadwal',
                            data: @json($kategoriUsage->pluck('total')),
                            backgroundColor: '#0f766e',
                            borderRadius: 6,
                            maxBarThickness: 28,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { precision: 0, color: '#64748b' }, grid: { color: '#f1f5f9' } },
                            y: { ticks: { color: '#334155' }, grid: { display: false } },
                        },
                    },
                });
            });
        </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const createForm = document.getElementById('sb-admin-create-kategori-form');
            createForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = createForm.querySelector('button[type="submit"]');
                btn.disabled = true;
                try {
                    const res = await window.sbFetch(createForm.action, {
                        method: 'POST',
                        body: new FormData(createForm),
                    });
                    window.sbCloseModal('sb-admin-create-kategori-modal');
                    window.sbToast(res?.success || 'Kategori ditambahkan.', 'success');
                    window.location.reload();
                } catch (err) {
                    window.sbToast(err.message, 'danger');
                    btn.disabled = false;
                }
            });

            const editForm = document.getElementById('sb-admin-edit-kategori-form');
            document.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-admin-edit-kategori]');
                if (!btn || !editForm) return;
                const id = btn.getAttribute('data-admin-edit-kategori');
                editForm.action = `/edit-kategori/${id}`;
                document.getElementById('edit_namaKategori').value = btn.getAttribute('data-nama') || '';
                window.sbOpenModal('sb-admin-edit-kategori-modal');
            });

            editForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = editForm.querySelector('button[type="submit"]');
                btn.disabled = true;
                try {
                    const payload = Object.fromEntries(new FormData(editForm).entries());
                    await window.sbFetch(editForm.action, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload),
                    });
                    window.sbCloseModal('sb-admin-edit-kategori-modal');
                    window.sbToast('Kategori diperbarui.', 'success');
                    window.location.reload();
                } catch (err) {
                    window.sbToast(err.message, 'danger');
                    btn.disabled = false;
                }
            });

            document.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-admin-delete-kategori]');
                if (!btn) return;
                const id = btn.getAttribute('data-admin-delete-kategori');
                const nama = btn.getAttribute('data-nama') || 'kategori ini';

                window.sbConfirm({
                    title: 'Hapus Kategori?',
                    message: `Kategori "${nama}" akan dihapus jika tidak sedang digunakan oleh jadwal harian.`,
                    confirmLabel: 'Ya, Hapus',
                    onConfirm: async () => {
                        try {
                            const res = await window.sbFetch(`/delete-kategori/${id}`, { method: 'DELETE' });
                            window.sbToast(res?.success || 'Kategori dihapus.', 'success');
                            window.location.reload();
                        } catch (err) {
                            window.sbToast(err.message, 'danger');
                        }
                    },
                });
            });
        });
    </script>
@endpush
