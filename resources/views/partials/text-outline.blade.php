{{--
    Thin black outline around light text (white, pale gold, light green...) and around
    small plain grey or near-black text that sits straight on the page photo (such as a
    facility description) so both stay sharp. Text inside boxes and cards keeps its
    plain look, and coloured dark text (blue, green, red...) is left alone, because a
    black edge makes those letters look black. The letter colour does not change: the outline
    is drawn under the fill. Large headings and printed pages keep their plain look.
    Usage: @include('partials.text-outline')
--}}
<style>
    html body [data-light-text],
    html body [data-plain-text] {
        -webkit-text-stroke: .35px #000000;
        paint-order: stroke fill;
    }

    html body h1[data-light-text],
    html body h2[data-light-text],
    html body h3[data-light-text],
    html body h1[data-plain-text],
    html body h2[data-plain-text],
    html body h3[data-plain-text] {
        -webkit-text-stroke: 0;
    }

    @media print {
        html body [data-light-text],
        html body [data-plain-text] {
            -webkit-text-stroke: 0;
        }
    }
</style>
<script>
    /*
     * Marks every element whose own text is light, or small plain grey / near-black text
     * that is not inside a box, so only that text gets the outline.
     * Runs again for content added later, such as pop-ups and live counters.
     */
    (function () {
        if (window.BookifyTextOutline) {
            return;
        }

        window.BookifyTextOutline = true;

        const LIGHT_ENOUGH = 0.45;
        const PLAIN_SPREAD = 45;
        const SMALL_TEXT_PX = 16;
        const SKIPPED_TAGS = new Set(['STYLE', 'SCRIPT', 'NOSCRIPT', 'TEMPLATE']);

        function channels(colour) {
            const parts = colour.match(/[\d.]+/g);

            return parts && parts.length >= 3 ? parts.slice(0, 3).map(Number) : null;
        }

        function luminance(parts) {
            if (!parts) {
                return 0;
            }

            const channel = value => {
                const c = value / 255;

                return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
            };

            return 0.2126 * channel(parts[0]) + 0.7152 * channel(parts[1]) + 0.0722 * channel(parts[2]);
        }

        function isPlain(parts) {
            return parts !== null && Math.max(...parts) - Math.min(...parts) <= PLAIN_SPREAD;
        }

        function drawsBox(style) {
            const background = channels(style.backgroundColor);
            const alpha = style.backgroundColor.startsWith('rgba') ? parseFloat(style.backgroundColor.split(',')[3]) : 1;

            return (background !== null && alpha > 0.05)
                || style.backgroundImage !== 'none'
                || (style.backdropFilter && style.backdropFilter !== 'none');
        }

        function isInsideBox(element) {
            for (let current = element; current && current !== document.body; current = current.parentElement) {
                if (drawsBox(getComputedStyle(current))) {
                    return true;
                }
            }

            return false;
        }

        function hasOwnText(element) {
            for (const node of element.childNodes) {
                if (node.nodeType === Node.TEXT_NODE && node.textContent.trim() !== '') {
                    return true;
                }
            }

            return false;
        }

        function mark(root) {
            const elements = root.querySelectorAll ? [root, ...root.querySelectorAll('*')] : [];

            elements.forEach(element => {
                if (!(element instanceof HTMLElement) || SKIPPED_TAGS.has(element.tagName) || !hasOwnText(element)) {
                    return;
                }

                const style = getComputedStyle(element);
                const parts = channels(style.color);
                const isLight = luminance(parts) >= LIGHT_ENOUGH;
                const isSmallPlainOnPhoto = !isLight
                    && isPlain(parts)
                    && parseFloat(style.fontSize) <= SMALL_TEXT_PX
                    && !isInsideBox(element);

                element.toggleAttribute('data-light-text', isLight);
                element.toggleAttribute('data-plain-text', isSmallPlainOnPhoto);
            });
        }

        function start() {
            mark(document.body);

            const pending = new Set();

            new MutationObserver(records => {
                records.forEach(record => {
                    record.addedNodes.forEach(node => {
                        pending.add(node.nodeType === Node.ELEMENT_NODE ? node : node.parentElement);
                    });

                    if (record.type === 'characterData') {
                        pending.add(record.target.parentElement);
                    }
                });

                if (pending.size === 0) {
                    return;
                }

                requestAnimationFrame(() => {
                    pending.forEach(element => element && element.isConnected && mark(element));
                    pending.clear();
                });
            }).observe(document.body, { childList: true, subtree: true, characterData: true });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', start);
        } else {
            start();
        }
    })();
</script>
