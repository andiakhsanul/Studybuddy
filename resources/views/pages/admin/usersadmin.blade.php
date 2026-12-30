@extends('layouts.admin')

@section('page-title', 'Pengguna')

@section('topbar-actions')
    <button type="button" class="sb-btn sb-btn-primary" data-sb-modal-open="sb-admin-create-user-modal">
        <x-icon name="plus" :size="16" />
        <span>Tambah Pengguna</span>
    </button>
@endsection

@section('content')
    <div class="sb-page-head">
        <div>
            <h2 class="sb-page-heading">Daftar Pengguna</h2>
            <p class="sb-page-lead">
                Total <span class="sb-mono" style="font-weight: 600;">{{ $users->count() }}</span> akun terdaftar
                (<span class="sb-mono">{{ $userCount }}</span> siswa).
            </p>
        </div>
    </div>

    <div class="sb-card">
        @if ($users->isNotEmpty())
            <div class="sb-table-wrap">
                <table class="sb-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama &amp; Alamat</th>
                            <th>NIS</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $item)
                            <tr data-user-row="{{ $item->id }}">
                                <td class="sb-mono" style="color: var(--sb-ink-muted);">#{{ $item->id }}</td>
                                <td>
                                    <div style="font-weight: 600; color: var(--sb-ink);">{{ $item->NAMA }}</div>
                                    <div style="font-size: 0.78rem; color: var(--sb-ink-muted);">{{ $item->ALAMAT }}</div>
                                </td>
                                <td class="sb-mono">{{ $item->NIS }}</td>
                                <td>{{ $item->EMAIL }}</td>
                                <td>
                                    <x-badge :variant="(int) $item->Role === 1 ? 'accent' : 'neutral'">
                                        {{ (int) $item->Role === 1 ? 'Admin' : 'Siswa' }}
                                    </x-badge>
                                </td>
                                <td style="text-align: right;">
                                    <div class="sb-table-actions">
                                        <button type="button" class="sb-btn sb-btn-secondary sb-btn-sm"
                                            data-admin-edit-user="{{ $item->id }}"
                                            data-nama="{{ $item->NAMA }}"
                                            data-nis="{{ $item->NIS }}"
                                            data-alamat="{{ $item->ALAMAT }}"
                                            data-email="{{ $item->EMAIL }}"
                                            data-role="{{ (int) $item->Role }}">
                                            <x-icon name="edit" :size="14" />
                                            <span>Edit</span>
                                        </button>
                                        @if ((int) Auth::id() !== (int) $item->id)
                                            <button type="button" class="sb-btn sb-btn-danger-ghost sb-btn-sm"
                                                data-admin-delete-user="{{ $item->id }}"
                                                data-nama="{{ $item->NAMA }}">
                                                <x-icon name="trash" :size="14" />
                                                <span>Hapus</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state icon="users" title="Belum ada akun pengguna"
                description="Tambahkan akun siswa atau admin baru untuk mulai mengelola akses StudyBuddy.">
                <x-slot:action>
                    <button type="button" class="sb-btn sb-btn-primary" data-sb-modal-open="sb-admin-create-user-modal">
                        <x-icon name="plus" :size="16" />
                        <span>Tambah Pengguna</span>
                    </button>
                </x-slot:action>
            </x-empty-state>
        @endif
    </div>
@endsection

