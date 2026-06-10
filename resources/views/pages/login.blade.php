@extends('layouts.app')

@section('title', 'Login')
@section('meta_description', 'Login dummy Medicova untuk simulasi alur autentikasi UI.')

@section('content')
<section class="login-shell">
    <div class="container">
        <div class="login-grid">
            <div class="login-panel">
                <div class="login-kicker">Dummy Authentication</div>
                <h1>Masuk ke Medicova</h1>
                <p>Login ini hanya untuk simulasi alur UI. Status login disimpan di session Laravel, tanpa database dan tanpa paket autentikasi tambahan.</p>

                <div class="login-points">
                    <div class="login-point">
                        <span class="login-point__dot"></span>
                        <div>
                            <strong>Setelah login:</strong>
                            <div>User menuju Dashboard User, admin menuju Dashboard Admin.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="login-card">
                <h2>Login</h2>
                <p class="login-card__sub">Gunakan akun dummy berikut untuk membuka halaman yang membutuhkan autentikasi.</p>

                @if ($errors->any())
                    <div class="login-alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="login-form">
                    @csrf
                    <div class="login-field">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="user@medicova.com / admin@medicova.com"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="login-field">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="12345678"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg login-submit">Login</button>
                </form>

                <div class="login-footnote">
                    Tidak ada register, reset password, atau penyimpanan user ke database. Mekanisme ini hanya untuk simulasi login pada UI Medicova.
                </div>
            </div>
        </div>
    </div>
</section>
@endsection