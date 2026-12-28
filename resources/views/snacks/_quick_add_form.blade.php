{{-- _quick_add_form.blade.php - partial for quick add --}}
<div x-data="quickAdd()" class="space-y-4">
    <div class="relative">
        <input type="text" x-model="query" @input.debounce.300ms="search()"
            class="input" placeholder="Ketik nama cemilan..." @focus="showResults = true">
        <div x-show="showResults && results.length > 0" class="absolute z-10 w-full mt-1 rounded-xl overflow-hidden" style="background:var(--surface);border:1px solid var(--border)">
            <template x-for="s in results" :key="s.id">
                <div @click="select(s)" class="p-3 cursor-pointer hover:bg-green-50 hover:bg-opacity-5" style="border-bottom:1px solid var(--border)">
                    <div class="font-medium text-sm" x-text="s.name"></div>
                    <div class="text-xs" style="color:var(--text-dim)" x-text="s.brand + ' • ' + s.sugar_per_100g + 'g gula/100g'"></div>
                </div>
            </template>
        </div>
    </div>

    <template x-if="selected">
        <div>
            <div class="p-3 rounded-xl mb-3" style="background:var(--surface2)">
                <div class="font-semibold text-sm" x-text="selected.name"></div>
                <div class="text-xs" style="color:var(--text-dim)" x-text="selected.brand"></div>
            </div>
            <input type="number" x-model="amount" class="input mb-3" placeholder="Jumlah (gram)" min="1">
            <div class="p-3 rounded-xl text-center mb-3" style="background:var(--surface2)">
                <div class="text-xs mb-1" style="color:var(--text-dim)">Estimasi Gula</div>
                <div class="mono text-2xl font-bold" style="color:var(--green)" x-text="sugarEstimate + 'g'"></div>
            </div>
            <button @click="submit()" class="btn-primary w-full justify-center">+ Tambah ke Log</button>
        </div>
    </template>
</div>

<script>
function quickAdd() {
    return {
        query: '', results: [], selected: null, amount: 30, showResults: false,
        get sugarEstimate() {
            if (!this.selected) return 0;
            return ((this.selected.sugar_per_100g / 100) * this.amount).toFixed(1);
        },
        async search() {
            if (this.query.length < 2) { this.results = []; return; }
            const r = await fetch(`/snacks/search?q=${encodeURIComponent(this.query)}`);
            this.results = await r.json();
            this.showResults = true;
        },
        select(s) { this.selected = s; this.amount = s.serving_size_g; this.showResults = false; },
        async submit() {
            const res = await fetch('/logs', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.csrfToken },
                body: JSON.stringify({ snack_id: this.selected.id, amount_g: this.amount })
            });
            const data = await res.json();
            if (data.success) { showToast(data.message, data.over_limit ? 'warning' : 'success'); this.selected = null; this.query = ''; }
        }
    }
}
</script>
