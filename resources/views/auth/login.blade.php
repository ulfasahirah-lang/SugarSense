@extends('layouts.auth')
@section('title', 'Masuk · SugarSense')

@section('content')
<div class="auth-card">
    <h1 class="auth-title">Selamat datang 👋</h1>
    <p class="auth-sub">Masuk untuk mulai track gula harianmu.</p>

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="input {{ $errors->has('email') ? 'input-error' : '' }}"
                   value="{{ old('email') }}" placeholder="kamu@email.com" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="input"
                   placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-primary">Masuk</button>
    </form>
</div>

<p class="auth-footer">
    Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
</p>
@endsection
