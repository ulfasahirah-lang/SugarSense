@extends('layouts.app')
@section('title', 'Log Hari Ini')

@section('styles')
<style>
    .log-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: box-shadow 0.18s;
    }
    .log-card:hover { box-shadow: var(--shadow); }

    .log-emoji {
        width: 44px; height: 44px;
        background: var(--surface2);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .log-info { flex: 1; min-width: 0; }
    .log-name { font-size: 14px; font-weight: 500; }
    .log-meta { font-size: 12px; color: var(--text3); margin-top: 3px; }

    .log-right { text-align: right; flex-shrink: 0; }
    .log-sugar-val { font-size: 16px; font-weight: 600; color: var(--accent); }
    .log-cal { font-size: 12px; color: var(--text3); margin-top: 2px; }

    .delete-btn {
        width: 30px; height: 30px;
        display: flex; align-items: center; justify-content: center;
        border: none; background: none; cursor: pointer;
        color: var(--text3);
        border-radius: var(--radius-xs);
        transition: all 0.15s;
        flex-shrink: 0;
    }
    .delete-btn:hover { background: var(--danger-light); color: var(--danger); }

    .summary-strip {
        background: var(--text);
        color: #fff;
        border-radius: var(--radius-sm);
        padding: 18px 20px;
        display: flex;
        gap: 24px;
        flex-wrap: wrap;
        align-items: center;
        margin-bottom: 20px;
    }

    .summary-item { display: flex; flex-direction: column; gap: 2px; }
    .summary-val { font-size: 20px; font-weight: 600; }
    .summary-lbl { font-size: 11px; opacity: 0.55; }

    .empty-state {
        text-align: center;
        padding: 60px 24px;
        color: var(--text3);
    }
    .empty-state .emoji { font-size: 40px; margin-bottom: 12px; }
    .empty-state p { font-size: 14px; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header flex items-center justify-between">
        <div>
            <h1 class="page-title">Log hari ini</h1>
            <p class="page-sub">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <div class="flex gap-8">
            <a href="{{ route('logs.history') }}" class="btn btn-ghost">
                <i class="fa-regular fa-clock-rotate-left"></i> Riwayat
            </a>
            <button class="btn btn-accent" onclick="openAddModal()">
                <i class="fa-regular fa-plus"></i> Tambah
            </button>
        </div>
    </div>

    @if($todayLogs->count() > 0)
        @php
            $totalSugar = $todayLogs->sum('total_sugar');
            $totalCal = $todayLogs->sum('total_calories');
            $limit = $user->daily_sugar_limit ?? 25;
            $progress = min(100, round(($totalSugar / $limit) * 100));
        @endphp

        <div class="summary-strip">
            <div class="summary-item">
                <div class="summary-val">{{ round($totalSugar, 1) }}g</div>
                <div class="summary-lbl">total gula</div>
            </div>
            <div class="summary-item">
                <div class="summary-val">{{ round($totalCal) }}</div>
                <div class="summary-lbl">total kalori</div>
            </div>
            <div class="summary-item">
                <div class="summary-val">{{ $todayLogs->count() }}</div>
                <div class="summary-lbl">item dicatat</div>
            </div>
            <div style="flex: 1; min-width: 120px;">
                <div class="flex items-center justify-between mb-4" style="font-size: 12px; opacity: 0.6;">
                    <span>Progress harian</span>
                    <span>{{ $progress }}%</span>
                </div>
                <div class="progress-track" style="background: rgba(255,255,255,0.15);">
                    <div class="progress-fill" style="width: {{ $progress }}%; background: {{ $progress >= 100 ? '#e87a7a' : ($progress >= 80 ? '#f2c46a' : '#7ec8a0') }};"></div>
                </div>
            </div>
        </div>
    @endif

    <div class="flex flex-col gap-8">
        @forelse($todayLogs as $log)
            <div class="log-card" id="log-{{ $log->id }}">
                <div class="log-emoji">🍬</div>
                <div class="log-info">
                    <div class="log-name">{{ $log->snack_name }}</div>
                    <div class="log-meta">{{ $log->amount_g }}g · {{ $log->consumed_at->format('H:i') }}{{ $log->notes ? ' · ' . $log->notes : '' }}</div>
                </div>
                <div class="log-right">
                    <div class="log-sugar-val">{{ round($log->total_sugar, 1) }}g</div>
                    <div class="log-cal">{{ round($log->total_calories) }} kcal</div>
                </div>
                <button class="delete-btn" onclick="deleteLog({{ $log->id }})" title="Hapus">
                    <i class="fa-regular fa-trash"></i>
                </button>
            </div>
        @empty
            <div class="empty-state">
                <div class="emoji">🍃</div>
                <p class="font-medium mb-4">Belum ada log hari ini.</p>
                <p>Catat snack pertamamu!</p>
                <button class="btn btn-accent mt-16" onclick="openAddModal()">
                    <i class="fa-regular fa-plus"></i> Tambah sekarang
                </button>
            </div>
        @endforelse
    </div>
</div>

{{-- Add Modal (same as dashboard) --}}
<div class="modal-overlay" id="modal-overlay" onclick="closeModalOnBg(event)">
    <div class="modal">
        <div class="modal-title">
            Tambah log snack
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>
        <div class="form-group" style="margin-bottom: 12px;">
            <label class="label">Cari snack</label>
            <input type="text" class="input" id="snack-search" placeholder="Ketik nama snack..." autocomplete="off" oninput="searchSnacks(this.value)">
            <div style="border: 1.5px solid var(--border2); border-radius: var(--radius-sm); display: none; margin-top: -2px;" id="search-results"></div>
        </div>
        <input type="hidden" id="snack-id">
        <div id="snack-preview" style="display:none; margin-bottom: 16px;">
            <div class="card" style="background: var(--surface2); border: none; padding: 14px;">
                <div id="preview-name" class="font-medium mb-4"></div>
                <div id="preview-meta" class="text-xs text-muted"></div>
            </div>
        </div>
        <div class="form-group" style="margin-bottom: 16px;">
            <label class="label">Jumlah (gram)</label>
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
            <label class="label">Catatan (opsional)</label>
            <input type="text" class="input" id="notes" placeholder="misal: sore hari, nonton">
        </div>
        <button class="btn btn-accent w-full btn-lg" onclick="submitLog()" id="submit-btn" disabled style="opacity: 0.5;">
            <i class="fa-regular fa-plus"></i> Tambah log
        </button>
    </div>
</div>

@push('styles')
<style>
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.35); backdrop-filter: blur(4px); display: none; place-items: center; z-index: 200; padding: 16px; }
    .modal-overlay.open { display: grid; }
    .modal { background: var(--surface); border-radius: var(--radius); padding: 28px; width: 100%; max-width: 460px; max-height: 90dvh; overflow-y: auto; animation: modalIn 0.22s ease; }
    @keyframes modalIn { from { transform: scale(0.96) translateY(8px); opacity: 0; } to { transform: scale(1) translateY(0); opacity: 1; } }
    .modal-title { font-size: 18px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; }
    .modal-close { width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; background: var(--surface2); border-radius: 50%; cursor: pointer; border: none; color: var(--text2); transition: all 0.15s; }
    .search-result-item { padding: 12px 14px; cursor: pointer; border-bottom: 1px solid var(--border); transition: background 0.15s; display: flex; align-items: center; justify-content: space-between; }
    .search-result-item:last-child { border-bottom: none; }
    .search-result-item:hover { background: var(--surface2); }
