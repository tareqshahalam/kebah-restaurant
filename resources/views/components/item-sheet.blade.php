@php $hasServices = \App\Models\OnlineService::cachedVisible()->isNotEmpty(); @endphp

<dialog id="item-sheet" class="sheet" aria-labelledby="sheet-title">
    <div class="sheet-panel" data-lenis-prevent>
        <span class="sheet-handle" aria-hidden="true"></span>
        <button type="button" class="sheet-close" data-sheet-close aria-label="Close">✕</button>

        <div class="sheet-media">
            <img id="sheet-img" alt="" decoding="async">
            <span id="sheet-badge" class="badge" hidden></span>
        </div>

        <div class="sheet-body">
            <p id="sheet-cat" class="font-script text-2xl text-gold"></p>
            <h3 id="sheet-title" class="h-display mt-1 text-[clamp(2.4rem,8vw,3.6rem)]"></h3>
            <p id="sheet-portion" class="mt-2 text-sm font-semibold uppercase tracking-wider text-cream/60"></p>

            <p class="mt-5 flex items-baseline gap-3">
                <s id="sheet-old" class="text-lg text-cream/50"></s>
                <strong id="sheet-price" class="h-display text-5xl font-normal text-gold"></strong>
            </p>

            <p id="sheet-desc" class="mt-5 leading-relaxed text-cream/80"></p>

            @if ($hasServices)
                <p class="mt-8 text-sm font-semibold uppercase tracking-widest text-cream/60">Available on</p>
                <x-order-buttons class="mt-4" />
            @endif
        </div>
    </div>
</dialog>
