{{-- Modal Tambah Catatan / Jadwal Harian --}}
<x-modal id="sb-create-catatan-modal" title="Buat Jadwal & Catatan Harian">
    <form action="{{ route('storeCatatan') }}" method="POST">
        @csrf
        <div class="sb-modal-body">
            <div class="sb-field">
                <label for="create-catatan-kegiatan" class="sb-label">Judul Kegiatan / Catatan</label>
                <input type="text" id="create-catatan-kegiatan" name="kegiatan" class="sb-input"
                    placeholder="Contoh: Kuliah Pemrograman Web" value="{{ old('kegiatan') }}" maxlength="255" required>
            </div>
            <div class="sb-form-grid">
                <div class="sb-field">
                    <label for="create-catatan-hari" class="sb-label">Tanggal</label>
                    <input type="date" id="create-catatan-hari" name="hari" class="sb-input sb-mono"
                        value="{{ old('hari', date('Y-m-d')) }}" required>
                </div>
                <div class="sb-field">
                    <label for="create-catatan-kategori" class="sb-label">Kategori</label>
                    <select id="create-catatan-kategori" name="kategori" class="sb-select" required>
                        <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>Pilih Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ (string) old('kategori') === (string) $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->Nama_Kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="sb-modal-footer">
            <button type="button" class="sb-btn sb-btn-secondary" data-sb-modal-close>Batal</button>
            <button type="submit" class="sb-btn sb-btn-primary">Simpan Jadwal</button>
        </div>
    </form>
</x-modal>

{{-- Modal Edit Catatan / Jadwal Harian --}}
<x-modal id="sb-edit-catatan-modal" title="Edit Jadwal & Catatan">
    <form id="sb-edit-catatan-form" action="" method="POST">
        @csrf
        @method('PUT')
        <div class="sb-modal-body">
            <div class="sb-field">
                <label for="edit-catatan-kegiatan" class="sb-label">Judul Kegiatan / Catatan</label>
                <input type="text" id="edit-catatan-kegiatan" name="kegiatan" class="sb-input" maxlength="255" required>
            </div>
            <div class="sb-form-grid">
                <div class="sb-field">
                    <label for="edit-catatan-hari" class="sb-label">Tanggal</label>
                    <input type="date" id="edit-catatan-hari" name="hari" class="sb-input sb-mono" required>
                </div>
                <div class="sb-field">
                    <label for="edit-catatan-kategori" class="sb-label">Kategori</label>
                    <select id="edit-catatan-kategori" name="kategori" class="sb-select" required>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->Nama_Kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="sb-modal-footer">
            <button type="button" class="sb-btn sb-btn-secondary" data-sb-modal-close>Batal</button>
            <button type="submit" class="sb-btn sb-btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</x-modal>

{{-- Modal Tambah Tugas --}}
<x-modal id="sb-create-tugas-modal" title="Tambah Tugas Baru">
    <form id="sb-create-tugas-form" action="{{ route('storeTugas') }}" method="POST">
        @csrf
        <input type="hidden" id="create-tugas-jadwal-id" name="jadwalharian_id" value="">
        <div class="sb-modal-body">
            <p id="sb-create-tugas-context" style="margin: 0 0 14px; font-size: 0.84rem; color: var(--sb-ink-muted);"></p>
            <div class="sb-field">
                <label for="create-tugas-desk" class="sb-label">Deskripsi Tugas</label>
                <textarea id="create-tugas-desk" name="DESK_TUGAS" class="sb-textarea"
                    placeholder="Contoh: Selesaikan laporan praktikum bab 3" maxlength="255" required></textarea>
            </div>
            <div class="sb-field">
                <label for="create-tugas-catatan" class="sb-label">Catatan Tambahan (Opsional)</label>
                <input type="text" id="create-tugas-catatan" name="CATATAN" class="sb-input"
                    placeholder="Format pengumpulan, link referensi, dll." maxlength="500">
            </div>
            <div class="sb-field">
                <label for="create-tugas-tenggat" class="sb-label">Tenggat Waktu</label>
                <input type="datetime-local" id="create-tugas-tenggat" name="TENGGAT_WAKTU"
                    class="sb-input sb-mono" required>
            </div>
            <div class="sb-form-grid">
                <div class="sb-field">
                    <label for="create-tugas-status" class="sb-label">Status</label>
                    <select id="create-tugas-status" name="STATUS" class="sb-select" required>
                        <option value="0">Belum Selesai</option>
                        <option value="1">Selesai</option>
                    </select>
                </div>
                <div class="sb-field">
                    <label for="create-tugas-prioritas" class="sb-label">Prioritas</label>
                    <select id="create-tugas-prioritas" name="Skala_Prioritas" class="sb-select" required>
                        <option value="1">Penting</option>
                        <option value="0">Normal</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="sb-modal-footer">
            <button type="button" class="sb-btn sb-btn-secondary" data-sb-modal-close>Batal</button>
            <button type="submit" class="sb-btn sb-btn-primary">Simpan Tugas</button>
        </div>
    </form>
</x-modal>

{{-- Modal Edit Tugas --}}
<x-modal id="sb-edit-tugas-modal" title="Edit Tugas">
    <form id="sb-edit-tugas-form" action="" method="POST">
        @csrf
        @method('PUT')
        <div class="sb-modal-body">
            <div class="sb-field">
                <label for="edit-tugas-desk" class="sb-label">Deskripsi Tugas</label>
                <textarea id="edit-tugas-desk" name="DESK_TUGAS" class="sb-textarea" maxlength="255" required></textarea>
            </div>
            <div class="sb-field">
                <label for="edit-tugas-catatan" class="sb-label">Catatan Tambahan (Opsional)</label>
                <input type="text" id="edit-tugas-catatan" name="CATATAN" class="sb-input" maxlength="500">
            </div>
            <div class="sb-field">
                <label for="edit-tugas-tenggat" class="sb-label">Tenggat Waktu</label>
                <input type="datetime-local" id="edit-tugas-tenggat" name="TENGGAT_WAKTU"
                    class="sb-input sb-mono" required>
            </div>
            <div class="sb-form-grid">
                <div class="sb-field">
                    <label for="edit-tugas-status" class="sb-label">Status</label>
                    <select id="edit-tugas-status" name="STATUS" class="sb-select" required>
                        <option value="0">Belum Selesai</option>
                        <option value="1">Selesai</option>
                    </select>
                </div>
                <div class="sb-field">
                    <label for="edit-tugas-prioritas" class="sb-label">Prioritas</label>
                    <select id="edit-tugas-prioritas" name="Skala_Prioritas" class="sb-select" required>
                        <option value="1">Penting</option>
                        <option value="0">Normal</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="sb-modal-footer">
            <button type="button" class="sb-btn sb-btn-secondary" data-sb-modal-close>Batal</button>
            <button type="submit" class="sb-btn sb-btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</x-modal>
