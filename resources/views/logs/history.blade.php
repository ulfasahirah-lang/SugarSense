@extends('layouts.app')
@section('title', 'Riwayat Log')

@section('styles')
<style>
    .date-group { margin-bottom: 24px; }
    .date-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text3);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 8px 0;
        margin-bottom: 8px;
        border-bottom: 1px solid var(--border);
    }
    .log-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: var(--radius-sm);
        transition: background 0.15s;
    }
    .log-row:hover { background: var(--surface2); }
    .log-icon { width: 36px; height: 36px; background: var(--surface2); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .log-info { flex: 1; min-width: 0; }
    .log-name { font-size: 13px; font-weight: 500; }
    .log-meta { font-size: 11px; color: var(--text3); margin-top: 2px; }
    .log-val { font-size: 13px; font-weight: 600; color: var(--accent); flex-shrink: 0; }
    .filter-bar { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; margin-bottom: 24px; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header flex items-center justify-between">
        <div>
            <h1 class="page-title">Riwayat log</h1>
            <p class="page-sub">30 hari terakhir</p>
        </div>
        <a href="{{ route('logs.index') }}" class="btn btn-ghost">
            <i class="fa-regular fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form method="GET" class="filter-bar">
        <input type="date" name="date" class="input" style="width: auto;" value="{{ request('date') }}">
        <button type="submit" class="btn btn-soft">Filter</button>
        @if(request('date'))
            <a href="{{ route('logs.history') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
    </form>

    <div class="card">
        @php $grouped = $logs->groupBy(fn($l) => $l->consumed_at->format('Y-m-d')); @endphp

        @forelse($grouped as $date => $dateLogs)
            @php
                $dateObj = \Carbon\Carbon::parse($date);
                $label = $dateObj->isToday() ? 'Hari ini' : ($dateObj->isYesterday() ? 'Kemarin' : $dateObj->translatedFormat('l, d F'));
                $dayTotal = $dateLogs->sum('total_sugar');
            @endphp
            <div class="date-group">
                <div class="date-label flex items-center justify-between">
                    <span>{{ $label }}</span>
                    <span>{{ round($dayTotal, 1) }}g total</span>
                </div>
                @foreach($dateLogs as $log)
                    <div class="log-row">
                        <div class="log-icon">🍬</div>
                        <div class="log-info">
                            <div class="log-name">{{ $log->snack_name }}</div>
                            <div class="log-meta">{{ $log->amount_g }}g · {{ round($log->total_calories) }} kcal · {{ $log->consumed_at->format('H:i') }}</div>
                        </div>
                        <div class="log-val">{{ round($log->total_sugar, 1) }}g</div>
                    </div>
                @endforeach
            </div>
        @empty
            <div style="text-align: center; padding: 48px; color: var(--text3);">
                <div style="font-size: 36px; margin-bottom: 12px;">📭</div>
                <p>Tidak ada log ditemukan.</p>
            </div>
        @endforelse

        {{-- Pagination --}}
        @if($logs->hasPages())
            <div class="flex items-center justify-center gap-8 mt-24" style="padding-top: 16px; border-top: 1px solid var(--border);">
                @if($logs->onFirstPage())
                    <span class="btn btn-ghost btn-sm" style="opacity: 0.4; cursor: not-allowed;">← Prev</span>
                @else
                    <a href="{{ $logs->previousPageUrl() }}" class="btn btn-ghost btn-sm">← Prev</a>
                @endif
                <span class="text-sm text-muted">{{ $logs->currentPage() }} / {{ $logs->lastPage() }}</span>
                @if($logs->hasMorePages())
                    <a href="{{ $logs->nextPageUrl() }}" class="btn btn-ghost btn-sm">Next →</a>
                @else
                    <span class="btn btn-ghost btn-sm" style="opacity: 0.4; cursor: not-allowed;">Next →</span>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
