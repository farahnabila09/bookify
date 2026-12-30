{{--
    Thin black outline around text so small writing stays sharp on glass and photos.
    The letter colour does not change: the outline is drawn under the fill.
    Large headings keep their plain look.
    Usage: @include('partials.text-outline')
--}}
<style>
    html body {
        -webkit-text-stroke: .35px #000000;
        paint-order: stroke fill;
    }

    html body h1,
    html body h2,
    html body h3 {
        -webkit-text-stroke: 0;
    }

    @media print {
        html body {
            -webkit-text-stroke: 0;
        }
    }
</style>
