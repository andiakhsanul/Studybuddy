@extends('layouts.guest')

@section('title', '403 Akses Ditolak')

@section('content')
    <main style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; background: var(--sb-bg);">
        <div class="sb-card" style="width: 100%; max-width: 460px; text-align: center;">
            <div class="sb-card-body" style="padding: 36px 28px;">
                <a href="{{ url('/') }}" class="sb-brand" style="justify-content: center; margin-bottom: 20px;">
                    <img src="{{ asset('images/studybuddy-logo.svg') }}" alt="StudyBuddy" width="30" height="30">
                    <span class="sb-brand-text">StudyBuddy</span>
                </a>

                <div style="margin-bottom: 12px;">
                    <x-badge variant="danger" class="sb-mono">403 &middot; Akses Ditolak</x-badge>
                </div>

                <h1 style="margin: 0 0 8px; font-size: 1.4rem; letter-spacing: -0.02em; color: var(--sb-ink);">
                    Anda tidak memiliki izin akses
                </h1>
                <p style="margin: 0 0 24px; font-size: 0.9rem; color: var(--sb-ink-secondary);">
                    {{ $exception->getMessage() ?: 'Halaman atau tindakan ini hanya tersedia untuk akun dengan hak akses yang sesuai.' }}
                </p>

                <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                    @auth
                        <a href="{{ (int) Auth::user()->Role === 1 ? route('adminPage') : route('home') }}"
                            class="sb-btn sb-btn-primary">
                            Kembali ke Beranda
                        </a>
                    @else
                        <a href="{{ route('index') }}" class="sb-btn sb-btn-primary">Ke Halaman Masuk</a>
                    @endauth
                    <button type="button" onclick="window.history.back()" class="sb-btn sb-btn-secondary">
                        Halaman Sebelumnya
                    </button>
                </div>
            </div>
        </div>
    </main>
@endsection
