{{-- resources/views/auth/register.blade.php --}}
@extends('auth.layout')

@section('title', 'Register - Koperasi Tirta Makmur')

@section('content')
    <div class="login-card">
        <h2 class="login-card__title">Daftar Anggota Baru</h2>
        <p class="login-card__desc">Lengkapi data untuk mendaftar sebagai anggota</p>

        <form method="POST" action="{{ url('/register') }}" class="form">
            @csrf

            {{-- Nama --}}
            <div class="field">
                <label for="name">Nama Lengkap</label>
                <div class="control">
                    <span class="icon">
                        <!-- User Outline -->
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 20c0-4 4-6 8-6s8 2 8 6"/>
                        </svg>
                    </span>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        autofocus
                    >
                </div>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="field">
                <label for="email">Email</label>
                <div class="control">
                    <span class="icon">
                        <!-- Mail Outline -->
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="M22 6l-10 7L2 6"/>
                        </svg>
                    </span>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@gmail.com"
                        required
                    >
                </div>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="field">
                <label for="password">Password</label>
                <div class="control">
                    <span class="icon">
                        <!-- Lock Outline -->
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="10" rx="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                    </span>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="minimal 8 karakter"
                        required
                    >

                    <button type="button" class="toggle" onclick="togglePassword('password', this)">
                        <svg class="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="field">
                <label for="password_confirmation">Ulangi Password</label>
                <div class="control">
                    <span class="icon">
                        <!-- Lock Outline -->
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="10" rx="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                    </span>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="ulangi password"
                        required
                    >

                    <button type="button" class="toggle" onclick="togglePassword('password_confirmation', this)">
                        <svg class="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary">Daftar</button>

            <p class="bottom">
                Sudah punya akun?
                <a href="{{ url('/login') }}">Masuk di sini</a>
            </p>
        </form>
    </div>
@endsection

@push('scripts')
<script>
function togglePassword(id, btn){
    const input = document.getElementById(id);
    const icon = btn.querySelector('svg');

    if(input.type === 'password'){
        input.type = 'text';
        icon.innerHTML = `
            <path d="M17.94 17.94A10.94 10.94 0 0112 20C5 20 1 12 1 12a21.8 21.8 0 015.06-6.94M9.9 4.24A10.94 10.94 0 0112 4c7 0 11 8 11 8a21.8 21.8 0 01-3.22 4.78M1 1l22 22"/>
        `;
    } else {
        input.type = 'password';
        icon.innerHTML = `
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
            <circle cx="12" cy="12" r="3"/>
        `;
    }
}
</script>
@endpush