@push('modals')
    {{-- Modal Tambah User --}}
    <x-modal id="sb-admin-create-user-modal" title="Tambah Pengguna Baru">
        <form id="sb-admin-create-user-form" action="{{ route('tambahUser') }}" method="POST">
            @csrf
            <div class="sb-modal-body">
                <div class="sb-field">
                    <label for="namaUser" class="sb-label">Nama Lengkap</label>
                    <input type="text" id="namaUser" name="namaUser" class="sb-input" maxlength="100" required>
                </div>
                <div class="sb-form-grid">
                    <div class="sb-field">
                        <label for="nis" class="sb-label">NIS / NIM</label>
                        <input type="text" id="nis" name="nis" class="sb-input sb-mono" maxlength="30" required>
                    </div>
                    <div class="sb-field">
                        <label for="create-user-role" class="sb-label">Role</label>
                        <select id="create-user-role" name="role" class="sb-select" required>
                            <option value="0">Siswa</option>
                            <option value="1">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="sb-field">
                    <label for="alamat" class="sb-label">Alamat</label>
                    <input type="text" id="alamat" name="alamat" class="sb-input" maxlength="255" required>
                </div>
                <div class="sb-field">
                    <label for="email" class="sb-label">Email</label>
                    <input type="email" id="email" name="email" class="sb-input" maxlength="255" required>
                </div>
                <div class="sb-field">
                    <label for="password" class="sb-label">Password</label>
                    <input type="password" id="password" name="password" class="sb-input" minlength="8" maxlength="72"
                        placeholder="Minimal 8 karakter" required>
                </div>
            </div>
            <div class="sb-modal-footer">
                <button type="button" class="sb-btn sb-btn-secondary" data-sb-modal-close>Batal</button>
                <button type="submit" class="sb-btn sb-btn-primary">Simpan Pengguna</button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Edit User --}}
    <x-modal id="sb-admin-edit-user-modal" title="Edit Pengguna">
        <form id="sb-admin-edit-user-form" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="sb-modal-body">
                <div class="sb-field">
                    <label for="edit_namaUser" class="sb-label">Nama Lengkap</label>
                    <input type="text" id="edit_namaUser" name="edit_namaUser" class="sb-input" maxlength="100" required>
                </div>
                <div class="sb-form-grid">
                    <div class="sb-field">
                        <label for="edit_nis" class="sb-label">NIS / NIM</label>
                        <input type="text" id="edit_nis" name="edit_nis" class="sb-input sb-mono" maxlength="30" required>
                    </div>
                    <div class="sb-field">
                        <label for="edit_role" class="sb-label">Role</label>
                        <select id="edit_role" name="edit_role" class="sb-select" required>
                            <option value="0">Siswa</option>
                            <option value="1">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="sb-field">
                    <label for="edit_alamat" class="sb-label">Alamat</label>
                    <input type="text" id="edit_alamat" name="edit_alamat" class="sb-input" maxlength="255" required>
                </div>
                <div class="sb-field">
                    <label for="edit_email" class="sb-label">Email</label>
                    <input type="email" id="edit_email" name="edit_email" class="sb-input" maxlength="255" required>
                </div>
                <div class="sb-field">
                    <label for="edit_password" class="sb-label">Password Baru (Opsional)</label>
                    <input type="password" id="edit_password" name="edit_password" class="sb-input" minlength="8"
                        maxlength="72" placeholder="Kosongkan jika tidak ingin mengubah password">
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
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const createForm = document.getElementById('sb-admin-create-user-form');
            createForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = createForm.querySelector('button[type="submit"]');
                btn.disabled = true;
                try {
                    const res = await window.sbFetch(createForm.action, {
                        method: 'POST',
                        body: new FormData(createForm),
                    });
                    window.sbCloseModal('sb-admin-create-user-modal');
                    window.sbToast(res?.success || 'Pengguna berhasil ditambahkan.', 'success');
                    window.location.reload();
                } catch (err) {
                    window.sbToast(err.message, 'danger');
                    btn.disabled = false;
                }
            });

            const editForm = document.getElementById('sb-admin-edit-user-form');
            document.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-admin-edit-user]');
                if (!btn || !editForm) return;

                const id = btn.getAttribute('data-admin-edit-user');
                editForm.action = `/edit-user/${id}`;
                document.getElementById('edit_namaUser').value = btn.getAttribute('data-nama') || '';
                document.getElementById('edit_nis').value = btn.getAttribute('data-nis') || '';
                document.getElementById('edit_alamat').value = btn.getAttribute('data-alamat') || '';
                document.getElementById('edit_email').value = btn.getAttribute('data-email') || '';
                document.getElementById('edit_role').value = btn.getAttribute('data-role') || '0';
                document.getElementById('edit_password').value = '';
                window.sbOpenModal('sb-admin-edit-user-modal');
            });

            editForm?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = editForm.querySelector('button[type="submit"]');
                btn.disabled = true;
                try {
                    const payload = Object.fromEntries(new FormData(editForm).entries());
                    if (!payload.edit_password) delete payload.edit_password;
                    await window.sbFetch(editForm.action, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload),
                    });
                    window.sbCloseModal('sb-admin-edit-user-modal');
                    window.sbToast('Data pengguna diperbarui.', 'success');
                    window.location.reload();
                } catch (err) {
                    window.sbToast(err.message, 'danger');
                    btn.disabled = false;
                }
            });

            document.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-admin-delete-user]');
                if (!btn) return;
                const id = btn.getAttribute('data-admin-delete-user');
                const nama = btn.getAttribute('data-nama') || 'pengguna ini';

                window.sbConfirm({
                    title: 'Hapus Pengguna?',
                    message: `Akun "${nama}" beserta seluruh jadwal dan tugasnya akan dihapus permanen.`,
                    confirmLabel: 'Ya, Hapus',
                    onConfirm: async () => {
                        try {
                            const res = await window.sbFetch(`/delete-user/${id}`, { method: 'DELETE' });
                            window.sbToast(res?.success || 'Pengguna dihapus.', 'success');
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
