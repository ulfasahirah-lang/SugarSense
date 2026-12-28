@extends('layouts.app')
@section('title', 'Daftar Snack')

@section('styles')
<style>
    .snack-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 14px; }

    .snack-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
        transition: all 0.18s;
        text-decoration: none;
        color: var(--text);
        display: flex;
        flex-direction: column;
        gap: 12px;
        cursor: pointer;
    }
    .snack-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); border-color: var(--border2); }

    .snack-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
    .snack-name { font-weight: 600; font-size: 14px; line-height: 1.4; }
    .snack-brand { font-size: 12px; color: var(--text3); margin-top: 2px; }

    .snack-sugar { font-size: 22px; font-weight: 700; letter-spacing: -0.5px; color: var(--accent); }
    .snack-sugar span { font-size: 12px; font-weight: 400; color: var(--text3); }

    .snack-meta { display: flex; gap: 8px; flex-wrap: wrap; }

    .filter-row { display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap; align-items: center; }
    .filter-chip {
        padding: 6px 14px;
        border-radius: 99px;
        border: 1.5px solid var(--border2);
        background: var(--surface);
        font-size: 13px;
        cursor: pointer;
        text-decoration: none;
        color: var(--text2);
        transition: all 0.15s;
        white-space: nowrap;
    }
    .filter-chip:hover { background: var(--surface2); }
    .filter-chip.active { background: var(--text); color: #fff; border-color: var(--text); }

    .search-wrap { position: relative; flex: 1; min-width: 200px; }
    .search-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text3); font-size: 13px; }
    .search-wrap .input { padding-left: 36px; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <h1 class="page-title">Daftar snack</h1>
        <p class="page-sub">Cari & cek kadar gula snack favoritmu</p>
    </div>

    <form method="GET" class="filter-row">
        <div class="search-wrap">
            <i class="fa-regular fa-magnifying-glass"></i>
            <input type="text" name="search" class="input" placeholder="Cari snack..." value="{{ request('search') }}">
        </div>

        <a href="{{ route('snacks.index', array_merge(request()->except('risk'), ['risk' => null])) }}"
           class="filter-chip {{ !request('risk') ? 'active' : '' }}">Semua</a>
        <a href="{{ route('snacks.index', array_merge(request()->all(), ['risk' => 'low'])) }}"
           class="filter-chip {{ request('risk') === 'low' ? 'active' : '' }}">🟢 Rendah</a>
        <a href="{{ route('snacks.index', array_merge(request()->all(), ['risk' => 'medium'])) }}"
           class="filter-chip {{ request('risk') === 'medium' ? 'active' : '' }}">🟡 Sedang</a>
        <a href="{{ route('snacks.index', array_merge(request()->all(), ['risk' => 'high'])) }}"
           class="filter-chip {{ request('risk') === 'high' ? 'active' : '' }}">🔴 Tinggi</a>

        <button type="submit" class="btn btn-soft">Cari</button>
    </form>

    {{-- Category chips --}}
    @if($categories->count())
        <div class="flex gap-8 mb-16" style="flex-wrap: wrap;">
            <a href="{{ route('snacks.index', request()->except('category')) }}"
               class="filter-chip {{ !request('category') ? 'active' : '' }}">Semua kategori</a>
            @foreach($categories as $cat)
                <a href="{{ route('snacks.index', array_merge(request()->all(), ['category' => $cat])) }}"
                   class="filter-chip {{ request('category') === $cat ? 'active' : '' }}">{{ $cat }}</a>
            @endforeach
        </div>
    @endif

    <div class="snack-grid mb-24">
        @forelse($snacks as $snack)
            <a href="{{ route('snacks.show', $snack) }}" class="snack-card">
                <div class="snack-card-top">
                    <div>
                        <div class="snack-name">{{ $snack->name }}</div>
                        @if($snack->brand)
                            <div class="snack-brand">{{ $snack->brand }}</div>
                        @endif
                    </div>
                    <span class="badge badge-{{ $snack->risk_color === 'green' ? 'green' : ($snack->risk_color === 'yellow' ? 'yellow' : 'red') }}">
                        {{ $snack->risk_label }}
                    </span>
                </div>
                <div>
                    <div class="snack-sugar">{{ $snack->sugar_per_100g }}<span>g/100g</span></div>
                    <div class="text-xs text-faint mt-4">gula per 100 gram</div>
                </div>
                <div class="snack-meta">
                    <span class="tag">{{ $snack->category }}</span>
                    @if($snack->serving_size_g)
                        <span class="tag">{{ $snack->serving_size_g }}g serving</span>
                    @endif
                </div>
            </a>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 60px; color: var(--text3);">
                <div style="font-size: 40px; margin-bottom: 12px;">🔍</div>
                <p class="text-sm">Snack tidak ditemukan.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($snacks->hasPages())
        <div class="flex items-center justify-center gap-8 mb-24">
            @if($snacks->onFirstPage())
                <span class="btn btn-ghost btn-sm" style="opacity: 0.4;">← Prev</span>
            @else
                <a href="{{ $snacks->previousPageUrl() }}" class="btn btn-ghost btn-sm">← Prev</a>
            @endif
            <span class="text-sm text-muted">{{ $snacks->currentPage() }} / {{ $snacks->lastPage() }}</span>
            @if($snacks->hasMorePages())
                <a href="{{ $snacks->nextPageUrl() }}" class="btn btn-ghost btn-sm">Next →</a>
            @else
                <span class="btn btn-ghost btn-sm" style="opacity: 0.4;">Next →</span>
            @endif
        </div>
    @endif
</div>
@endsection