</style>
@endpush
@endsection

@section('scripts')
<script>
let selectedSnack = null;
function openAddModal() { document.getElementById('modal-overlay').classList.add('open'); setTimeout(() => document.getElementById('snack-search').focus(), 100); }
function closeModal() { document.getElementById('modal-overlay').classList.remove('open'); }
function closeModalOnBg(e) { if (e.target === document.getElementById('modal-overlay')) closeModal(); }

let st;
function searchSnacks(q) {
    clearTimeout(st);
    if (q.length < 2) { document.getElementById('search-results').style.display = 'none'; return; }
    st = setTimeout(async () => {
        const res = await fetch(`/snacks/search?q=${encodeURIComponent(q)}`);
        const data = await res.json();
        const el = document.getElementById('search-results');
        if (!data.length) { el.style.display = 'none'; return; }
        el.innerHTML = data.map(s => `<div class="search-result-item" onclick='selectSnack(${JSON.stringify(s)})'><div><div style="font-size:14px;font-weight:500;">${s.name}</div><div style="font-size:12px;color:var(--text3);">${s.sugar_per_100g}g gula/100g · ${s.category}</div></div></div>`).join('');
        el.style.display = 'block';
    }, 280);
}

function selectSnack(s) {
    selectedSnack = s;
    document.getElementById('snack-id').value = s.id;
    document.getElementById('snack-search').value = s.name;
    document.getElementById('search-results').style.display = 'none';
    document.getElementById('preview-name').textContent = s.name;
    document.getElementById('preview-meta').textContent = `${s.sugar_per_100g}g gula/100g · ${s.category}`;
    document.getElementById('snack-preview').style.display = 'block';
    if (s.serving_size_g) { document.getElementById('amount').value = s.serving_size_g; updatePreview(); }
}

function updatePreview() {
    if (!selectedSnack) return;
    const amt = parseFloat(document.getElementById('amount').value) || 0;
    if (amt <= 0) { document.getElementById('sugar-preview').style.display = 'none'; return; }
    document.getElementById('calc-sugar').textContent = ((selectedSnack.sugar_per_100g / 100) * amt).toFixed(1) + 'g';
    document.getElementById('calc-cal').textContent = (((selectedSnack.calories_per_100g || 0) / 100) * amt).toFixed(0) + ' kcal';
    document.getElementById('sugar-preview').style.display = 'block';
    document.getElementById('submit-btn').disabled = false;
    document.getElementById('submit-btn').style.opacity = '1';
}

async function submitLog() {
    const btn = document.getElementById('submit-btn');
    btn.disabled = true; btn.innerHTML = 'Menyimpan...';
    const res = await fetch('{{ route('logs.store') }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ snack_id: document.getElementById('snack-id').value, amount_g: document.getElementById('amount').value, notes: document.getElementById('notes').value })
    });
    const data = await res.json();
    if (data.success) { showToast(data.message, data.over_limit ? 'error' : 'success'); closeModal(); setTimeout(() => location.reload(), 600); }
}

async function deleteLog(id) {
    if (!confirm('Hapus log ini?')) return;
    const res = await fetch(`/logs/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' } });
    const data = await res.json();
    if (data.success) { document.getElementById(`log-${id}`).remove(); showToast('Log dihapus.'); }
}
</script>
@endsection
