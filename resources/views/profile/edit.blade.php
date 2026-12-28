@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="container">
    <div class="page-header">
        <h1 class="page-title">Profil saya</h1>
        <p class="page-sub">Kelola informasi & preferensi akun</p>
    </div>

    <div class="grid grid-2">
        {{-- Profile card --}}
        <div class="card" style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 36px;">
            <div style="width: 72px; height: 72px; background: var(--surface2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700; color: var(--text2); border: 2px solid var(--border); margin-bottom: 16px;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="font-semibold" style="font-size: 18px;">{{ $user->name }}</div>
            <div class="text-muted text-sm mt-4">{{ $user->email }}</div>

            @if($user->bmi_category)
                <div class="badge badge-blue mt-16" style="font-size: 13px; padding: 6px 16px;">BMI: {{ $user->bmi_category }}</div>
            @endif

            <div class="divider" style="width: 100%;"></div>

            <div style="width: 100%; text-align: left;">
                <div class="flex items-center justify-between mb-8">
                    <span class="text-sm text-muted">Batas gula harian</span>
                    <span class="font-semibold text-accent">{{ $user->daily_sugar_limit ?? '—' }}g</span>
                </div>
                @if($user->weight && $user->height)
                    <div class="flex items-center justify-between mb-8">
                        <span class="text-sm text-muted">BMI</span>
                        <span class="font-medium">{{ round($user->height > 0 ? $user->weight / pow($user->height/100, 2) : 0, 1) }}</span>
                    </div>
                @endif
                @if($user->age)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-muted">Usia</span>
                        <span class="font-medium">{{ $user->age }} tahun</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Edit form --}}
        <div class="card">
            <div class="font-semibold mb-20">Edit profil</div>

            @if($errors->any())
                <div class="alert alert-danger mb-16">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group mb-16">
                    <label class="label">Nama</label>
                    <input type="text" name="name" class="input" value="{{ old('name', $user->name) }}" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group mb-12">
                        <label class="label">Berat (kg)</label>
                        <input type="number" name="weight" class="input" value="{{ old('weight', $user->weight) }}" step="0.1" required>
                    </div>
                    <div class="form-group mb-12">
                        <label class="label">Tinggi (cm)</label>
                        <input type="number" name="height" class="input" value="{{ old('height', $user->height) }}" required>
                    </div>
                    <div class="form-group mb-12">
                        <label class="label">Usia</label>
                        <input type="number" name="age" class="input" value="{{ old('age', $user->age) }}" min="1" max="120" required>
                    </div>
                    <div class="form-group mb-12">
                        <label class="label">Gender</label>
                        <select name="gender" class="input select" required>
                            <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-20">
                    <label class="label">Tingkat aktivitas</label>
                    <select name="activity_level" class="input select" required>
                        <option value="sedentary" {{ old('activity_level', $user->activity_level) === 'sedentary' ? 'selected' : '' }}>Sedentary</option>
                        <option value="light" {{ old('activity_level', $user->activity_level) === 'light' ? 'selected' : '' }}>Ringan</option>
                        <option value="moderate" {{ old('activity_level', $user->activity_level) === 'moderate' ? 'selected' : '' }}>Sedang</option>
                        <option value="active" {{ old('activity_level', $user->activity_level) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="very_active" {{ old('activity_level', $user->activity_level) === 'very_active' ? 'selected' : '' }}>Sangat aktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-full">Simpan perubahan</button>
            </form>
        </div>
    </div>

    {{-- Danger zone --}}
    <div class="card mt-16" style="border-color: var(--danger-light);">
        <div class="font-semibold mb-4" style="color: var(--danger);">Zona berbahaya</div>
        <div class="text-sm text-muted mb-16">Aksi berikut tidak bisa dibatalkan.</div>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-ghost" style="color: var(--danger); border-color: var(--danger-light);">
                <i class="fa-regular fa-arrow-right-from-bracket"></i> Keluar dari akun
            </button>
        </form>
    </div>

    <div style="height: 24px;"></div>
</div>
@endsection
