@extends('layouts.app')
@section('title', $snack->name)

@section('styles')
<style>
    .info-row { display: flex; align-items: center; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid var(--border); }
    .info-row:last-child { border-bottom: none; }
    .info-key { font-size: 13px; color: var(--text2); }
    .info-val { font-size: 14px; font-weight: 500; }

    .nutrition-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .nutrition-card { background: var(--surface2); border-radius: var(--radius-sm); padding: 16px; }
    .nutrition-card .val { font-size: 22px; font-weight: 700; letter-spacing: -0.5px; margin-bottom: 2px; }
    .nutrition-card .lbl { font-size: 12px; color: var(--text3); }

    .risk-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 99px;
        font-size: 14px;
        font-weight: 500;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <a href="{{ route('snacks.index') }}" class="btn btn-ghost btn-sm mb-16">
            <i class="fa-regular fa-arrow-left"></i> Kembali
        </a>
        <div class="flex items-start justify-between gap-16">
            <div>
                <h1 class="page-title">{{ $snack->name }}</h1>
                @if($snack->brand)
                    <p class="page-sub">{{ $snack->brand }}</p>
                @endif
            </div>
            <span class="badge badge-{{ $snack->risk_color === 'green' ? 'green' : ($snack->risk_color === 'yellow' ? 'yellow' : 'red') }}" style="font-size: 13px; padding: 6px 14px;">
                Risiko {{ $snack->risk_label }}
            </span>
        </div>
    </div>

    <div class="grid grid-2 mb-16">
        {{-- Info --}}
        <div class="card">
            <div class="font-semibold mb-4">Informasi nutrisi</div>
            <div class="text-xs text-faint mb-16">Per 100 gram</div>

            <div class="nutrition-grid mb-16">
                <div class="nutrition-card">
                    <div class="val" style="color: var(--accent);">{{ $snack->sugar_per_100g }}g</div>
                    <div class="lbl">Gula</div>
                </div>
                <div class="nutrition-card">
                    <div class="val">{{ $snack->calories_per_100g ?? '—' }}</div>
                    <div class="lbl">Kalori (kcal)</div>
                </div>
                @if($snack->carbs_per_100g)
                    <div class="nutrition-card">
                        <div class="val">{{ $snack->carbs_per_100g }}g</div>
                        <div class="lbl">Karbohidrat</div>
                    </div>
                @endif
                @if($snack->protein_per_100g)
                    <div class="nutrition-card">
                        <div class="val">{{ $snack->protein_per_100g }}g</div>
                        <div class="lbl">Protein</div>
                    </div>
                @endif
            </div>

            <div class="info-row">
                <span class="info-key">Kategori</span>
                <span class="info-val"><span class="tag">{{ $snack->category }}</span></span>
            </div>
            @if($snack->serving_size_g)
                <div class="info-row">
                    <span class="info-key">Ukuran serving</span>
                    <span class="info-val">{{ $snack->serving_size_g }}g</span>
                </div>
                <div class="info-row">
                    <span class="info-key">Gula per serving</span>
                    <span class="info-val" style="color: var(--accent);">{{ round($snack->sugar_per_100g / 100 * $snack->serving_size_g, 1) }}g</span>
                </div>
            @endif
        </div>

        {{-- Quick add --}}
        <div class="card">
            <div class="font-semibold mb-16">Catat konsumsi</div>
            <div class="form-group mb-16">
                <label class="label">Jumlah (gram)</label>
                <input type="number" class="input" id="quick-amount"
                       value="{{ $snack->serving_size_g ?? 100 }}" min="1" max="5000"
                       oninput="calcQuick()">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px;">
                <div class="card" style="background: var(--accent-light); border-color: transparent; text-align: center; padding: 14px;">
                    <div class="text-xs text-muted mb-4">Gula</div>
                    <div class="font-semibold" id="q-sugar" style="color: var(--accent);">—</div>
                </div>
                <div class="card" style="background: var(--surface2); border-color: transparent; text-align: center; padding: 14px;">
                    <div class="text-xs text-muted mb-4">Kalori</div>
                    <div class="font-semibold" id="q-cal">—</div>
                </div>
            </div>
            <div class="form-group mb-20">
                <label class="label">Catatan (opsional)</label>
                <input type="text" class="input" id="quick-notes" placeholder="misal: malam hari">
            </div>
            <button class="btn btn-accent w-full btn-lg" onclick="addQuickLog()">
                <i class="fa-regular fa-plus"></i> Tambah ke log
            </button>
        </div>
    </div>

    {{-- Similar snacks --}}
    @if($similar->count())
        <div class="font-semibold mb-12">Snack serupa · {{ $snack->category }}</div>
        <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 12px; margin-bottom: 32px;">
            @foreach($similar as $s)
                <a href="{{ route('snacks.show', $s) }}" style="text-decoration: none;">
                    <div class="card" style="gap: 8px; display: flex; flex-direction: column; transition: all 0.18s; cursor: pointer;" onmouseenter="this.style.boxShadow='var(--shadow-md)'" onmouseleave="this.style.boxShadow=''">
                        <div class="flex items-center justify-between">
                            <div class="font-medium text-sm">{{ $s->name }}</div>
                            <span class="badge badge-{{ $s->risk_color === 'green' ? 'green' : ($s->risk_color === 'yellow' ? 'yellow' : 'red') }}">{{ $s->risk_label }}</span>
                        </div>
                        <div class="text-sm" style="color: var(--accent);">{{ $s->sugar_per_100g }}g gula/100g</div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
const sugar100 = {{ $snack->sugar_per_100g }};
const cal100 = {{ $snack->calories_per_100g ?? 0 }};
const snackId = {{ $snack->id }};

function calcQuick() {
    const amt = parseFloat(document.getElementById('quick-amount').value) || 0;
    document.getElementById('q-sugar').textContent = amt > 0 ? ((sugar100 / 100) * amt).toFixed(1) + 'g' : '—';
    document.getElementById('q-cal').textContent = amt > 0 ? ((cal100 / 100) * amt).toFixed(0) + ' kcal' : '—';
}

async function addQuickLog() {
    const amt = document.getElementById('quick-amount').value;
    const notes = document.getElementById('quick-notes').value;
    if (!amt) return;

    const res = await fetch('{{ route('logs.store') }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ snack_id: snackId, amount_g: amt, notes })
    });
    const data = await res.json();
    if (data.success) showToast(data.message, data.over_limit ? 'error' : 'success');
    else showToast('Gagal menambah log.', 'error');
}

calcQuick();
</script>
@endsection
