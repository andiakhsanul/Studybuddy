@extends('layouts.guest')

@section('title', '500 Kesalahan Server')

@section('content')
    <main style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; background: var(--sb-bg);">
        <div class="sb-card" style="width: 100%; max-width: 460px; text-align: center;">
            <div class="sb-card-body" style="padding: 36px 28px;">
                <a href="{{ url('/') }}" class="sb-brand" style="justify-content: center; margin-bottom: 20px;">
                    <img src="{{ asset('images/studybuddy-logo.svg') }}" alt="StudyBuddy" width="30" height="30">
                    <span class="sb-brand-text">StudyBuddy</span>
                </a>

                <div style="margin-bottom: 12px;">
                    <x-badge variant="danger" class="sb-mono">500 &middot; Kesalahan Server</x-badge>
                </div>

                <h1 style="margin: 0 0 8px; font-size: 1.4rem; letter-spacing: -0.02em; color: var(--sb-ink);">
                    Terjadi gangguan sementara
                </h1>
                <p style="margin: 0 0 24px; font-size: 0.9rem; color: var(--sb-ink-secondary);">
                    Sistem mengalami kendala saat memproses permintaan Anda. Silakan muat ulang halaman atau coba beberapa saat lagi.
                </p>

                <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                    <button type="button" onclick="window.location.reload()" class="sb-btn sb-btn-primary">
                        Muat Ulang
                    </button>
                    <a href="{{ url('/') }}" class="sb-btn sb-btn-secondary">Ke Beranda</a>
                </div>
            </div>
        </div>
    </main>
@endsection
