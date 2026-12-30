@extends('layouts.guest')

@section('content')
    <div class="sb-auth-shell">
        <section class="sb-auth-brand-pane" aria-label="Informasi Pendaftaran StudyBuddy">
            <a href="{{ route('index') }}" class="sb-brand">
                <img src="{{ asset('images/studybuddy-logo.svg') }}" alt="StudyBuddy" width="30" height="30">
                <span class="sb-brand-text">StudyBuddy</span>
            </a>

            <div>
                <h2 style="margin: 0 0 10px; font-size: 1.65rem; line-height: 1.25; letter-spacing: -0.025em; max-width: 440px;">
                    Mulai rapikan jadwal dan target belajar Anda hari ini.
                </h2>
                <p style="margin: 0 0 24px; color: var(--sb-ink-secondary); max-width: 420px; font-size: 0.9375rem;">
                    Satu akun untuk mencatat agenda harian, mengelompokkan mata pelajaran, dan memantau batas waktu tugas.
                </p>

                <div style="display: flex; flex-direction: column; gap: 12px; max-width: 400px;">
                    <div style="display: flex; align-items: flex-start; gap: 10px;">
                        <span style="color: var(--sb-accent); margin-top: 2px;"><x-icon name="check-circle" :size="18" /></span>
                        <span style="font-size: 0.88rem; color: var(--sb-ink-secondary);">Jadwal harian terstruktur berdasarkan kategori belajar</span>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 10px;">
                        <span style="color: var(--sb-accent); margin-top: 2px;"><x-icon name="check-circle" :size="18" /></span>
                        <span style="font-size: 0.88rem; color: var(--sb-ink-secondary);">Penandaan skala prioritas dan status selesai dalam satu klik</span>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 10px;">
                        <span style="color: var(--sb-accent); margin-top: 2px;"><x-icon name="check-circle" :size="18" /></span>
                        <span style="font-size: 0.88rem; color: var(--sb-ink-secondary);">Pencarian cepat dan pengingat tenggat tugas pribadi</span>
                    </div>
                </div>
            </div>

            <p style="margin: 0; font-size: 0.8125rem; color: var(--sb-ink-muted);">
                &copy; {{ date('Y') }} StudyBuddy &middot; Sistem Pencatatan &amp; Pengelolaan Jadwal Belajar
            </p>
        </section>

        <main class="sb-auth-form-pane">
            <div class="sb-auth-card">
                <div class="sb-auth-mobile-brand">
                    <a href="{{ route('index') }}" class="sb-brand">
                        <img src="{{ asset('images/studybuddy-logo.svg') }}" alt="StudyBuddy" width="30" height="30">
                        <span class="sb-brand-text">StudyBuddy</span>
                    </a>
                </div>

                <div style="margin-bottom: 22px;">
                    <h1 style="margin: 0 0 6px; font-size: 1.5rem; letter-spacing: -0.025em;">Buat akun siswa</h1>
                    <p style="margin: 0; color: var(--sb-ink-secondary); font-size: 0.9rem;">
                        Lengkapi data diri Anda untuk mulai menggunakan StudyBuddy.
                    </p>
                </div>

                <form action="{{ route('submitRegister') }}" method="POST" novalidate>
                    @csrf

                    <div class="sb-field">
                        <label for="nama" class="sb-label">Nama Lengkap</label>
                        <input type="text" id="nama" name="NAMA"
                            class="sb-input @error('NAMA') is-invalid @enderror"
                            placeholder="Contoh: Siti Rahmawati" value="{{ old('NAMA') }}" maxlength="100" required autofocus>
                        @error('NAMA')
                            <span class="sb-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="sb-field">
                        <label for="nis" class="sb-label">NIS / NIM</label>
                        <input type="text" id="nis" name="NIS"
                            class="sb-input sb-mono @error('NIS') is-invalid @enderror"
                            placeholder="Contoh: 434221014" value="{{ old('NIS') }}" maxlength="30" required>
                        @error('NIS')
                            <span class="sb-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="sb-field">
                        <label for="alamat" class="sb-label">Alamat</label>
                        <textarea id="alamat" name="ALAMAT" rows="2"
                            class="sb-textarea @error('ALAMAT') is-invalid @enderror"
                            placeholder="Jl. Pendidikan No. 10, Surabaya" maxlength="255" required>{{ old('ALAMAT') }}</textarea>
                        @error('ALAMAT')
                            <span class="sb-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="sb-field">
                        <label for="email" class="sb-label">Alamat Email</label>
                        <input type="email" id="email" name="EMAIL"
                            class="sb-input @error('EMAIL') is-invalid @enderror"
                            placeholder="nama@email.com" value="{{ old('EMAIL') }}" maxlength="255" required>
                        @error('EMAIL')
                            <span class="sb-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="sb-field">
                        <label for="password" class="sb-label">Password</label>
                        <div class="sb-input-wrap">
                            <input type="password" id="password" name="PASSWORD"
                                class="sb-input @error('PASSWORD') is-invalid @enderror"
                                placeholder="Minimal 8 karakter" minlength="8" maxlength="72" required>
                            <button type="button" class="sb-input-toggle" data-sb-password-toggle="password"
                                aria-label="Tampilkan atau sembunyikan password" aria-pressed="false">
                                <x-icon name="eye" :size="17" />
                            </button>
                        </div>
                        <span class="sb-field-help">Gunakan minimal 8 karakter untuk keamanan akun.</span>
                        @error('PASSWORD')
                            <span class="sb-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-top: 20px;">
                        <button type="submit" class="sb-btn sb-btn-primary sb-btn-lg sb-btn-full">
                            Daftar Akun
                        </button>
                    </div>
                </form>

                <p style="margin: 20px 0 0; text-align: center; font-size: 0.875rem; color: var(--sb-ink-secondary);">
                    Sudah punya akun?
                    <a href="{{ route('index') }}" style="font-weight: 600;">Kembali ke halaman masuk</a>
                </p>
            </div>
        </main>
    </div>
@endsection
