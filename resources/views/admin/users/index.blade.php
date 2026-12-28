@extends('layouts.admin')
@section('title', 'Manajemen Admin')

@section('content')
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <div class="page-title" style="margin-bottom: 0;">Manajemen Admin</div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fa-regular fa-plus"></i> Tambah Admin
    </a>
</div>

@if(session('success'))
    <div style="background: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('error') }}
    </div>
@endif

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($admins as $admin)
                <tr>
                    <td style="font-weight: 500;">
                        {{ $admin->name }}
                        @if($admin->id === auth()->id())
                            <span style="background: #e0f2fe; color: #0369a1; font-size: 11px; padding: 2px 7px; border-radius: 10px; margin-left: 6px;">Kamu</span>
                        @endif
                    </td>
                    <td style="color: var(--text2);">{{ $admin->email }}</td>
                    <td style="color: var(--text3); font-size: 13px;">{{ $admin->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.users.edit', $admin) }}" class="btn btn-ghost" style="padding: 6px 12px; font-size: 12px;">Edit</a>
                            @if($admin->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $admin) }}"
                                      onsubmit="return confirm('Hapus akun admin {{ $admin->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align: center; padding: 40px; color: var(--text3);">Belum ada akun admin.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
