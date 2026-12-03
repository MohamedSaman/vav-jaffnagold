<script>
    const LABEL_ADJ_STORAGE_KEY = 'jg_zebra_zd230_print_adj_v2';
    const LEGACY_ADJ_STORAGE_KEY = 'jg_zebra_zd230_print_adj_v1';

    const LABEL_SETTINGS = {
        width:       {{ $labelSettings['label_width'] ?? 48 }},
        height:      {{ $labelSettings['label_height'] ?? 12 }},
        padding:     {{ $labelSettings['label_padding'] ?? 1 }},
        textWidth:   {{ $labelSettings['label_text_width'] ?? 24 }},
        tailWidth:   {{ $labelSettings['label_tail_width'] ?? 22 }},
        tailHeight:  {{ $labelSettings['label_tail_height'] ?? 4 }},
        fontFamily:  '{{ addslashes($labelSettings['label_font_family'] ?? 'Courier New') }}',
        fontShop:    {{ $labelSettings['label_font_shop'] ?? 6 }},
        fontPrice:   {{ $labelSettings['label_font_price'] ?? 8 }},
        fontBarcode: {{ $labelSettings['label_font_barcode'] ?? 5 }},
        qrSize:      {{ $labelSettings['label_qr_size'] ?? 11 }},
        barcodeType: '{{ addslashes($labelSettings['label_barcode_type'] ?? 'datamatrix') }}',
        showShop:        {{ ($labelSettings['label_show_shop'] ?? true) ? 'true' : 'false' }},
        showBarcodeText: {{ ($labelSettings['label_show_barcode_text'] ?? true) ? 'true' : 'false' }},
        showQR:          {{ ($labelSettings['label_show_qr'] ?? true) ? 'true' : 'false' }},
        offsetY:     {{ $labelSettings['label_print_offset_y'] ?? 1.25 }},
        offsetX:     {{ $labelSettings['label_print_offset_x'] ?? 0 }},
        textScale:   {{ $labelSettings['label_print_text_scale'] ?? 88 }},
        lineGap:     {{ $labelSettings['label_print_line_gap'] ?? 0.80 }},
        codeSize:    {{ $labelSettings['label_print_code_size'] ?? 7.5 }},
        codeOffsetX: {{ $labelSettings['label_print_code_offset_x'] ?? 0 }},
        bodyWidth:   {{ $labelSettings['label_print_body_width'] ?? ($labelSettings['label_width'] ?? 48) }},
        fontStyle:   '{{ addslashes($labelSettings['label_print_font_style'] ?? 'zebra_monoline') }}',
        fontWeight:  {{ $labelSettings['label_print_font_weight'] ?? 1.15 }},
        charGap:     {{ $labelSettings['label_print_char_gap'] ?? 0.22 }},
        textBold:    {{ !empty($labelSettings['label_print_text_bold']) ? 'true' : 'false' }},
        qrStyle:     '{{ addslashes($labelSettings['label_print_qr_style'] ?? ($labelSettings['label_barcode_type'] ?? 'datamatrix')) }}',
        qrDarkness:  {{ $labelSettings['label_print_qr_darkness'] ?? 82 }},
        hasSavedAdj: {{ !empty($labelSettings['label_print_has_saved']) ? 'true' : 'false' }}
    };

    function loadPrintSettings() {
        const merged = Object.assign({}, LABEL_SETTINGS);
        try {
            const raw = localStorage.getItem(LABEL_ADJ_STORAGE_KEY) || localStorage.getItem(LEGACY_ADJ_STORAGE_KEY);
            if (raw) {
                const cached = JSON.parse(raw);
                if (cached && typeof cached === 'object' && (!merged.hasSavedAdj || cached._localUpdated)) {
                    const numKeys = ['offsetY', 'offsetX', 'textScale', 'lineGap', 'codeSize', 'codeOffsetX', 'bodyWidth', 'fontWeight', 'charGap', 'qrDarkness'];
                    numKeys.forEach(function(k) {
                        if (cached[k] !== undefined && Number.isFinite(Number(cached[k]))) {
                            merged[k] = Number(cached[k]);
                        }
                    });
                    if (typeof cached.fontStyle === 'string' && cached.fontStyle) {
                        merged.fontStyle = cached.fontStyle;
                    }
                    if (typeof cached.qrStyle === 'string' && cached.qrStyle) {
                        merged.qrStyle = cached.qrStyle;
                    }
                    if (typeof cached.textBold === 'boolean') {
                        merged.textBold = cached.textBold;
                    }
                }
            }
        } catch (e) {}
        return merged;
    }

    window.__saveZebraPrintAdjustments = function(adj) {
        if (!adj || typeof adj !== 'object') return;
        Object.assign(LABEL_SETTINGS, {
            offsetY:     Number(adj.offsetY),
            offsetX:     Number(adj.offsetX),
            textScale:   Number(adj.textScale),
            lineGap:     Number(adj.lineGap),
            codeSize:    Number(adj.codeSize),
            codeOffsetX: Number(adj.codeOffsetX),
            bodyWidth:   Number(adj.bodyWidth),
            fontStyle:   String(adj.fontStyle || 'zebra_monoline'),
            fontWeight:  Number(adj.fontWeight),
            charGap:     Number(adj.charGap),
            textBold:    Boolean(adj.textBold),
            qrStyle:     String(adj.qrStyle || 'datamatrix'),
            qrDarkness:  Number(adj.qrDarkness ?? 82),
            hasSavedAdj: true
        });
        try {
            localStorage.setItem(LABEL_ADJ_STORAGE_KEY, JSON.stringify(Object.assign({}, adj, { _localUpdated: true })));
        } catch (e) {}

        try {
            const rootEl = document.querySelector('.barcode-print-page')?.closest('[wire\\:id]')
                || document.querySelector('[wire\\:id]');
            const wireComp = (rootEl && window.Livewire) ? window.Livewire.find(rootEl.getAttribute('wire:id')) : null;
            if (wireComp) {
                wireComp.call('savePrintWindowAdjustments', {
                    label_print_offset_y:      Number(adj.offsetY),
                    label_print_offset_x:      Number(adj.offsetX),
                    label_print_text_scale:    Number(adj.textScale),
                    label_print_line_gap:      Number(adj.lineGap),
                    label_print_code_size:     Number(adj.codeSize),
                    label_print_code_offset_x: Number(adj.codeOffsetX),
                    label_print_body_width:    Number(adj.bodyWidth),
                    label_print_font_style:    String(adj.fontStyle || 'zebra_monoline'),
                    label_print_font_weight:   Number(adj.fontWeight),
                    label_print_char_gap:      Number(adj.charGap),
                    label_print_text_bold:     Boolean(adj.textBold),
                    label_print_qr_style:      String(adj.qrStyle || 'datamatrix'),
                    label_print_qr_darkness:   Number(adj.qrDarkness ?? 82)
                });
            }
        } catch (err) {
            console.error('Failed to persist print adjustments:', err);
        }
    };

    function renderBarcodeToCanvas(target, text, type) {
        if (!text || typeof bwipjs === 'undefined') return;
        const canvas = typeof target === 'string' ? document.getElementById(target) : target;
        if (!canvas) return;

        let bcid = 'datamatrix';
        const opts = { text: text, scale: 3, padding: 0 };
        if (type === 'qrcode_l') {
            bcid = 'qrcode';
            opts.eclevel = 'L';
        } else if (type === 'qrcode_m') {
            bcid = 'qrcode';
            opts.eclevel = 'M';
        } else if (type === 'code128') {
            bcid = 'code128';
            opts.height = 10;
            opts.includetext = false;
        }
        opts.bcid = bcid;

        try {
            bwipjs.toCanvas(canvas, opts);
        } catch (e) {
            console.error('bwipjs render error:', e);
        }
    }

    // ─── Zebra ZD230 (203 dpi) Multi-Font Label Engine ────────────────────────
    const ZEBRA_DPI = 203;
    const LABEL_WIDTH_IN = 2.902;
    const LABEL_HEIGHT_IN = 0.5;
    const LABEL_VIEWBOX_W = LABEL_WIDTH_IN * ZEBRA_DPI;  // 589.106 dots
    const LABEL_VIEWBOX_H = LABEL_HEIGHT_IN * ZEBRA_DPI; // 101.5 dots
    const DOTS_PER_MM = ZEBRA_DPI / 25.4;                // ~7.9921 dots/mm
    const BASE_CAP_DOTS = 16;

    const LABEL_FONT_STYLES = [
        { id: 'zebra_monoline', label: '1. Zebra Clean Monoline (Open 0 - Sharpest)',      kind: 'stroke', slashedZero: false },
        { id: 'zebra_slashed',  label: '2. Zebra Technical Mono (Slashed 0 - Crisp)',      kind: 'stroke', slashedZero: true  },
        { id: 'verdana_clear',  label: '3. Verdana Wide Clear (Open Digits - Very Clear)', kind: 'native', family: 'Verdana, Geneva, sans-serif' },
        { id: 'consolas_mono',  label: '4. Consolas / Menlo Mono (Clean Label Code)',      kind: 'native', family: 'Consolas, Menlo, "SF Mono", "Liberation Mono", monospace' },
        { id: 'arial_clean',    label: '5. Arial / Helvetica Clean Sans (Classic Tag)',    kind: 'native', family: 'Arial, "Helvetica Neue", Helvetica, sans-serif' },
        { id: 'tahoma_compact', label: '6. Tahoma Compact Clear (Narrow Open Sans)',       kind: 'native', family: 'Tahoma, "Trebuchet MS", sans-serif' },
        { id: 'ocr_scanner',    label: '7. OCR / Lucida Scanner Mono (Technical)',         kind: 'native', family: '"OCR-B", "OCR A Std", "Lucida Console", Monaco, monospace' },
        { id: 'zebra_dot_thin', label: '8. Zebra Font A Thin (1-Dot Pixel Matrix)',        kind: 'dot5x9' },
        { id: 'zebra_dot_bold', label: '9. Zebra Bold Matrix (2-Dot Heavy - Open 0)',      kind: 'dot10x16' }
    ];

    const LABEL_QR_STYLES = [
        { id: 'datamatrix',            label: '1. Data Matrix Square (14x14 - Clear & Compact)' },
        { id: 'datamatrixrectangular', label: '2. Data Matrix Wide (8x18 - Giant Dots · Best 15+ Continuous)' },
        { id: 'qrcode_l',              label: '3. QR Code Bold (Level L · 21x21 · Phone + Scanner)' },
        { id: 'qrcode_m',              label: '4. QR Code Standard (Level M · High Error Recovery)' },
        { id: 'aztec',                 label: '5. Aztec Compact (15x15 · Large Dots · Center Target)' },
        { id: 'code128',               label: '6. Code 128 (1D Linear Barcode)' }
    ];

    // Geometric single-stroke centerline vector glyphs on an 8 x 14 grid (cap y: 0.5..13.5)
    const MONOLINE_PATHS = {
        '0': 'M2.5 0.5H5.5L7.2 2.3V11.7L5.5 13.5H2.5L0.8 11.7V2.3Z',
        '1': 'M1.8 3L4.2 0.5V13.5M1.5 13.5H6.8',
        '2': 'M1 3.1L2.6 0.5H5.6L7.2 2.3V4.7L0.8 13.5H7.3',
        '3': 'M1 2.3L2.5 0.5H5.6L7.1 2.2V5.2L5.4 6.8H3M5.4 6.8L7.2 8.5V11.6L5.5 13.5H2.4L0.8 11.5',
        '4': 'M5.6 13.5V0.5L0.7 9.2H7.5',
        '5': 'M6.9 0.5H1.2V6.3H5.4L7.2 8.1V11.6L5.4 13.5H2.2L0.8 11.6',
        '6': 'M6.6 2L5.2 0.5H2.6L0.9 2.5V11.6L2.6 13.5H5.5L7.2 11.6V8.4L5.5 6.7H0.9',
        '7': 'M0.8 0.5H7.2L2.8 13.5',
        '8': 'M2.6 0.5H5.4L7 2.1V5.1L5.4 6.7H2.6L1 5.1V2.1ZM2.6 6.7L0.8 8.4V11.7L2.5 13.5H5.5L7.2 11.7V8.4L5.4 6.7',
        '9': 'M1.4 12L2.8 13.5H5.4L7.1 11.5V2.4L5.4 0.5H2.5L0.8 2.4V5.6L2.5 7.3H7.1',
        'A': 'M0.8 13.5L4 0.5L7.2 13.5M1.8 9.2H6.2',
        'B': 'M1 0.5H5.3L7 2.1V5.1L5.3 6.7H1M5.3 6.7L7.2 8.4V11.8L5.4 13.5H1V0.5',
        'C': 'M7.1 2.6L5.5 0.5H2.5L0.8 2.5V11.5L2.5 13.5H5.5L7.1 11.4',
        'D': 'M1 0.5H4.8L7.2 2.9V11.1L4.8 13.5H1Z',
        'E': 'M7 0.5H1V13.5H7M1 6.8H5.8',
        'F': 'M7 0.5H1V13.5M1 6.8H5.8',
        'G': 'M7 2.5L5.4 0.5H2.5L0.8 2.5V11.5L2.5 13.5H5.6L7.2 11.6V7.2H4.2',
        'H': 'M1 0.5V13.5M7 0.5V13.5M1 6.8H7',
        'I': 'M1.8 0.5H6.2M4 0.5V13.5M1.8 13.5H6.2',
        'J': 'M2.2 0.5H6.8M5.4 0.5V11.4L3.8 13.5H2L0.8 11.8',
        'K': 'M1 0.5V13.5M7 0.5L1 7.2M3.2 5L7.2 13.5',
        'L': 'M1 0.5V13.5H7.2',
        'M': 'M0.8 13.5V0.5L4 7.8L7.2 0.5V13.5',
        'N': 'M1 13.5V0.5L7 13.5V0.5',
        'O': 'M2.5 0.5H5.5L7.2 2.3V11.7L5.5 13.5H2.5L0.8 11.7V2.3Z',
        'P': 'M1 13.5V0.5H5.4L7.2 2.2V5.4L5.4 7.2H1',
        'Q': 'M2.5 0.5H5.5L7.2 2.3V11.7L5.5 13.5H2.5L0.8 11.7V2.3ZM4.6 10.2L7.5 13.8',
        'R': 'M1 13.5V0.5H5.4L7.2 2.2V5.2L5.4 7H1M4.4 7L7.2 13.5',
        'S': 'M7 2.4L5.4 0.5H2.4L0.9 2.1V4.8L2.4 6.4L5.6 7.4L7.2 9V11.8L5.4 13.5H2.3L0.8 11.6',
        'T': 'M0.6 0.5H7.4M4 0.5V13.5',
        'U': 'M1 0.5V11.6L2.6 13.5H5.4L7 11.6V0.5',
        'V': 'M0.8 0.5L4 13.5L7.2 0.5',
        'W': 'M0.6 0.5L2.2 13.5L4 6.2L5.8 13.5L7.4 0.5',
        'X': 'M0.8 0.5L7.2 13.5M7.2 0.5L0.8 13.5',
        'Y': 'M0.8 0.5L4 7V13.5M7.2 0.5L4 7',
        'Z': 'M0.8 0.5H7.2L0.8 13.5H7.2',
        'a': 'M1.4 5.5L2.6 4.2H5.4L6.8 5.6V13.5M6.8 8.6H2.6L1 10V12.1L2.5 13.5H5.5L6.8 12.1',
        'b': 'M1.2 0.5V13.5M1.2 6L2.7 4.2H5.4L7 5.9V11.8L5.4 13.5H2.7L1.2 11.8',
        'c': 'M6.8 5.8L5.4 4.2H2.6L1 5.9V11.8L2.6 13.5H5.4L6.8 11.9',
        'd': 'M6.8 0.5V13.5M6.8 6L5.3 4.2H2.6L1 5.9V11.8L2.6 13.5H5.3L6.8 11.8',
        'e': 'M1 8.8H7V6L5.4 4.2H2.6L1 6V11.8L2.6 13.5H5.6L6.9 12',
        'f': 'M6.2 1.2L5 0.5H3.5L2.4 1.8V13.5M1 5H5.8',
        'g': 'M6.8 4.2V14.2L5.3 15.8H2.4L1.1 14.6M6.8 6L5.3 4.2H2.6L1 5.9V11.5L2.6 13.2H5.3L6.8 11.5',
        'h': 'M1.2 0.5V13.5M1.2 6.2L2.8 4.2H5.4L6.8 5.8V13.5',
        'i': 'M4 0.8V2.2M2.2 4.2H4V13.5M2 13.5H6',
        'j': 'M5 0.8V2.2M3.2 4.2H5V14.2L3.6 15.8H1.8L0.9 14.6',
        'k': 'M1.2 0.5V13.5M6.6 4.2L1.2 9.4M3.2 7.5L6.8 13.5',
        'l': 'M2.4 0.5H4.2V13.5M2 13.5H6.2',
        'm': 'M0.8 13.5V4.2M0.8 5.8L2 4.2H3.2L4 5.6V13.5M4 5.8L5.2 4.2H6.4L7.2 5.8V13.5',
        'n': 'M1.2 13.5V4.2M1.2 6L2.8 4.2H5.4L6.8 5.8V13.5',
        'o': 'M2.6 4.2H5.4L7 5.9V11.8L5.4 13.5H2.6L1 11.8V5.9Z',
        'p': 'M1.2 4.2V15.8M1.2 6L2.7 4.2H5.4L7 5.9V11.5L5.4 13.2H2.7L1.2 11.5',
        'q': 'M6.8 4.2V15.8M6.8 6L5.3 4.2H2.6L1 5.9V11.5L2.6 13.2H5.3L6.8 11.5',
        'r': 'M1.4 13.5V4.2M1.4 6.4L3 4.2H5.6L6.8 5.4',
        's': 'M6.6 5.6L5.2 4.2H2.4L1 5.6V7.5L2.4 8.6L5.6 9.3L7 10.6V12.1L5.4 13.5H2.2L0.9 12.1',
        't': 'M3.6 1.2V12L4.8 13.5H6.4M1.4 4.4H6.2',
        'u': 'M1.2 4.2V11.8L2.6 13.5H5.2L6.8 11.6M6.8 4.2V13.5',
        'v': 'M1 4.2L4 13.5L7 4.2',
        'w': 'M0.6 4.2L2.1 13.5L4 7.2L5.9 13.5L7.4 4.2',
        'x': 'M1.2 4.2L6.8 13.5M6.8 4.2L1.2 13.5',
        'y': 'M1 4.2L4 12.8M7 4.2L3.2 14.6L2 15.8H0.8',
        'z': 'M1.2 4.2H6.8L1.2 13.5H6.8',
        '.': 'M3.4 11.8H4.6V13.4H3.4Z',
        ',': 'M3.5 11.8H4.5V13.2L3.1 15.4',
        ':': 'M3.5 5H4.5V6.3H3.5ZM3.5 11.8H4.5V13.1H3.5Z',
        ';': 'M3.5 5H4.5V6.3H3.5ZM3.5 11.8H4.5V13.2L3.1 15.4',
        '-': 'M1.4 7.2H6.6',
        '_': 'M0.6 13.5H7.4',
        '/': 'M6.8 0.5L1.2 13.5',
        '\\': 'M1.2 0.5L6.8 13.5',
        '+': 'M4 3.8V10.6M1 7.2H7',
        '#': 'M2.6 1V13M5.4 1V13M0.8 5H7.2M0.8 9.2H7.2',
        '(': 'M5.4 0.5L2.6 4.2V9.8L5.4 13.5',
        ')': 'M2.6 0.5L5.4 4.2V9.8L2.6 13.5',
        '[': 'M5.4 0.5H2.2V13.5H5.4',
        ']': 'M2.6 0.5H5.8V13.5H2.6',
        '%': 'M1.2 1.2H3V3H1.2ZM6.8 0.8L1.2 13.2M5 11H6.8V12.8H5Z',
        '&': 'M6.8 13.5L1.6 5.2L1.4 2.4L2.8 0.5H4.8L6.2 2.2V4.2L1 8.8V11.8L2.8 13.5H5.2L7 10.6',
        '*': 'M4 2.8V9.6M1.2 4.5L6.8 7.9M6.8 4.5L1.2 7.9',
        '!': 'M4 0.5V9.5M3.5 12H4.5V13.4H3.5Z',
        '?': 'M1.2 2.6L2.8 0.5H5.4L7 2.4V4.8L4 7.4V9.6M3.5 12H4.5V13.4H3.5Z',
        '=': 'M1.2 5.2H6.8M1.2 9.2H6.8',
        '$': 'M6.6 2.6L5.2 1.2H2.6L1.1 2.8V4.8L2.6 6.3L5.4 7.3L6.9 8.9V11.2L5.3 12.8H2.4L1 11.2M4 0.2V13.8',
        "'": 'M4 0.5L3.4 3.6',
        '"': 'M2.6 0.5V3.6M5.4 0.5V3.6'
    };

    // 5x9 1-dot thin pixel font (Zebra Font A style: 9 rows of 5-bit numbers encoded as 2-hex-char pairs)
    const DOT_5X9 = {
        ' ': '000000000000000000',
        '0': '0e111111111111110e', '1': '040c1404040404041f', '2': '0e110102040810101f',
        '3': '0e11010e010101110e', '4': '02060a12121f020202', '5': '1f10101e010101110e',
        '6': '0608101e111111110e', '7': '1f0102020404080808', '8': '0e1111110e1111110e',
        '9': '0e1111110f0101020c', 'A': '040a11111f11111111', 'B': '1e11111e111111111e',
        'C': '0e111010101010110e', 'D': '1c121111111111121c', 'E': '1f10101e101010101f',
        'F': '1f10101e1010101010', 'G': '0e111010171111110f', 'H': '1111111f1111111111',
        'I': '0e040404040404040e', 'J': '07020202020212120c', 'K': '111214181814121111',
        'L': '10101010101010101f', 'M': '111b15151111111111', 'N': '111915151311111111',
        'O': '0e111111111111110e', 'P': '1e1111111e10101010', 'Q': '0e1111111115130e01',
        'R': '1e1111111e14121111', 'S': '0e11100c020101110e', 'T': '1f0404040404040404',
        'U': '11111111111111110e', 'V': '11111111110a0a0404', 'W': '111111111515150a0a',
        'X': '11110a04040a111111', 'Y': '11110a040404040404', 'Z': '1f010204040810101f',
        'a': '00000e010f1111130d', 'b': '10101e11111111111e', 'c': '00000e11101010110e',
        'd': '01010f11111111110f', 'e': '00000e111f1010110e', 'f': '0609081c0808080808',
        'g': '00000f1111110f010e', 'h': '10101e111111111111', 'i': '04000c04040404040e',
        'j': '02000602020202120c', 'k': '101012141818141211', 'l': '0c040404040404040e',
        'm': '00001a151515111111', 'n': '00001e111111111111', 'o': '00000e11111111110e',
        'p': '00001e1111111e1010', 'q': '00000f1111110f0101', 'r': '000016191010101010',
        's': '00000f100e0101111e', 't': '08081e080808080906', 'u': '00001111111111130d',
        'v': '00001111110a0a0404', 'w': '000011111515150a0a', 'x': '0000110a04040a1111',
        'y': '0000111111110f010e', 'z': '00001f02040810101f',
        '.': '000000000000000c0c', ',': '000000000000040408', ':': '00000c0c00000c0c00',
        '-': '000000001f00000000', '_': '00000000000000001f', '/': '010102040408101000',
        '+': '0004041f0404000000', '#': '0a0a1f0a0a1f0a0a00', '(': '020408080808080402',
        ')': '080402020202020408', '%': '191902040813130000', '&': '0c1214081512120d00',
        '!': '040404040404000404', '?': '0e1101020404000404'
    };

    // 10x16 2-dot bold matrix with open '0' so '.00' never clogs on thermal ribbon
    const DOT_10X16 = {
        " ":"000000000000000000000000000000000000000000000000", "0":"0fc1fe3033033033033033033033033033033033031fe0fc",
        "1":"0300700f01b00300300300300300300300300300301fe1fe", "2":"0fc1fe30300300300600c0180300600c01803003003ff3ff",
        "3":"0fc1fe30300300300607c07c0060030030030033031fe0fc", "4":"01c03c07c06c0cc18c18c30c30c3ff3ff00c00c00c00c00c",
        "5":"3ff3ff3003003003003fc3fe0030030030030033031fe0fc", "6":"07c0fe18330030030037c3fe3833033033033033031fe0fc",
        "7":"3ff3ff00300300600c00c018030030060060060060060060", "8":"0fc1fe3033033031860fc0fc1863033033033033031fe0fc",
        "9":"0fc1fe3033033033033071ff0fb0030030030033031fe0fc", "A":"0780fc1863033033033033ff3ff303303303303303303303",
        "B":"3fc3fe3033033033063fc3fc3063033033033033033fe3fc", "C":"0fc1fe3033003003003003003003003003003003031fe0fc",
        "D":"3f83fc3063033033033033033033033033033033063fc3f8", "E":"3ff3ff3003003003003fc3fc3003003003003003003ff3ff",
        "F":"3ff3ff3003003003003fc3fc300300300300300300300300", "G":"0fc1fe30330030030030031f31f3033033033033031fe0fc",
        "H":"3033033033033033033ff3ff303303303303303303303303", "I":"1fe1fe0300300300300300300300300300300300301fe1fe",
        "J":"07f07f00c00c00c00c00c00c00c00c00c30c30c30c1f80f0", "K":"30630c3183303603c03e03e037033031830c30c306303303",
        "L":"3003003003003003003003003003003003003003003ff3ff", "M":"3033873cf37b333333303303303303303303303303303303",
        "N":"3033833c33c336336333333331b31b30f30f307303303303", "O":"0fc1fe3033033033033033033033033033033033031fe0fc",
        "P":"3fc3fe3033033033033063fc3f8300300300300300300300", "Q":"0fc1fe30330330330330330330330331b30f3071871fe0fb",
        "R":"3fc3fe3033033033063fc3fc31830c30c306306303303303", "S":"0fc1fe3033001800f007c01e0060030030033033031fe0fc",
        "T":"3ff3ff030030030030030030030030030030030030030030", "U":"3033033033033033033033033033033033033033031fe0fc",
        "V":"3033033033033033033033031861860cc0cc078078030030", "W":"30330330330330330330330330330333333337b3cf387303",
        "X":"3033031861860cc0780300780780cc186186303303303303", "Y":"3033031861860cc078030030030030030030030030030030",
        "Z":"3ff3ff00300600c0180180300600600c01803003003ff3ff", "s":"0000000000000fc1fe3063001f807e0030033033031fe0fc",
        ".":"000000000000000000000000000000000000000070070070", ",":"0000000000000000000000000000000000000000700700300600c0",
        ":":"000000000000070070070000000000000000070070070000", "-":"0000000000000000000001fe1fe000000000000000000000",
        "/":"00300300600600c00c0180180300300600600c00c0180180", "+":"0000000000300300300303ff3ff030030030030000000000",
        "(":"01c0380600c00c01801801801801801800c00c006003801c", ")":"0e007001800c00c00600600600600600600c00c0180700e0"
    };

    function cleanLabelField(value) {
        return String(value ?? '').replace(/[\u00A0\r\n\t]+/g, ' ').trim();
    }

    function escapeLabelText(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(ch) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
        });
    }

    function clampNum(val, min, max, fallback) {
        const n = Number(val);
        if (!Number.isFinite(n)) return fallback;
        return Math.min(max, Math.max(min, n));
    }

    function booleanGridToPath(grid, originX, originY, dotW, dotH) {
        const numRows = grid.length;
        if (!numRows) return '';
        const numCols = grid[0].length;
        let active = new Map();
        const rects = [];

        for (let r = 0; r < numRows; r++) {
            const row = grid[r];
            const nextActive = new Map();
            let c = 0;
            while (c < numCols) {
                if (!row[c]) { c++; continue; }
                const start = c;
                while (c < numCols && row[c]) c++;
                const key = start + ':' + c;
                if (active.has(key)) {
                    const rect = active.get(key);
                    rect.rEnd = r + 1;
                    nextActive.set(key, rect);
                    active.delete(key);
                } else {
                    nextActive.set(key, { cStart: start, cEnd: c, rStart: r, rEnd: r + 1 });
                }
            }
            active.forEach(function(rect) { rects.push(rect); });
            active = nextActive;
        }
        active.forEach(function(rect) { rects.push(rect); });

        let d = '';
        for (let i = 0; i < rects.length; i++) {
            const rc = rects[i];
            const x = originX + rc.cStart * dotW;
            const y = originY + rc.rStart * dotH;
            const w = (rc.cEnd - rc.cStart) * dotW;
            const h = (rc.rEnd - rc.rStart) * dotH;
            d += 'M' + x + ' ' + y + 'h' + w + 'v' + h + 'h-' + w + 'Z';
        }
        return d;
    }

    function decodeHexBitmap(hex, width, hexPerRow) {
        const rowCount = Math.floor(hex.length / hexPerRow);
        const rows = new Array(rowCount);
        for (let r = 0; r < rowCount; r++) {
            const bits = parseInt(hex.slice(r * hexPerRow, (r + 1) * hexPerRow), 16);
            const row = new Array(width);
            for (let c = 0; c < width; c++) {
                row[c] = ((bits >> (width - 1 - c)) & 1) === 1;
            }
            rows[r] = row;
        }
        return rows;
    }

    let _textMeasureCtx = null;
    function measureNativeTextWidth(text, fontSpec) {
        try {
            if (!_textMeasureCtx && typeof document !== 'undefined') {
                const c = document.createElement('canvas');
                _textMeasureCtx = c.getContext ? c.getContext('2d') : null;
            }
            if (_textMeasureCtx) {
                _textMeasureCtx.font = fontSpec;
                const m = _textMeasureCtx.measureText(text);
                if (m && m.width > 0) return m.width;
            }
        } catch (e) {}
        return text.length * 10.5;
    }

    function findFontStyleDef(styleId) {
        for (let i = 0; i < LABEL_FONT_STYLES.length; i++) {
            if (LABEL_FONT_STYLES[i].id === styleId) return LABEL_FONT_STYLES[i];
        }
        return LABEL_FONT_STYLES[0];
    }

    // Unified multi-style single-line renderer returning { svg, widthDots }
    function renderStyledTextLine(text, x0, y0, scaleY, maxWidthDots, styleDef, fontWeightVal, charGapDots, isBold) {
        const clean = cleanLabelField(text);
        if (!clean) return { svg: '', widthDots: 0 };
        const len = clean.length;
        const capH = BASE_CAP_DOTS * scaleY;

        // 1) Geometric single-stroke monoline vector fonts (zebra_monoline / zebra_slashed)
        if (styleDef.kind === 'stroke') {
            const unitScale = capH / 14; // 14-unit design height -> capH dots
            const glyphAdvance = (8 * unitScale) + charGapDots;
            const naturalW = len * (8 * unitScale) + Math.max(0, len - 1) * charGapDots;
            const compressX = naturalW > maxWidthDots ? (maxWidthDots / naturalW) : 1;
            const effectiveWeight = isBold ? clampNum(fontWeightVal + 0.55, 0.8, 2.7, 1.70) : clampNum(fontWeightVal, 0.6, 2.6, 1.15);
            const sw = effectiveWeight / unitScale;

            let innerPaths = '';
            for (let i = 0; i < len; i++) {
                const ch = clean[i];
                if (ch === ' ') continue;
                let d = MONOLINE_PATHS[ch] || MONOLINE_PATHS[ch.toUpperCase()] || MONOLINE_PATHS['?'];
                if (ch === '0' && styleDef.slashedZero) {
                    d += 'M1.7 11.3L6.3 2.7';
                }
                const gx = (i * glyphAdvance) / unitScale;
                innerPaths += '<path transform="translate(' + gx.toFixed(2) + ' 0)" d="' + d + '"/>';
            }

            const finalW = Math.min(naturalW, maxWidthDots);
            const sx = unitScale * compressX;
            const svg = innerPaths
                ? '<g transform="translate(' + x0.toFixed(2) + ' ' + y0.toFixed(2) + ') scale(' + sx.toFixed(4) + ' ' + unitScale.toFixed(4) + ')" fill="none" stroke="#000" stroke-width="' + sw.toFixed(3) + '" stroke-linecap="butt" stroke-linejoin="round" shape-rendering="geometricPrecision">' + innerPaths + '</g>'
                : '';
            return { svg: svg, widthDots: finalW };
        }

        // 2) Native TrueType / system vector fonts inside SVG
        if (styleDef.kind === 'native') {
            const fontSizeDots = capH / 0.72;
            const baseCssWeight = fontWeightVal <= 0.85 ? 400 : (fontWeightVal <= 1.15 ? 500 : (fontWeightVal <= 1.45 ? 600 : (fontWeightVal <= 1.85 ? 700 : 800)));
            const cssWeight = isBold ? Math.max(700, baseCssWeight + 200 <= 900 ? baseCssWeight + 200 : 800) : baseCssWeight;
            const boldStrokeNum = (isBold ? 0.35 : 0) + (fontWeightVal > 2.05 ? (fontWeightVal - 2.0) * 0.6 : 0);
            const extraStroke = boldStrokeNum > 0 ? boldStrokeNum.toFixed(2) : '0';
            const rawMeasured = measureNativeTextWidth(clean, cssWeight + ' ' + fontSizeDots.toFixed(2) + 'px ' + styleDef.family);
            const naturalW = rawMeasured + Math.max(0, len - 1) * charGapDots;
            const finalW = Math.min(naturalW, maxWidthDots);
            const baselineY = y0 + capH;
            const fitAttrs = naturalW > maxWidthDots
                ? ' textLength="' + maxWidthDots.toFixed(2) + '" lengthAdjust="spacingAndGlyphs"'
                : '';
            const strokeAttrs = Number(extraStroke) > 0
                ? ' stroke="#000" stroke-width="' + extraStroke + '" paint-order="stroke fill"'
                : '';
            const svg = '<text x="' + x0.toFixed(2) + '" y="' + baselineY.toFixed(2) + '" fill="#000"' + strokeAttrs +
                ' font-family="' + escapeLabelText(styleDef.family) + '" font-size="' + fontSizeDots.toFixed(2) +
                '" font-weight="' + cssWeight + '" letter-spacing="' + charGapDots.toFixed(2) + '"' +
                ' shape-rendering="geometricPrecision" text-rendering="geometricPrecision"' + fitAttrs + '>' +
                escapeLabelText(clean) + '</text>';
            return { svg: svg, widthDots: finalW };
        }

        // 3) 5x9 1-Dot Thin Pixel Matrix (Zebra Font A)
        if (styleDef.kind === 'dot5x9') {
            const cellScaleY = capH / 9;
            const gapCols = Math.max(1, Math.round(1 + (charGapDots / Math.max(0.8, cellScaleY))));
            const pitch = 5 + gapCols;
            const totalCols = len * pitch - gapCols;
            const grid = Array.from({ length: 10 }, function() { return new Array(totalCols).fill(false); });
            for (let i = 0; i < len; i++) {
                const ch = clean[i];
                const hex = DOT_5X9[ch] || DOT_5X9[ch.toUpperCase()] || DOT_5X9['?'];
                const g = decodeHexBitmap(hex, 5, 2);
                const off = i * pitch;
                for (let r = 0; r < g.length; r++) {
                    for (let c = 0; c < 5; c++) {
                        if (g[r][c]) grid[r][off + c] = true;
                    }
                }
            }
            const d = booleanGridToPath(grid, 0, 0, 1, 1);
            if (!d) return { svg: '', widthDots: 0 };
            const natW = totalCols * cellScaleY;
            const sx = natW <= maxWidthDots ? cellScaleY : (maxWidthDots / totalCols);
            const boldAttr5 = isBold ? ' stroke="#000" stroke-width="0.32"' : '';
            return {
                svg: '<g transform="translate(' + x0.toFixed(2) + ' ' + y0.toFixed(2) + ') scale(' + sx.toFixed(4) + ' ' + cellScaleY.toFixed(4) + ')" shape-rendering="crispEdges"><path d="' + d + '" fill="#000"' + boldAttr5 + '/></g>',
                widthDots: totalCols * sx
            };
        }

        // 4) 10x16 2-Dot Bold Pixel Matrix (Open '0')
        const gapCols10 = Math.max(2, Math.round(2 + (charGapDots / Math.max(0.6, scaleY))));
        const pitch10 = 10 + gapCols10;
        const totalCols10 = len * pitch10 - gapCols10;
        const grid10 = Array.from({ length: 18 }, function() { return new Array(totalCols10).fill(false); });
        for (let i = 0; i < len; i++) {
            const ch = clean[i];
            const hex = DOT_10X16[ch] || DOT_10X16[ch.toUpperCase()] || DOT_10X16['0'];
            const g = decodeHexBitmap(hex, 10, 3);
            const off = i * pitch10;
            for (let r = 0; r < g.length; r++) {
                for (let c = 0; c < 10; c++) {
                    if (g[r][c]) grid10[r][off + c] = true;
                }
            }
        }
        const d10 = booleanGridToPath(grid10, 0, 0, 1, 1);
        if (!d10) return { svg: '', widthDots: 0 };
        const natW10 = totalCols10 * scaleY;
        const sx10 = natW10 <= maxWidthDots ? scaleY : (maxWidthDots / totalCols10);
        const boldAttr10 = isBold ? ' stroke="#000" stroke-width="0.45"' : '';
        return {
            svg: '<g transform="translate(' + x0.toFixed(2) + ' ' + y0.toFixed(2) + ') scale(' + sx10.toFixed(4) + ' ' + scaleY.toFixed(4) + ')" shape-rendering="crispEdges"><path d="' + d10 + '" fill="#000"' + boldAttr10 + '/></g>',
            widthDots: totalCols10 * sx10
        };
    }

    function gcdInt(a, b) {
        let x = Math.abs(a), y = Math.abs(b);
        while (y) { const t = x % y; x = y; y = t; }
        return x || 1;
    }

    function findQrStyleDef(styleId) {
        for (let i = 0; i < LABEL_QR_STYLES.length; i++) {
            if (LABEL_QR_STYLES[i].id === styleId) return LABEL_QR_STYLES[i];
        }
        return LABEL_QR_STYLES[0];
    }

    // GS1 Edge-Aware Bar-Width Reduction (BWR): pulls white-facing edges of black modules inward
    // while keeping adjacent black modules 100% fused, preventing thermal dot gain from closing white cells
    function buildBwrBarcodePath(grid, trim, isLinear) {
        if (!trim || trim <= 0.001) {
            return booleanGridToPath(grid, 0, 0, 1, 1);
        }
        const numRows = grid.length;
        if (!numRows) return '';
        const numCols = grid[0].length;
        let d = '';
        for (let r = 0; r < numRows; r++) {
            const row = grid[r];
            for (let c = 0; c < numCols; c++) {
                if (!row[c]) continue;
                const tTop    = isLinear ? 0 : ((r === 0 || !grid[r - 1][c]) ? trim : 0);
                const tBottom = isLinear ? 0 : ((r === numRows - 1 || !grid[r + 1][c]) ? trim : 0);
                const tLeft   = (c === 0 || !row[c - 1]) ? trim : 0;
                const tRight  = (c === numCols - 1 || !row[c + 1]) ? trim : 0;

                const x = c + tLeft;
                const y = r + tTop;
                const w = Math.max(0.25, 1 - tLeft - tRight);
                const h = Math.max(0.25, 1 - tTop - tBottom);
                d += 'M' + x.toFixed(3) + ' ' + y.toFixed(3) + 'h' + w.toFixed(3) + 'v' + h.toFixed(3) + 'h-' + w.toFixed(3) + 'Z';
            }
        }
        return d;
    }

    function extractBarcodeMatrix(barcodeText, barcodeType) {
        if (typeof bwipjs === 'undefined' || !barcodeText) return null;
        const canvas = document.createElement('canvas');
        const isQrLow = barcodeType === 'qrcode_l';
        const isQrMedium = barcodeType === 'qrcode_m';
        const isLinear = barcodeType === 'code128';
        const isRectDm = barcodeType === 'datamatrixrectangular';
        const isAztec = barcodeType === 'aztec';

        let bcid = 'datamatrix';
        if (isQrLow || isQrMedium) bcid = 'qrcode';
        else if (isLinear) bcid = 'code128';
        else if (isRectDm) bcid = 'datamatrixrectangular';
        else if (isAztec) bcid = 'azteccode';

        const opts = { bcid: bcid, text: barcodeText, scale: 1, padding: 0 };
        if (isQrLow) opts.eclevel = 'L';
        if (isQrMedium) opts.eclevel = 'M';
        if (isAztec) opts.compact = true;
        if (isLinear) {
            opts.height = 8;
            opts.includetext = false;
        }

        try {
            bwipjs.toCanvas(canvas, opts);
        } catch (e) {
            if (isRectDm) {
                try {
                    bwipjs.toCanvas(canvas, { bcid: 'datamatrix', text: barcodeText, scale: 1, padding: 0 });
                } catch (e2) {
                    console.error('Barcode matrix extraction error:', e2);
                    return null;
                }
            } else {
                console.error('Barcode matrix extraction error:', e);
                return null;
            }
        }

        const w = canvas.width;
        const h = canvas.height;
        if (!w || !h) return null;
        const ctx = canvas.getContext('2d');
        const data = ctx.getImageData(0, 0, w, h).data;
        const isBlack = function(x, y) {
            const idx = (y * w + x) * 4;
            return data[idx + 3] > 128 && (data[idx] + data[idx + 1] + data[idx + 2]) < 384;
        };

        let stepX = w;
        for (let y = 0; y < h; y++) {
            let run = 1;
            for (let x = 1; x < w; x++) {
                if (isBlack(x, y) === isBlack(x - 1, y)) run++;
                else { stepX = gcdInt(stepX, run); run = 1; }
            }
            stepX = gcdInt(stepX, run);
        }

        let stepY = h;
        if (!isLinear) {
            for (let x = 0; x < w; x++) {
                let run = 1;
                for (let y = 1; y < h; y++) {
                    if (isBlack(x, y) === isBlack(x, y - 1)) run++;
                    else { stepY = gcdInt(stepY, run); run = 1; }
                }
                stepY = gcdInt(stepY, run);
            }
        }

        const cols = Math.max(1, Math.round(w / stepX));
        const rows = isLinear ? 1 : Math.max(1, Math.round(h / stepY));
        const grid = Array.from({ length: rows }, function(_, r) {
            const py = Math.min(h - 1, Math.floor((r + 0.5) * stepY));
            return Array.from({ length: cols }, function(__, c) {
                const px = Math.min(w - 1, Math.floor((c + 0.5) * stepX));
                return isBlack(px, py);
            });
        });

        return { cols: cols, rows: rows, grid: grid, isLinear: isLinear };
    }

    window.__extractZebraBarcodeMatrix = extractBarcodeMatrix;

    function renderLabelWithAdjustments(item, baseSettings, adj, includeGuides) {
        const cleanBarcode = item.cleanBarcode ?? cleanLabelField(item.barcode);
        const cleanPrice = item.cleanPrice ?? cleanLabelField(item.price || '0.00').replace(/^Rs\.?\s*/i, '');
        const cleanSize = item.cleanSize ?? cleanLabelField(item.size).replace(/^(sz:?|size:?)\s*/i, '');
        const matrix = item.matrix !== undefined
            ? item.matrix
            : (baseSettings.showQR && cleanBarcode ? extractBarcodeMatrix(cleanBarcode, baseSettings.barcodeType) : null);

        const styleDef = findFontStyleDef(adj.fontStyle);
        const fontWeightVal = clampNum(adj.fontWeight, 0.6, 2.6, 1.15);
        const charGapDots = clampNum(adj.charGap, 0.0, 1.5, 0.22) * DOTS_PER_MM;
        const isBold = Boolean(adj.textBold);

        const totalMM = LABEL_WIDTH_IN * 25.4; // 73.71 mm
        const bodyMM = clampNum(adj.bodyWidth, 30, totalMM, 48);
        const bodyDots = bodyMM * DOTS_PER_MM;

        const showRightCode = Boolean(baseSettings.showQR && matrix);
        const hasRightFlap = showRightCode || Boolean(cleanSize);
        const baseW = Number(baseSettings.width) || 48;
        const baseTW = Number(baseSettings.textWidth) || (baseW / 2);
        const flapRatio = clampNum(baseTW / baseW, 0.38, 0.65, 0.5);
        const textFlapMM = hasRightFlap ? (bodyMM * flapRatio) : bodyMM;
        const textFlapDots = textFlapMM * DOTS_PER_MM;

        const offsetXDots = clampNum(adj.offsetX, -15, 15, 0) * DOTS_PER_MM;
        const offsetYDots = clampNum(adj.offsetY, -6, 6, 1.25) * DOTS_PER_MM;
        const codeExtraXDots = clampNum(adj.codeOffsetX, -12, 12, 0) * DOTS_PER_MM;
        const scaleY = clampNum(adj.textScale, 60, 140, 88) / 100;
        const lineGapDots = clampNum(adj.lineGap, 0.2, 2.5, 0.80) * DOTS_PER_MM;
        const targetCodeDots = clampNum(adj.codeSize, 4.0, 10.5, 7.5) * DOTS_PER_MM;

        const centerYDots = (LABEL_VIEWBOX_H / 2) + offsetYDots;

        const rawPadDots = (Number(baseSettings.padding) || 2.5) * DOTS_PER_MM;
        const padLeftDots = clampNum(rawPadDots, 14, 20, 18);
        const textX0 = padLeftDots + offsetXDots;
        const maxTextDots = Math.max(55, textFlapDots - padLeftDots - 7);

        const lines = [];
        if (baseSettings.showShop) lines.push('JAFFNA GOLD');
        lines.push('Rs.' + (cleanPrice || '0.00'));
        if (baseSettings.showBarcodeText && cleanBarcode) lines.push(cleanBarcode);

        const scaledCapH = BASE_CAP_DOTS * scaleY;
        const totalTextH = lines.length * scaledCapH + Math.max(0, lines.length - 1) * lineGapDots;
        const startY = centerYDots - (totalTextH / 2);

        let dataSvg = '';
        let maxRenderedTextW = 0;
        lines.forEach(function(lineText, idx) {
            const lineY = startY + idx * (scaledCapH + lineGapDots);
            const res = renderStyledTextLine(lineText, textX0, lineY, scaleY, maxTextDots, styleDef, fontWeightVal, charGapDots, isBold);
            dataSvg += res.svg;
            if (res.widthDots > maxRenderedTextW) maxRenderedTextW = res.widthDots;
        });

        let renderedCodeWDots = 0;
        let renderedCodeHDots = 0;
        if (hasRightFlap) {
            const rxMin = textFlapDots + 8 + offsetXDots + codeExtraXDots;
            const rxMax = bodyDots - 14 + offsetXDots + codeExtraXDots;
            const usableRightDots = Math.max(36, rxMax - rxMin);

            let buildCodeAtX = null;
            if (matrix) {
                const sizeReserveDots = cleanSize ? Math.min(58, (cleanSize.length * 11 + 10) * scaleY) : 0;
                const maxCodeWidthDots = Math.max(28, usableRightDots - sizeReserveDots);
                const qrDarkPct = clampNum(adj.qrDarkness, 55, 100, 82);
                const bwrTrim = ((100 - qrDarkPct) / 100) * 0.45;

                if (matrix.isLinear) {
                    renderedCodeHDots = Math.min(64, targetCodeDots * 0.85);
                    renderedCodeWDots = Math.min(maxCodeWidthDots, Math.max(matrix.cols * 0.8, targetCodeDots * 1.8));
                    const modW = renderedCodeWDots / matrix.cols;
                    const barY = centerYDots - (renderedCodeHDots / 2);
                    const rawPath = buildBwrBarcodePath(matrix.grid, bwrTrim, true);
                    buildCodeAtX = function(codeX) {
                        return rawPath
                            ? '<g transform="translate(' + codeX.toFixed(2) + ' ' + barY.toFixed(2) + ') scale(' + modW.toFixed(4) + ' ' + renderedCodeHDots.toFixed(4) + ')" shape-rendering="crispEdges"><path d="' + rawPath + '" fill="#000"/></g>'
                            : '';
                    };
                } else {
                    const modSize = Math.min(targetCodeDots / matrix.rows, maxCodeWidthDots / matrix.cols);
                    renderedCodeWDots = matrix.cols * modSize;
                    renderedCodeHDots = matrix.rows * modSize;
                    const codeY = centerYDots - (renderedCodeHDots / 2);
                    const rawPath = buildBwrBarcodePath(matrix.grid, bwrTrim, false);
                    buildCodeAtX = function(codeX) {
                        return rawPath
                            ? '<g transform="translate(' + codeX.toFixed(2) + ' ' + codeY.toFixed(2) + ') scale(' + modSize.toFixed(4) + ' ' + modSize.toFixed(4) + ')" shape-rendering="crispEdges"><path d="' + rawPath + '" fill="#000"/></g>'
                            : '';
                    };
                }
            }

            if (cleanSize && buildCodeAtX) {
                const gapBetween = 9;
                const maxSizeDots = Math.max(22, usableRightDots - renderedCodeWDots - gapBetween);
                const sizeY = centerYDots - (scaledCapH / 2);
                const szProbe = renderStyledTextLine(cleanSize, 0, sizeY, scaleY, maxSizeDots, styleDef, fontWeightVal, charGapDots, isBold);
                const groupW = szProbe.widthDots + gapBetween + renderedCodeWDots;
                const groupX = rxMin + Math.max(0, (usableRightDots - groupW) / 2);
                const szFinal = renderStyledTextLine(cleanSize, groupX, sizeY, scaleY, maxSizeDots, styleDef, fontWeightVal, charGapDots, isBold);
                dataSvg += szFinal.svg;
                dataSvg += buildCodeAtX(groupX + szFinal.widthDots + gapBetween);
            } else if (buildCodeAtX) {
                const codeX = rxMin + Math.max(0, (usableRightDots - renderedCodeWDots) / 2);
                dataSvg += buildCodeAtX(codeX);
            } else if (cleanSize) {
                const sizeY = centerYDots - (scaledCapH / 2);
                const szProbe = renderStyledTextLine(cleanSize, 0, sizeY, scaleY, usableRightDots, styleDef, fontWeightVal, charGapDots, isBold);
                const sizeX = rxMin + Math.max(0, (usableRightDots - szProbe.widthDots) / 2);
                dataSvg += renderStyledTextLine(cleanSize, sizeX, sizeY, scaleY, usableRightDots, styleDef, fontWeightVal, charGapDots, isBold).svg;
            }
        }

        let guideSvg = '';
        if (includeGuides) {
            const stickerTop = 17;
            const stickerH = 83;
            const tailStart = bodyDots;
            const tailEnd = LABEL_VIEWBOX_W - 2;
            const tailH = 30;
            const tailY = stickerTop + (stickerH - tailH) / 2;
            guideSvg =
                '<rect x="0" y="0" width="' + LABEL_VIEWBOX_W + '" height="' + LABEL_VIEWBOX_H + '" fill="#cbd5e1"/>' +
                (tailEnd > tailStart + 8
                    ? '<rect x="' + (tailStart - 4) + '" y="' + tailY + '" width="' + (tailEnd - tailStart + 4) + '" height="' + tailH + '" rx="4" fill="#f8fafc" stroke="#94a3b8" stroke-width="1"/>'
                    : '') +
                '<rect x="1" y="' + stickerTop + '" width="' + (bodyDots - 1) + '" height="' + stickerH + '" rx="9" fill="#ffffff" stroke="#64748b" stroke-width="1.2"/>' +
                (hasRightFlap
                    ? '<line x1="' + textFlapDots.toFixed(1) + '" y1="' + (stickerTop + 2) + '" x2="' + textFlapDots.toFixed(1) + '" y2="' + (stickerTop + stickerH - 2) + '" stroke="#94a3b8" stroke-width="1" stroke-dasharray="3,3"/>'
                    : '');
        }

        const ariaDesc = escapeLabelText([
            baseSettings.showShop ? 'JAFFNA GOLD' : '',
            'Rs.' + cleanPrice,
            cleanBarcode,
            cleanSize
        ].filter(Boolean).join(' '));

        const svgAttrs = includeGuides
            ? 'class="preview-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + LABEL_VIEWBOX_W + ' ' + LABEL_VIEWBOX_H + '"'
            : 'class="label-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + LABEL_VIEWBOX_W + ' ' + LABEL_VIEWBOX_H + '" width="' + LABEL_WIDTH_IN + 'in" height="' + LABEL_HEIGHT_IN + 'in" role="img" aria-label="' + ariaDesc + '"';

        return {
            svg: '<svg ' + svgAttrs + '>' + guideSvg + dataSvg + '</svg>',
            metrics: {
                bodyMM: bodyMM,
                textFlapMM: textFlapMM,
                rightFlapMM: Math.max(0, bodyMM - textFlapMM),
                textWidthMM: maxRenderedTextW / DOTS_PER_MM,
                textHeightMM: totalTextH / DOTS_PER_MM,
                codeWidthMM: renderedCodeWDots / DOTS_PER_MM,
                codeHeightMM: renderedCodeHDots / DOTS_PER_MM,
                matrixDims: matrix ? (matrix.cols + 'x' + matrix.rows) : 'off',
                fontLabel: styleDef.label
            }
        };
    }

    function buildLabelCSS() {
        return `
            @page { size: ${LABEL_WIDTH_IN}in ${LABEL_HEIGHT_IN}in; margin: 0; }
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            @media screen {
                html, body {
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                    background: #f1f5f9;
                    color: #0f172a;
                    font-size: 13px;
                    line-height: 1.4;
                    padding: 12px;
                }
                #print-mount { display: none; }
                .adj-shell {
                    max-width: 780px;
                    margin: 0 auto;
                    background: #fff;
                    border: 1px solid #e2e8f0;
                    border-radius: 12px;
                    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
                    overflow: hidden;
                }
                .adj-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 8px;
                    padding: 11px 16px;
                    background: #0f172a;
                    color: #fff;
                }
                .adj-header h1 { font-size: 14px; font-weight: 700; margin: 0; }
                .adj-badge {
                    font-size: 11px;
                    padding: 3px 8px;
                    border-radius: 999px;
                    background: rgba(255,255,255,0.14);
                    color: #e2e8f0;
                    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                }
                .adj-badge.saved { background: #16a34a; color: #fff; }
                .adj-preview-box {
                    padding: 12px 16px;
                    background: #f8fafc;
                    border-bottom: 1px solid #e2e8f0;
                }
                .adj-preview-top {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 6px;
                    font-size: 11.5px;
                    color: #475569;
                }
                .adj-preview-stage {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    padding: 10px;
                    background: #e2e8f0;
                    border-radius: 8px;
                    overflow-x: auto;
                }
                .preview-svg {
                    display: block;
                    width: 680px;
                    max-width: 100%;
                    height: auto;
                    border-radius: 4px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
                }
                .adj-metrics {
                    margin-top: 8px;
                    display: flex;
                    flex-wrap: wrap;
                    gap: 6px;
                    font-size: 11px;
                    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                }
                .adj-metric-pill {
                    background: #fff;
                    border: 1px solid #cbd5e1;
                    border-radius: 6px;
                    padding: 3px 8px;
                    color: #1e293b;
                }
                .adj-font-bar {
                    padding: 12px 16px 0 16px;
                }
                .adj-font-card {
                    border: 1px solid #bae6fd;
                    background: #f0f9ff;
                    border-radius: 8px;
                    padding: 10px 12px;
                }
                .adj-font-grid {
                    display: grid;
                    grid-template-columns: 1.5fr auto 1fr 1fr;
                    gap: 10px;
                    align-items: end;
                }
                @media (max-width: 720px) { .adj-font-grid { grid-template-columns: 1fr; } }
                .adj-bold-check {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    height: 30px;
                    padding: 0 11px;
                    border: 1px solid #94a3b8;
                    border-radius: 6px;
                    background: #fff;
                    cursor: pointer;
                    font-size: 12.5px;
                    font-weight: 700;
                    color: #0f172a;
                    user-select: none;
                    white-space: nowrap;
                }
                .adj-bold-check:has(input:checked) {
                    border-color: #0284c7;
                    background: #e0f2fe;
                    color: #0369a1;
                }
                .adj-bold-check input {
                    width: 15px;
                    height: 15px;
                    accent-color: #0284c7;
                    cursor: pointer;
                }
                .adj-select {
                    width: 100%;
                    height: 30px;
                    border: 1px solid #94a3b8;
                    border-radius: 6px;
                    padding: 0 8px;
                    font-size: 12.5px;
                    font-weight: 600;
                    background: #fff;
                    color: #0f172a;
                }
                .adj-grid {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 12px;
                    padding: 12px 16px;
                }
                @media (max-width: 640px) { .adj-grid { grid-template-columns: 1fr; } }
                .adj-card {
                    border: 1px solid #e2e8f0;
                    border-radius: 8px;
                    padding: 10px 12px;
                    background: #fff;
                }
                .adj-card-title {
                    font-size: 11.5px;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.4px;
                    color: #334155;
                    margin-bottom: 6px;
                }
                .adj-row {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 8px;
                    padding: 4.5px 0;
                    border-top: 1px dashed #f1f5f9;
                }
                .adj-row:first-of-type { border-top: none; }
                .adj-lbl { font-size: 12px; font-weight: 600; color: #1e293b; }
                .adj-sub { display: block; font-size: 10.5px; font-weight: 400; color: #64748b; }
                .adj-stepper { display: inline-flex; align-items: center; gap: 4px; }
                .adj-btn-step {
                    width: 26px;
                    height: 26px;
                    border: 1px solid #cbd5e1;
                    background: #f8fafc;
                    border-radius: 6px;
                    font-weight: 700;
                    font-size: 14px;
                    cursor: pointer;
                    color: #0f172a;
                }
                .adj-btn-step:hover { background: #e2e8f0; }
                .adj-input {
                    width: 62px;
                    height: 26px;
                    text-align: center;
                    border: 1px solid #cbd5e1;
                    border-radius: 6px;
                    font-size: 12px;
                    font-weight: 600;
                    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                }
                .adj-qr-card {
                    margin-top: 8px;
                    border: 1px solid #bbf7d0;
                    background: #f0fdf4;
                    border-radius: 8px;
                    padding: 9px 12px;
                }
                .adj-qr-grid {
                    display: grid;
                    grid-template-columns: 1.6fr 1fr;
                    gap: 10px;
                    align-items: end;
                }
                @media (max-width: 680px) { .adj-qr-grid { grid-template-columns: 1fr; } }
                .adj-batch-bar {
                    margin: 0 16px 10px 16px;
                    padding: 9px 12px;
                    border-radius: 8px;
                    border: 1px solid #fde68a;
                    background: #fffbeb;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 8px;
                    font-size: 12px;
                    color: #92400e;
                }
                .btn-adj-batch { background: #d97706; color: #fff; padding: 6px 12px; }
                .btn-adj-batch:hover { background: #b45309; }
                .adj-footer {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 8px;
                    padding: 11px 16px;
                    background: #f8fafc;
                    border-top: 1px solid #e2e8f0;
                }
                .adj-actions { display: flex; gap: 8px; flex-wrap: wrap; }
                .btn-adj {
                    padding: 7px 14px;
                    border-radius: 7px;
                    font-size: 12.5px;
                    font-weight: 600;
                    cursor: pointer;
                    border: 1px solid transparent;
                }
                .btn-adj-light { background: #fff; border-color: #cbd5e1; color: #334155; }
                .btn-adj-light:hover { background: #f1f5f9; }
                .btn-adj-save { background: #0284c7; color: #fff; }
                .btn-adj-save:hover { background: #0369a1; }
                .btn-adj-print { background: #16a34a; color: #fff; padding: 7px 18px; }
                .btn-adj-print:hover { background: #15803d; }
            }
            @media print {
                html, body {
                    width: ${LABEL_WIDTH_IN}in !important;
                    height: auto !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    background: #fff !important;
                    color: #000 !important;
                    font-size: 0 !important;
                    line-height: 0 !important;
                }
                .no-print { display: none !important; }
                #print-mount {
                    display: block !important;
                    width: ${LABEL_WIDTH_IN}in !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }
                .label-wrapper {
                    width: ${LABEL_WIDTH_IN}in !important;
                    height: ${LABEL_HEIGHT_IN}in !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    overflow: clip !important;
                    background: #fff !important;
                    page-break-inside: avoid;
                    break-inside: avoid;
                    page-break-after: always;
                    break-after: page;
                }
                .label-wrapper:last-child {
                    page-break-after: auto;
                    break-after: auto;
                }
                .label-svg {
                    display: block !important;
                    width: ${LABEL_WIDTH_IN}in !important;
                    height: ${LABEL_HEIGHT_IN}in !important;
                }
            }
        `;
    }

    function openLabelPrintWindow(items, settings) {
        if (!Array.isArray(items) || items.length === 0) return;
        const printWindow = window.open('', '_blank', 'width=840,height=730');
        if (!printWindow) return;

        const initialQrStyle = findQrStyleDef(settings.qrStyle || settings.barcodeType).id;

        const preparedItems = items.map(function(item) {
            const cleanBarcode = cleanLabelField(item.barcode);
            const cleanPrice = cleanLabelField(item.price || '0.00').replace(/^Rs\.?\s*/i, '');
            const cleanSize = cleanLabelField(item.size).replace(/^(sz:?|size:?)\s*/i, '');
            const matrix = (settings.showQR && cleanBarcode)
                ? extractBarcodeMatrix(cleanBarcode, initialQrStyle)
                : null;
            return { cleanBarcode: cleanBarcode, cleanPrice: cleanPrice, cleanSize: cleanSize, matrix: matrix };
        });

        const initialAdj = {
            offsetY:     clampNum(settings.offsetY, -6, 6, 1.25),
            offsetX:     clampNum(settings.offsetX, -15, 15, 0.0),
            textScale:   clampNum(settings.textScale, 60, 140, 88),
            lineGap:     clampNum(settings.lineGap, 0.2, 2.5, 0.80),
            codeSize:    clampNum(settings.codeSize, 4.0, 10.5, 7.5),
            codeOffsetX: clampNum(settings.codeOffsetX, -12, 12, 0.0),
            bodyWidth:   clampNum(settings.bodyWidth ?? settings.width, 30, 73.7, 54.5),
            fontStyle:   findFontStyleDef(settings.fontStyle).id,
            fontWeight:  clampNum(settings.fontWeight, 0.6, 2.6, 1.15),
            charGap:     clampNum(settings.charGap, 0.0, 1.5, 0.22),
            textBold:    Boolean(settings.textBold),
            qrStyle:     initialQrStyle,
            qrDarkness:  clampNum(settings.qrDarkness, 55, 100, 82)
        };

        const safeJson = function(obj) { return JSON.stringify(obj).replace(/</g, '\\u003c'); };

        const fontOptionsHtml = LABEL_FONT_STYLES.map(function(f) {
            return '<option value="' + escapeLabelText(f.id) + '">' + escapeLabelText(f.label) + '</option>';
        }).join('');

        const qrOptionsHtml = LABEL_QR_STYLES.map(function(q) {
            return '<option value="' + escapeLabelText(q.id) + '">' + escapeLabelText(q.label) + '</option>';
        }).join('');

        const popupScript = `
            const ZEBRA_DPI = ${ZEBRA_DPI};
            const LABEL_WIDTH_IN = ${LABEL_WIDTH_IN};
            const LABEL_HEIGHT_IN = ${LABEL_HEIGHT_IN};
            const LABEL_VIEWBOX_W = ${LABEL_VIEWBOX_W};
            const LABEL_VIEWBOX_H = ${LABEL_VIEWBOX_H};
            const DOTS_PER_MM = ${DOTS_PER_MM};
            const BASE_CAP_DOTS = ${BASE_CAP_DOTS};
            const SAFE_BATCH_SIZE = 10;
            const STORAGE_KEY = ${safeJson(LABEL_ADJ_STORAGE_KEY)};
            const LABEL_FONT_STYLES = ${safeJson(LABEL_FONT_STYLES)};
            const LABEL_QR_STYLES = ${safeJson(LABEL_QR_STYLES)};
            const MONOLINE_PATHS = ${safeJson(MONOLINE_PATHS)};
            const DOT_5X9 = ${safeJson(DOT_5X9)};
            const DOT_10X16 = ${safeJson(DOT_10X16)};
            const BASE_SETTINGS = ${safeJson(settings)};
            const ITEMS = ${safeJson(preparedItems)};
            const DEFAULT_ADJ = {
                offsetY: 1.25, offsetX: 0.0, textScale: 88, lineGap: 0.80,
                codeSize: 7.5, codeOffsetX: 0.0, bodyWidth: 54.5,
                fontStyle: 'zebra_monoline', fontWeight: 1.15, charGap: 0.22, textBold: false,
                qrStyle: 'datamatrix', qrDarkness: 82
            };
            let adj = ${safeJson(initialAdj)};
            let previewIdx = 0;
            let batchIdx = 0;
            let _textMeasureCtx = null;
            const _matrixCache = {};
            _matrixCache[adj.qrStyle] = ITEMS.map(function(it) { return it.matrix; });

            ${cleanLabelField.toString()}
            ${escapeLabelText.toString()}
            ${clampNum.toString()}
            ${booleanGridToPath.toString()}
            ${buildBwrBarcodePath.toString()}
            ${decodeHexBitmap.toString()}
            ${measureNativeTextWidth.toString()}
            ${findFontStyleDef.toString()}
            ${findQrStyleDef.toString()}
            ${renderStyledTextLine.toString()}
            function extractBarcodeMatrix() { return null; }
            ${renderLabelWithAdjustments.toString()}

            function applyQrStyleMatrices(styleId) {
                if (!_matrixCache[styleId]) {
                    const extractor = window.opener && typeof window.opener.__extractZebraBarcodeMatrix === 'function'
                        ? window.opener.__extractZebraBarcodeMatrix
                        : null;
                    if (extractor) {
                        _matrixCache[styleId] = ITEMS.map(function(it) {
                            return (BASE_SETTINGS.showQR && it.cleanBarcode) ? extractor(it.cleanBarcode, styleId) : null;
                        });
                    }
                }
                if (_matrixCache[styleId]) {
                    ITEMS.forEach(function(it, idx) { it.matrix = _matrixCache[styleId][idx]; });
                }
            }

            function buildPrintSlice(sliceItems) {
                document.getElementById('print-mount').innerHTML = sliceItems.map(function(it) {
                    return '<div class="label-wrapper">' + renderLabelWithAdjustments(it, BASE_SETTINGS, adj, false).svg + '</div>';
                }).join('');
            }

            function syncInputsFromAdj() {
                document.getElementById('sel-fontStyle').value = adj.fontStyle;
                document.getElementById('chk-textBold').checked = Boolean(adj.textBold);
                document.getElementById('inp-fontWeight').value = Number(adj.fontWeight).toFixed(2);
                document.getElementById('inp-charGap').value = Number(adj.charGap).toFixed(2);
                document.getElementById('sel-qrStyle').value = adj.qrStyle;
                document.getElementById('inp-qrDarkness').value = Math.round(Number(adj.qrDarkness));
                document.getElementById('inp-offsetY').value = Number(adj.offsetY).toFixed(2);
                document.getElementById('inp-offsetX').value = Number(adj.offsetX).toFixed(2);
                document.getElementById('inp-codeOffsetX').value = Number(adj.codeOffsetX).toFixed(2);
                document.getElementById('inp-textScale').value = Math.round(Number(adj.textScale));
                document.getElementById('inp-lineGap').value = Number(adj.lineGap).toFixed(2);
                document.getElementById('inp-codeSize').value = Number(adj.codeSize).toFixed(2);
                document.getElementById('inp-bodyWidth').value = Number(adj.bodyWidth).toFixed(1);
            }

            function updateBatchUi() {
                const batchBar = document.getElementById('batch-bar');
                if (!batchBar) return;
                const totalBatches = Math.ceil(ITEMS.length / SAFE_BATCH_SIZE);
                batchIdx = Math.max(0, Math.min(totalBatches - 1, batchIdx));
                const from = batchIdx * SAFE_BATCH_SIZE + 1;
                const to = Math.min(ITEMS.length, (batchIdx + 1) * SAFE_BATCH_SIZE);
                const lbl = document.getElementById('batch-label');
                const btn = document.getElementById('btn-print-batch');
                if (lbl) lbl.textContent = 'Safe Cool Batch ' + (batchIdx + 1) + '/' + totalBatches + ' (Labels ' + from + '-' + to + ' of ' + ITEMS.length + ')';
                if (btn) btn.textContent = 'Print Batch ' + (batchIdx + 1) + ' (' + from + '-' + to + ')';
            }

            function refreshAll() {
                const prevItem = ITEMS[previewIdx] || ITEMS[0];
                const prevRes = renderLabelWithAdjustments(prevItem, BASE_SETTINGS, adj, true);
                document.getElementById('preview-stage').innerHTML = prevRes.svg;

                const m = prevRes.metrics;
                const signY = adj.offsetY >= 0 ? '+' + Number(adj.offsetY).toFixed(2) : Number(adj.offsetY).toFixed(2);
                const signX = adj.offsetX >= 0 ? '+' + Number(adj.offsetX).toFixed(2) : Number(adj.offsetX).toFixed(2);
                document.getElementById('metrics-bar').innerHTML =
                    '<span class="adj-metric-pill">Media: 2.902" x 0.5" (73.7 x 12.7 mm)</span>' +
                    '<span class="adj-metric-pill">Body: ' + m.bodyMM.toFixed(1) + ' mm (Text ' + m.textFlapMM.toFixed(1) + ' + Code ' + m.rightFlapMM.toFixed(1) + ' mm)</span>' +
                    '<span class="adj-metric-pill">Text Data: ' + m.textWidthMM.toFixed(1) + ' x ' + m.textHeightMM.toFixed(1) + ' mm (' + Math.round(adj.textScale) + '%' + (adj.textBold ? ' · Bold' : '') + ')</span>' +
                    '<span class="adj-metric-pill">Code Data: ' + m.codeWidthMM.toFixed(1) + ' x ' + m.codeHeightMM.toFixed(1) + ' mm (' + m.matrixDims + ' · ' + Math.round(adj.qrDarkness) + '% ink)</span>' +
                    '<span class="adj-metric-pill">Margin Y: ' + signY + ' mm | X: ' + signX + ' mm</span>';

                const idxEl = document.getElementById('preview-counter');
                if (idxEl) idxEl.textContent = 'Label ' + (previewIdx + 1) + ' of ' + ITEMS.length + (prevItem.cleanBarcode ? ' (' + prevItem.cleanBarcode + ')' : '');

                buildPrintSlice(ITEMS);
                updateBatchUi();
            }

            function markDirty() {
                const badge = document.getElementById('save-status');
                badge.textContent = 'Unsaved';
                badge.classList.remove('saved');
            }

            window.onFontStyleChange = function(val) {
                adj.fontStyle = findFontStyleDef(val).id;
                markDirty();
                refreshAll();
            };

            window.onQrStyleChange = function(val) {
                adj.qrStyle = findQrStyleDef(val).id;
                applyQrStyleMatrices(adj.qrStyle);
                markDirty();
                refreshAll();
            };

            window.onTextBoldChange = function(checked) {
                adj.textBold = Boolean(checked);
                markDirty();
                refreshAll();
            };

            window.stepField = function(field, delta, min, max) {
                const next = clampNum(Number(adj[field]) + delta, min, max, DEFAULT_ADJ[field]);
                adj[field] = Math.round(next * 100) / 100;
                syncInputsFromAdj();
                markDirty();
                refreshAll();
            };

            window.onInputField = function(field, rawVal, min, max) {
                const parsed = parseFloat(rawVal);
                if (!Number.isFinite(parsed)) return;
                adj[field] = Math.round(clampNum(parsed, min, max, DEFAULT_ADJ[field]) * 100) / 100;
                markDirty();
                refreshAll();
            };

            window.stepPreview = function(dir) {
                previewIdx = (previewIdx + dir + ITEMS.length) % ITEMS.length;
                refreshAll();
            };

            window.stepBatch = function(dir) {
                const totalBatches = Math.ceil(ITEMS.length / SAFE_BATCH_SIZE);
                batchIdx = (batchIdx + dir + totalBatches) % totalBatches;
                previewIdx = batchIdx * SAFE_BATCH_SIZE;
                refreshAll();
            };

            window.persistAdjustments = function() {
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(Object.assign({}, adj, { _localUpdated: true })));
                } catch (e) {}
                if (window.opener && typeof window.opener.__saveZebraPrintAdjustments === 'function') {
                    window.opener.__saveZebraPrintAdjustments(adj);
                }
                const badge = document.getElementById('save-status');
                badge.textContent = 'Saved';
                badge.classList.add('saved');
            };

            window.resetAdjustments = function() {
                adj = Object.assign({}, DEFAULT_ADJ);
                applyQrStyleMatrices(adj.qrStyle);
                syncInputsFromAdj();
                markDirty();
                refreshAll();
            };

            window.saveAndPrint = function() {
                window.persistAdjustments();
                buildPrintSlice(ITEMS);
                requestAnimationFrame(function() {
                    window.focus();
                    window.print();
                });
            };

            window.saveAndPrintBatch = function() {
                window.persistAdjustments();
                const start = batchIdx * SAFE_BATCH_SIZE;
                const end = Math.min(ITEMS.length, start + SAFE_BATCH_SIZE);
                buildPrintSlice(ITEMS.slice(start, end));
                const totalBatches = Math.ceil(ITEMS.length / SAFE_BATCH_SIZE);
                const onAfter = function() {
                    if (batchIdx + 1 < totalBatches) {
                        batchIdx++;
                        previewIdx = batchIdx * SAFE_BATCH_SIZE;
                    }
                    refreshAll();
                };
                window.addEventListener('afterprint', onAfter, { once: true });
                requestAnimationFrame(function() {
                    window.focus();
                    window.print();
                });
            };

            document.addEventListener('keydown', function(e) {
                const tag = document.activeElement ? document.activeElement.tagName : '';
                if (e.key === 'Enter' && tag !== 'BUTTON' && tag !== 'SELECT') {
                    e.preventDefault();
                    window.saveAndPrint();
                } else if (e.key === 'Escape') {
                    window.close();
                }
            });

            syncInputsFromAdj();
            refreshAll();
        `;

        const pagerButtons = preparedItems.length > 1
            ? `<div class="adj-stepper"><button type="button" class="adj-btn-step" onclick="stepPreview(-1)">&lsaquo;</button><button type="button" class="adj-btn-step" onclick="stepPreview(1)">&rsaquo;</button></div>`
            : '';

        const batchBarHtml = preparedItems.length > 10
            ? `<div id="batch-bar" class="adj-batch-bar">` +
                  `<div><strong>Anti-Overheat Mode (15+ Labels):</strong> <span id="batch-label"></span></div>` +
                  `<div class="adj-stepper">` +
                      `<button type="button" class="adj-btn-step" onclick="stepBatch(-1)">&lsaquo;</button>` +
                      `<button id="btn-print-batch" type="button" class="btn-adj btn-adj-batch" onclick="saveAndPrintBatch()">Print Batch 1 (1-10)</button>` +
                      `<button type="button" class="adj-btn-step" onclick="stepBatch(1)">&rsaquo;</button>` +
                  `</div>` +
              `</div>`
            : '';

        printWindow.document.open();
        printWindow.document.write(
            `<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Zebra Label Print &amp; Font Setup</title>` +
            `<style>${buildLabelCSS()}</style></head><body>` +
            `<div class="adj-shell no-print">` +
                `<div class="adj-header">` +
                    `<div><h1>Zebra ZD230 Print Preview, Font, QR &amp; Margin Setup</h1></div>` +
                    `<div style="display:flex;gap:6px;align-items:center;">` +
                        `<span class="adj-badge">203 DPI &middot; ${ preparedItems.length } Label${ preparedItems.length > 1 ? 's' : '' }</span>` +
                        `<span id="save-status" class="adj-badge saved">Ready</span>` +
                    `</div>` +
                `</div>` +
                `<div class="adj-preview-box">` +
                    `<div class="adj-preview-top">` +
                        `<span id="preview-counter">Live Tag Preview</span>` +
                        `${pagerButtons}` +
                    `</div>` +
                    `<div id="preview-stage" class="adj-preview-stage"></div>` +
                    `<div id="metrics-bar" class="adj-metrics"></div>` +
                `</div>` +
                `<div class="adj-font-bar">` +
                    `<div class="adj-font-card">` +
                        `<div class="adj-card-title" style="color:#0369a1;margin-bottom:6px;">Text Font Style &amp; Clarity Tuning</div>` +
                        `<div class="adj-font-grid">` +
                            `<div>` +
                                `<label class="adj-sub" style="margin-bottom:3px;">Select Font Style (test &amp; compare clarity)</label>` +
                                `<select id="sel-fontStyle" class="adj-select" onchange="onFontStyleChange(this.value)">${fontOptionsHtml}</select>` +
                            `</div>` +
                            `<div>` +
                                `<span class="adj-sub" style="margin-bottom:3px;">Bold Option</span>` +
                                `<label class="adj-bold-check" for="chk-textBold">` +
                                    `<input type="checkbox" id="chk-textBold" onchange="onTextBoldChange(this.checked)">` +
                                    `<span>Text Bold</span>` +
                                `</label>` +
                            `</div>` +
                            `<div class="adj-row" style="border:none;padding:0;">` +
                                `<div class="adj-lbl">Thickness<span class="adj-sub">Thin &ndash; Bold</span></div>` +
                                `<div class="adj-stepper">` +
                                    `<button type="button" class="adj-btn-step" onclick="stepField('fontWeight', -0.10, 0.6, 2.6)">&minus;</button>` +
                                    `<input id="inp-fontWeight" type="number" step="0.05" class="adj-input" oninput="onInputField('fontWeight', this.value, 0.6, 2.6)">` +
                                    `<button type="button" class="adj-btn-step" onclick="stepField('fontWeight', 0.10, 0.6, 2.6)">+</button>` +
                                `</div>` +
                            `</div>` +
                            `<div class="adj-row" style="border:none;padding:0;">` +
                                `<div class="adj-lbl">Letter Gap<span class="adj-sub">Spacing (mm)</span></div>` +
                                `<div class="adj-stepper">` +
                                    `<button type="button" class="adj-btn-step" onclick="stepField('charGap', -0.05, 0.0, 1.5)">&minus;</button>` +
                                    `<input id="inp-charGap" type="number" step="0.05" class="adj-input" oninput="onInputField('charGap', this.value, 0.0, 1.5)">` +
                                    `<button type="button" class="adj-btn-step" onclick="stepField('charGap', 0.05, 0.0, 1.5)">+</button>` +
                                `</div>` +
                            `</div>` +
                        `</div>` +
                    `</div>` +
                    `<div class="adj-qr-card">` +
                        `<div class="adj-card-title" style="color:#15803d;margin-bottom:6px;">QR / Barcode Style &amp; Darkness (Continuous Print Clarity)</div>` +
                        `<div class="adj-qr-grid">` +
                            `<div>` +
                                `<label class="adj-sub" style="margin-bottom:3px;">QR / Barcode Style (Data Matrix Wide = largest dots for 15+ continuous print)</label>` +
                                `<select id="sel-qrStyle" class="adj-select" onchange="onQrStyleChange(this.value)">${qrOptionsHtml}</select>` +
                            `</div>` +
                            `<div class="adj-row" style="border:none;padding:0;">` +
                                `<div class="adj-lbl">QR Darkness (%)<span class="adj-sub">Lower = lighter &amp; wider white gaps (55%&ndash;100%)</span></div>` +
                                `<div class="adj-stepper">` +
                                    `<button type="button" class="adj-btn-step" onclick="stepField('qrDarkness', -5, 55, 100)">&minus;</button>` +
                                    `<input id="inp-qrDarkness" type="number" step="1" class="adj-input" oninput="onInputField('qrDarkness', this.value, 55, 100)">` +
                                    `<button type="button" class="adj-btn-step" onclick="stepField('qrDarkness', 5, 55, 100)">+</button>` +
                                `</div>` +
                            `</div>` +
                        `</div>` +
                    `</div>` +
                `</div>` +
                `<div class="adj-grid">` +
                    `<div class="adj-card">` +
                        `<div class="adj-card-title">Margin &amp; Position Adjustment</div>` +
                        `<div class="adj-row">` +
                            `<div class="adj-lbl">Top / Down Margin (mm)<span class="adj-sub">+ moves print Down &middot; &minus; moves Up</span></div>` +
                            `<div class="adj-stepper">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('offsetY', -0.25, -6, 6)">&minus;</button>` +
                                `<input id="inp-offsetY" type="number" step="0.1" class="adj-input" oninput="onInputField('offsetY', this.value, -6, 6)">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('offsetY', 0.25, -6, 6)">+</button>` +
                            `</div>` +
                        `</div>` +
                        `<div class="adj-row">` +
                            `<div class="adj-lbl">Left / Right Margin (mm)<span class="adj-sub">+ moves Right &middot; &minus; moves Left</span></div>` +
                            `<div class="adj-stepper">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('offsetX', -0.25, -15, 15)">&minus;</button>` +
                                `<input id="inp-offsetX" type="number" step="0.1" class="adj-input" oninput="onInputField('offsetX', this.value, -15, 15)">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('offsetX', 0.25, -15, 15)">+</button>` +
                            `</div>` +
                        `</div>` +
                        `<div class="adj-row">` +
                            `<div class="adj-lbl">QR / Barcode X Nudge (mm)<span class="adj-sub">Shift only code Left (&minus;) / Right (+)</span></div>` +
                            `<div class="adj-stepper">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('codeOffsetX', -0.25, -12, 12)">&minus;</button>` +
                                `<input id="inp-codeOffsetX" type="number" step="0.1" class="adj-input" oninput="onInputField('codeOffsetX', this.value, -12, 12)">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('codeOffsetX', 0.25, -12, 12)">+</button>` +
                            `</div>` +
                        `</div>` +
                    `</div>` +
                    `<div class="adj-card">` +
                        `<div class="adj-card-title">Data Size Adjustment</div>` +
                        `<div class="adj-row">` +
                            `<div class="adj-lbl">Text Data Size (%)<span class="adj-sub">Font scale (60% &ndash; 140%)</span></div>` +
                            `<div class="adj-stepper">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('textScale', -4, 60, 140)">&minus;</button>` +
                                `<input id="inp-textScale" type="number" step="1" class="adj-input" oninput="onInputField('textScale', this.value, 60, 140)">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('textScale', 4, 60, 140)">+</button>` +
                            `</div>` +
                        `</div>` +
                        `<div class="adj-row">` +
                            `<div class="adj-lbl">Line Spacing (mm)<span class="adj-sub">Vertical gap between text rows</span></div>` +
                            `<div class="adj-stepper">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('lineGap', -0.05, 0.2, 2.5)">&minus;</button>` +
                                `<input id="inp-lineGap" type="number" step="0.05" class="adj-input" oninput="onInputField('lineGap', this.value, 0.2, 2.5)">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('lineGap', 0.05, 0.2, 2.5)">+</button>` +
                            `</div>` +
                        `</div>` +
                        `<div class="adj-row">` +
                            `<div class="adj-lbl">QR / Barcode Size (mm)<span class="adj-sub">2D / 1D code size (4.0 &ndash; 10.5 mm)</span></div>` +
                            `<div class="adj-stepper">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('codeSize', -0.25, 4.0, 10.5)">&minus;</button>` +
                                `<input id="inp-codeSize" type="number" step="0.25" class="adj-input" oninput="onInputField('codeSize', this.value, 4.0, 10.5)">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('codeSize', 0.25, 4.0, 10.5)">+</button>` +
                            `</div>` +
                        `</div>` +
                        `<div class="adj-row">` +
                            `<div class="adj-lbl">Printable Body Width (mm)<span class="adj-sub">Tag body before right tail</span></div>` +
                            `<div class="adj-stepper">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('bodyWidth', -0.5, 30, 73.7)">&minus;</button>` +
                                `<input id="inp-bodyWidth" type="number" step="0.5" class="adj-input" oninput="onInputField('bodyWidth', this.value, 30, 73.7)">` +
                                `<button type="button" class="adj-btn-step" onclick="stepField('bodyWidth', 0.5, 30, 73.7)">+</button>` +
                            `</div>` +
                        `</div>` +
                    `</div>` +
                `</div>` +
                `${batchBarHtml}` +
                `<div class="adj-footer">` +
                    `<button type="button" class="btn-adj btn-adj-light" onclick="resetAdjustments()">Reset Default</button>` +
                    `<div class="adj-actions">` +
                        `<button type="button" class="btn-adj btn-adj-light" onclick="window.close()">Close</button>` +
                        `<button type="button" class="btn-adj btn-adj-save" onclick="persistAdjustments()">Save Settings</button>` +
                        `<button type="button" class="btn-adj btn-adj-print" onclick="saveAndPrint()">Save &amp; Print All (${ preparedItems.length }) &#9166;</button>` +
                    `</div>` +
                `</div>` +
            `</div>` +
            `<div id="print-mount"></div>` +
            `<script>${popupScript}<\/script></body></html>`
        );
        printWindow.document.close();
    }
</script>
