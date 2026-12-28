@extends('layouts.app')
@section('title', 'Analitik')

@section('styles')
<style>
    .metric-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 22px 24px;
    }
    .metric-label { font-size: 12px; color: var(--text3); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 6px; }
    .metric-val { font-size: 32px; font-weight: 600; letter-spacing: -1px; line-height: 1; }
    .metric-unit { font-size: 14px; color: var(--text2); font-weight: 400; }
    .metric-sub { font-size: 12px; color: var(--text3); margin-top: 6px; }

    .chart-wrap {
        position: relative;
        height: 200px;
        display: flex;
        align-items: flex-end;
        gap: 4px;
        padding: 0 4px;
    }

    .chart-bar-grp {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        flex: 1;
        height: 100%;
        justify-content: flex-end;
    }

    .chart-bar {
        width: 100%;
        border-radius: 4px 4px 0 0;
        min-height: 2px;
        transition: all 0.5s ease;
        cursor: pointer;
    }

    .chart-bar:hover { filter: brightness(0.9); }

    .chart-label {
        font-size: 9px;
        color: var(--text3);
        writing-mode: vertical-rl;
        text-orientation: mixed;
        transform: rotate(180deg);
        height: 36px;
        overflow: hidden;
        text-align: center;
    }

    .chart-limit-line {
        position: absolute;
        left: 4px; right: 4px;
        border-top: 1.5px dashed rgba(232,136,106,0.5);
        pointer-events: none;
    }

    .snack-bar {
        height: 32px;
        border-radius: var(--radius-xs);
        background: var(--surface2);
        overflow: hidden;
        position: relative;
    }
    .snack-bar-fill {
        height: 100%;
        border-radius: var(--radius-xs);
        background: var(--accent);
        transition: width 0.6s ease;
    }
    .snack-bar-label {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        padding: 0 10px;
        font-size: 12px;
        font-weight: 500;
        justify-content: space-between;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <h1 class="page-title">Analitik</h1>
        <p class="page-sub">30 hari terakhir</p>
    </div>

    {{-- Metrics --}}
    <div class="grid grid-4 mb-16">
        <div class="metric-card">
            <div class="metric-label">Rata-rata harian</div>
            <div class="metric-val">{{ round($avgDailySugar, 1) }}<span class="metric-unit">g</span></div>
            <div class="metric-sub">Batas: {{ $user->daily_sugar_limit ?? 25 }}g/hari</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Hari over limit</div>
            <div class="metric-val" style="color: {{ $daysOverLimit > 5 ? 'var(--danger)' : 'var(--text)' }};">{{ $daysOverLimit }}</div>
            <div class="metric-sub">dari {{ $dailyTotals->count() }} hari</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Total log</div>
            <div class="metric-val">{{ $dailyTotals->sum('count') }}</div>
            <div class="metric-sub">dalam 30 hari</div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Tertinggi dalam sehari</div>
            <div class="metric-val">{{ round($dailyTotals->max('sugar') ?? 0, 1) }}<span class="metric-unit">g</span></div>
            <div class="metric-sub">gula dikonsumsi</div>
        </div>
    </div>

    <div class="grid grid-2">
        {{-- Bar chart --}}
        <div class="card" style="grid-column: span 2;">
            <div class="font-semibold mb-4">Gula harian (30 hari)</div>
            <div class="text-xs text-faint mb-16">Garis putus = batas harian</div>

            @php
                $limit = $user->daily_sugar_limit ?? 25;
                $maxSugar = max($dailyTotals->max('sugar') ?? 0, $limit, 1);
                $limitPct = ($limit / $maxSugar) * 100;
            @endphp

            <div class="chart-wrap" id="chart-wrap">
                <div class="chart-limit-line" style="bottom: calc({{ $limitPct }}%);"></div>
                @foreach($dailyTotals as $day)
                    @php
                        $h = round(($day->sugar / $maxSugar) * 100);
                        $isOver = $day->sugar > $limit;
                    @endphp
                    <div class="chart-bar-grp">
                        <div class="chart-bar" title="{{ $day->date }}: {{ round($day->sugar, 1) }}g"
                             style="height: {{ $h }}%; background: {{ $isOver ? 'var(--danger)' : 'var(--accent2)' }};"></div>
                        <div class="chart-label">{{ \Carbon\Carbon::parse($day->date)->format('d/m') }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Top snacks --}}
        <div class="card">
            <div class="font-semibold mb-4">Snack paling sering</div>
            <div class="text-xs text-faint mb-16">Berdasarkan total gula (30 hari)</div>

            @php $maxSnack = $topSnacks->max('total_sugar') ?: 1; @endphp

            <div class="flex flex-col gap-10">
                @forelse($topSnacks as $i => $snack)
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-medium truncate" style="max-width: 200px;">{{ $snack->snack_name }}</span>
                            <span class="text-xs text-muted">{{ round($snack->total_sugar, 1) }}g · {{ $snack->count }}x</span>
                        </div>
                        <div class="snack-bar">
                            <div class="snack-bar-fill" style="width: {{ round(($snack->total_sugar / $maxSnack) * 100) }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-faint">Belum ada data.</p>
                @endforelse
            </div>
        </div>

        {{-- Status summary --}}
        <div class="card">
            <div class="font-semibold mb-16">Ringkasan status</div>

            @php
                $goodDays = $dailyTotals->filter(fn($d) => $d->sugar <= $limit * 0.5)->count();
                $warnDays = $dailyTotals->filter(fn($d) => $d->sugar > $limit * 0.5 && $d->sugar <= $limit)->count();
                $overDays = $daysOverLimit;
                $totalDays = max($dailyTotals->count(), 1);
            @endphp

            <div class="flex flex-col gap-14">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="flex items-center gap-8"><span style="width:10px;height:10px;border-radius:50%;background:var(--accent2);display:inline-block;"></span> <span class="text-sm">Aman (≤50%)</span></span>
                        <span class="text-sm font-medium">{{ $goodDays }} hari</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill progress-green" style="width: {{ round(($goodDays/$totalDays)*100) }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="flex items-center gap-8"><span style="width:10px;height:10px;border-radius:50%;background:var(--warn);display:inline-block;"></span> <span class="text-sm">Waspada (50–100%)</span></span>
                        <span class="text-sm font-medium">{{ $warnDays }} hari</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" style="width: {{ round(($warnDays/$totalDays)*100) }}%; background: var(--warn);"></div>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="flex items-center gap-8"><span style="width:10px;height:10px;border-radius:50%;background:var(--danger);display:inline-block;"></span> <span class="text-sm">Over limit</span></span>
                        <span class="text-sm font-medium">{{ $overDays }} hari</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill progress-red" style="width: {{ round(($overDays/$totalDays)*100) }}%"></div>
                    </div>
                </div>

                <div class="divider" style="margin: 4px 0;"></div>

                @php
                    $score = $totalDays > 0 ? round((($goodDays + $warnDays * 0.5) / $totalDays) * 100) : 100;
                    $grade = $score >= 80 ? ['A', 'var(--accent2)'] : ($score >= 60 ? ['B', 'var(--warn)'] : ['C', 'var(--danger)']);
                @endphp

                <div class="flex items-center gap-16">
                    <div style="font-size: 48px; font-weight: 700; color: {{ $grade[1] }}; line-height: 1;">{{ $grade[0] }}</div>
                    <div>
                        <div class="font-medium">Skor kesehatan gula</div>
                        <div class="text-sm text-muted mt-4">{{ $score }}% hari dalam batas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="height: 24px;"></div>
</div>
@endsection
