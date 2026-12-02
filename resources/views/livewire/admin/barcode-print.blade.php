<div>
    @push('styles')
    <style>
        /* Modern card styling */
        .barcode-print-page .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .barcode-print-page .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }

        .barcode-print-page .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 12px 12px 0 0 !important;
            padding: 1.25rem 1.5rem;
        }

        /* Stats cards */
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
        }

        .stats-card .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1;
        }

        .stats-card .stats-label {
            font-size: 0.85rem;
            opacity: 0.85;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* QR code display in table */
        .qr-display {
            background: #fff;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 6px;
            text-align: center;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Checkbox styling */
        .form-check-input:checked {
            background-color: #4361ee;
            border-color: #4361ee;
        }

        .form-check-input {
            width: 1.2rem;
            height: 1.2rem;
            cursor: pointer;
        }

        /* Table styling */
        .barcode-print-page .table th {
            border-top: none;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .barcode-print-page .table td {
            vertical-align: middle;
            padding: 0.75rem;
        }

        /* Selected row highlight */
        .barcode-print-page .table tbody tr.selected-row {
            background-color: rgba(67, 97, 238, 0.08);
        }

        /* Action buttons */
        .btn-print-all {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-print-all:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .stats-card .stats-number {
                font-size: 1.8rem;
            }
        }
    </style>
    @endpush

    <div class="container-fluid p-3 barcode-print-page">
        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-2">
                    <i class="bi bi-upc-scan text-primary me-2"></i> Barcode Print Center
                </h3>
                <p class="text-muted mb-0">Print QR code labels for newly generated products</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.settings') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-sliders me-2"></i> Print Setup
                </a>
                <button class="btn btn-print-all" wire:click="openLookupModal">
                    <i class="bi bi-search me-2"></i> Instant Barcode Print
                </button>
            </div>
        </div>

        {{-- Stats Row --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stats-number">{{ $totalUnprinted }}</div>
                            <div class="stats-label mt-1">Barcodes Pending Print</div>
                        </div>
                        <div>
                            <i class="bi bi-printer fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stats-number">{{ count($selectedProducts) }}</div>
                            <div class="stats-label mt-1">Selected for Print</div>
                        </div>
                        <div>
                            <i class="bi bi-check2-square fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-stretch">
                <div class="card w-100 border-0 shadow-sm d-flex justify-content-center" style="border-radius: 12px;">
                    <div class="card-body d-flex flex-column justify-content-center gap-2 p-3">
                        <button class="btn btn-print-all w-100" onclick="printSelectedLabels()"
                            {{ count($selectedProducts) === 0 ? 'disabled' : '' }}>
                            <i class="bi bi-printer me-2"></i> Print Selected ({{ count($selectedProducts) }})
                        </button>
                        <button class="btn btn-outline-success w-100" wire:click="markAsPrinted"
                            {{ count($selectedProducts) === 0 ? 'disabled' : '' }}>
                            <i class="bi bi-check-circle me-2"></i> Mark as Printed
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Product Table --}}
        <div class="card">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h5 class="fw-bold text-dark mb-1">
                        <i class="bi bi-list-ul text-primary me-2"></i> Products Waiting for Barcode Print
                    </h5>
                    <p class="text-muted small mb-0">Select products and click Print to generate QR code labels</p>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <div class="input-group" style="width: 280px;">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" wire:model.live="search"
                            placeholder="Search products...">
                    </div>
                    <select wire:model.live="perPage" class="form-select form-select-sm" style="width: 80px;">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 50px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" wire:model.live="selectAll"
                                            id="selectAllCheckbox">
                                    </div>
                                </th>
                                <th>No</th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Product Code</th>
                                <th>Barcode</th>
                                <th>QR Preview</th>
                                <th>Retail Price</th>
                                <th>Available Stock</th>
                                <th>Created</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $index => $product)
                            @php
                                $rawImage = method_exists($product, 'getRawOriginal') ? $product->getRawOriginal('image') : null;
                                $hasRealImage = !empty($rawImage) && $rawImage !== 'images/product.jpg';
                                $imagePath = $hasRealImage ? $rawImage : null;
                                $defaultImage = asset('images/product.jpg');
                                if ($imagePath && strpos($imagePath, 'storage/images/') === 0) {
                                    $imgFilename = substr($imagePath, strlen('storage/images/'));
                                    $imageUrl = url('/product-image-serve/' . $imgFilename);
                                } elseif ($imagePath) {
                                    $imageUrl = asset($imagePath);
                                } else {
                                    $imageUrl = null;
                                }
                            @endphp
                            <tr wire:key="barcode-{{ $product->id }}"
                                data-size="{{ $product->size ?? '' }}"
                                class="{{ in_array((string) $product->id, $selectedProducts) ? 'selected-row' : '' }}">
                                <td class="ps-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                            wire:model.live="selectedProducts"
                                            value="{{ $product->id }}"
                                            id="product-{{ $product->id }}">
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark">{{ $products->firstItem() + $index }}</span>
                                </td>
                                <td>
                                    @if($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}"
                                        class="img-thumbnail" style="width: 45px; height: 45px; object-fit: cover;"
                                        loading="lazy"
                                        onerror="this.onerror=null; this.src='{{ $defaultImage }}';">
                                    @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                        style="width: 45px; height: 45px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-medium text-dark">{{ $product->name }}</span>
                                    @if(!empty($product->size))
                                    <span class="badge bg-purple-subtle text-primary border border-primary-subtle py-0 px-1 ms-1" style="font-size: 0.72rem;">
                                        SZ: {{ $product->size }}
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $product->code }}</span>
                                </td>
                                <td>
                                    <code class="fs-6">{{ $product->barcode }}</code>
                                </td>
                                <td>
                                    <div class="qr-display">
                                        <div class="product-qr" id="qr-{{ $product->id }}"
                                            data-barcode="{{ $product->barcode }}"></div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">Rs.{{ number_format($product->retail_price ?? 0, 2) }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ ($product->available_stock ?? 0) > 0 ? 'bg-success' : 'bg-danger' }}">{{ $product->available_stock ?? 0 }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $product->created_at->format('d M Y') }}</small>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button class="btn btn-sm btn-outline-primary"
                                            onclick="printSingleLabel('{{ $product->barcode }}', '{{ $product->code }}', '{{ number_format($product->retail_price ?? 0, 2) }}', '{{ addslashes($product->size ?? '') }}')"
                                            title="Print this label">
                                            <i class="bi bi-printer"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success"
                                            wire:click="markSingleAsPrinted({{ $product->id }})"
                                            wire:confirm="Mark this barcode as printed?"
                                            title="Mark as printed">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                                        <h5 class="mt-3 fw-bold text-dark">All Barcodes Printed!</h5>
                                        <p class="text-muted">No products with unprinted barcodes found.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($products->hasPages())
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-center">
                        {{ $products->links('livewire.custom-pagination') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Instant Barcode Print Modal --}}
    @if($showLookupModal)
    <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="modal-title text-white fw-bold">
                        <i class="bi bi-upc-scan me-2"></i> Instant Barcode Print
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeLookupModal"></button>
                </div>
                <div class="modal-body p-4">
                    {{-- Search Input --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Enter Product Name, Code, or Barcode</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search text-primary"></i></span>
                            <input type="text" id="lookup-code-input" class="form-control form-control-lg"
                                wire:model="lookupCode"
                                wire:keydown.enter="searchProduct"
                                onpaste="setTimeout(() => { this.focus(); this.select(); }, 40);"
                                onfocus="this.select();"
                                onclick="this.select();"
                                placeholder="e.g. Necklace, PRD-001 or barcode number" autofocus autocomplete="off">
                            <button class="btn btn-primary px-4" wire:click="searchProduct">
                                <i class="bi bi-search me-1"></i> Search
                            </button>
                        </div>
                    </div>

                    {{-- Products List Details --}}
                    @if(!empty($lookupProducts))
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">
                            Found <strong class="text-primary">{{ count($lookupProducts) }}</strong> matching product{{ count($lookupProducts) > 1 ? 's' : '' }}
                        </span>
                    </div>

                    <div class="d-flex flex-column gap-3" style="max-height: 55vh; overflow-y: auto; padding-right: 4px;">
                        @foreach($lookupProducts as $product)
                        <div class="border rounded-3 p-3 bg-light shadow-sm">
                            <div class="d-flex flex-column flex-sm-row align-items-sm-start gap-3">
                                {{-- QR Preview --}}
                                <div class="flex-shrink-0 align-self-center align-self-sm-start">
                                    <div class="qr-display" style="width: 80px; height: 80px;">
                                        <div class="lookup-qr" id="lookup-qr-{{ $product['id'] }}"
                                            data-barcode="{{ $product['barcode'] }}"></div>
                                    </div>
                                </div>
                                {{-- Details --}}
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">{{ $product['name'] }}</h6>
                                    <table class="table table-sm table-borderless mb-0" style="font-size: 0.88rem;">
                                        <tr>
                                            <td class="text-muted py-0" style="width: 110px;">Product Code</td>
                                            <td class="py-0 fw-medium">{{ $product['code'] }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted py-0">Barcode</td>
                                            <td class="py-0"><code class="fw-bold">{{ $product['barcode'] }}</code></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted py-0">Retail Price</td>
                                            <td class="py-0 fw-bold text-success">Rs.{{ $product['retail_price'] }}</td>
                                        </tr>
                                        @if(!empty($product['size']))
                                        <tr>
                                            <td class="text-muted py-0">Size</td>
                                            <td class="py-0 fw-bold text-dark">{{ $product['size'] }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td class="text-muted py-0">Available Stock</td>
                                            <td class="py-0">
                                                <span class="badge {{ $product['available_stock'] > 0 ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $product['available_stock'] }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                {{-- Action Button --}}
                                <div class="flex-shrink-0 d-flex flex-column justify-content-center mt-2 mt-sm-0">
                                    <button class="btn btn-print-all btn-sm px-3 py-2 text-nowrap"
                                        onclick="printSingleLabel('{{ $product['barcode'] }}', '{{ $product['code'] }}', '{{ $product['retail_price'] }}', '{{ addslashes($product['size'] ?? '') }}')">
                                        <i class="bi bi-printer me-1"></i> Print Label
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bwip-js@3.0.4/dist/bwip-js-min.js"></script>
    <script>
        // ─── Settings from database (set by PHP / Livewire) ───────────────────
        const LABEL_ADJ_STORAGE_KEY = 'jg_zebra_zd230_print_adj_v1';

        const LABEL_SETTINGS = {
            width:       {{ $labelSettings['label_width'] }},
            height:      {{ $labelSettings['label_height'] }},
            padding:     {{ $labelSettings['label_padding'] }},
            textWidth:   {{ $labelSettings['label_text_width'] }},
            tailWidth:   {{ $labelSettings['label_tail_width'] }},
            tailHeight:  {{ $labelSettings['label_tail_height'] }},
            fontFamily:  '{{ addslashes($labelSettings['label_font_family']) }}',
            fontShop:    {{ $labelSettings['label_font_shop'] }},
            fontPrice:   {{ $labelSettings['label_font_price'] }},
            fontBarcode: {{ $labelSettings['label_font_barcode'] }},
            qrSize:      {{ $labelSettings['label_qr_size'] }},
            barcodeType: '{{ addslashes($labelSettings['label_barcode_type'] ?? 'datamatrix') }}',
            showShop:        {{ $labelSettings['label_show_shop'] ? 'true' : 'false' }},
            showBarcodeText: {{ $labelSettings['label_show_barcode_text'] ? 'true' : 'false' }},
            showQR:          {{ $labelSettings['label_show_qr'] ? 'true' : 'false' }},
            offsetY:     {{ $labelSettings['label_print_offset_y'] ?? 1.5 }},
            offsetX:     {{ $labelSettings['label_print_offset_x'] ?? 0 }},
            textScale:   {{ $labelSettings['label_print_text_scale'] ?? 92 }},
            lineGap:     {{ $labelSettings['label_print_line_gap'] ?? 0.65 }},
            codeSize:    {{ $labelSettings['label_print_code_size'] ?? 7.0 }},
            codeOffsetX: {{ $labelSettings['label_print_code_offset_x'] ?? 0 }},
            bodyWidth:   {{ $labelSettings['label_print_body_width'] ?? $labelSettings['label_width'] }},
            hasSavedAdj: {{ !empty($labelSettings['label_print_has_saved']) ? 'true' : 'false' }}
        };

        function loadPrintSettings() {
            const merged = Object.assign({}, LABEL_SETTINGS);
            try {
                const raw = localStorage.getItem(LABEL_ADJ_STORAGE_KEY);
                if (raw) {
                    const cached = JSON.parse(raw);
                    if (cached && typeof cached === 'object' && (!merged.hasSavedAdj || cached._localUpdated)) {
                        if (Number.isFinite(Number(cached.offsetY)))     merged.offsetY     = Number(cached.offsetY);
                        if (Number.isFinite(Number(cached.offsetX)))     merged.offsetX     = Number(cached.offsetX);
                        if (Number.isFinite(Number(cached.textScale)))   merged.textScale   = Number(cached.textScale);
                        if (Number.isFinite(Number(cached.lineGap)))     merged.lineGap     = Number(cached.lineGap);
                        if (Number.isFinite(Number(cached.codeSize)))    merged.codeSize    = Number(cached.codeSize);
                        if (Number.isFinite(Number(cached.codeOffsetX))) merged.codeOffsetX = Number(cached.codeOffsetX);
                        if (Number.isFinite(Number(cached.bodyWidth)))   merged.bodyWidth   = Number(cached.bodyWidth);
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
                hasSavedAdj: true
            });
            try {
                localStorage.setItem(LABEL_ADJ_STORAGE_KEY, JSON.stringify(Object.assign({}, adj, { _localUpdated: true })));
            } catch (e) {}

            try {
                const rootEl = document.querySelector('.barcode-print-page')?.closest('[wire\\:id]') || document.querySelector('[wire\\:id]');
                const wireComp = (rootEl && window.Livewire) ? window.Livewire.find(rootEl.getAttribute('wire:id')) : null;
                if (wireComp) {
                    wireComp.call('savePrintWindowAdjustments', {
                        label_print_offset_y:      Number(adj.offsetY),
                        label_print_offset_x:      Number(adj.offsetX),
                        label_print_text_scale:    Number(adj.textScale),
                        label_print_line_gap:      Number(adj.lineGap),
                        label_print_code_size:     Number(adj.codeSize),
                        label_print_code_offset_x: Number(adj.codeOffsetX),
                        label_print_body_width:    Number(adj.bodyWidth)
                    });
                }
            } catch (err) {
                console.error('Failed to persist print adjustments to server:', err);
            }
        };

        function renderBarcodeToCanvas(target, text, type) {
            if (!text) return;
            const canvas = typeof target === 'string' ? document.getElementById(target) : target;
            if (!canvas) return;

            let bcid = 'datamatrix';
            let opts = {
                text: text,
                scale: 3,
                padding: 0,
            };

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
            } else {
                bcid = 'datamatrix'; // Default ECC 200
            }
            opts.bcid = bcid;

            try {
                bwipjs.toCanvas(canvas, opts);
            } catch (e) {
                console.error('bwipjs render error:', e);
            }
        }

        // ─── Zebra ZD230 (203 dpi) 2.902" x 0.5" Dot-Aligned Label Renderer ───
        // Exact media size: 2.902 x 0.5 in = 589.106 x 101.5 dots at 203 dpi (73.71 x 12.70 mm).
        // Renders both text (Zebra ZPL-style 10x16 dot-matrix monospace with 2-dot stems & slashed zero)
        // and 2D/1D barcodes as crisp axis-aligned SVG paths on the 203-dpi dot grid so browser printing
        // never triggers greyscale halftone dithering, tail bleed, or page-size mismatches.
        const ZEBRA_DPI = 203;
        const LABEL_WIDTH_IN = 2.902;
        const LABEL_HEIGHT_IN = 0.5;
        const LABEL_VIEWBOX_W = LABEL_WIDTH_IN * ZEBRA_DPI;  // 589.106 dots
        const LABEL_VIEWBOX_H = LABEL_HEIGHT_IN * ZEBRA_DPI; // 101.5 dots
        const DOTS_PER_MM = ZEBRA_DPI / 25.4;                // ~7.9921 dots/mm
        const GLYPH_W = 10;
        const GLYPH_CAP_H = 16;

        // 10-dot wide x 16-row (+2 descender row) Zebra-style 203-dpi bitmap monospace glyphs
        const ZEBRA_DOT_GLYPHS = {
            " ":"000000000000000000000000000000000000000000000000", "0":"0fc1fe30330730e31b31b3333333633631c33833031fe0fc", "1":"0300700f01b00300300300300300300300300300301fe1fe", "2":"0fc1fe30300300300600c0180300600c01803003003ff3ff",
            "3":"0fc1fe30300300300607c07c0060030030030033031fe0fc", "4":"01c03c07c06c0cc18c18c30c30c3ff3ff00c00c00c00c00c", "5":"3ff3ff3003003003003fc3fe0030030030030033031fe0fc", "6":"07c0fe18330030030037c3fe3833033033033033031fe0fc",
            "7":"3ff3ff00300300600c00c018030030060060060060060060", "8":"0fc1fe3033033031860fc0fc1863033033033033031fe0fc", "9":"0fc1fe3033033033033071ff0fb0030030030033031fe0fc", "A":"0780fc1863033033033033ff3ff303303303303303303303",
            "B":"3fc3fe3033033033063fc3fc3063033033033033033fe3fc", "C":"0fc1fe3033003003003003003003003003003003031fe0fc", "D":"3f83fc3063033033033033033033033033033033063fc3f8", "E":"3ff3ff3003003003003fc3fc3003003003003003003ff3ff",
            "F":"3ff3ff3003003003003fc3fc300300300300300300300300", "G":"0fc1fe30330030030030031f31f3033033033033031fe0fc", "H":"3033033033033033033ff3ff303303303303303303303303", "I":"1fe1fe0300300300300300300300300300300300301fe1fe",
            "J":"07f07f00c00c00c00c00c00c00c00c00c30c30c30c1f80f0", "K":"30630c3183303603c03e03e037033031830c30c306303303", "L":"3003003003003003003003003003003003003003003ff3ff", "M":"3033873cf37b333333303303303303303303303303303303",
            "N":"3033833c33c336336333333331b31b30f30f307303303303", "O":"0fc1fe3033033033033033033033033033033033031fe0fc", "P":"3fc3fe3033033033033063fc3f8300300300300300300300", "Q":"0fc1fe30330330330330330330330331b30f3071871fe0fb",
            "R":"3fc3fe3033033033063fc3fc31830c30c306306303303303", "S":"0fc1fe3033001800f007c01e0060030030033033031fe0fc", "T":"3ff3ff030030030030030030030030030030030030030030", "U":"3033033033033033033033033033033033033033031fe0fc",
            "V":"3033033033033033033033031861860cc0cc078078030030", "W":"30330330330330330330330330330333333337b3cf387303", "X":"3033031861860cc0780300780780cc186186303303303303", "Y":"3033031861860cc078030030030030030030030030030030",
            "Z":"3ff3ff00300600c0180180300600600c01803003003ff3ff", "a":"0000000000000fc1fe3030030ff1ff3033033033071ff0fb", "b":"30030030030037c3fe3833033033033033033033833fe37c", "c":"0000000000000fc1fe3033003003003003003003031fe0fc",
            "d":"0030030030030fb1ff3073033033033033033033071ff0fb", "e":"0000000000000fc1fe3033033ff3ff3003003003031fe0fc", "f":"03e07e0c00c00c03fc3fc0c00c00c00c00c00c00c00c00c0", "g":"0000000000000fb1ff3073033033033033071ff0fb0033061fc0f8",
            "h":"30030030030037c3fe383303303303303303303303303303", "i":"0300300000000f00f00300300300300300300300301fe1fe", "j":"00c00c00000003c03c00c00c00c00c00c00c00c00c30c30c1f80f0", "k":"30030030030030630c3183303e03e033031830c306303303",
            "l":"0f00f00300300300300300300300300300300300301fe1fe", "m":"0000000000003fc3ff333333333333333333333333333333", "n":"00000000000037c3fe383303303303303303303303303303", "o":"0000000000000fc1fe3033033033033033033033031fe0fc",
            "p":"00000000000037c3fe3833033033033033833fe37c300300300300", "q":"0000000000000fb1ff3073033033033033071ff0fb003003003003", "r":"00000000000037c3fe383300300300300300300300300300", "s":"0000000000000fc1fe3063001f807e0030033033031fe0fc",
            "t":"0600600600603fc3fc06006006006006006006006603e01c", "u":"0000000000003033033033033033033033033033071ff0fb", "v":"0000000000003033033033031861860cc0cc078078030030", "w":"00000000000030330330330333333333337b3cf3cf186186",
            "x":"0000000000003033031860cc0780300780cc186186303303", "y":"0000000000003033033033033033033071ff0fb0030033061fc0f8", "z":"0000000000003ff3ff00600c0180300600c01803003ff3ff", ".":"000000000000000000000000000000000000000070070070",
            ",":"0000000000000000000000000000000000000000700700300600c0", ":":"000000000000070070070000000000000000070070070000", ";":"0000000000000700700700000000000000000700700300600c0000", "-":"0000000000000000000001fe1fe000000000000000000000",
            "_":"0000000000000000000000000000000000000000003ff3ff", "/":"00300300600600c00c0180180300300600600c00c0180180", "+":"0000000000300300300303ff3ff030030030030000000000", "#":"0cc0cc0cc0cc3ff3ff0cc0cc0cc0cc3ff3ff0cc0cc0cc0cc",
            "&":"0000f81fc30c30c1980f00f019b30f30630e31e3361f30f3", "(":"01c0380600c00c01801801801801801800c00c006003801c", ")":"0e007001800c00c00600600600600600600c00c0180700e0", "%":"1c33633661c600c0180300300600600c018e19b31b31b00e",
            "*":"0000000301b60fc0783ff0780fc1b6030000000000000000", "!":"030030030030030030030030030030030000000030030030", "?":"0fc1fe30300300300601c038030030030000000030030030", "'":"030030060060000000000000000000000000000000000000",
            "\"":"0cc0cc0cc0cc000000000000000000000000000000000000", "=":"0000000000000001fe1fe0000001fe1fe000000000000000", "$":"0300fc1fe3333301b00fc07e0330333333331fe0fc030030", "@":"0fc1fe30333e37336336336336337733c3003003031fe0fc",
            "[":"0fc0fc0c00c00c00c00c00c00c00c00c00c00c00c00fc0fc", "]":"0fc0fc00c00c00c00c00c00c00c00c00c00c00c00c0fc0fc", "\\":"3003001801800c00c006006003003001801800c00c006006", "|":"030030030030030030030030030030030030030030030030",
            "<":"00600e01c0380700e01c03803801c00e007003801c00e006", ">":"1801c00e007003801c00e00700700e01c0380700e01c0180", "~":"0000000000000000001863ce37b078000000000000000000", "^":"0300780cc186303303000000000000000000000000000000"
        };

        const _decodedGlyphCache = {};
        function getGlyphRows(ch) {
            if (_decodedGlyphCache[ch]) return _decodedGlyphCache[ch];
            const hex = ZEBRA_DOT_GLYPHS[ch]
                || ZEBRA_DOT_GLYPHS[ch.toUpperCase()]
                || ZEBRA_DOT_GLYPHS['?'];
            const rowCount = Math.floor(hex.length / 3);
            const rows = new Array(rowCount);
            for (let r = 0; r < rowCount; r++) {
                const bits = parseInt(hex.slice(r * 3, r * 3 + 3), 16);
                const row = new Array(GLYPH_W);
                for (let c = 0; c < GLYPH_W; c++) {
                    row[c] = ((bits >> (GLYPH_W - 1 - c)) & 1) === 1;
                }
                rows[r] = row;
            }
            _decodedGlyphCache[ch] = rows;
            return rows;
        }

        function cleanLabelField(value) {
            return String(value ?? '').replace(/[\u00A0\r\n\t]+/g, ' ').trim();
        }

        function escapeLabelText(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[character]);
        }

        // Merge contiguous horizontal runs and matching vertical rows into seamless SVG rectangles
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
                active.forEach(rect => rects.push(rect));
                active = nextActive;
            }
            active.forEach(rect => rects.push(rect));

            let d = '';
            for (let i = 0; i < rects.length; i++) {
                const rc = rects[i];
                const x = originX + rc.cStart * dotW;
                const y = originY + rc.rStart * dotH;
                const w = (rc.cEnd - rc.cStart) * dotW;
                const h = (rc.rEnd - rc.rStart) * dotH;
                d += `M${x} ${y}h${w}v${h}h-${w}Z`;
            }
            return d;
        }

        function gcdInt(a, b) {
            let x = Math.abs(a), y = Math.abs(b);
            while (y) { const t = x % y; x = y; y = t; }
            return x || 1;
        }

        // Extract exact 1:1 module matrix from bwip-js so each module maps to crisp Zebra dots
        function extractBarcodeMatrix(barcodeText, barcodeType) {
            if (typeof bwipjs === 'undefined' || !barcodeText) return null;
            const canvas = document.createElement('canvas');
            const isQrLow = barcodeType === 'qrcode_l';
            const isQrMedium = barcodeType === 'qrcode_m';
            const isLinear = barcodeType === 'code128';
            const bcid = (isQrLow || isQrMedium) ? 'qrcode' : (isLinear ? 'code128' : 'datamatrix');
            const opts = { bcid, text: barcodeText, scale: 1, padding: 0 };
            if (isQrLow) opts.eclevel = 'L';
            if (isQrMedium) opts.eclevel = 'M';
            if (isLinear) {
                opts.height = 8;
                opts.includetext = false;
            }

            try {
                bwipjs.toCanvas(canvas, opts);
            } catch (e) {
                console.error('Barcode matrix extraction error:', e);
                return null;
            }

            const w = canvas.width;
            const h = canvas.height;
            if (!w || !h) return null;
            const ctx = canvas.getContext('2d');
            const data = ctx.getImageData(0, 0, w, h).data;
            const isBlack = (x, y) => {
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
            const grid = Array.from({ length: rows }, (_, r) => {
                const py = Math.min(h - 1, Math.floor((r + 0.5) * stepY));
                return Array.from({ length: cols }, (__, c) => {
                    const px = Math.min(w - 1, Math.floor((c + 0.5) * stepX));
                    return isBlack(px, py);
                });
            });

            return { cols, rows, grid, isLinear };
        }

        function clampNum(val, min, max, fallback) {
            const n = Number(val);
            if (!Number.isFinite(n)) return fallback;
            return Math.min(max, Math.max(min, n));
        }

        // Render a single line of dot-matrix text at (x0, y0) with vertical scale `scaleY` and max width `maxWidthDots`
        function renderScaledDotText(text, x0, y0, scaleY, maxWidthDots) {
            const clean = cleanLabelField(text);
            if (!clean) return { svg: '', widthDots: 0 };
            const len = clean.length;

            let pitch = 13;
            if ((len * 13 - 3) * scaleY > maxWidthDots) pitch = 12;
            if ((len * 12 - 2) * scaleY > maxWidthDots) pitch = 11;

            const totalCols = len * pitch - (pitch - GLYPH_W);
            const grid = Array.from({ length: 18 }, () => new Array(totalCols).fill(false));

            for (let i = 0; i < len; i++) {
                const g = getGlyphRows(clean[i]);
                const colOffset = i * pitch;
                for (let r = 0; r < g.length; r++) {
                    const row = g[r];
                    for (let c = 0; c < GLYPH_W; c++) {
                        if (row[c]) grid[r][colOffset + c] = true;
                    }
                }
            }

            const pathData = booleanGridToPath(grid, 0, 0, 1, 1);
            if (!pathData) return { svg: '', widthDots: 0 };

            const naturalScaledW = totalCols * scaleY;
            const scaleX = naturalScaledW <= maxWidthDots ? scaleY : (maxWidthDots / totalCols);
            const finalW = totalCols * scaleX;

            const isIdentity = Math.abs(scaleX - 1) < 0.0001 && Math.abs(scaleY - 1) < 0.0001;
            const svg = isIdentity
                ? `<g transform="translate(${x0.toFixed(2)} ${y0.toFixed(2)})"><path d="${pathData}" fill="#000"/></g>`
                : `<g transform="translate(${x0.toFixed(2)} ${y0.toFixed(2)}) scale(${scaleX.toFixed(4)} ${scaleY.toFixed(4)})"><path d="${pathData}" fill="#000"/></g>`;

            return { svg, widthDots: finalW };
        }

        // Build SVG + live measurement metrics for either print (#print-mount, guides=false) or live preview (guides=true)
        function renderLabelWithAdjustments(item, baseSettings, adj, includeGuides) {
            const cleanBarcode = item.cleanBarcode ?? cleanLabelField(item.barcode);
            const cleanPrice = item.cleanPrice ?? cleanLabelField(item.price || '0.00').replace(/^Rs\.?\s*/i, '');
            const cleanSize = item.cleanSize ?? cleanLabelField(item.size).replace(/^(sz:?|size:?)\s*/i, '');
            const matrix = item.matrix !== undefined
                ? item.matrix
                : (baseSettings.showQR && cleanBarcode ? extractBarcodeMatrix(cleanBarcode, baseSettings.barcodeType) : null);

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
            const offsetYDots = clampNum(adj.offsetY, -6, 6, 1.5) * DOTS_PER_MM;
            const codeExtraXDots = clampNum(adj.codeOffsetX, -12, 12, 0) * DOTS_PER_MM;
            const scaleY = clampNum(adj.textScale, 65, 130, 92) / 100;
            const lineGapDots = clampNum(adj.lineGap, 0.2, 2.5, 0.65) * DOTS_PER_MM;
            const targetCodeDots = clampNum(adj.codeSize, 4.0, 10.5, 7.0) * DOTS_PER_MM;

            // Vertical center shifted by offsetY (+ moves down to clear top gap on Zebra ZD230)
            const centerYDots = (LABEL_VIEWBOX_H / 2) + offsetYDots;

            // Left flap text block
            const rawPadDots = (Number(baseSettings.padding) || 2.5) * DOTS_PER_MM;
            const padLeftDots = clampNum(rawPadDots, 14, 20, 18);
            const textX0 = padLeftDots + offsetXDots;
            const maxTextDots = Math.max(60, textFlapDots - padLeftDots - 8);

            const lines = [];
            if (baseSettings.showShop) lines.push('JAFFNA GOLD');
            lines.push('Rs.' + (cleanPrice || '0.00'));
            if (baseSettings.showBarcodeText && cleanBarcode) lines.push(cleanBarcode);

            const scaledCapH = GLYPH_CAP_H * scaleY;
            const totalTextH = lines.length * scaledCapH + Math.max(0, lines.length - 1) * lineGapDots;
            const startY = centerYDots - (totalTextH / 2);

            let dataSvg = '';
            let maxRenderedTextW = 0;
            lines.forEach((lineText, idx) => {
                const lineY = startY + idx * (scaledCapH + lineGapDots);
                const res = renderScaledDotText(lineText, textX0, lineY, scaleY, maxTextDots);
                dataSvg += res.svg;
                if (res.widthDots > maxRenderedTextW) maxRenderedTextW = res.widthDots;
            });

            // Right flap: optional jewelry size + 2D/1D barcode
            let renderedCodeWDots = 0;
            let renderedCodeHDots = 0;
            if (hasRightFlap) {
                const rxMin = textFlapDots + 8 + offsetXDots + codeExtraXDots;
                const rxMax = bodyDots - 14 + offsetXDots + codeExtraXDots;
                const usableRightDots = Math.max(36, rxMax - rxMin);

                let buildCodeAtX = null;
                if (matrix) {
                    const sizeReserveDots = cleanSize ? Math.min(58, (cleanSize.length * 12 + 10) * scaleY) : 0;
                    const maxCodeWidthDots = Math.max(28, usableRightDots - sizeReserveDots);

                    if (matrix.isLinear) {
                        renderedCodeHDots = Math.min(64, targetCodeDots * 0.85);
                        renderedCodeWDots = Math.min(maxCodeWidthDots, Math.max(matrix.cols * 0.8, targetCodeDots * 1.8));
                        const modW = renderedCodeWDots / matrix.cols;
                        const barY = centerYDots - (renderedCodeHDots / 2);
                        const rawPath = booleanGridToPath(matrix.grid, 0, 0, 1, 1);
                        buildCodeAtX = (codeX) => rawPath
                            ? `<g transform="translate(${codeX.toFixed(2)} ${barY.toFixed(2)}) scale(${modW.toFixed(4)} ${renderedCodeHDots.toFixed(4)})"><path d="${rawPath}" fill="#000"/></g>`
                            : '';
                    } else {
                        const availBox = Math.min(targetCodeDots, maxCodeWidthDots);
                        const maxDim = Math.max(matrix.cols, matrix.rows);
                        const modSize = availBox / maxDim;
                        renderedCodeWDots = matrix.cols * modSize;
                        renderedCodeHDots = matrix.rows * modSize;
                        const codeY = centerYDots - (renderedCodeHDots / 2);
                        const rawPath = booleanGridToPath(matrix.grid, 0, 0, 1, 1);
                        buildCodeAtX = (codeX) => rawPath
                            ? `<g transform="translate(${codeX.toFixed(2)} ${codeY.toFixed(2)}) scale(${modSize.toFixed(4)} ${modSize.toFixed(4)})"><path d="${rawPath}" fill="#000"/></g>`
                            : '';
                    }
                }

                if (cleanSize && buildCodeAtX) {
                    const gapBetween = 9;
                    const maxSizeDots = Math.max(22, usableRightDots - renderedCodeWDots - gapBetween);
                    const sizeY = centerYDots - (scaledCapH / 2);
                    const estCols = cleanSize.length * 12 - 2;
                    const estSizeW = Math.min(maxSizeDots, estCols * scaleY);
                    const groupW = estSizeW + gapBetween + renderedCodeWDots;
                    const groupX = rxMin + Math.max(0, (usableRightDots - groupW) / 2);
                    const szRes = renderScaledDotText(cleanSize, groupX, sizeY, scaleY, maxSizeDots);
                    dataSvg += szRes.svg;
                    dataSvg += buildCodeAtX(groupX + szRes.widthDots + gapBetween);
                } else if (buildCodeAtX) {
                    const codeX = rxMin + Math.max(0, (usableRightDots - renderedCodeWDots) / 2);
                    dataSvg += buildCodeAtX(codeX);
                } else if (cleanSize) {
                    const sizeY = centerYDots - (scaledCapH / 2);
                    const estSizeW = Math.min(usableRightDots, (cleanSize.length * 12 - 2) * scaleY);
                    const sizeX = rxMin + Math.max(0, (usableRightDots - estSizeW) / 2);
                    dataSvg += renderScaledDotText(cleanSize, sizeX, sizeY, scaleY, usableRightDots).svg;
                }
            }

            let guideSvg = '';
            if (includeGuides) {
                // Visual representation of physical 0.5" pitch roll (gap ~0..17 dots, white sticker ~17..100 dots, plus right rat-tail)
                const stickerTop = 17;
                const stickerH = 83;
                const tailStart = bodyDots;
                const tailEnd = LABEL_VIEWBOX_W - 2;
                const tailH = 30;
                const tailY = stickerTop + (stickerH - tailH) / 2;
                guideSvg =
                    `<rect x="0" y="0" width="${LABEL_VIEWBOX_W}" height="${LABEL_VIEWBOX_H}" fill="#cbd5e1"/>` +
                    (tailEnd > tailStart + 8
                        ? `<rect x="${tailStart - 4}" y="${tailY}" width="${tailEnd - tailStart + 4}" height="${tailH}" rx="4" fill="#f8fafc" stroke="#94a3b8" stroke-width="1"/>`
                        : '') +
                    `<rect x="1" y="${stickerTop}" width="${bodyDots - 1}" height="${stickerH}" rx="9" fill="#ffffff" stroke="#64748b" stroke-width="1.2"/>` +
                    (hasRightFlap
                        ? `<line x1="${textFlapDots.toFixed(1)}" y1="${stickerTop + 2}" x2="${textFlapDots.toFixed(1)}" y2="${stickerTop + stickerH - 2}" stroke="#94a3b8" stroke-width="1" stroke-dasharray="3,3"/>`
                        : '');
            }

            const ariaDesc = escapeLabelText([
                baseSettings.showShop ? 'JAFFNA GOLD' : '',
                'Rs.' + cleanPrice,
                cleanBarcode,
                cleanSize
            ].filter(Boolean).join(' '));

            const svgAttrs = includeGuides
                ? `class="preview-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${LABEL_VIEWBOX_W} ${LABEL_VIEWBOX_H}" shape-rendering="crispEdges"`
                : `class="label-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${LABEL_VIEWBOX_W} ${LABEL_VIEWBOX_H}" width="${LABEL_WIDTH_IN}in" height="${LABEL_HEIGHT_IN}in" shape-rendering="crispEdges" role="img" aria-label="${ariaDesc}"`;

            return {
                svg: `<svg ${svgAttrs}>${guideSvg}${dataSvg}</svg>`,
                metrics: {
                    bodyMM: bodyMM,
                    textFlapMM: textFlapMM,
                    rightFlapMM: Math.max(0, bodyMM - textFlapMM),
                    textWidthMM: maxRenderedTextW / DOTS_PER_MM,
                    textHeightMM: totalTextH / DOTS_PER_MM,
                    codeWidthMM: renderedCodeWDots / DOTS_PER_MM,
                    codeHeightMM: renderedCodeHDots / DOTS_PER_MM,
                    matrixDims: matrix ? `${matrix.cols}x${matrix.rows}` : 'off'
                }
            };
        }

        function buildSingleLabelSvg(item, settings) {
            const adj = {
                offsetY:     settings.offsetY ?? 1.5,
                offsetX:     settings.offsetX ?? 0.0,
                textScale:   settings.textScale ?? 92,
                lineGap:     settings.lineGap ?? 0.65,
                codeSize:    settings.codeSize ?? 7.0,
                codeOffsetX: settings.codeOffsetX ?? 0.0,
                bodyWidth:   settings.bodyWidth ?? settings.width ?? 48
            };
            return `<div class="label-wrapper">${renderLabelWithAdjustments(item, settings, adj, false).svg}</div>`;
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
                        padding: 14px;
                    }
                    #print-mount { display: none; }
                    .adj-shell {
                        max-width: 760px;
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
                        padding: 12px 16px;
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
                        padding: 14px 16px;
                        background: #f8fafc;
                        border-bottom: 1px solid #e2e8f0;
                    }
                    .adj-preview-top {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 8px;
                        font-size: 11.5px;
                        color: #475569;
                    }
                    .adj-preview-stage {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        padding: 12px;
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
                    .adj-grid {
                        display: grid;
                        grid-template-columns: 1fr 1fr;
                        gap: 12px;
                        padding: 14px 16px;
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
                        margin-bottom: 8px;
                    }
                    .adj-row {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        gap: 8px;
                        padding: 5px 0;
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
                        width: 64px;
                        height: 26px;
                        text-align: center;
                        border: 1px solid #cbd5e1;
                        border-radius: 6px;
                        font-size: 12px;
                        font-weight: 600;
                        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                    }
                    .adj-footer {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 8px;
                        padding: 12px 16px;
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
                        shape-rendering: crispEdges;
                    }
                }
            `;
        }

        function openLabelPrintWindow(items, settings) {
            if (!Array.isArray(items) || items.length === 0) return;
            const printWindow = window.open('', '_blank', 'width=800,height=600');
            if (!printWindow) return;

            // Pre-extract 1:1 barcode matrices once so popup adjustments re-render in <1ms with zero external scripts
            const preparedItems = items.map(item => {
                const cleanBarcode = cleanLabelField(item.barcode);
                const cleanPrice = cleanLabelField(item.price || '0.00').replace(/^Rs\.?\s*/i, '');
                const cleanSize = cleanLabelField(item.size).replace(/^(sz:?|size:?)\s*/i, '');
                const matrix = (settings.showQR && cleanBarcode)
                    ? extractBarcodeMatrix(cleanBarcode, settings.barcodeType)
                    : null;
                return { cleanBarcode, cleanPrice, cleanSize, matrix };
            });

            const initialAdj = {
                offsetY:     clampNum(settings.offsetY, -6, 6, 1.5),
                offsetX:     clampNum(settings.offsetX, -15, 15, 0.0),
                textScale:   clampNum(settings.textScale, 65, 130, 92),
                lineGap:     clampNum(settings.lineGap, 0.2, 2.5, 0.65),
                codeSize:    clampNum(settings.codeSize, 4.0, 10.5, 7.0),
                codeOffsetX: clampNum(settings.codeOffsetX, -12, 12, 0.0),
                bodyWidth:   clampNum(settings.bodyWidth ?? settings.width, 30, 73.7, 48)
            };

            const safeJson = (obj) => JSON.stringify(obj).replace(/</g, '\\u003c');

            const popupScript = `
                const ZEBRA_DPI = ${ZEBRA_DPI};
                const LABEL_WIDTH_IN = ${LABEL_WIDTH_IN};
                const LABEL_HEIGHT_IN = ${LABEL_HEIGHT_IN};
                const LABEL_VIEWBOX_W = ${LABEL_VIEWBOX_W};
                const LABEL_VIEWBOX_H = ${LABEL_VIEWBOX_H};
                const DOTS_PER_MM = ${DOTS_PER_MM};
                const GLYPH_W = ${GLYPH_W};
                const GLYPH_CAP_H = ${GLYPH_CAP_H};
                const STORAGE_KEY = ${safeJson(LABEL_ADJ_STORAGE_KEY)};
                const ZEBRA_DOT_GLYPHS = ${safeJson(ZEBRA_DOT_GLYPHS)};
                const BASE_SETTINGS = ${safeJson(settings)};
                const ITEMS = ${safeJson(preparedItems)};
                const DEFAULT_ADJ = { offsetY: 1.5, offsetX: 0.0, textScale: 92, lineGap: 0.65, codeSize: 7.0, codeOffsetX: 0.0, bodyWidth: ${Number(settings.width) || 48} };
                let adj = ${safeJson(initialAdj)};
                let previewIdx = 0;
                const _decodedGlyphCache = {};

                ${getGlyphRows.toString()}
                ${cleanLabelField.toString()}
                ${escapeLabelText.toString()}
                ${booleanGridToPath.toString()}
                ${clampNum.toString()}
                ${renderScaledDotText.toString()}
                function extractBarcodeMatrix() { return null; }
                ${renderLabelWithAdjustments.toString()}

                function syncInputsFromAdj() {
                    document.getElementById('inp-offsetY').value = Number(adj.offsetY).toFixed(2);
                    document.getElementById('inp-offsetX').value = Number(adj.offsetX).toFixed(2);
                    document.getElementById('inp-codeOffsetX').value = Number(adj.codeOffsetX).toFixed(2);
                    document.getElementById('inp-textScale').value = Math.round(Number(adj.textScale));
                    document.getElementById('inp-lineGap').value = Number(adj.lineGap).toFixed(2);
                    document.getElementById('inp-codeSize').value = Number(adj.codeSize).toFixed(2);
                    document.getElementById('inp-bodyWidth').value = Number(adj.bodyWidth).toFixed(1);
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
                        '<span class="adj-metric-pill">Text Data: ' + m.textWidthMM.toFixed(1) + ' x ' + m.textHeightMM.toFixed(1) + ' mm (' + Math.round(adj.textScale) + '%)</span>' +
                        '<span class="adj-metric-pill">Code Data: ' + m.codeWidthMM.toFixed(1) + ' x ' + m.codeHeightMM.toFixed(1) + ' mm (' + m.matrixDims + ')</span>' +
                        '<span class="adj-metric-pill">Margin Y: ' + signY + ' mm | X: ' + signX + ' mm</span>';

                    const idxEl = document.getElementById('preview-counter');
                    if (idxEl) idxEl.textContent = 'Label ' + (previewIdx + 1) + ' of ' + ITEMS.length + (prevItem.cleanBarcode ? ' (' + prevItem.cleanBarcode + ')' : '');

                    // Rebuild pure print-only labels (zero guides, zero borders)
                    document.getElementById('print-mount').innerHTML = ITEMS.map(function(it) {
                        return '<div class="label-wrapper">' + renderLabelWithAdjustments(it, BASE_SETTINGS, adj, false).svg + '</div>';
                    }).join('');
                }

                function markDirty() {
                    const badge = document.getElementById('save-status');
                    badge.textContent = 'Unsaved changes';
                    badge.classList.remove('saved');
                }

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
                    syncInputsFromAdj();
                    markDirty();
                    refreshAll();
                };

                window.saveAndPrint = function() {
                    window.persistAdjustments();
                    requestAnimationFrame(function() {
                        window.focus();
                        window.print();
                    });
                };

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && document.activeElement?.tagName !== 'BUTTON') {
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

            printWindow.document.open();
            printWindow.document.write(
                `<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Zebra Label Print & Margin Setup</title>` +
                `<style>${buildLabelCSS()}</style></head><body>` +
                `<div class="adj-shell no-print">` +
                    `<div class="adj-header">` +
                        `<div><h1>Zebra ZD230 Print Preview &amp; Margin Setup</h1></div>` +
                        `<div style="display:flex;gap:6px;align-items:center;">` +
                            `<span class="adj-badge">203 DPI &middot; ${ preparedItems.length } Label${ preparedItems.length > 1 ? 's' : '' }</span>` +
                            `<span id="save-status" class="adj-badge saved">Ready</span>` +
                        `</div>` +
                    `</div>` +
                    `<div class="adj-preview-box">` +
                        `<div class="adj-preview-top">` +
                            `<span id="preview-counter">Live Tag Preview (white body + fold line + right tail guide)</span>` +
                            `${pagerButtons}` +
                        `</div>` +
                        `<div id="preview-stage" class="adj-preview-stage"></div>` +
                        `<div id="metrics-bar" class="adj-metrics"></div>` +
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
                                `<div class="adj-lbl">Text Data Size (%)<span class="adj-sub">Font scale (65% &ndash; 130%)</span></div>` +
                                `<div class="adj-stepper">` +
                                    `<button type="button" class="adj-btn-step" onclick="stepField('textScale', -4, 65, 130)">&minus;</button>` +
                                    `<input id="inp-textScale" type="number" step="1" class="adj-input" oninput="onInputField('textScale', this.value, 65, 130)">` +
                                    `<button type="button" class="adj-btn-step" onclick="stepField('textScale', 4, 65, 130)">+</button>` +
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
                    `<div class="adj-footer">` +
                        `<button type="button" class="btn-adj btn-adj-light" onclick="resetAdjustments()">Reset Default</button>` +
                        `<div class="adj-actions">` +
                            `<button type="button" class="btn-adj btn-adj-light" onclick="window.close()">Close</button>` +
                            `<button type="button" class="btn-adj btn-adj-save" onclick="persistAdjustments()">Save Margin</button>` +
                            `<button type="button" class="btn-adj btn-adj-print" onclick="saveAndPrint()">Save &amp; Print &#9166;</button>` +
                        `</div>` +
                    `</div>` +
                `</div>` +
                `<div id="print-mount"></div>` +
                `<script>${popupScript}<\/script></body></html>`
            );
            printWindow.document.close();
        }

        // ─── Print single label ───────────────────────────────────────────────
        function printSingleLabel(barcode, productCode, retailPrice, size) {
            const s = loadPrintSettings();
            openLabelPrintWindow([{ barcode, price: retailPrice, size }], s);
            setTimeout(() => {
                const lookupInput = document.getElementById('lookup-code-input');
                if (lookupInput) {
                    lookupInput.focus();
                    lookupInput.select();
                }
            }, 300);
        }

        // ─── Print selected labels (bulk) ─────────────────────────────────────
        function printSelectedLabels() {
            const selectedCheckboxes = document.querySelectorAll('input[type="checkbox"][wire\\:model\\.live="selectedProducts"]:checked');
            if (selectedCheckboxes.length === 0) {
                Swal.fire({icon:'warning', title:'No Selection', text:'Please select at least one product.', timer:2000, showConfirmButton:false});
                return;
            }

            const labelData = [];
            selectedCheckboxes.forEach(function(cb) {
                const row = cb.closest('tr');
                if (row) {
                    const cells = row.querySelectorAll('td');
                    const barcode     = cells[5] ? cells[5].textContent.trim() : '';
                    let retailPrice   = cells[7] ? cells[7].textContent.trim() : '0.00';
                    retailPrice       = retailPrice.replace(/^Rs\.?\s*/i, '');
                    const size        = row.dataset.size ? row.dataset.size.trim() : '';
                    labelData.push({ barcode, price: retailPrice, size });
                }
            });

            if (labelData.length === 0) return;

            const s = loadPrintSettings();

            openLabelPrintWindow(labelData, s);
        }

        // ─── QR/Barcode rendering in table ────────────────────────────────────
        function renderQRCodes() {
            document.querySelectorAll('.product-qr[data-barcode]').forEach(function(el) {
                const barcode = el.dataset.barcode ? el.dataset.barcode.trim() : '';
                if (!barcode) {
                    el.innerHTML = '';
                    el.dataset.renderedBarcode = '';
                    return;
                }
                if (el.dataset.renderedBarcode === barcode && el.querySelector('canvas')) {
                    return;
                }
                el.innerHTML = '';
                el.dataset.renderedBarcode = barcode;
                const canvas = document.createElement('canvas');
                el.appendChild(canvas);
                renderBarcodeToCanvas(canvas, barcode, LABEL_SETTINGS.barcodeType);
            });
        }

        function renderLookupQR() {
            document.querySelectorAll('.lookup-qr[data-barcode]').forEach(function(el) {
                const barcode = el.dataset.barcode ? el.dataset.barcode.trim() : '';
                if (!barcode) {
                    el.innerHTML = '';
                    el.dataset.renderedBarcode = '';
                    return;
                }
                if (el.dataset.renderedBarcode === barcode && el.querySelector('canvas')) return;
                el.innerHTML = '';
                el.dataset.renderedBarcode = barcode;
                const canvas = document.createElement('canvas');
                el.appendChild(canvas);
                renderBarcodeToCanvas(canvas, barcode, LABEL_SETTINGS.barcodeType);
            });
        }

        // ─── Init ─────────────────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', function() {
            renderQRCodes();
            const tableBody = document.querySelector('.barcode-print-page tbody');
            if (tableBody) {
                const observer = new MutationObserver(function(mutations) {
                    if (mutations.some(m => m.addedNodes.length > 0)) setTimeout(renderQRCodes, 200);
                });
                observer.observe(tableBody, { childList: true, subtree: true });
            }
        });

        if (typeof Livewire !== 'undefined') {
            Livewire.hook('morph.updated', () => {
                setTimeout(renderQRCodes, 150);
                setTimeout(renderLookupQR, 150);
                setTimeout(() => {
                    const lookupInput = document.getElementById('lookup-code-input');
                    if (lookupInput) {
                        lookupInput.focus();
                        lookupInput.select();
                    }
                }, 80);
            });
        }
    </script>
    @endpush
</div>
