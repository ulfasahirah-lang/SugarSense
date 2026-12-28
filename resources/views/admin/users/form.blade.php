@extends('layouts.admin')
@section('title', isset($user) ? 'Edit Admin' : 'Tambah Admin')

@section('content')
<div style="max-width: 500px;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.users.index') }}" style="color: var(--text2); text-decoration: none; font-size: 13px;">← Kembali</a>
        <div class="page-title" style="margin-top: 8px; margin-bottom: 0;">{{ isset($user) ? 'Edit Akun Admin' : 'Tambah Admin Baru' }}</div>
    </div>

    @if($errors->any())
        <div style="background: #fdf0f0; border: 1px solid #f0c0c0; color: #8b3a3a; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}">
            @csrf
            @if(isset($user)) @method('PUT') @endif

            <div style="margin-bottom: 16px;">
                <label class="label">Nama *</label>
                <input type="text" name="name" class="input" value="{{ old('name', $user->name ?? '') }}" required>
            </div>

            <div style="margin-bottom: 16px;">
                <label class="label">Email *</label>
                <input type="email" name="email" class="input" value="{{ old('email', $user->email ?? '') }}" required>
            </div>

            <div style="margin-bottom: 16px;">
                <label class="label">
                    Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '*' }}
                </label>
                <input type="password" name="password" class="input"
                       {{ isset($user) ? '' : 'required' }}
                       placeholder="{{ isset($user) ? 'Isi hanya jika ingin mengganti password' : 'Min. 8 karakter' }}">
            </div>

            <div style="margin-bottom: 24px;">
                <label class="label">Konfirmasi Password {{ isset($user) ? '' : '*' }}</label>
                <input type="password" name="password_confirmation" class="input"
                       {{ isset($user) ? '' : 'required' }}
                       placeholder="Ulangi password">
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">
                    {{ isset($user) ? 'Simpan perubahan' : 'Tambah admin' }}
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
