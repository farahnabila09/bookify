{{-- Navy and gold corner ribbons plus the shine sweep, drawn behind a pop-up card's content. --}}
<div class="bk-clip" aria-hidden="true">
    @foreach (['bk-tl', 'bk-br'] as $cornerClass)
        <svg class="bk-corner {{ $cornerClass }}" viewBox="0 0 200 150" fill="none"><path class="bk-navy" d="M0 0H170C120 14 60 52 0 132Z" fill="#0c2750"/><path d="M0 140C46 74 104 30 184 4" stroke="#d9a93a" stroke-width="9"/><path d="M0 118C44 62 98 24 160 0" stroke="#f3d27a" stroke-width="3"/></svg>
    @endforeach
    <span class="bk-shine"></span>
</div>
