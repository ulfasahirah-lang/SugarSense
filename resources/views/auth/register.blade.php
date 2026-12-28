@extends('layouts.auth')
@section('title', 'Daftar · SugarSense')

@section('content')
<div class="auth-card">
    <h1 class="auth-title">Buat akun baru ✨</h1>
    <p class="auth-sub">Gratis. Mulai hidup sehat dari sekarang.</p>

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label for="name">Nama lengkap</label>
            <input type="text" name="name" id="name" class="input {{ $errors->has('name') ? 'input-error' : '' }}"
                   value="{{ old('name') }}" placeholder="Nama kamu" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="input {{ $errors->has('email') ? 'input-error' : '' }}"
                   value="{{ old('email') }}" placeholder="kamu@email.com" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="input"
                   placeholder="Min. 8 karakter" required>
        </div>
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="input"
                   placeholder="Ulangi password" required>
        </div>
        <button type="submit" class="btn-primary">Buat akun</button>
    </form>
</div>

<p class="auth-footer">
    Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
</p>
@endsection
