{{--
    BOOKIFY pop-up and alert theme: card with navy/gold corners, bounce-in animation,
    a moving gold glowing outline, closing animation and short sounds (window.BookifyPopup).
--}}
@php($popupDark = auth()->check() && auth()->user()->prefersDarkMode())
<style>
    @property --bk-angle { syntax: '<angle>'; initial-value: 0deg; inherits: false; }
    @keyframes bkSpin { to { --bk-angle: 360deg; } }
    @keyframes bkBlurIn { from { opacity: 0; backdrop-filter: blur(0); } to { opacity: 1; backdrop-filter: blur(6px); } }
    @keyframes bkFadeOut { from { opacity: 1; } to { opacity: 0; } }
    @keyframes bkSpring { 0% { opacity: 0; transform: translateY(34px) scale(.86); } 60% { opacity: 1; transform: translateY(-6px) scale(1.02); } 100% { opacity: 1; transform: none; } }
    @keyframes bkOut { from { opacity: 1; transform: none; } to { opacity: 0; transform: translateY(12px) scale(.94); } }
    @keyframes bkIcon { 0% { transform: scale(0) rotate(-12deg); } 60% { transform: scale(1.18) rotate(4deg); } 100% { transform: scale(1); } }
    @keyframes bkRays { 0% { opacity: 0; transform: scale(.4); } 60% { opacity: 1; transform: scale(1.14); } 100% { opacity: 1; transform: scale(1); } }
    @keyframes bkDraw { from { stroke-dashoffset: 60; } to { stroke-dashoffset: 0; } }
    @keyframes bkShake { 0%, 100% { transform: rotate(0); } 20% { transform: rotate(-12deg); } 40% { transform: rotate(10deg); } 60% { transform: rotate(-6deg); } 80% { transform: rotate(3deg); } }
    @keyframes bkUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    @keyframes bkGrow { from { transform: scaleX(0); } to { transform: scaleX(1); } }
    @keyframes bkDrop { 0% { opacity: 0; transform: translateY(-20px); } 60% { opacity: 1; transform: translateY(3px); } 100% { opacity: 1; transform: none; } }
    @keyframes bkCornerTL { from { opacity: 0; transform: translate(-50px, -50px); } to { opacity: 1; transform: none; } }
    @keyframes bkCornerBR { from { opacity: 0; transform: rotate(180deg) translate(-50px, -50px); } to { opacity: 1; transform: rotate(180deg); } }
    @keyframes bkShine { from { transform: translateX(-200%) skewX(-20deg); } to { transform: translateX(450%) skewX(-20deg); } }
    @keyframes bkGlow { from { opacity: .6; } to { opacity: 1; } }

    /* Backdrop */
    html body .bk-backdrop { background: rgba(12, 39, 80, .45); backdrop-filter: blur(6px); animation: bkBlurIn .3s ease-out both; }
    html body .bk-backdrop.is-closing { animation: bkFadeOut .22s ease-in both; }
    html body .bk-backdrop.is-closing .bk-frame { animation: bkOut .22s ease-in both; }

    /* Card frame: carries the look and the outline; the card inside scrolls */
    html body .bk-frame {
        position: relative; isolation: isolate; display: flex; flex-direction: column;
        width: min(420px, 100%); max-height: calc(100vh - 40px); box-sizing: border-box; margin: auto;
        background: linear-gradient(180deg, #ffffff, #f5f8fc); border: 2px solid #d9b45a; border-radius: 26px;
        box-shadow: 0 26px 60px rgba(12, 39, 80, .35), inset 0 0 0 4px #ffffff; color: #14223b; text-align: center;
        animation: bkSpring .6s cubic-bezier(.2, .9, .3, 1) both;
    }
    html body .bk-frame.is-wide { width: min(450px, 100%); }
    html body .bk-frame > .bk-inner {
        position: relative; flex: 1 1 auto; min-height: 0; width: 100%; max-width: none; max-height: none; box-sizing: border-box;
        overflow-y: auto; margin: 0; padding: 16px 26px; border-radius: 24px;
        display: flex; flex-direction: column; align-items: center; gap: 6px; text-align: center; color: inherit;
        background: transparent !important; border: 0 !important; box-shadow: none !important; animation: none !important;
    }
    html body .bk-frame .bk-clip { position: absolute; inset: 0; z-index: -1; border-radius: 24px; overflow: hidden; pointer-events: none; }
    html body .bk-frame .bk-corner { position: absolute; width: 128px; height: 96px; }
    html body .bk-frame .bk-tl { left: 0; top: 0; animation: bkCornerTL .6s .15s cubic-bezier(.2, .8, .2, 1) both; }
    html body .bk-frame .bk-br { right: 0; bottom: 0; transform: rotate(180deg); animation: bkCornerBR .6s .15s cubic-bezier(.2, .8, .2, 1) both; }
    html body .bk-frame .bk-shine { position: absolute; top: -20%; bottom: -20%; left: 0; width: 30%; background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .8), transparent); transform: translateX(-200%) skewX(-20deg); animation: bkShine 1s .6s ease-in-out both; }

    /* Moving gold outline with glow */
    html body .bk-frame::before,
    html body .bk-frame::after,
    html body .bk-alert-card::before,
    html body .bk-alert-card::after { content: ""; position: absolute; border-radius: inherit; pointer-events: none; }
    html body .bk-frame::after,
    html body .bk-alert-card::after {
        inset: -2px; padding: 4px; z-index: 3;
        background: conic-gradient(from var(--bk-angle), rgba(255, 200, 60, .35) 0deg, rgba(255, 200, 60, .35) 190deg, #ffb800 250deg, #ffd43b 300deg, #fffbe8 335deg, rgba(255, 200, 60, .35) 360deg);
        -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask-composite: exclude;
        animation: bkSpin 6s linear infinite;
    }
    html body .bk-frame::before,
    html body .bk-alert-card::before {
        inset: -2px; z-index: 2;
        box-shadow: 0 0 0 1px rgba(255, 214, 90, .95), 0 0 16px 3px rgba(255, 190, 30, .8), 0 0 44px 10px rgba(255, 200, 60, .4);
        animation: bkGlow 3s ease-in-out infinite alternate;
    }
    html body .bk-alert-card::before { box-shadow: 0 0 0 1px rgba(255, 214, 90, .9), 0 0 10px 2px rgba(255, 190, 30, .55), 0 0 24px 6px rgba(255, 200, 60, .25); }

    /* Content pieces, appearing one after another */
    html body .bk-frame > .bk-inner > * { animation: bkUp .4s ease-out both; }
    html body .bk-frame > .bk-inner > :nth-child(2) { animation-delay: .06s; }
    html body .bk-frame > .bk-inner > :nth-child(3) { animation-delay: .12s; }
    html body .bk-frame > .bk-inner > :nth-child(4) { animation-delay: .18s; }
    html body .bk-frame > .bk-inner > :nth-child(5) { animation-delay: .24s; }
    html body .bk-frame > .bk-inner > :nth-child(6) { animation-delay: .3s; }
    html body .bk-frame > .bk-inner > :nth-child(7) { animation-delay: .36s; }
    html body .bk-frame > .bk-inner > :nth-child(n+8) { animation-delay: .42s; }
    html body .bk-frame .bk-brand { display: flex; align-items: center; justify-content: center; gap: 12px; }
    html body .bk-frame .bk-bline { width: 32px; height: 3px; border-radius: 2px; background: #d9a93a; animation: bkGrow .5s .2s ease-out both; }
    html body .bk-frame .bk-word { font-family: 'Source Serif 4', serif; font-weight: 800; font-size: 18px; letter-spacing: .02em; color: #0c2750; }
    html body .bk-frame .bk-word span { color: #d9a93a; }
    html body .bk-frame .bk-iconwrap { position: relative; width: 120px; height: 66px; display: grid; place-items: center; flex: none; }
    html body .bk-frame .bk-rays { position: absolute; inset: 0; width: 100%; height: 100%; animation: bkRays .6s .3s cubic-bezier(.3, 1.4, .5, 1) both; }
    html body .bk-frame .bk-icon { position: relative; width: 60px; height: 60px; filter: drop-shadow(0 8px 12px rgba(12, 39, 80, .2)); }
    html body .bk-frame .bk-icon-pop { animation: bkIcon .55s .15s cubic-bezier(.3, 1.4, .5, 1) both; }
    html body .bk-frame .bk-icon-shake { animation: bkIcon .55s .15s cubic-bezier(.3, 1.4, .5, 1) both, bkShake .55s .75s ease-in-out; }
    html body .bk-frame .bk-draw { stroke-dasharray: 60; animation: bkDraw .45s .45s ease-out both; }
    html body .bk-frame .bk-title { margin: 0; font-family: 'Source Serif 4', serif; font-weight: 800; font-size: 22px; line-height: 1.15; color: #0c2750; }
    html body .bk-frame .bk-title small { display: block; margin-top: 4px; font-family: 'IBM Plex Sans', sans-serif; font-size: 13px; font-weight: 600; color: #5b6b85; }
    html body .bk-frame > .bk-inner > .bk-line { display: block; width: 96px; height: 3px; flex: none; border-radius: 2px; background: #d9a93a; animation: bkGrow .5s .4s ease-out both; }
    html body .bk-frame .bk-info { display: flex; gap: 12px; align-items: center; width: 100%; box-sizing: border-box; margin: 0; padding: 8px 12px; border: 0; border-radius: 11px; background: #e9eff9; color: #14223b; font-size: 13px; line-height: 1.45; text-align: left; }
    html body .bk-frame .bk-info > svg { flex: none; width: 22px; height: 22px; color: #0c2750; }
    html body .bk-frame .bk-info p { margin: 0; color: inherit; font-size: inherit; line-height: inherit; text-align: left; }
    html body .bk-frame .bk-info.is-warn { background: #fdeeee; }
    html body .bk-frame .bk-info.is-warn > svg { color: #c62828; }
    html body .bk-frame .bk-sub { margin: 0; color: #5b6b85; font-size: 12.5px; line-height: 1.5; }
    html body .bk-frame .bk-btns { display: flex; gap: 10px; width: 100%; margin: 4px 0 0; padding: 0; border: 0; }
    html body .bk-frame .bk-btns.is-stacked { flex-direction: column; gap: 8px; }
    html body .bk-frame .bk-btn1,
    html body .bk-frame .bk-btn2 {
        flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 9px; box-sizing: border-box;
        min-height: 40px; margin: 0; padding: 0 12px; border-radius: 10px; font: inherit; font-size: 13.5px; font-weight: 700;
        text-decoration: none; white-space: nowrap; cursor: pointer; transition: transform .15s ease, filter .15s ease;
    }
    html body .bk-frame .bk-btn1 > svg,
    html body .bk-frame .bk-btn2 > svg { flex: none; width: 18px; height: 18px; }
    html body .bk-frame .bk-btn1:hover,
    html body .bk-frame .bk-btn2:hover { transform: translateY(-1px); filter: brightness(1.06); }
    html body .bk-frame .bk-btn2 { background: #ffffff; color: #0c2750; border: 2px solid #0c2750; box-shadow: none; }
    html body .bk-frame .bk-btn1 { border: none; color: #ffffff; background: linear-gradient(180deg, #1d4a8c, #0c2750); box-shadow: 0 6px 14px rgba(12, 39, 80, .3); }
    html body .bk-frame .bk-btn1.is-danger { background: linear-gradient(180deg, #d84040, #a61b1b); box-shadow: 0 6px 14px rgba(166, 27, 27, .3); }
    html body .bk-frame .bk-btn1.is-success { background: linear-gradient(180deg, #24b165, #148a4c); box-shadow: 0 6px 14px rgba(20, 138, 76, .3); }
    html body .bk-frame .bk-btn1:disabled { opacity: .7; cursor: wait; }
    html body .bk-frame .bk-link { border: none; background: none; color: #5b6b85; font: inherit; font-size: 13px; font-weight: 600; cursor: pointer; padding: 4px; text-decoration: none; }
    html body .bk-frame .bk-link:hover { text-decoration: underline; }
    html body .bk-frame .bk-close { position: absolute; top: 12px; right: 12px; z-index: 4; width: 34px; height: 34px; display: grid; place-items: center; padding: 0; border: 0; border-radius: 50%; background: rgba(255, 255, 255, .85); color: #0c2750; cursor: pointer; }
    html body .bk-frame .bk-close svg { width: 18px; height: 18px; }

    /* Pop-ups with a form inside (cancel, reject) */
    html body .bk-frame > .bk-inner.is-form > :not(.bk-brand):not(.bk-iconwrap):not(.bk-title):not(.bk-line):not(.bk-sub) { align-self: stretch; text-align: left; margin-top: 0; margin-bottom: 0; }
    html body .bk-frame .bk-reasons { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; min-width: 0; margin: 0; padding: 0; border: 0; }
    html body .bk-frame .bk-reasons legend { margin: 0 0 6px; padding: 0; font-size: 13px; font-weight: 700; }
    html body .bk-frame .bk-reasons > label { margin: 0; padding: 5px 9px; border-radius: 9px; font-size: 12.5px; line-height: 1.35; }
    html body .bk-frame .bk-reasons > label.reason-option:not(:has(input:checked)) { background: #ffffff; }
    html body .bk-frame .bk-inner.is-form textarea { min-height: 40px; padding: 7px 10px; border-radius: 9px; font-size: 13px; resize: none; }
    html body .bk-frame > .bk-inner.is-form > .cancel-counter { text-align: right !important; margin-top: -4px !important; }
    html body .bk-frame .bk-summary { border-radius: 12px; background: #e9eff9; border: 0; }
    html body .bk-frame .bk-reasons > label.reject-reason { display: flex; padding: 0; background: none; }
    html body .bk-frame .reject-reason > span { display: flex; width: 100%; box-sizing: border-box; min-height: 30px; padding: 5px 9px; border-radius: 9px; font-size: 12.5px; }
    html body .bk-frame .reject-reason > input:not(:checked) + span { background: #ffffff; }
    html body .bk-frame .clash-row { grid-template-columns: 100px 1fr; }
    html body .bk-frame .clash-bar { font-size: 10.5px; }
    html body .bk-frame .bk-bar { transform-origin: left; animation: bkGrow .6s .5s cubic-bezier(.2, .8, .2, 1) both; }

    /* Inline alerts: white card, gold outline and a round icon badge */
    html body div.alert.bk-alert-card,
    html body div.message.bk-alert-card {
        position: relative; display: flex; align-items: center; gap: 14px; padding: 14px 22px 14px 18px; border-radius: 16px;
        border: 2px solid #d9b45a; background: #ffffff; box-shadow: 0 10px 26px rgba(12, 39, 80, .16);
        color: #14223b; font-size: 15px; font-weight: 600; text-align: left;
        animation: bkDrop .5s cubic-bezier(.2, .9, .3, 1) both;
    }
    html body .bk-alert-card > .bk-badge { flex: none; width: 38px; height: 38px; border-radius: 50%; display: grid; place-items: center; color: #ffffff; font-size: 20px; font-weight: 800; }
    html body .bk-alert-card > .bk-badge.is-success { background: linear-gradient(180deg, #24b165, #148a4c); animation: bkIcon .55s .15s cubic-bezier(.3, 1.4, .5, 1) both; }
    html body .bk-alert-card > .bk-badge.is-error { background: linear-gradient(180deg, #e04848, #a61b1b); animation: bkIcon .55s .15s cubic-bezier(.3, 1.4, .5, 1) both, bkShake .55s .75s ease-in-out; }
    html body .bk-alert-card > .bk-badge svg { width: 20px; height: 20px; }
    html body .bk-alert-card > .bk-badge .bk-draw { stroke-dasharray: 60; animation: bkDraw .45s .45s ease-out both; }
    html body .bk-alert-card > .bk-alert-text { min-width: 0; flex: 1; }
    html body .bk-alert-card > .bk-alert-text p,
    html body .bk-alert-card > .bk-alert-text ul { margin: 0; }

    @media (max-width: 520px) {
        html body .bk-frame > .bk-inner { padding: 18px 20px; }
        html body .bk-frame .bk-btns:not(.is-stacked) { flex-direction: column; }
    }

    @if ($popupDark)
        html body .bk-frame,
        html body div.alert.bk-alert-card,
        html body div.message.bk-alert-card { background: linear-gradient(160deg, #1d3160, #101d3d); color: #e2e9f7; box-shadow: 0 26px 60px rgba(0, 0, 0, .45), inset 0 0 0 4px rgba(255, 255, 255, .04); }
        html body div.alert.bk-alert-card,
        html body div.message.bk-alert-card { color: #ffffff; box-shadow: 0 10px 26px rgba(0, 0, 0, .35); }
        html body .bk-frame .bk-word,
        html body .bk-frame .bk-title { color: #ffffff; }
        html body .bk-frame .bk-title small { color: #c3cde0; }
        html body .bk-frame .bk-navy { fill: #2c4f93; }
        html body .bk-frame .bk-info { background: rgba(255, 255, 255, .08); color: #e2e9f7; }
        html body .bk-frame .bk-info > svg { color: #f5c542; }
        html body .bk-frame .bk-info.is-warn { background: rgba(255, 107, 107, .14); }
        html body .bk-frame .bk-info.is-warn > svg { color: #ff8f8f; }
        html body .bk-frame .bk-sub,
        html body .bk-frame .bk-link { color: #c3cde0; }
        html body .bk-frame .bk-btn2 { background: rgba(255, 255, 255, .06) !important; color: #ffffff !important; border-color: rgba(255, 255, 255, .55) !important; }
        html body .bk-frame .bk-btn1:not(.is-danger):not(.is-success) { background: linear-gradient(180deg, #3b7be0, #1d4a8c); box-shadow: 0 6px 16px rgba(59, 123, 224, .35); }
        html body .bk-frame .bk-darkfill { fill: #2f6fd6; }
        html body .bk-frame .bk-icon { filter: drop-shadow(0 0 12px rgba(255, 255, 255, .22)); }
        html body .bk-frame .bk-close { background: rgba(255, 255, 255, .12); color: #ffffff; }
        html body .bk-frame .bk-reasons > label.reason-option:not(:has(input:checked)),
        html body .bk-frame .bk-inner.is-form textarea { background: rgba(255, 255, 255, .06); border-color: rgba(255, 255, 255, .25); color: #e2e9f7; }
        html body .bk-frame .bk-reasons legend,
        html body .bk-frame .bk-inner.is-form label { color: #e2e9f7; }
        html body .bk-frame > .bk-inner.is-form > .cancel-counter { text-align: right !important; margin-top: -4px !important; }
    html body .bk-frame .bk-summary { background: rgba(255, 255, 255, .08); }
        html body .bk-frame .reject-reason > input:not(:checked) + span { background: rgba(255, 255, 255, .06); border-color: rgba(255, 255, 255, .25); color: #e2e9f7; }
        html body .bk-frame .bk-bar-navy { background: #6fa3ff !important; color: #0c2750; }
        html body .bk-frame .bk-overlap { color: #ff8f8f !important; }
        html body .bk-frame .bk-sub strong { color: #ffffff; }
    @endif

    @media (prefers-reduced-motion: reduce) {
        html body .bk-backdrop, html body .bk-backdrop *, html body .bk-backdrop *::before, html body .bk-backdrop *::after,
        html body .bk-alert-card, html body .bk-alert-card *, html body .bk-alert-card::before, html body .bk-alert-card::after { animation: none !important; }
    }
</style>
<script>
    /**
     * Shared pop-up helpers: BookifyPopup.play(kind) plays a short tone
     * (success, info, warning, error, close) and BookifyPopup.hide(backdrop, done)
     * runs the closing animation before calling done().
     */
    window.BookifyPopup = window.BookifyPopup || (function () {
        let audioContext = null;

        function play(kind) {
            try {
                const AudioContextClass = window.AudioContext || window.webkitAudioContext;

                if (!AudioContextClass) {
                    return;
                }

                audioContext = audioContext || new AudioContextClass();

                if (audioContext.state === 'suspended') {
                    audioContext.resume().catch(() => {});
                }

                const start = audioContext.currentTime + 0.02;
                const tone = (frequency, at, duration, type, volume, slideTo) => {
                    const oscillator = audioContext.createOscillator();
                    const gain = audioContext.createGain();

                    oscillator.type = type;
                    oscillator.frequency.setValueAtTime(frequency, start + at);

                    if (slideTo) {
                        oscillator.frequency.exponentialRampToValueAtTime(slideTo, start + at + duration);
                    }

                    gain.gain.setValueAtTime(0.0001, start + at);
                    gain.gain.exponentialRampToValueAtTime(volume, start + at + 0.015);
                    gain.gain.exponentialRampToValueAtTime(0.0001, start + at + duration);
                    oscillator.connect(gain);
                    gain.connect(audioContext.destination);
                    oscillator.start(start + at);
                    oscillator.stop(start + at + duration + 0.05);
                };
                const sounds = {
                    success: () => { tone(1046.5, 0, 0.35, 'sine', 0.18); tone(1568, 0.11, 0.5, 'sine', 0.16); tone(2093, 0.22, 0.45, 'sine', 0.06); },
                    info: () => { tone(784, 0, 0.18, 'triangle', 0.14, 1046.5); tone(1318.5, 0.1, 0.3, 'sine', 0.08); },
                    warning: () => { tone(880, 0, 0.22, 'triangle', 0.15); tone(659.3, 0.14, 0.38, 'triangle', 0.15); },
                    error: () => { tone(311, 0, 0.16, 'square', 0.05); tone(277, 0.17, 0.26, 'square', 0.05); },
                    close: () => { tone(660, 0, 0.09, 'sine', 0.07, 440); },
                };

                (sounds[kind] || sounds.info)();
            } catch (error) {
                audioContext = null;
            }
        }

        function hide(backdrop, done) {
            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            play('close');

            if (!backdrop || reducedMotion) {
                done();

                return;
            }

            backdrop.classList.add('is-closing');
            setTimeout(() => {
                backdrop.classList.remove('is-closing');
                done();
            }, 220);
        }

        const successBadge = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path class="bk-draw" d="M5 12.5l4.5 4.5L19 7.5"/></svg>';

        /**
         * Turns the page's success and error alerts into BOOKIFY alert cards:
         * a round badge in front, the old text symbol (✔ or ✉) dropped.
         */
        function decorateAlerts() {
            let firstKind = null;

            document.querySelectorAll('div.alert.success, div.alert.error, div.message[data-bk-alert]').forEach(alert => {
                if (alert.classList.contains('bk-alert-card')) {
                    return;
                }

                const isError = alert.classList.contains('error') || alert.dataset.bkAlert === 'error';
                const text = document.createElement('div');
                const badge = document.createElement('span');

                text.className = 'bk-alert-text';

                while (alert.firstChild) {
                    text.appendChild(alert.firstChild);
                }

                const firstText = text.firstChild && text.firstChild.nodeType === Node.TEXT_NODE ? text.firstChild : null;

                if (firstText) {
                    firstText.textContent = firstText.textContent.replace(/^\s*[✔✉]\s*/u, '');
                }

                badge.className = 'bk-badge ' + (isError ? 'is-error' : 'is-success');
                badge.setAttribute('aria-hidden', 'true');

                if (isError) {
                    badge.textContent = '!';
                } else {
                    badge.innerHTML = successBadge;
                }

                if (alert.dataset.bkAlert) {
                    alert.removeAttribute('style');
                }

                alert.classList.add('bk-alert-card');
                alert.append(badge, text);
                firstKind = firstKind || (isError ? 'error' : 'success');
            });

            if (firstKind && !document.querySelector('.bk-backdrop:not([hidden])')) {
                play(firstKind);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', decorateAlerts);
        } else {
            decorateAlerts();
        }

        return { play, hide };
    })();
</script>
