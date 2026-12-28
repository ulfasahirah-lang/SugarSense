@extends('layouts.admin')
@section('title', isset($snack) ? 'Edit Snack' : 'Tambah Snack')

@section('content')
<div style="max-width: 600px;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.snacks.index') }}" style="color: var(--text2); text-decoration: none; font-size: 13px;">← Kembali</a>
        <div class="page-title" style="margin-top: 8px; margin-bottom: 0;">{{ isset($snack) ? 'Edit Snack' : 'Tambah Snack Baru' }}</div>
    </div>

    @if($errors->any())
        <div style="background: #fdf0f0; border: 1px solid #f0c0c0; color: #8b3a3a; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ isset($snack) ? route('admin.snacks.update', $snack) : route('admin.snacks.store') }}">
            @csrf
            @if(isset($snack)) @method('PUT') @endif

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label class="label">Nama snack *</label>
                    <input type="text" name="name" class="input" value="{{ old('name', $snack->name ?? '') }}" required>
                </div>
                <div>
                    <label class="label">Brand / Merek</label>
                    <input type="text" name="brand" class="input" value="{{ old('brand', $snack->brand ?? '') }}" placeholder="Opsional">
                </div>
                <div>
                    <label class="label">Kategori *</label>
                    <input type="text" name="category" class="input" value="{{ old('category', $snack->category ?? '') }}" required placeholder="e.g. Biskuit, Coklat, Minuman">
                </div>
                <div>
                    <label class="label">Ukuran serving (gram)</label>
                    <input type="number" name="serving_size_g" class="input" value="{{ old('serving_size_g', $snack->serving_size_g ?? '') }}" step="0.1" placeholder="e.g. 30">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px;">
                <div>
                    <label class="label">Gula/100g *</label>
                    <input type="number" name="sugar_per_100g" class="input" value="{{ old('sugar_per_100g', $snack->sugar_per_100g ?? '') }}" step="0.1" required>
                </div>
                <div>
                    <label class="label">Kalori/100g</label>
                    <input type="number" name="calories_per_100g" class="input" value="{{ old('calories_per_100g', $snack->calories_per_100g ?? '') }}" step="0.1">
                </div>
                <div>
                    <label class="label">Karbo/100g</label>
                    <input type="number" name="carbs_per_100g" class="input" value="{{ old('carbs_per_100g', $snack->carbs_per_100g ?? '') }}" step="0.1">
                </div>
                <div>
                    <label class="label">Protein/100g</label>
                    <input type="number" name="protein_per_100g" class="input" value="{{ old('protein_per_100g', $snack->protein_per_100g ?? '') }}" step="0.1">
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', $snack->is_active ?? true) ? 'checked' : '' }}
                       style="width: 16px; height: 16px;">
                <label for="is_active" style="font-size: 14px;">Aktif (tampil di daftar snack)</label>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">
                    {{ isset($snack) ? 'Simpan perubahan' : 'Tambah snack' }}
                </button>
                <a href="{{ route('admin.snacks.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
