@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="page-title">Dashboard Admin</div>

<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px;">
    <div class="card">
        <div class="stat-lbl">Total User</div>
        <div class="stat-num">{{ $totalUsers ?? 0 }}</div>
    </div>
    <div class="card">
        <div class="stat-lbl">Total Snack</div>
        <div class="stat-num">{{ $totalSnacks ?? 0 }}</div>
    </div>
    <div class="card">
        <div class="stat-lbl">Log Hari Ini</div>
        <div class="stat-num">{{ $todayLogs ?? 0 }}</div>
    </div>
    <div class="card">
        <div class="stat-lbl">Log Total</div>
        <div class="stat-num">{{ $totalLogs ?? 0 }}</div>
    </div>
</div>

@if(isset($recentUsers) && $recentUsers->count())
<div class="card">
    <div style="font-size: 16px; font-weight: 600; margin-bottom: 16px;">User terbaru</div>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Daftar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentUsers as $user)
                <tr>
                    <td style="font-weight: 500;">{{ $user->name }}</td>
                    <td style="color: var(--text2);">{{ $user->email }}</td>
                    <td style="color: var(--text3); font-size: 13px;">{{ $user->created_at->diffForHumans() }}</td>
                    <td><span class="badge badge-green">Aktif</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
