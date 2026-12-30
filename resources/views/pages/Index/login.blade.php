@extends('layouts.guest')

@section('content')
    <div class="sb-auth-shell">
        <section class="sb-auth-brand-pane" aria-label="Ringkasan StudyBuddy">
            <a href="{{ route('index') }}" class="sb-brand">
                <img src="{{ asset('images/studybuddy-logo.svg') }}" alt="StudyBuddy" width="30" height="30">
                <span class="sb-brand-text">StudyBuddy</span>
            </a>

            <div>
                <h2 style="margin: 0 0 10px; font-size: 1.65rem; line-height: 1.25; letter-spacing: -0.025em; max-width: 440px;">
                    Jadwal harian dan tenggat tugas belajar dalam satu ruang kerja.
                </h2>
                <p style="margin: 0 0 28px; color: var(--sb-ink-secondary); max-width: 420px; font-size: 0.9375rem;">
                    Catat agenda kuliah atau sekolah, tandai prioritas tugas, dan pantau pengingat harian tanpa gangguan.
                </p>

                <div class="sb-auth-preview" aria-hidden="true">
                    <div class="sb-auth-preview-bar">
                        <span>Jadwal Hari Ini</span>
                        <span class="sb-mono" style="color: var(--sb-accent);">2/3 selesai</span>
                    </div>
                    <div class="sb-auth-preview-body">
                        <div class="sb-task-row is-done">
                            <span class="sb-task-check is-checked">
                                <x-icon name="check" :size="12" />
                            </span>
                            <div class="sb-task-main">
                                <p class="sb-task-title">Review materi Pemrograman Web</p>
                                <div class="sb-task-meta">
                                    <x-badge variant="neutral" class="sb-mono">09:00</x-badge>
                                    <x-badge variant="success">Selesai</x-badge>
                                </div>
                            </div>
                        </div>
                        <div class="sb-task-row">
                            <span class="sb-task-check"></span>
                            <div class="sb-task-main">
                                <p class="sb-task-title">Laporan Praktikum Basis Data</p>
                                <div class="sb-task-meta">
                                    <x-badge variant="warning" class="sb-mono">23:59</x-badge>
                                    <x-badge variant="warning">Penting</x-badge>
                                </div>
                            </div>
                        </div>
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

                <div style="margin-bottom: 24px;">
                    <h1 style="margin: 0 0 6px; font-size: 1.5rem; letter-spacing: -0.025em;">Masuk ke akun Anda</h1>
                    <p style="margin: 0; color: var(--sb-ink-secondary); font-size: 0.9rem;">
                        Gunakan email dan password yang terdaftar untuk mengakses jadwal belajar.
                    </p>
                </div>

                <x-flash-alerts />

                <form action="{{ route('submitLogin') }}" method="POST" novalidate>
                    @csrf

                    <div class="sb-field">
                        <label for="email" class="sb-label">Alamat Email</label>
                        <input type="email" id="email" name="EMAIL"
                            class="sb-input @error('EMAIL') is-invalid @enderror"
                            placeholder="nama@email.com" value="{{ old('EMAIL') }}" autocomplete="email" required autofocus>
                        @error('EMAIL')
                            <span class="sb-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="sb-field">
                        <label for="password" class="sb-label">Password</label>
                        <div class="sb-input-wrap">
                            <input type="password" id="password" name="PASSWORD"
                                class="sb-input @error('PASSWORD') is-invalid @enderror"
                                placeholder="Masukkan password" autocomplete="current-password" required>
                            <button type="button" class="sb-input-toggle" data-sb-password-toggle="password"
                                aria-label="Tampilkan atau sembunyikan password" aria-pressed="false">
                                <x-icon name="eye" :size="17" />
                            </button>
                        </div>
                        @error('PASSWORD')
                            <span class="sb-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-top: 22px;">
                        <button type="submit" class="sb-btn sb-btn-primary sb-btn-lg sb-btn-full">
                            Masuk
                        </button>
                    </div>
                </form>

                <p style="margin: 22px 0 0; text-align: center; font-size: 0.875rem; color: var(--sb-ink-secondary);">
                    Belum punya akun?
                    <a href="{{ route('registerForms') }}" style="font-weight: 600;">Daftar sekarang</a>
                </p>
            </div>
        </main>
    </div>
@endsection
