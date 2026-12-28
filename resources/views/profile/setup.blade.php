@extends('layouts.auth')
@section('title', 'Setup Profil · SugarSense')

@section('content')
<div class="auth-card" style="max-width: 480px; margin: 0 auto;">
    <div style="margin-bottom: 4px; font-size: 20px;">👤</div>
    <h1 class="auth-title">Setup profil dulu</h1>
    <p class="auth-sub">Biar batas gulamu lebih akurat sesuai kondisi tubuhmu.</p>

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('profile.setup.save') }}">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <div class="form-group">
                <label>Berat badan (kg)</label>
                <input type="number" name="weight" class="input" value="{{ old('weight', $user->weight) }}" placeholder="60" step="0.1" required>
            </div>
            <div class="form-group">
                <label>Tinggi badan (cm)</label>
                <input type="number" name="height" class="input" value="{{ old('height', $user->height) }}" placeholder="165" required>
            </div>
            <div class="form-group">
                <label>Usia</label>
                <input type="number" name="age" class="input" value="{{ old('age', $user->age) }}" placeholder="22" min="1" max="120" required>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" class="input" required>
                    <option value="">Pilih</option>
                    <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-top: 14px;">
            <label>Tingkat aktivitas</label>
            <select name="activity_level" class="input" required>
                <option value="">Pilih aktivitas</option>
                <option value="sedentary" {{ old('activity_level', $user->activity_level) === 'sedentary' ? 'selected' : '' }}>Sedentary (tidak banyak gerak)</option>
                <option value="light" {{ old('activity_level', $user->activity_level) === 'light' ? 'selected' : '' }}>Ringan (olahraga 1–3x seminggu)</option>
                <option value="moderate" {{ old('activity_level', $user->activity_level) === 'moderate' ? 'selected' : '' }}>Sedang (olahraga 3–5x seminggu)</option>
                <option value="active" {{ old('activity_level', $user->activity_level) === 'active' ? 'selected' : '' }}>Aktif (olahraga hampir setiap hari)</option>
                <option value="very_active" {{ old('activity_level', $user->activity_level) === 'very_active' ? 'selected' : '' }}>Sangat aktif (atlet / kerja fisik berat)</option>
            </select>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 20px;">Simpan & lanjut →</button>
    </form>
</div>
@endsection
