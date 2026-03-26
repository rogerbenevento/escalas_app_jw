{{-- Requer inputs #week e #year; opcional $weekRangeLabel no primeiro render --}}
<p id="week-range-hint" class="text-sm text-slate-600" aria-live="polite">
    @isset($weekRangeLabel)
        Período (segunda a domingo, ISO): <strong>{{ $weekRangeLabel }}</strong>
    @endisset
</p>

@once
    @push('scripts')
        <script>
            (function () {
                const url = @json(route('iso-week-range'));
                const weekEl = document.getElementById('week');
                const yearEl = document.getElementById('year');
                const hint = document.getElementById('week-range-hint');
                if (!weekEl || !yearEl || !hint) return;

                async function refresh() {
                    const w = weekEl.value.trim();
                    const y = yearEl.value.trim();
                    if (!w || !y) {
                        hint.innerHTML = '';
                        return;
                    }
                    try {
                        const params = new URLSearchParams({ week: w, year: y });
                        const r = await fetch(url + '?' + params.toString(), {
                            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        });
                        if (!r.ok) {
                            hint.innerHTML = '';
                            return;
                        }
                        const j = await r.json();
                        hint.innerHTML =
                            'Período (segunda a domingo, ISO): <strong>' + j.label + '</strong>';
                    } catch (e) {
                        hint.innerHTML = '';
                    }
                }

                ['change', 'input'].forEach((ev) => {
                    weekEl.addEventListener(ev, refresh);
                    yearEl.addEventListener(ev, refresh);
                });
                refresh();
            })();
        </script>
    @endpush
@endonce
