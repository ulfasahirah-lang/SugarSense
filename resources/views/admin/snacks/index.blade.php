@extends('layouts.admin')
@section('title', 'Manajemen Snack')

@section('content')
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <div class="page-title" style="margin-bottom: 0;">Manajemen Snack</div>
    <a href="{{ route('admin.snacks.create') }}" class="btn btn-primary">
        <i class="fa-regular fa-plus"></i> Tambah Snack
    </a>
</div>

<div class="card">
    <form method="GET" style="margin-bottom: 20px; display: flex; gap: 10px;">
        <input type="text" name="search" class="input" style="max-width: 280px;" placeholder="Cari snack..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-ghost">Cari</button>
        @if(request('search'))
            <a href="{{ route('admin.snacks.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Brand</th>
                <th>Kategori</th>
                <th>Gula/100g</th>
                <th>Risiko</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($snacks as $snack)
                <tr>
                    <td style="font-weight: 500;">{{ $snack->name }}</td>
                    <td style="color: var(--text2);">{{ $snack->brand ?? '—' }}</td>
                    <td><span style="background: #f5f4f2; padding: 3px 8px; border-radius: 6px; font-size: 12px;">{{ $snack->category }}</span></td>
                    <td style="font-weight: 600; color: var(--accent);">{{ $snack->sugar_per_100g }}g</td>
                    <td>
                        <span class="badge badge-{{ $snack->risk_color === 'green' ? 'green' : ($snack->risk_color === 'yellow' ? 'yellow' : 'red') }}">
                            {{ $snack->risk_label }}
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.snacks.edit', $snack) }}" class="btn btn-ghost" style="padding: 6px 12px; font-size: 12px;">Edit</a>
                            <form method="POST" action="{{ route('admin.snacks.destroy', $snack) }}"
                                  onsubmit="return confirm('Hapus snack ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; padding: 40px; color: var(--text3);">Tidak ada snack ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($snacks->hasPages())
        <div style="display: flex; justify-content: center; gap: 8px; margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border);">
            @if(!$snacks->onFirstPage())
                <a href="{{ $snacks->previousPageUrl() }}" class="btn btn-ghost">← Prev</a>
            @endif
            <span style="align-self: center; font-size: 13px; color: var(--text2);">{{ $snacks->currentPage() }} / {{ $snacks->lastPage() }}</span>
            @if($snacks->hasMorePages())
                <a href="{{ $snacks->nextPageUrl() }}" class="btn btn-ghost">Next →</a>
            @endif
        </div>
    @endif
</div>
@endsection
