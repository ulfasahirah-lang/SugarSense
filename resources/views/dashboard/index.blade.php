@extends('layouts.app')
@section('title', 'Dashboard')

@section('styles')
<style>
    .hero-card {
        background: var(--text);
        color: #fff;
        border-radius: var(--radius);
        padding: 28px;
        position: relative;
        overflow: hidden;
    }

    .hero-card::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 200px; height: 200px;
        background: rgba(255,255,255,0.04);
        border-radius: 50%;
    }

    .hero-card::after {
        content: '';
        position: absolute;
        bottom: -60px; right: 60px;
        width: 140px; height: 140px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }

    .hero-greeting {
        font-size: 13px;
        opacity: 0.6;
        margin-bottom: 4px;
    }

    .hero-name {
        font-size: 22px;
        font-weight: 600;
        letter-spacing: -0.3px;
    }

    .sugar-ring-wrap {
        display: flex;
        align-items: center;
        gap: 24px;
        margin-top: 24px;
    }

    .sugar-ring {
        position: relative;
        width: 90px;
        height: 90px;
        flex-shrink: 0;
    }

    .sugar-ring svg {
        transform: rotate(-90deg);
        width: 100%;
        height: 100%;
    }

    .sugar-ring-label {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 600;
    }

    .sugar-ring-label span {
        font-size: 10px;
        opacity: 0.6;
        font-weight: 400;
    }

    .sugar-stats {
        display: flex;
        gap: 24px;
        flex-wrap: wrap;
    }

    .sugar-stat { display: flex; flex-direction: column; gap: 2px; }
    .sugar-stat-val { font-size: 22px; font-weight: 600; }
    .sugar-stat-lbl { font-size: 12px; opacity: 0.55; }

    .status-banner {
        margin-top: 16px;
        padding: 10px 14px;
        background: rgba(255,255,255,0.1);
        border-radius: 8px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Mini chart */
    .week-chart {
        display: flex;
        align-items: flex-end;
        gap: 6px;
        height: 60px;
    }

    .week-bar-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        flex: 1;
    }

    .week-bar {
        width: 100%;
        border-radius: 4px 4px 0 0;
        min-height: 4px;
        transition: height 0.4s ease;
    }

    .week-bar.today { background: var(--accent); }
    .week-bar.over { background: var(--danger); }
    .week-bar.normal { background: var(--accent2); }

    .week-day {
        font-size: 10px;
        color: var(--text3);
        font-weight: 500;
    }

    /* Log quick add */
    .quick-add {
        background: var(--surface);
        border: 1.5px dashed var(--border2);
        border-radius: var(--radius);
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        cursor: pointer;
        transition: all 0.18s;
    }
    .quick-add:hover { border-color: var(--accent); background: var(--accent-light); }

    .quick-add-icon {
        width: 44px; height: 44px;
        background: var(--surface2);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
        color: var(--text2);
        flex-shrink: 0;
        transition: all 0.18s;
    }
    .quick-add:hover .quick-add-icon { background: var(--accent); color: #fff; }

    /* Log item */
    .log-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid var(--border);
    }
    .log-item:last-child { border-bottom: none; padding-bottom: 0; }
    .log-item:first-child { padding-top: 0; }

    .log-icon {
        width: 38px; height: 38px;
        background: var(--surface2);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .log-info { flex: 1; min-width: 0; }
    .log-name { font-size: 14px; font-weight: 500; }
    .log-meta { font-size: 12px; color: var(--text3); margin-top: 2px; }

    .log-sugar { font-size: 14px; font-weight: 600; color: var(--accent); flex-shrink: 0; }

    /* MODAL */
    .modal-overlay {
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.35);
        backdrop-filter: blur(4px);
        display: none;
        place-items: center;
        z-index: 200;
        padding: 16px;
    }
    .modal-overlay.open { display: grid; }

    .modal {
        background: var(--surface);
        border-radius: var(--radius);
        padding: 28px;
        width: 100%;
        max-width: 460px;
        max-height: 90dvh;
        overflow-y: auto;
        animation: modalIn 0.22s ease;
    }

    @keyframes modalIn {
        from { transform: scale(0.96) translateY(8px); opacity: 0; }
        to { transform: scale(1) translateY(0); opacity: 1; }
    }

    .modal-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-close {
        width: 30px; height: 30px;
        display: flex; align-items: center; justify-content: center;
        background: var(--surface2);
        border-radius: 50%;
        cursor: pointer;
        border: none;
        color: var(--text2);
        font-size: 14px;
        transition: all 0.15s;
    }
    .modal-close:hover { background: var(--border2); }

    /* Snack search results */
    .search-results {
        border: 1.5px solid var(--border2);
        border-radius: var(--radius-sm);
        overflow: hidden;
        margin-top: -8px;
        display: none;
    }
    .search-result-item {
        padding: 12px 14px;
        cursor: pointer;
        border-bottom: 1px solid var(--border);
        transition: background 0.15s;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .search-result-item:last-child { border-bottom: none; }
    .search-result-item:hover { background: var(--surface2); }
    .search-result-name { font-size: 14px; font-weight: 500; }
    .search-result-meta { font-size: 12px; color: var(--text3); }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-sub">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- Hero sugar card --}}
    <div class="hero-card mb-16">
        <div class="hero-greeting">Hei,</div>
        <div class="hero-name">{{ $user->name }} ☀️</div>

        <div class="sugar-ring-wrap">
            <div class="sugar-ring">
                <svg viewBox="0 0 90 90">
                    <circle cx="45" cy="45" r="38" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="8"/>
                    <circle cx="45" cy="45" r="38" fill="none"
                        stroke="{{ $progress >= 100 ? '#e87a7a' : ($progress >= 80 ? '#f2c46a' : '#7ec8a0') }}"
                        stroke-width="8"
                        stroke-linecap="round"
                        stroke-dasharray="{{ round(2 * 3.14159 * 38, 2) }}"
                        stroke-dashoffset="{{ round(2 * 3.14159 * 38 * (1 - $progress / 100), 2) }}"
                        style="transition: stroke-dashoffset 0.8s cubic-bezier(0.16,1,0.3,1)"/>
                </svg>
                <div class="sugar-ring-label">
                    {{ $progress }}%
                    <span>harian</span>
                </div>
            </div>

            <div class="sugar-stats">
                <div class="sugar-stat">
                    <div class="sugar-stat-val">{{ round($todaySugar, 1) }}g</div>
                    <div class="sugar-stat-lbl">dikonsumsi</div>
                </div>
                <div class="sugar-stat">
                    <div class="sugar-stat-val">{{ round($remaining, 1) }}g</div>
                    <div class="sugar-stat-lbl">sisa batas</div>
                </div>
                <div class="sugar-stat">
                    <div class="sugar-stat-val">{{ round($todayCalories) }}</div>
                    <div class="sugar-stat-lbl">kcal hari ini</div>
                </div>
            </div>
        </div>

        <div class="status-banner">
            {{ $statusMessage['text'] }}
        </div>
    </div>

    {{-- Grid --}}
    <div class="grid grid-2 mb-16" style="grid-template-columns: 1fr 1fr;">
        {{-- Weekly Chart --}}
        <div class="card">
            <div class="flex items-center justify-between mb-16">
                <div>
                    <div class="font-semibold">7 hari terakhir</div>
                    <div class="text-xs text-faint mt-4">Asupan gula harian</div>
                </div>
                <a href="{{ route('logs.analytics') }}" class="btn btn-soft btn-sm">
                    <i class="fa-regular fa-arrow-up-right"></i> Lihat detail
                </a>
            </div>
            <div class="week-chart">
                @php $maxVal = max(collect($last7Days)->pluck('total')->max(), $sugarLimit, 1); @endphp
                @foreach($last7Days as $i => $day)
                    @php
                        $h = max(4, round(($day['total'] / $maxVal) * 60));
                        $isToday = $i === 6;
                        $isOver = $day['total'] > $sugarLimit;
                        $cls = $isToday ? 'today' : ($isOver ? 'over' : 'normal');
                    @endphp
                    <div class="week-bar-wrap">
                        <div class="week-bar {{ $cls }}" style="height: {{ $h }}px;" title="{{ $day['total'] }}g"></div>
                        <div class="week-day">{{ $day['date'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Stats --}}
        <div class="card">
            <div class="font-semibold mb-16">Info harian</div>
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-muted">Batas harian</span>
                    <span class="font-medium">{{ $sugarLimit }}g</span>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-8">
                        <span class="text-sm text-muted">Progres</span>
                        <span class="text-sm font-medium">{{ $progress }}%</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill {{ $progress >= 100 ? 'progress-red' : ($progress >= 80 ? 'progress-orange' : 'progress-green') }}"
                             style="width: {{ $progress }}%"></div>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-muted">Log hari ini</span>
                    <span class="font-medium">{{ $todayLogs->count() }} item</span>
                </div>
                @if($user->bmi_category)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-muted">Kategori BMI</span>
                    <span class="badge badge-blue">{{ $user->bmi_category }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Quick add --}}
    <div class="quick-add mb-16" onclick="openModal()">
        <div class="quick-add-icon"><i class="fa-regular fa-plus"></i></div>
        <div>
            <div class="font-medium">Tambah log snack</div>
            <div class="text-sm text-faint">Catat snack yang baru kamu makan</div>
        </div>
        <i class="fa-regular fa-chevron-right text-faint" style="margin-left: auto;"></i>
    </div>

    {{-- Today logs --}}
    <div class="card mb-24">
        <div class="flex items-center justify-between mb-16">
            <div class="font-semibold">Log hari ini</div>
            <a href="{{ route('logs.index') }}" class="text-sm text-accent" style="text-decoration: none;">Lihat semua →</a>
        </div>

        @if($todayLogs->isEmpty())
            <div style="text-align: center; padding: 32px 0; color: var(--text3);">
                <div style="font-size: 32px; margin-bottom: 8px;">🍃</div>
                <div class="text-sm">Belum ada log hari ini.</div>
                <div class="text-xs mt-4">Catat snack pertamamu!</div>
            </div>
        @else
            @foreach($todayLogs->take(5) as $log)
                <div class="log-item">
                    <div class="log-icon">🍬</div>
                    <div class="log-info">
                        <div class="log-name truncate">{{ $log->snack_name }}</div>
                        <div class="log-meta">{{ $log->amount_g }}g · {{ round($log->total_calories) }} kcal · {{ $log->consumed_at->format('H:i') }}</div>
                    </div>
                    <div class="log-sugar">{{ round($log->total_sugar, 1) }}g</div>
                </div>
            @endforeach
            @if($todayLogs->count() > 5)
                <a href="{{ route('logs.index') }}" class="text-sm text-accent" style="text-decoration: none; display: block; margin-top: 12px; text-align: center;">
                    +{{ $todayLogs->count() - 5 }} log lainnya
                </a>
            @endif
        @endif
    </div>
</div>

{{-- Add Log Modal --}}
<div class="modal-overlay" id="modal-overlay" onclick="closeModalOnBg(event)">
    <div class="modal">
        <div class="modal-title">
            Tambah log snack
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>

        <div class="form-group" style="margin-bottom: 12px;">
            <label class="label">Cari snack</label>
            <input type="text" class="input" id="snack-search" placeholder="Ketik nama snack..."
                   autocomplete="off" oninput="searchSnacks(this.value)">
            <div class="search-results" id="search-results"></div>
        </div>

        <div id="snack-preview" style="display:none; margin-bottom: 16px;">
            <div class="card" style="background: var(--surface2); border: none; padding: 14px;">
                <div id="preview-name" class="font-medium mb-4"></div>
                <div id="preview-meta" class="text-xs text-muted"></div>
            </div>
        </div>

        <input type="hidden" id="snack-id">

        <div class="form-group" style="margin-bottom: 16px;">
            <label class="label" for="amount">Jumlah (gram)</label>
            <input type="number" class="input" id="amount" placeholder="e.g. 50" min="1" max="5000" oninput="updatePreview()">
        </div>

        <div id="sugar-preview" style="display:none; margin-bottom: 16px;">
            <div style="display: flex; gap: 12px;">
                <div class="card" style="flex: 1; background: var(--accent-light); border-color: transparent; padding: 12px; text-align: center;">
                    <div class="text-xs text-muted mb-4">Gula</div>
                    <div class="font-semibold" id="calc-sugar" style="color: var(--accent);">—</div>
                </div>
                <div class="card" style="flex: 1; background: var(--surface2); border-color: transparent; padding: 12px; text-align: center;">
                    <div class="text-xs text-muted mb-4">Kalori</div>
                    <div class="font-semibold" id="calc-cal">—</div>
                </div>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label class="label" for="notes">Catatan (opsional)</label>
            <input type="text" class="input" id="notes" placeholder="misal: sore hari, nonton">
        </div>

        <button class="btn btn-accent w-full btn-lg" onclick="submitLog()" id="submit-btn" disabled
                style="opacity: 0.5;">
            <i class="fa-regular fa-plus"></i> Tambah log
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
let selectedSnack = null;

function openModal() {
    document.getElementById('modal-overlay').classList.add('open');
    setTimeout(() => document.getElementById('snack-search').focus(), 100);
}

function closeModal() {
    document.getElementById('modal-overlay').classList.remove('open');
    resetForm();
}

function closeModalOnBg(e) {
    if (e.target === document.getElementById('modal-overlay')) closeModal();
}

function resetForm() {
    selectedSnack = null;
    document.getElementById('snack-search').value = '';
    document.getElementById('snack-id').value = '';
    document.getElementById('amount').value = '';
    document.getElementById('notes').value = '';
    document.getElementById('search-results').style.display = 'none';
    document.getElementById('snack-preview').style.display = 'none';
    document.getElementById('sugar-preview').style.display = 'none';
    document.getElementById('submit-btn').disabled = true;
    document.getElementById('submit-btn').style.opacity = '0.5';
}

let searchTimeout;
function searchSnacks(q) {
    clearTimeout(searchTimeout);
    if (q.length < 2) { document.getElementById('search-results').style.display = 'none'; return; }
    searchTimeout = setTimeout(async () => {
        const res = await fetch(`/snacks/search?q=${encodeURIComponent(q)}`);
        const data = await res.json();
        renderResults(data);
    }, 280);
}

function renderResults(snacks) {
    const el = document.getElementById('search-results');
    if (!snacks.length) { el.style.display = 'none'; return; }
    el.innerHTML = snacks.map(s => `
        <div class="search-result-item" onclick="selectSnack(${JSON.stringify(s).replace(/"/g, '&quot;')})">
            <div>
                <div class="search-result-name">${s.name}${s.brand ? ` <span style="color:var(--text3);font-weight:400;">· ${s.brand}</span>` : ''}</div>
                <div class="search-result-meta">${s.sugar_per_100g}g gula/100g · ${s.category || 'Tanpa Kategori'}</div>
            </div>
            <span class="badge badge-${s.risk_color === 'green' ? 'green' : s.risk_color === 'yellow' ? 'yellow' : 'red'}">${s.risk_label}</span>
        </div>
    `).join('');
    el.style.display = 'block';
}

function selectSnack(s) {
    selectedSnack = s;
    document.getElementById('snack-id').value = s.id;
    document.getElementById('snack-search').value = s.name + (s.brand ? ` (${s.brand})` : '');
    document.getElementById('search-results').style.display = 'none';
    document.getElementById('preview-name').textContent = s.name;
    // Menggunakan s.category hasil kiriman string dari Controller baru
    document.getElementById('preview-meta').textContent = `${s.sugar_per_100g}g gula/100g · ${s.category || 'Tanpa Kategori'} · Serving: ${s.serving_size_g}g`;
    document.getElementById('snack-preview').style.display = 'block';
    if (s.serving_size_g) { document.getElementById('amount').value = s.serving_size_g; updatePreview(); }
}

function updatePreview() {
    if (!selectedSnack) return;
    const amt = parseFloat(document.getElementById('amount').value) || 0;
    if (amt <= 0) { document.getElementById('sugar-preview').style.display = 'none'; return; }
    const sugar = ((selectedSnack.sugar_per_100g / 100) * amt).toFixed(1);
    const cal = ((selectedSnack.calories_per_100g || 0) / 100 * amt).toFixed(0);
    document.getElementById('calc-sugar').textContent = sugar + 'g';
    document.getElementById('calc-cal').textContent = cal + ' kcal';
    document.getElementById('sugar-preview').style.display = 'block';
    document.getElementById('submit-btn').disabled = false;
    document.getElementById('submit-btn').style.opacity = '1';
}

async function submitLog() {
    const snackId = document.getElementById('snack-id').value;
    const amount = document.getElementById('amount').value;
    const notes = document.getElementById('notes').value;
    if (!snackId || !amount) return;

    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-regular fa-spinner fa-spin"></i> Menyimpan...';

    const res = await fetch('{{ route('logs.store') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ snack_id: snackId, amount_g: amount, notes })
    });

    const data = await res.json();
    if (data.success) {
        showToast(data.message, data.over_limit ? 'error' : 'success');
        closeModal();
        setTimeout(() => location.reload(), 800);
    } else {
        showToast('Gagal menyimpan log.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-regular fa-plus"></i> Tambah log';
    }
}
</script>
@endsection