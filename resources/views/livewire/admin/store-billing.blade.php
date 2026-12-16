<div class="pos-billing-terminal" wire:poll.10s>
    <!-- Load TailWind & Premium Fonts -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@500&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    <style type="text/tailwindcss">
        @layer base {
            :root {
                /* Accent palette - tweak these for different color themes */
                --accent-50: #f0f2ff;
                --accent-100: #e0e4ff;
                --accent-300: #4361ee;
                --accent-500: #161b97; /* logo blue accent */
                --accent-700: #12167d;
                --bg-pos: #fcfcfc;
                --muted: #64748b;
            }

            html, body { background: var(--bg-pos); font-family: 'Inter', sans-serif; color: #0f172a; }

            /* Scrollbar */
            .custom-scrollbar::-webkit-scrollbar { width: 6px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 12px; }

            /* Material icons tuning */
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24; }

            /* Header */
            .pos-billing-terminal header { background: linear-gradient(90deg, var(--accent-50), #ffffff); border-bottom: 1px solid rgba(0,0,0,0.04); }
            .pos-billing-terminal header .bg-blue-gradient { background: linear-gradient(135deg,var(--accent-500),var(--accent-700)); box-shadow: 0 6px 18px rgba(22,27,151,0.12); }

            /* Accent buttons */
            .btn-accent { background: linear-gradient(90deg,var(--accent-500),var(--accent-700)); color: white; }
            .btn-accent:hover { filter: brightness(.95); }

            /* Product cards */
            .product-card { @apply bg-white rounded-xl border border-slate-100 overflow-hidden shadow-md; }
            .product-card .card-body { @apply p-4; }
            /* Ensure grid product images fill the display area uniformly */
            .product-card img, .product-grid-img { width: 100%; height: 100%; object-fit: cover; object-position: center; }
            /* Cart thumbnails: fixed square size */
            .cart-thumb { width: 32px; height: 32px; object-fit: cover; object-position: center; border-radius: 6px; }
            .product-card .price { color: var(--accent-700); font-weight: 800; }

            /* 'In stock' badge */
            .badge-instock { background: linear-gradient(90deg,#10b981,#06b6d4); color: white; font-weight: 700; padding: .25rem .5rem; border-radius: .375rem; font-size: .625rem; }

            /* Search input */
            .search-input { @apply w-full rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm; }

            /* Cart area */
            .cart-empty { color: var(--muted); }
            .cart-row { @apply transition-shadow; }
            .cart-row:hover { box-shadow: 0 6px 18px rgba(15,23,42,0.03); }

            /* Make the small remove button always visible (overrides hover-hidden) */
            .group\/thumb > button { opacity: 1 !important; transform: translate(0,0) !important; }

            /* Make small control buttons rounder and clearer */
            .qty-btn { @apply w-6 h-6 rounded-full text-[10px] font-bold bg-slate-100 border border-slate-200 flex items-center justify-center; }

            /* Product grid plus button */
            .add-btn { @apply w-9 h-9 rounded-lg bg-white border border-slate-200 shadow-sm flex items-center justify-center; }
            .add-btn:hover { transform: translateY(-3px); transition: transform .15s ease; }

            /* Receipt print styling tweak for in-browser modal */
            .receipt-container { border-radius: 12px; border: 1px solid rgba(15,23,42,0.04); }

            /* Footer action area */
            .pos-footer .btn { @apply rounded-lg px-6 py-3 font-black; }
            .pos-footer .btn-primary { background: linear-gradient(90deg,var(--accent-500),var(--accent-700)); color: white; }
        }
    </style>

    <div class="bg-slate-50 text-slate-800 h-screen flex flex-col overflow-hidden text-sm">

        <!-- Header Section -->
        <header
            class="bg-white border-b border-slate-200 px-3 py-0 flex items-center justify-between shadow-sm shrink-0">
            <div class="flex items-center gap-2">
                <div class="flex items-center">
                    <img src="{{ asset('images/jg.png') }}" class="h-20 w-auto" alt="Logo">
                </div>
            </div>

            <div class="flex items-center gap-2">
                {{-- Dynamic Default Discount Badge / Editor --}}
                <div class="relative"
                    x-data="{
                        editing: false,
                        val: {{ (float) ($defaultRetailDiscountPercentage ?? 20) }},
                        openEdit() {
                            this.val = {{ (float) ($defaultRetailDiscountPercentage ?? 20) }};
                            this.editing = true;
                            this.$nextTick(() => {
                                if (this.$refs.discInput) {
                                    this.$refs.discInput.focus();
                                    this.$refs.discInput.select();
                                }
                            });
                        },
                        save() {
                            let num = Math.max(0, Math.min(100, parseFloat(this.val) || 0));
                            this.val = num;
                            this.editing = false;
                            $wire.updateDefaultDiscountPercentage(num);
                        }
                    }"
                    @click.outside="if (editing) editing = false">
                    <button
                        type="button"
                        x-show="!editing"
                        @click="openEdit()"
                        class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-300 transition-all text-xs font-black shadow-sm tracking-tight cursor-pointer"
                        title="Click to change default discount percentage">
                        <span class="material-symbols-outlined text-base">percent</span>
                        <span>DEFAULT DISC: <span class="underline decoration-dotted">{{ rtrim(rtrim(number_format($defaultRetailDiscountPercentage ?? 20, 2, '.', ''), '0'), '.') }}%</span></span>
                        <span class="material-symbols-outlined text-xs opacity-70">edit</span>
                    </button>

                    <div
                        x-show="editing"
                        x-cloak
                        class="flex items-center gap-1 bg-white border-2 border-emerald-500 rounded-full px-2.5 py-1 shadow-md">
                        <span class="text-[10px] font-black text-emerald-700 uppercase">Disc:</span>
                        <input
                            type="number"
                            x-ref="discInput"
                            x-model="val"
                            min="0"
                            max="100"
                            step="any"
                            @keydown.enter.prevent="save()"
                            @keydown.escape.prevent="editing = false"
                            class="w-14 px-1.5 py-0.5 text-xs font-black text-center text-emerald-800 bg-emerald-50 border border-emerald-200 rounded focus:outline-none focus:border-emerald-600" />
                        <span class="text-xs font-black text-emerald-700">%</span>
                        <button
                            type="button"
                            @click="save()"
                            class="w-6 h-6 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center transition-colors"
                            title="Save">
                            <span class="material-symbols-outlined text-xs">check</span>
                        </button>
                        <button
                            type="button"
                            @click="editing = false"
                            class="w-6 h-6 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors"
                            title="Cancel">
                            <span class="material-symbols-outlined text-xs">close</span>
                        </button>
                    </div>
                </div>

                <div wire:ignore class="flex items-center">
                    <button
                        type="button"
                        data-qz-bill-printer-btn
                        onclick="window.openQzBillPrinterSetup && window.openQzBillPrinterSetup()"
                        class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 transition-all text-xs font-black shadow-sm tracking-tight cursor-pointer"
                        title="Select silent QZ Tray thermal bill printer">
                        <span data-qz-bill-printer-dot style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#94a3b8;"></span>
                        <span class="material-symbols-outlined text-base text-[#161b97]">print</span>
                        <span data-qz-bill-printer-label>Bill Printer</span>
                    </button>
                </div>
                @if($lastSaleId)
                <button
                    type="button"
                    onclick="window.directPrintSaleThermal({{ $lastSaleId }})"
                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-800 hover:bg-slate-900 text-white border border-slate-900 transition-all text-xs font-black shadow-sm tracking-tight"
                    title="Directly reprint last completed bill without any dialog">
                    <span class="material-symbols-outlined text-base">receipt_long</span>
                    REPRINT LAST
                </button>
                @endif
                <div class="bg-slate-100 px-3 py-1 rounded border border-slate-200">
                    <span class="font-mono text-base font-bold text-[#161b97] tracking-widest"
                        id="posClock">00:00:00</span>
                </div>
                <button
                    class="flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 hover:bg-slate-200 transition-colors text-xs font-bold text-slate-600 border border-slate-200"
                    wire:click="viewCloseRegisterReport">
                    <span class="material-symbols-outlined text-base">analytics</span>
                    POS REPORT
                </button>
            </div>
        </header>
        <!-- Main Content Area -->
        <main class="flex flex-1 overflow-hidden p-3 gap-3">

            <!-- LEFT SECTION: Search & Cart (70%) -->
            <aside class="w-[70%] flex flex-col bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
                {{-- Search Bar with Alpine Keyboard Navigation --}}
                <div class="p-3 border-b border-slate-100 bg-slate-50/50"
                    wire:key="pos-admin-search-box"
                    x-data="{
                        highlightIndex: -1,
                        get totalItems() {
                            return document.querySelectorAll('[data-search-result]').length;
                        },
                        moveDown() {
                            const count = this.totalItems;
                            if (count > 0) {
                                this.highlightIndex = (this.highlightIndex + 1) % count;
                                this.scrollToActive();
                            }
                        },
                        moveUp() {
                            const count = this.totalItems;
                            if (count > 0) {
                                this.highlightIndex = this.highlightIndex <= 0 ? count - 1 : this.highlightIndex - 1;
                                this.scrollToActive();
                            }
                        },
                        selectCurrent() {
                            if (this.highlightIndex >= 0) {
                                $wire.addToCartByIndex(this.highlightIndex);
                                this.highlightIndex = -1;
                            } else {
                                let val = $refs.searchInput ? $refs.searchInput.value : '';
                                if ($refs.searchInput) $refs.searchInput.value = '';
                                if (val && val.trim().length > 0) {
                                    $wire.handleBarcodeOrSearch(val);
                                }
                            }
                        },
                        scrollToActive() {
                            $nextTick(() => {
                                const el = document.querySelector(`[data-search-index='${this.highlightIndex}']`);
                                if (el) el.scrollIntoView({ block: 'nearest' });
                            });
                        }
                    }"
                    x-on:product-added-to-cart.window="
                         highlightIndex = -1;
                         $nextTick(() => {
                             if ($refs.searchInput) { $refs.searchInput.focus(); $refs.searchInput.select(); }
                         })
                    "
                    x-init="$nextTick(() => { if ($refs.searchInput) $refs.searchInput.focus(); })">
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg">search</span>
                        <input
                            class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-md focus:ring-2 focus:ring-[#161b97]/20 focus:border-[#161b97] outline-none text-sm transition-all"
                            x-ref="searchInput"
                            wire:model.live.debounce.250ms="search"
                            placeholder="Scan barcode or type product name / code..."
                            type="text"
                            @keydown.down.prevent="moveDown()"
                            @keydown.arrow-down.prevent="moveDown()"
                            @keydown.up.prevent="moveUp()"
                            @keydown.arrow-up.prevent="moveUp()"
                            @keydown.enter.prevent="selectCurrent()"
                            @keydown.escape.prevent="highlightIndex = -1; $wire.set('search', '')"
                            @input="highlightIndex = -1">

                        <!-- Search Dropdown -->
                        @if($search && count($searchResults) > 0)
                        <div
                            class="absolute w-full mt-2 bg-white border border-slate-200 rounded-lg shadow-2xl z-50 max-h-96 overflow-y-auto custom-scrollbar"
                            wire:key="admin-search-dropdown-{{ count($searchResults) }}">
                            @foreach($searchResults as $sIndex => $res)
                            <div class="flex items-center gap-3 p-3 cursor-pointer border-b border-slate-50 last:border-0 transition-colors"
                                wire:key="search-res-{{ $res['id'] ?? $sIndex }}"
                                data-search-result
                                data-search-index="{{ $sIndex }}"
                                :class="highlightIndex === {{ $sIndex }} ? 'bg-blue-100/70 border-l-4 !border-l-[#161b97] shadow-sm' : 'hover:bg-slate-50'"
                                wire:click="addToCartByIndex({{ $sIndex }})"
                                x-on:mouseenter="highlightIndex = {{ $sIndex }}">
                                <img src="{{ $this->getImageUrl($res['image']) }}"
                                    onerror="this.onerror=null;this.src='https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSrn_80I-lMAa0pVBNmFmQ7VI6l4rr74JW-eQ&s';"
                                    class="w-10 h-10 rounded object-cover border border-slate-100">
                                <div class="flex-1">
                                    <h5 class="text-xs font-bold text-slate-800">{{ $res['name'] }}</h5>
                                    <p class="text-[10px] text-slate-500 font-mono">
                                        {{ $res['code'] }} |
                                        <span
                                            class="font-bold {{ $res['stock'] <= 5 ? 'text-amber-500' : 'text-green-600' }}">Available:
                                            {{ $res['stock'] }}</span>
                                        @if(($res['pending'] ?? 0) > 0)
                                        | <span class="font-bold text-orange-500">Pending: {{ $res['pending'] }}</span>
                                        @endif
                                    </p>
                                </div>
                                <span class="text-xs font-black text-[#161b97]">Rs.
                                    {{ number_format($res['price'], 2) }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Cart Header with Custom Product Button --}}
                <div class="flex items-center justify-between px-3 py-1.5 border-b border-slate-200 bg-white">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#161b97] text-base">shopping_cart</span>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Cart Items</span>
                        @if(count($cart) > 0)
                        <span
                            class="bg-[#161b97] text-white text-[8px] font-black px-2 py-0.5 rounded-full">{{ count($cart) }}</span>
                        @endif
                    </div>
                    <button
                        class="flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 border border-amber-200 rounded-lg hover:bg-amber-100 hover:border-amber-300 transition-all text-[9px] font-black text-amber-700 uppercase tracking-tight shadow-sm"
                        wire:click="addCustomProduct">
                        <span class="material-symbols-outlined text-sm">add_circle</span>
                        Custom Product
                    </button>
                </div>

                {{-- Cart Table --}}
                <div class="flex-1 overflow-y-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead class="sticky top-0 bg-white z-10 border-b border-slate-200">
                            <tr class="text-[9px] uppercase font-black text-slate-400 tracking-wider bg-slate-50">
                                <th class="px-3 py-2 text-left">Item Details</th>
                                <th class="px-2 py-2 text-center">Qty</th>
                                <th class="px-2 py-2 text-right">Price</th>
                                <th class="px-2 py-2 text-center">Discount</th>
                                <th class="px-3 py-2 text-right">Subtotal</th>
                                <th class="px-1 py-2 w-8">&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($cart as $index => $item)
                            @php $cartKey = $item['key'] ?? $index; @endphp
                            <tr class="group hover:bg-amber-50/30 transition-colors border-b border-slate-100"
                                wire:key="cart-{{ $cartKey }}">
                                <td class="px-3 py-2">
                                    <div class="flex items-center gap-2">
                                        @if(!empty($item['is_custom']))
                                        {{-- Custom Product: Editable Name & Warranty Checkbox --}}
                                        <div
                                            class="w-8 h-8 rounded-md border border-amber-300 bg-amber-50 flex items-center justify-center shrink-0">
                                            <span
                                                class="material-symbols-outlined text-amber-500 text-sm">edit_note</span>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <input type="text"
                                                class="w-full text-xs font-bold text-slate-700 bg-amber-50 border border-amber-200 rounded px-2 py-1 mb-0.5 focus:outline-none focus:border-[#161b97] transition-colors"
                                                value="{{ $item['name'] }}"
                                                wire:change="updateCustomName({{ $index }}, $event.target.value)"
                                                placeholder="Enter product name...">
                                            <div class="flex items-center gap-1.5 mt-1">
                                                <span
                                                    class="inline-flex items-center gap-0.5 bg-amber-100 text-amber-700 text-[7px] font-black px-1.5 py-0.5 rounded uppercase tracking-wider">
                                                    <span class="material-symbols-outlined text-[9px]">edit_square</span>
                                                    CUSTOM
                                                </span>
                                                <label class="inline-flex items-center gap-1 cursor-pointer select-none px-1.5 py-0.5 rounded border transition-all text-[9px] font-bold {{ !empty($item['has_warranty']) ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-slate-50 border-slate-200 text-slate-400 hover:bg-slate-100 hover:text-slate-600' }}" title="Toggle 6-Month Warranty">
                                                    <input type="checkbox"
                                                        wire:change="updateWarranty('{{ $cartKey }}', $event.target.checked)"
                                                        @checked(!empty($item['has_warranty']))
                                                        class="rounded border-slate-300 text-emerald-600 focus:ring-0 focus:ring-offset-0 w-3.5 h-3.5 cursor-pointer accent-emerald-600">
                                                    <span class="flex items-center gap-0.5">
                                                        <span class="material-symbols-outlined text-[11px] leading-none">{{ !empty($item['has_warranty']) ? 'verified' : 'shield' }}</span>
                                                        {{ !empty($item['has_warranty']) ? '6M Warranty' : 'Warranty' }}
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                        @else
                                        {{-- Regular Product --}}
                                        <img src="{{ $item['image_url'] ?? $this->getImageUrl($item['image']) }}"
                                            onerror="this.onerror=null;this.src='https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSrn_80I-lMAa0pVBNmFmQ7VI6l4rr74JW-eQ&s';"
                                            class="w-8 h-8 rounded-md border border-slate-200 object-cover shrink-0">
                                        <div class="min-w-0 flex-1">
                                            <h4 class="text-xs font-bold text-slate-700 truncate max-w-[130px]"
                                                title="{{ $item['name'] }}">{{ $item['name'] }}</h4>
                                            <div class="mt-1">
                                                <label class="inline-flex items-center gap-1 cursor-pointer select-none px-1.5 py-0.5 rounded border transition-all text-[9px] font-bold {{ !empty($item['has_warranty']) ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-slate-50 border-slate-200 text-slate-400 hover:bg-slate-100 hover:text-slate-600' }}" title="Toggle 6-Month Warranty">
                                                    <input type="checkbox"
                                                        wire:change="updateWarranty('{{ $cartKey }}', $event.target.checked)"
                                                        @checked(!empty($item['has_warranty']))
                                                        class="rounded border-slate-300 text-emerald-600 focus:ring-0 focus:ring-offset-0 w-3.5 h-3.5 cursor-pointer accent-emerald-600">
                                                    <span class="flex items-center gap-0.5">
                                                        <span class="material-symbols-outlined text-[11px] leading-none">{{ !empty($item['has_warranty']) ? 'verified' : 'shield' }}</span>
                                                        {{ !empty($item['has_warranty']) ? '6M Warranty' : 'Warranty' }}
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-2 py-2">
                                    <div class="flex flex-col items-center gap-1">
                                        <div class="flex items-center">
                                            <button
                                                class="w-7 h-7 flex items-center justify-center rounded-l border border-r-0 border-slate-200 bg-slate-100 hover:bg-slate-200 text-sm font-bold text-slate-600 transition-all"
                                                wire:click="decrementQuantity({{ $index }})">−</button>
                                            <input type="number" min="1" step="1" max="{{ $item['stock'] ?? 0 }}"
                                                value="{{ $item['quantity'] }}" id="cart-qty-{{ $index }}"
                                                wire:change="updateQuantity({{ $index }}, $event.target.value)"
                                                wire:key="qty-{{ $cartKey }}" @keydown.enter.prevent="
                                                        $wire.updateQuantity({{ $index }}, $event.target.value);
                                                        $nextTick(() => {
                                                            const searchInput = document.querySelector('[x-ref=searchInput]');
                                                            if (searchInput) { 
                                                                searchInput.focus(); 
                                                                searchInput.select();
                                                            }
                                                        });
                                                    "
                                                class="w-16 h-7 text-center text-xs font-black bg-white border-y border-slate-200 focus:outline-none focus:border-[#161b97] transition-colors [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" />
                                            <button
                                                class="w-7 h-7 flex items-center justify-center rounded-r border border-l-0 border-slate-200 bg-slate-100 hover:bg-slate-200 text-sm font-bold text-slate-600 transition-all"
                                                wire:click="incrementQuantity({{ $index }})">+</button>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-2 py-2">
                                    <div class="flex items-center justify-end gap-1">
                                        <span class="text-[9px] font-bold text-slate-400">Rs.</span>
                                        <input type="number" step="0.01" min="0" value="{{ $item['price'] }}"
                                            id="cart-price-{{ $index }}"
                                            wire:change="updatePrice({{ $index }}, $event.target.value)"
                                            wire:key="price-{{ $cartKey }}"
                                            x-on:keydown.enter.prevent="$wire.updatePrice({{ $index }}, $event.target.value)"
                                            class="w-24 h-7 text-right text-xs font-bold bg-slate-50 border border-slate-200 rounded px-2 focus:outline-none focus:border-[#161b97] transition-colors" />
                                    </div>
                                </td>
                                <td class="px-2 py-2 text-center">
                                    @php
                                    $discountPercent = $item['discount_percentage'] ?? 0;
                                    $discountNumericValue = $discountPercent > 0 ? rtrim(rtrim(number_format($discountPercent, 2, '.', ''), '0'), '.') : '';
                                    @endphp
                                    <div class="flex flex-col items-center gap-0.5"
                                        x-data="{
                                                val: '{{ $discountNumericValue }}',
                                                apply() {
                                                    const raw = this.val === '' ? '0' : this.val;
                                                    $wire.updateDiscount({{ $index }}, raw + '%');
                                                }
                                            }"
                                        wire:key="disc-wrap-{{ $cartKey }}">
                                        {{-- Inline indicator + input on one row --}}
                                        <div class="flex items-center h-7 rounded overflow-hidden border"
                                            :class="val > 0 ? 'border-emerald-300' : 'border-slate-200'">
                                            {{-- Number Input --}}
                                            <input type="number"
                                                step="any"
                                                min="0"
                                                max="100"
                                                x-model="val"
                                                @input.debounce.250ms="apply()"
                                                @change="apply()"
                                                @keydown.enter.prevent="apply()"
                                                placeholder="0"
                                                class="w-14 h-full px-2 text-[10px] font-bold text-center focus:outline-none transition-all border-0 bg-transparent"
                                                :class="val > 0 ? 'text-emerald-600 bg-emerald-50' : 'text-slate-500 bg-slate-50'" />
                                            {{-- % indicator (non-clickable) --}}
                                            <div class="h-full px-1.5 text-[8px] font-black border-l transition-colors whitespace-nowrap bg-emerald-500 text-white border-emerald-400 flex items-center">
                                                %
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-2 text-right whitespace-nowrap">
                                    <p class="text-sm font-black text-slate-800">Rs.
                                        {{ number_format($item['total'], 0) }}
                                    </p>
                                </td>
                                <td class="px-1 py-2 w-8 text-center">
                                    <button
                                        class="w-6 h-6 flex items-center justify-center bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors mx-auto"
                                        wire:click="removeFromCart({{ $index }})" title="Remove">
                                        <span
                                            class="material-symbols-outlined text-[11px] font-black leading-none">close</span>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-24 text-center">
                                    <div
                                        class="bg-slate-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                                        <span
                                            class="material-symbols-outlined text-4xl text-slate-200">shopping_cart_off</span>
                                    </div>
                                    <p class="text-slate-400 font-black uppercase tracking-widest text-[10px]">Your cart
                                        is empty</p>
                                    <p class="text-slate-300 text-[9px] mt-1">Scan or search products to begin</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </aside>

            <!-- RIGHT SECTION: Selections & Bill Summary (30%) -->
            <section class="w-[30%] flex flex-col gap-3 overflow-hidden">
                {{-- Selection Box (Customer/Price) --}}
                <div class="bg-white p-2 rounded-lg shadow-sm border border-slate-200 space-y-1.5 shrink-0">
                    <div class="flex gap-2">
                        <div class="flex-1">
                            <label
                                class="text-[9px] font-black text-slate-400 uppercase mb-1 block tracking-widest">Customer
                                Selection</label>
                            <div class="relative group">
                                <span
                                    class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg group-focus-within:text-[#161b97] transition-colors">person</span>
                                <select
                                    class="w-full pl-9 pr-10 py-2 bg-slate-50 border border-slate-200 rounded-md outline-none text-xs font-bold appearance-none focus:ring-2 focus:ring-[#161b97]/10 focus:border-[#161b97] transition-all"
                                    wire:model.live="customerId">
                                    @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">
                                        {{ $customer->business_name ?? $customer->name }} ({{ $customer->phone }})
                                    </option>
                                    @endforeach
                                </select>
                                <button
                                    class="absolute right-8 top-1/2 -translate-y-1/2 text-[#161b97] p-1.5 hover:bg-blue-50 rounded-full transition-all"
                                    wire:click="openCustomerModal" title="Add Customer">
                                    <span class="material-symbols-outlined text-lg">person_add</span>
                                </button>
                                <span
                                    class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-300 text-lg pointer-events-none">expand_more</span>
                            </div>
                        </div>
                        <div class="w-1/3">
                            <label
                                class="text-[9px] font-black text-slate-400 uppercase mb-1 block tracking-widest">Price
                                Type</label>
                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg">sell</span>
                                <select
                                    class="w-full pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-md outline-none text-xs font-bold appearance-none focus:border-[#161b97] transition-all"
                                    wire:model.live="priceType">
                                    <option value="retail">Retail Price</option>
                                    <option value="wholesale">Wholesale</option>
                                    <option value="distribute">Distribute Price</option>
                                </select>
                                <span
                                    class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-300 text-lg pointer-events-none">expand_more</span>
                            </div>
                        </div>
                    </div>

                    {{-- Customer Balance Information --}}
                    <div
                        class="flex items-center justify-between px-2 py-1 bg-slate-50 border border-slate-100 rounded">
                        <span class="text-[8px] font-black text-slate-400 uppercase tracking-wider">Opening
                            Balance</span>
                        <span
                            class="text-xs font-black text-slate-800">{{ number_format($customerOpeningBalanceDisplay ?? 0, 2) }}</span>
                    </div>

                    {{-- Filter Buttons --}}
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            class="flex items-center justify-center gap-1.5 py-1.5 bg-slate-100 border border-slate-200 rounded-md hover:bg-slate-200 hover:border-slate-300 transition-all font-black text-[9px] text-slate-600 uppercase tracking-tighter shadow-sm"
                            wire:click="toggleCategoryPanel">
                            <span class="material-symbols-outlined text-sm text-[#161b97]">category</span>
                            FILTER BY CATEGORY
                        </button>
                        <button
                            class="flex items-center justify-center gap-1.5 py-1.5 bg-slate-100 border border-slate-200 rounded-md hover:bg-slate-200 hover:border-slate-300 transition-all font-black text-[9px] text-slate-600 uppercase tracking-tighter shadow-sm"
                            wire:click="toggleBrandPanel">
                            <span class="material-symbols-outlined text-sm text-[#161b97]">branding_watermark</span>
                            FILTER BY BRAND
                        </button>
                    </div>
                </div>

                {{-- Bill Summary, Discounts & Checkout Section (Moved to Right Side) --}}
                <div class="flex-1 bg-white rounded-lg shadow-sm border border-slate-200 p-4 flex flex-col justify-between overflow-y-auto custom-scrollbar">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[#161b97] text-lg">receipt_long</span>
                                <span class="text-xs font-black text-slate-800 uppercase tracking-wider">Bill Summary</span>
                            </div>
                            @if(count($cart) > 0)
                            <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                {{ count($cart) }} {{ count($cart) === 1 ? 'item' : 'items' }} ({{ collect($cart)->sum('quantity') }} pcs)
                            </span>
                            @endif
                        </div>

                        {{-- Calculation Breakdown --}}
                        <div class="space-y-2 text-xs">
                            @php
                            $originalSubtotal = collect($cart)->sum(function ($item) {
                                return ($item['price'] ?? 0) * ($item['quantity'] ?? 0);
                            });
                            $unitDiscountRs = collect($cart)->sum(function ($item) {
                                return ($item['discount'] ?? 0) * ($item['quantity'] ?? 0);
                            });
                            $globalDiscountAmount = $this->additionalDiscountAmount ?? 0;
                            $totalDiscountRs = max(0, $unitDiscountRs + $globalDiscountAmount);
                            $totalDiscountPercent = $originalSubtotal > 0 ? (($totalDiscountRs / $originalSubtotal) * 100) : 0;
                            @endphp

                            <div class="flex justify-between items-center py-1 border-b border-slate-50">
                                <span class="text-slate-500 font-semibold">Subtotal (Before Discount)</span>
                                <span class="font-bold text-slate-800 text-sm">Rs. {{ number_format($originalSubtotal, 2) }}</span>
                            </div>

                            <div class="flex justify-between items-center py-1 border-b border-slate-50">
                                <span class="text-slate-500 font-semibold">Unit / Item Discount</span>
                                <span class="font-bold text-red-500 pos-unit-discount">- Rs. {{ number_format($unitDiscountRs, 2) }}</span>
                            </div>

                            @if($globalDiscountAmount > 0)
                            <div class="flex justify-between items-center py-1 border-b border-slate-50">
                                <span class="text-slate-500 font-semibold">Global Discount</span>
                                <span class="font-bold text-amber-600">
                                    - Rs. {{ number_format($globalDiscountAmount, 2) }}
                                    @if(($additionalDiscountType ?? 'fixed') === 'percentage' && ($additionalDiscount ?? 0) > 0)
                                    <span class="text-slate-400 font-normal">({{ number_format($additionalDiscount, 2) }}%)</span>
                                    @endif
                                </span>
                            </div>

                            <div class="flex justify-between items-center py-1 border-b border-slate-50">
                                <span class="text-slate-500 font-semibold">Total Discount</span>
                                <span class="font-bold text-red-600">- Rs. {{ number_format($totalDiscountRs, 2) }} <span class="text-slate-400 font-normal">({{ number_format($totalDiscountPercent, 2) }}%)</span></span>
                            </div>
                            @endif

                            <div class="flex justify-between items-center py-1">
                                <span class="text-slate-500 font-semibold">Tax (0%)</span>
                                <span class="font-bold text-slate-700">Rs. 0.00</span>
                            </div>
                        </div>

                        {{-- Direct Global Discount Card --}}
                        <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-black text-slate-600 uppercase tracking-wider flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-sm text-[#161b97]">sell</span>
                                    Global Discount
                                </span>
                                <div class="inline-flex p-0.5 bg-white border border-slate-200 rounded-md text-[10px] font-black">
                                    <button type="button"
                                        wire:click="setDiscountType('fixed')"
                                        class="px-2.5 py-0.5 rounded transition-all {{ $additionalDiscountType === 'fixed' ? 'bg-[#161b97] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                                        Rs.
                                    </button>
                                    <button type="button"
                                        wire:click="setDiscountType('percentage')"
                                        class="px-2.5 py-0.5 rounded transition-all {{ $additionalDiscountType === 'percentage' ? 'bg-[#161b97] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                                        %
                                    </button>
                                </div>
                            </div>
                            <div class="relative flex items-center">
                                <span class="absolute left-3 text-xs font-bold text-slate-400 pointer-events-none">
                                    {{ $additionalDiscountType === 'percentage' ? '%' : 'Rs.' }}
                                </span>
                                <input type="number"
                                    step="any"
                                    min="0"
                                    {{ $additionalDiscountType === 'percentage' ? 'max=100' : '' }}
                                    wire:model.live.debounce.250ms="additionalDiscount"
                                    placeholder="0"
                                    class="w-full pl-10 pr-8 py-2 bg-white border border-slate-200 rounded-lg text-sm font-black text-slate-800 text-right focus:border-[#161b97] outline-none transition-all" />
                                @if((float) ($additionalDiscount ?: 0) > 0)
                                <button type="button"
                                    wire:click="clearAdditionalDiscount"
                                    class="absolute right-2 text-slate-300 hover:text-red-500 transition-colors p-0.5"
                                    title="Clear discount">
                                    <span class="material-symbols-outlined text-xs">close</span>
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Bottom Net Payable & Complete Sale Button --}}
                    <div class="pt-4 border-t border-slate-200 space-y-3 mt-4">
                        <div class="flex items-center justify-between p-3.5 bg-slate-50 border border-slate-200 rounded-lg">
                            <div>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Net Payable</span>
                                <span class="text-[10px] text-slate-500">Total amount to pay</span>
                            </div>
                            <span class="text-3xl font-black text-[#161b97] tracking-tighter pos-grand-total">
                                Rs. {{ number_format($grandTotal, 2) }}
                            </span>
                        </div>

                        <button class="w-full bg-[#161b97] hover:bg-blue-800 text-white font-black py-3.5 rounded-lg flex items-center justify-center gap-2 shadow-xl shadow-blue-500/20 transition-all text-xs uppercase tracking-widest disabled:opacity-40 disabled:grayscale disabled:cursor-not-allowed group"
                            wire:click="validateAndCreateSale"
                            wire:loading.attr="disabled"
                            wire:target="validateAndCreateSale"
                            {{ count($cart) == 0 || $isProcessing ? 'disabled' : '' }}>
                            <span wire:loading.remove wire:target="validateAndCreateSale" class="material-symbols-outlined text-xl group-hover:scale-110 transition-transform">payments</span>
                            <span wire:loading wire:target="validateAndCreateSale" class="spinner-border spinner-border-sm me-1" role="status"></span>
                            <span wire:loading.remove wire:target="validateAndCreateSale">Complete Sale</span>
                            <span wire:loading wire:target="validateAndCreateSale">Processing...</span>
                        </button>
                    </div>
                </div>
            </section>
        </main>
    </div>


    {{-- Sliding Category Sidebar (Right to Left, 50% width) --}}
    <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[2000] transition-opacity duration-300 {{ $showCategoryPanel ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
        wire:click.self="$set('showCategoryPanel', false)"></div>
    <aside
        class="fixed right-0 top-0 bottom-0 w-1/2 bg-white z-[2001] shadow-2xl transition-transform duration-300 transform {{ $showCategoryPanel ? 'translate-x-0' : 'translate-x-full' }} flex flex-col">
        <div class="p-4 flex justify-between items-center border-b border-slate-100 bg-slate-50">
            <h6 class="mb-0 font-black text-xs text-slate-800 tracking-widest"><i
                    class="material-symbols-outlined align-middle mr-2 text-[#161b97]">grid_view</i>ALL CATEGORIES</h6>
            <button class="text-slate-400 hover:text-slate-600 transition-colors"
                wire:click="$set('showCategoryPanel', false)">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-2 overflow-y-auto flex-1 custom-scrollbar">
            <button
                class=" mb-1 text-center  p-3 rounded-lg transition-all border border-slate-100 {{ !$selectedCategory ? 'bg-[#161b97] text-white shadow-lg shadow-blue-500/30' : 'hover:bg-slate-100 text-slate-600' }}"
                wire:click="showAllProducts">
                <span class="font-black text-xs tracking-tight">Show All Items</span>
                <span class="text-[10px] font-bold opacity-70">{{ count($products) }}</span>
            </button>
            @foreach($categories as $category)
            <button
                class=" mb-1 text-center p-3 rounded-lg transition-all border border-slate-100 {{ $selectedCategory == $category->id ? 'bg-[#161b97] text-white shadow-lg shadow-blue-500/30' : 'hover:bg-slate-100 text-slate-600' }}"
                wire:click="selectCategory({{ $category->id }})">
                <span class="font-black text-xs tracking-tight">{{ $category->category_name }}</span>
                <span class="text-[10px] font-bold opacity-70">{{ $category->products_count }}</span>
            </button>
            @endforeach
        </div>
    </aside>

    {{-- Sliding Brand Sidebar (Right to Left, 50% width) --}}
    <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[2000] transition-opacity duration-300 {{ $showBrandPanel ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
        wire:click.self="$set('showBrandPanel', false)"></div>
    <aside
        class="fixed right-0 top-0 bottom-0 w-1/2 bg-white z-[2001] shadow-2xl transition-transform duration-300 transform {{ $showBrandPanel ? 'translate-x-0' : 'translate-x-full' }} flex flex-col">
        <div class="p-4 flex justify-between items-center border-b border-slate-100 bg-slate-50">
            <h6 class="mb-0 font-black text-xs text-slate-800 tracking-widest"><i
                    class="material-symbols-outlined align-middle mr-2 text-[#161b97]">local_offer</i>ALL BRANDS</h6>
            <button class="text-slate-400 hover:text-slate-600 transition-colors"
                wire:click="$set('showBrandPanel', false)">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-2 overflow-y-auto flex-1 custom-scrollbar">
            <button
                class=" mb-1 text-center  p-3 rounded-lg transition-all border border-slate-100 {{ !$selectedBrand ? 'bg-[#161b97] text-white shadow-lg shadow-blue-500/30' : 'hover:bg-slate-100 text-slate-600' }}"
                wire:click="showAllBrands">
                <span class="font-black text-xs tracking-tight">Show All Brands</span>
                <span class="text-[10px] font-bold opacity-70">{{ count($products) }}</span>
            </button>
            @foreach($brands as $brand)
            <button
                class=" mb-1 text-center p-3 rounded-lg transition-all border border-slate-100 {{ $selectedBrand == $brand['id'] ? 'bg-[#161b97] text-white shadow-lg shadow-blue-500/30' : 'hover:bg-slate-100 text-slate-600' }}"
                wire:click="selectBrand({{ $brand['id'] }})">
                <span class="font-black text-xs tracking-tight">{{ $brand['brand_name'] }}</span>
                <span class="text-[10px] font-bold opacity-70">{{ $brand['products_count'] }}</span>
            </button>
            @endforeach
        </div>
    </aside>

    {{-- MODALS WRAPPER --}}
    @if($showPaymentModal || $showSaleDiscountModal || $showCustomerModal || $showSaleModal || $showCloseRegisterModal || $showWalkingCustomerModal)
    <div class="fixed inset-0 z-[3000] flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

        {{-- WALKING CUSTOMER DETAILS MODAL --}}
        @if($showWalkingCustomerModal)
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden relative transform transition-all">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-slate-900 to-slate-800 px-5 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-white/10 border border-white/20 flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-base">person</span>
                    </div>
                    <div>
                        <h3 class="font-black text-sm text-white uppercase tracking-widest leading-none">Customer
                            Details</h3>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">Optional — for
                            this sale only</p>
                    </div>
                </div>
                <button
                    class="w-7 h-7 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 transition-colors text-slate-400 hover:text-white"
                    wire:click="skipWalkingCustomerDetails">
                    <span class="material-symbols-outlined text-sm">close</span>
                </button>
            </div>
            {{-- Body --}}
            <div class="p-5 space-y-4">
                <div>
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 block">Customer
                        Name</label>
                    <input type="text"
                        class="w-full px-3 py-2.5 bg-slate-50 border-2 border-slate-200 rounded-xl text-xs font-bold outline-none focus:border-[#161b97] transition-colors"
                        wire:model="walkingCustomerName" placeholder="Enter customer name..."
                        x-init="$nextTick(() => $el.focus())">
                </div>
                <div>
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 block">Contact
                        Number</label>
                    <input type="text"
                        class="w-full px-3 py-2.5 bg-slate-50 border-2 border-slate-200 rounded-xl text-xs font-bold outline-none focus:border-[#161b97] transition-colors"
                        wire:model="walkingCustomerPhone" placeholder="07xxxxxxxx">
                </div>
            </div>
            {{-- Footer --}}
            <div class="px-5 pb-5 flex items-center justify-between gap-3">
                <button
                    class="px-5 py-2.5 text-[10px] font-black uppercase text-slate-400 hover:text-slate-600 transition-colors"
                    wire:click="skipWalkingCustomerDetails">
                    Skip
                </button>
                <button
                    class="px-8 py-2.5 bg-[#161b97] hover:bg-blue-600 text-white rounded-xl text-[10px] font-black uppercase shadow-lg shadow-blue-500/20 transition-colors"
                    wire:click="saveWalkingCustomerDetails">
                    Continue to Payment
                </button>
            </div>
        </div>
        @endif

        {{-- CUSTOMER MODAL --}}
        @if($showCustomerModal)
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden relative transform transition-all">
            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h3 class="font-black text-xs uppercase tracking-widest text-[#161b97]"><i
                        class="material-symbols-outlined align-middle mr-2">person_add</i>ADD NEW CUSTOMER</h3>
                <button class="text-slate-400 hover:text-slate-600" wire:click="closeCustomerModal"><span
                        class="material-symbols-outlined">close</span></button>
            </div>
            <div class="p-6 grid grid-cols-2 gap-4">
                <div class="col-span-2 md:col-span-1">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 block">Full Name
                        *</label>
                    <input type="text"
                        class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold"
                        wire:model="customerName" placeholder="Enter name...">
                    @error('customerName') <span class="text-red-500 text-[9px] font-bold mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-span-2 md:col-span-1">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 block">Phone
                        Number * </label>
                    <input type="text"
                        class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold"
                        wire:model="customerPhone" placeholder="07xxxxxxxx or 07xxxx, 07yyyy / 09zzzz">
                    @error('customerPhone') <span class="text-red-500 text-[9px] font-bold mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-span-2 md:col-span-1">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 block">Customer
                        Type *</label>
                    <select class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold"
                        wire:model="customerType">
                        <option value="">-- Select Type --</option>
                        <option value="retail">Retail</option>
                        <option value="wholesale">Wholesale</option>
                        <option value="distributor">Distributor</option>
                    </select>
                    @error('customerType') <span class="text-red-500 text-[9px] font-bold mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-span-2">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 block">Email
                        Address</label>
                    <input type="email"
                        class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold"
                        wire:model="customerEmail" placeholder="email@example.com">
                    @error('customerEmail') <span class="text-red-500 text-[9px] font-bold mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-span-2">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 block">Billing
                        Address</label>
                    <textarea class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold"
                        wire:model="customerAddress" rows="2" placeholder="Address..."></textarea>
                </div>
                <div class="col-span-2">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 block">Business
                        Name</label>
                    <input type="text"
                        class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold"
                        wire:model="businessName" placeholder="Business name...">
                </div>

                {{-- More Information Toggle Button --}}
                <div class="col-span-2">
                    <button type="button"
                        class="flex items-center gap-2 px-3 py-2 border border-slate-200 rounded-lg bg-white hover:bg-slate-50 transition-colors text-xs font-bold text-slate-600"
                        wire:click="$toggle('showCustomerMoreInfo')">
                        <span class="material-symbols-outlined text-base transition-transform"
                            style="transform: rotateZ({{ $showCustomerMoreInfo ? '180' : '0' }})deg)">
                            expand_more
                        </span>
                        More Information
                    </button>
                </div>

                {{-- More Information Section (Conditional) --}}
                @if($showCustomerMoreInfo)
                <div class="col-span-2 space-y-3 pt-2 border-t border-slate-200">
                    <div>
                        <label
                            class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 block">Opening
                            Balance</label>
                        <input type="number" step="0.01"
                            class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold"
                            wire:model="customerOpeningBalance" placeholder="0.00">
                        @error('customerOpeningBalance') <span
                            class="text-red-500 text-[9px] font-bold mt-1">{{ $message }}</span> @enderror
                        <small class="text-slate-500 text-[8px] mt-1">Amount customer owes at the start</small>
                    </div>
                    <div>
                        <label
                            class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5 block">Overpaid
                            Amount</label>
                        <input type="number" step="0.01"
                            class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold"
                            wire:model="customerOverpaidAmount" placeholder="0.00">
                        @error('customerOverpaidAmount') <span
                            class="text-red-500 text-[9px] font-bold mt-1">{{ $message }}</span> @enderror
                        <small class="text-slate-500 text-[8px] mt-1">Advance payment from customer</small>
                    </div>
                </div>
                @endif
            </div>
            <div class="p-4 border-t border-slate-100 bg-slate-50 flex justify-end gap-3">
                <button class="px-6 py-2.5 text-[10px] font-black uppercase text-slate-400"
                    wire:click="closeCustomerModal">Discard</button>
                <button
                    class="px-8 py-2.5 bg-[#161b97] text-white rounded-lg text-[10px] font-black uppercase shadow-lg shadow-blue-500/20"
                    wire:click="createCustomer">Save Customer</button>
            </div>
        </div>
        @endif

        {{-- SALE DISCOUNT MODAL --}}
        @if($showSaleDiscountModal)
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden relative transform transition-all">
            <div class="p-6 text-center border-b border-slate-100">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Apply Sale Discount</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex gap-2 p-1 bg-slate-100 rounded-xl">
                    <div class="flex-1 py-2 text-[10px] font-black uppercase rounded-lg bg-white text-[#161b97] shadow-sm text-center">
                        Rupee (Rs.) Discount
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">Rs.</span>
                        <input type="number"
                            step="0.01"
                            min="0"
                            class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xl font-black text-slate-700 outline-none focus:border-[#161b97]"
                            wire:model="saleDiscountValue"
                            @keydown.enter.prevent="$wire.applySaleDiscount()"
                            placeholder="0">
                    </div>
                    @error('saleDiscountValue')
                        <div class="text-[9px] font-bold text-red-500 px-1">{{ $message }}</div>
                    @enderror
                    {{-- Validation Helper Text --}}
                    <div class="text-[9px] font-bold text-slate-500 px-1">
                        Max: <span class="text-[#161b97]">Rs. {{ number_format($this->subtotalAfterItemDiscounts, 2) }}</span>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-slate-50 flex gap-2">
                <button class="flex-1 py-3 text-[10px] font-black uppercase text-slate-400"
                    wire:click="$set('showSaleDiscountModal', false)">Cancel</button>
                <button
                    class="flex-1 py-3 bg-[#161b97] text-white rounded-xl text-[10px] font-black uppercase shadow-lg shadow-blue-500/10"
                    wire:click="applySaleDiscount">Apply Discount</button>
            </div>
        </div>
        @endif

        {{-- PAYMENT MODAL --}}
        @if($showPaymentModal)
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden relative transform transition-all flex flex-col">

            {{-- Header --}}
            <div
                class="shrink-0 bg-gradient-to-r from-slate-900 to-slate-800 px-5 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-white/10 border border-white/20 flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-base">payments</span>
                    </div>
                    <div>
                        <h3 class="font-black text-sm text-white uppercase tracking-widest leading-none">Secure
                            Transaction</h3>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">Select payment
                            method to complete sale</p>
                    </div>
                </div>
                <button
                    class="w-7 h-7 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 transition-colors text-slate-400 hover:text-white"
                    wire:click="closePaymentModal">
                    <span class="material-symbols-outlined text-sm">close</span>
                </button>
            </div>

            {{-- Body --}}
            <div class="flex min-h-0">

                {{-- LEFT: Method + Form --}}
                <div class="w-[45%] border-r border-slate-100 p-5 flex flex-col gap-4">

                    {{-- Method Toggle: Cash, Bank Transfer, Card Payment (No separate Due button — Due is calculated from received amount) --}}
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Payment Method
                        </p>
                        <div class="flex rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                            <button type="button" wire:click="$set('paymentMethod','cash')"
                                class="flex-1 flex items-center justify-center gap-1.5 px-2 py-2.5 text-xs font-black uppercase transition-all {{ $paymentMethod === 'cash' ? 'bg-[#161b97] text-white shadow-sm' : 'text-slate-500 hover:bg-slate-100' }}">
                                <span class="material-symbols-outlined text-base">payments</span>
                                <span>Cash</span>
                            </button>
                            <button type="button" wire:click="$set('paymentMethod','bank_transfer')"
                                class="flex-1 flex items-center justify-center gap-1.5 px-2 py-2.5 text-xs font-black uppercase transition-all border-l border-slate-200 {{ $paymentMethod === 'bank_transfer' ? 'bg-[#161b97] text-white shadow-sm' : 'text-slate-500 hover:bg-slate-100' }}">
                                <span class="material-symbols-outlined text-base">account_balance</span>
                                <span>Bank</span>
                            </button>
                            <button type="button" wire:click="$set('paymentMethod','card')"
                                class="flex-1 min-w-0 flex items-center justify-center gap-1.5 px-2 py-2.5 text-xs font-black uppercase whitespace-nowrap transition-all border-l border-slate-200 {{ in_array($paymentMethod, ['card', 'online']) ? 'bg-[#161b97] text-white shadow-sm' : 'text-slate-500 hover:bg-slate-100' }}">
                                <span class="inline-flex shrink-0 items-center" aria-label="Visa and Mastercard accepted">
                                    <svg class="w-8 h-4 sm:w-9 sm:h-5" viewBox="0 0 40 20" role="img" aria-hidden="true">
                                        <text x="0" y="13" font-size="8" font-weight="900" font-style="italic" fill="{{ in_array($paymentMethod, ['card', 'online']) ? '#ffffff' : '#1a1f71' }}">VISA</text>
                                        <circle cx="28" cy="10" r="7" fill="#eb001b"/>
                                        <circle cx="34" cy="10" r="7" fill="#f79e1b" fill-opacity=".95"/>
                                    </svg>
                                </span>
                                <span>Card</span>
                            </button>
                        </div>
                    </div>

                    {{-- Cash Form --}}
                    @if($paymentMethod === 'cash')
                    <div class="space-y-3">
                        <div>
                            <label
                                class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1.5">Amount
                                Received</label>
                            <div class="relative flex items-center">
                                <span
                                    class="absolute left-3 text-[10px] font-black text-slate-400 pointer-events-none">Rs.</span>
                                <input type="number"
                                    min="0"
                                    step="any"
                                    class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border-2 border-slate-200 rounded-xl text-xl font-black text-slate-800 outline-none focus:border-[#161b97] transition-colors"
                                    wire:model.live="amountReceived"
                                    wire:keydown.enter.prevent="completeSaleWithPaymentAndPrint"
                                    x-init="$nextTick(() => $el.focus())">
                            </div>
                            <p class="text-[9px] text-slate-400 mt-1">Leave empty or enter 0 to save as due.</p>
                        </div>
                        @if(floatval($amountReceived ?: 0) < floatval($grandTotal))
                        <div class="flex items-center justify-between p-3 bg-amber-50 border border-amber-200 rounded-xl">
                            <div class="flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-amber-600 text-base">pending_actions</span>
                                <span class="text-[9px] font-black text-amber-700 uppercase tracking-widest">Remaining Balance / Due</span>
                            </div>
                            <span class="text-lg font-black text-amber-700">Rs. {{ number_format(max(0, floatval($grandTotal) - floatval($amountReceived ?: 0)), 2) }}</span>
                        </div>
                        @else
                        <div
                            class="flex items-center justify-between p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                            <div class="flex items-center gap-1.5">
                                <span
                                    class="material-symbols-outlined text-emerald-600 text-base">currency_exchange</span>
                                <span class="text-[9px] font-black text-emerald-700 uppercase tracking-widest">Balance
                                    to Return</span>
                            </div>
                            <span class="text-lg font-black text-emerald-700">Rs.
                                {{ number_format(max(0, floatval($amountReceived ?: 0) - floatval($grandTotal)), 2) }}</span>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- Bank Transfer / Card Form --}}
                    @if($paymentMethod === 'bank_transfer' || in_array($paymentMethod, ['card', 'online']))
                    <div class="space-y-2.5">
                        <div>
                            <label
                                class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1.5">{{ in_array($paymentMethod, ['card', 'online']) ? 'Card Amount' : 'Bank Transfer Amount' }}</label>
                            <div class="relative flex items-center">
                                <span
                                    class="absolute left-3 text-[10px] font-black text-slate-400 pointer-events-none">Rs.</span>
                                <input type="number"
                                    min="0"
                                    step="any"
                                    class="w-full pl-9 pr-3 py-2.5 bg-slate-50 border-2 border-slate-200 rounded-xl text-xl font-black text-slate-800 outline-none focus:border-[#161b97] transition-colors"
                                    wire:model.live="bankTransferAmount"
                                    wire:keydown.enter.prevent="completeSaleWithPaymentAndPrint">
                            </div>
                            <p class="text-[9px] text-slate-400 mt-1">Leave empty or enter 0 to save as due.</p>
                        </div>
                        @if(floatval($bankTransferAmount ?: 0) < floatval($grandTotal))
                        <div class="flex items-center justify-between p-3 bg-amber-50 border border-amber-200 rounded-xl">
                            <div class="flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-amber-600 text-base">pending_actions</span>
                                <span class="text-[9px] font-black text-amber-700 uppercase tracking-widest">Remaining Balance / Due</span>
                            </div>
                            <span class="text-lg font-black text-amber-700">Rs. {{ number_format(max(0, floatval($grandTotal) - floatval($bankTransferAmount ?: 0)), 2) }}</span>
                        </div>
                        @endif
                        <div>
                            <label
                                class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1.5">{{ in_array($paymentMethod, ['card', 'online']) ? 'Card Type' : 'Bank Name' }}</label>
                            <input type="text"
                                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold outline-none focus:border-[#161b97] transition-colors"
                                wire:model="bankTransferBankName" placeholder="{{ in_array($paymentMethod, ['card', 'online']) ? 'e.g. Visa, Mastercard' : 'e.g. Commercial Bank' }}">
                        </div>
                        <div>
                            <label
                                class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1.5">Reference
                                / Slip No.</label>
                            <input type="text"
                                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold outline-none focus:border-[#161b97] transition-colors"
                                wire:model="bankTransferReferenceNumber" placeholder="Transaction reference">
                        </div>
                    </div>
                    @endif

                    {{-- Notes --}}
                    <div class="mt-auto">
                        <label
                            class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1.5">Notes</label>
                        <textarea
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold outline-none focus:border-[#161b97] transition-colors resize-none"
                            wire:model="paymentNotes" placeholder="Optional transaction notes..." rows="2"></textarea>
                    </div>
                </div>

                {{-- RIGHT: Order Summary --}}
                <div class="w-[55%] bg-slate-50/60 p-5 flex flex-col gap-4">

                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Order Breakdown</p>

                    {{-- Summary rows --}}
                    <div
                        class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden shadow-sm">
                        <div class="flex items-center justify-between px-4 py-2.5">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Customer</span>
                            <span
                                class="text-xs font-black text-slate-800">{{ $selectedCustomer->name ?? 'Walking Customer' }}</span>
                        </div>
                        <div class="flex items-center justify-between px-4 py-2.5">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Items</span>
                            <span class="text-xs font-bold text-slate-700">{{ count($cart) }}
                                item{{ count($cart) != 1 ? 's' : '' }}</span>
                        </div>
                        <div class="flex items-center justify-between px-4 py-2.5">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Subtotal</span>
                            <span class="text-xs font-bold text-slate-700">Rs. {{ number_format($subtotal, 2) }}</span>
                        </div>
                        @if(($additionalDiscountAmount + $totalDiscount) > 0)
                        <div class="flex items-center justify-between px-4 py-2.5">
                            <span
                                class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Discounts</span>
                            <span class="text-xs font-bold text-emerald-600">-Rs.
                                {{ number_format($additionalDiscountAmount + $totalDiscount, 2) }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- Grand Total --}}
                    <div
                        class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl px-5 py-4 flex items-center justify-between">
                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">Grand Total</p>
                            <p class="text-3xl font-black text-white tracking-tight mt-0.5">Rs.
                                {{ number_format($grandTotal, 2) }}
                            </p>
                        </div>
                    </div>

                    {{-- Method Badge --}}
                    @php
                        $adminModalPaid = $paymentMethod === 'cash' ? floatval($amountReceived ?: 0) : floatval($bankTransferAmount ?: 0);
                    @endphp
                    <div class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 rounded-xl">
                        <span
                            class="material-symbols-outlined text-[#161b97] text-base">{{ $paymentMethod === 'cash' ? 'payments' : (in_array($paymentMethod, ['card', 'online']) ? 'credit_card' : 'account_balance') }}</span>
                        <div class="flex-1">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-wider">Paying via</p>
                            <p class="text-xs font-black text-slate-700">
                                {{ $paymentMethod === 'cash' ? 'Cash Payment' : (in_array($paymentMethod, ['card', 'online']) ? 'Card Payment' : 'Bank Transfer') }}
                            </p>
                        </div>
                        @if($adminModalPaid >= floatval($grandTotal))
                        <span class="text-[9px] font-black text-emerald-600 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">Ready</span>
                        @elseif($adminModalPaid > 0)
                        <span class="text-[9px] font-black text-amber-600 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full">Partial / Due</span>
                        @else
                        <span class="text-[9px] font-black text-amber-700 bg-amber-100 border border-amber-300 px-2 py-0.5 rounded-full">Full Due</span>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="mt-auto flex gap-3">
                        <button
                            class="flex-1 py-3 bg-white border-2 border-slate-200 text-slate-500 font-black rounded-xl uppercase tracking-wider hover:bg-slate-50 transition-all text-xs"
                            wire:click="closePaymentModal">Cancel</button>
                        <button
                            type="button"
                            class="flex-[2] py-3 bg-[#161b97] hover:bg-yellow-600 text-white font-black rounded-xl uppercase tracking-wider shadow-lg shadow-yellow-500/20 text-xs flex items-center justify-center gap-2 transition-all disabled:opacity-40 disabled:cursor-not-allowed"
                            wire:click="completeSaleWithPaymentAndPrint"
                            wire:loading.attr="disabled"
                            wire:target="completeSaleWithPaymentAndPrint,createSale"
                            {{ $isProcessing ? 'disabled' : '' }}>
                            <span wire:loading.remove wire:target="completeSaleWithPaymentAndPrint,createSale" class="material-symbols-outlined text-base">print_connect</span>
                            <span wire:loading wire:target="completeSaleWithPaymentAndPrint,createSale" class="spinner-border spinner-border-sm me-1" role="status"></span>
                            <span wire:loading.remove wire:target="completeSaleWithPaymentAndPrint,createSale">Process & Print</span>
                            <span wire:loading wire:target="completeSaleWithPaymentAndPrint,createSale">Processing...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- SALE PREVIEW MODAL (Invoice) --}}
        @if($showSaleModal && $createdSale)
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden relative transform transition-all flex flex-col max-h-[90vh]">
            {{-- Header --}}
            <div
                class="bg-gradient-to-r from-slate-900 to-slate-800 px-5 py-3.5 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-white/10 border border-white/20 flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-base">receipt_long</span>
                    </div>
                    <div>
                        <h3 class="font-black text-sm text-white uppercase tracking-widest leading-none">Transaction
                            Finalized</h3>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">Invoice
                            #{{ $createdSale->invoice_number }} &bull;
                            {{ $createdSale->created_at->format('d/m/Y h:i A') }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span
                        class="px-3 py-1 bg-emerald-500/20 border border-emerald-500/30 rounded-full text-[9px] font-black text-emerald-400 uppercase tracking-widest">{{ ucfirst($createdSale->payment_status ?? 'paid') }}</span>
                    <button
                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 transition-colors text-slate-400 hover:text-white"
                        wire:click="closeModal">
                        <span class="material-symbols-outlined text-sm">close</span>
                    </button>
                </div>
            </div>

            {{-- Invoice Content --}}
            <div class="flex-1 overflow-y-auto p-2 bg-white flex justify-center" id="printableInvoice">
                <div class="receipt-container"
                    style="width: 76mm; padding: 0 3mm; background: white; color: #000;  line-height: 1.2; font-size: 12px; box-sizing: border-box;">
                    <!-- Thermal Receipt Header -->
                    <div style="text-align:center; font-weight:bold; padding-top: 3mm;">
                        <div style="border-top: 1.5px solid #000; border-bottom: 1.5px solid #000; padding: 5px 0; margin-bottom: 3px; font-size: 16px; text-transform: uppercase;">
                            {{ config('shop.name', 'JAFFNA GOLD COVERING') }}
                        </div>
                        <div style="font-size: 12px; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 3px;">
                            {{ config('shop.branch', 'VAVUNIYA BRANCH') }}
                        </div>
                        <div style="font-size: 11px;">{{ config('shop.address', 'No.51, Tharmalingam Road, Vavuniya') }}</div>
                        <div style="font-size: 11px;">Tel: {{ config('shop.phone', '0761919650') }}</div>
                        <div style="font-size: 11px;">Hotline: {{ config('shop.hotline', '0242223878') }}</div>
                        <div style="font-size: 11px;">Email: {{ config('shop.email', 'info@jaffnagold.com') }}</div>
                    </div>

                    <div style="border-bottom: 1px dashed #000; margin: 8px 0;"></div>

                    <!-- Receipt Meta -->
                    <div style="font-size: 11px; font-weight: bold;">
                        <div style="display: flex; margin-bottom: 2px;">
                            <span style="width: 90px;">Branch</span>
                            <span style="margin-right: 5px;">:</span>
                            <span>{{ config('shop.branch', 'Vavuniya Branch') }}</span>
                        </div>
                        <div style="display: flex; margin-bottom: 2px;">
                            <span style="width: 90px;">Receipt No</span>
                            <span style="margin-right: 5px;">:</span>
                            <span>{{ $createdSale->invoice_number }}</span>
                        </div>
                        <div style="display: flex; margin-bottom: 2px;">
                            <span style="width: 90px;">Date</span>
                            <span style="margin-right: 5px;">:</span>
                            <span>{{ $createdSale->created_at->format('d-m-Y') }}</span>
                        </div>
                        <div style="display: flex; margin-bottom: 2px;">
                            <span style="width: 90px;">Time</span>
                            <span style="margin-right: 5px;">:</span>
                            <span>{{ $createdSale->created_at->format('h:i A') }}</span>
                        </div>
                        <div style="display: flex; margin-bottom: 2px;">
                            <span style="width: 90px;">Cashier</span>
                            <span style="margin-right: 5px;">:</span>
                            <span>{{ $createdSale->user->name ?? 'Admin' }}</span>
                        </div>
                        @php
                            $receiptCustName = ($createdSale->customer && $createdSale->customer->name !== 'Walking Customer')
                                ? ($createdSale->customer->business_name ?: $createdSale->customer->name)
                                : ($createdSale->walking_customer_name ?: null);
                            $receiptCustPhone = ($createdSale->customer && $createdSale->customer->name !== 'Walking Customer')
                                ? $createdSale->customer->phone
                                : ($createdSale->walking_customer_phone ?: null);
                        @endphp
                        @if($receiptCustName)
                        <div style="display: flex; margin-bottom: 2px;">
                            <span style="width: 90px;">Customer</span>
                            <span style="margin-right: 5px;">:</span>
                            <span>{{ $receiptCustName }}</span>
                        </div>
                        @endif
                        @if($receiptCustPhone && $receiptCustPhone !== 'xxxxx')
                        <div style="display: flex; margin-bottom: 2px;">
                            <span style="width: 90px;">Phone</span>
                            <span style="margin-right: 5px;">:</span>
                            <span>{{ $receiptCustPhone }}</span>
                        </div>
                        @endif
                    </div>

                    <div style="border-bottom: 1px dashed #000; margin: 8px 0;"></div>

                    <!-- Boxed Table Structure -->
                    <table style="width: 100%; border-collapse: collapse; border: 1.5px solid #000; margin-top: 5px;">
                        <thead>
                            <tr style="border-bottom: 1.5px solid #000;">
                                <th style="border-right: 1.5px solid #000; padding: 4px; text-align: left; font-size: 11px; font-weight: bold;">Item</th>
                                <th style="border-right: 1.5px solid #000; padding: 4px; text-align: center; font-size: 11px; font-weight: bold; width: 45px;">Qty</th>
                                <th style="padding: 4px; text-align: right; font-size: 11px; font-weight: bold; width: 85px;">Sub Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($createdSale->items as $item)
                            <tr style="border-bottom: 1.5px solid #000;">
                                <td style="border-right: 1.5px solid #000; padding: 4px; font-size: 11px; font-weight: bold; vertical-align: top; line-height: 1.3;">
                                    {{ $loop->iteration }}. {{ $item->product_name }}
                                    <div style="font-size: 9px; font-weight: normal; margin-top: 2px;">Price: {{ number_format($item->unit_price, 0) }}</div>
                                    @if($item->discount_per_unit > 0)
                                    <div style="font-size: 9px; font-weight: bold; margin-top: 1px;">
                                        Disc: {{ number_format($item->discount_per_unit, 0) }}
                                        @if($item->discount_percentage > 0) ({{ number_format($item->discount_percentage, 0) }}%) @endif
                                    </div>
                                    @endif
                                    @if($item->has_warranty)
                                    <div style="font-size: 9px; font-weight: bold; font-style: italic; color: #000000ff; margin-top: 1px;">({{ $item->warranty_duration }} Warranty)</div>
                                    @endif
                                </td>
                                <td style="border-right: 1.5px solid #000; padding: 4px; text-align: center; font-size: 11px; font-weight: bold; vertical-align: top;">
                                    {{ $item->quantity }}
                                </td>
                                <td style="padding: 4px; text-align: right; font-size: 11px; font-weight: bold; vertical-align: top;">
                                    {{ number_format($item->total, 0) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div style="border-bottom: 1px dashed #000; margin: 8px 0;"></div>

                    <!-- Totals Block -->
                    <div style="font-size: 11px; font-weight: bold; line-height: 1.4;">
                        @php
                        $originalSubtotal = $createdSale->items->sum(fn($i) => $i->unit_price * $i->quantity);
                        $totalDiscountRs = $createdSale->discount_amount;
                        $totalDiscPercentage = $originalSubtotal > 0 ? ($totalDiscountRs / $originalSubtotal * 100) : 0;
                        @endphp
                        <div style="display: flex; justify-content: space-between;">
                            <span>Total Items</span>
                            <span>{{ $createdSale->items->count() }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Sub Total</span>
                            <span>{{ number_format($originalSubtotal, 0) }}</span>
                        </div>
                        @if($totalDiscountRs > 0)
                        <div style="display: flex; justify-content: space-between;">
                            <span>Discount @if($totalDiscPercentage > 0)({{ number_format($totalDiscPercentage, 1) }}%)@endif</span>
                            <span>-{{ number_format($totalDiscountRs, 0) }}</span>
                        </div>
                        @endif

                        <div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 800; margin: 2px 0;">
                            <span>TOTAL</span>
                            <span>{{ number_format($createdSale->total_amount, 0) }}</span>
                        </div>

                        @php
                        $totalReceived = $createdSale->payments->sum(function($p) {
                            return $p->amount_tendered ?? $p->amount;
                        });
                        $balanceAmount = max(0, $totalReceived - $createdSale->total_amount);
                        @endphp
                        <div style="display: flex; justify-content: space-between;">
                            <span>RECEIVED</span>
                            <span>{{ number_format($totalReceived, 0) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>BALANCE</span>
                            <span>{{ number_format($balanceAmount, 0) }}</span>
                        </div>
                        @if($createdSale->due_amount > 0)
                        <div style="display: flex; justify-content: space-between;">
                            <span>DUE AMOUNT</span>
                            <span>{{ number_format($createdSale->due_amount, 0) }}</span>
                        </div>
                        @endif
                    </div>

                    <div style="border-bottom: 1px dashed #000; margin: 8px 0;"></div>

                    <!-- Payment Method -->
                    <div style="font-size: 11px; font-weight: bold; margin-bottom: 5px;">
                        @if($createdSale->payments && $createdSale->payments->count() > 0)
                        @foreach($createdSale->payments as $payment)
                        <div style="display: flex; margin-bottom: 2px;">
                            <span style="width: 110px;">Payment Method</span>
                            <span>: {{ in_array(strtolower($payment->payment_method ?? ''), ['online', 'card']) ? 'CARD' : strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</span>
                        </div>
                        @endforeach
                        @else
                        @if($createdSale->due_amount > 0 && $createdSale->payments->count() == 0)
                        <div style="display: flex;">
                            <span style="width: 110px;">Payment Method</span>
                            <span>: DUE</span>
                        </div>
                        @elseif($createdSale->payment_type == 'full')
                        <div style="display: flex;">
                            <span style="width: 110px;">Payment Method</span>
                            <span>: CASH</span>
                        </div>
                        @else
                        <div style="display: flex;">
                            <span style="width: 110px;">Payment Method</span>
                            <span>: CARD</span>
                        </div>
                        @endif
                        @endif
                        <div style="border-bottom: 1px dashed #000; margin: 8px 0;"></div>
                    </div>

                    {{-- Receipt Barcode (Vector SVG Code 128) --}}
                    <div style="display: flex; justify-content: center; margin: 8px 0;" wire:ignore x-data="{ 
                                saleId: '{{ $createdSale->invoice_number ?? $createdSale->sale_id }}',
                                init() {
                                    this.renderBarcode();
                                },
                                renderBarcode() {
                                    let attempts = 0;
                                    const tryRender = () => {
                                        if (typeof JsBarcode === 'function' && this.$refs.barcode) {
                                            JsBarcode(this.$refs.barcode, this.saleId, {
                                                format: 'CODE128',
                                                width: 2,
                                                height: 55,
                                                displayValue: true,
                                                fontSize: 13,
                                                textMargin: 3,
                                                font: 'Arial',
                                                fontOptions: 'bold',
                                                background: '#ffffff',
                                                lineColor: '#000000',
                                                margin: 4
                                            });
                                        } else if (attempts < 30) {
                                            attempts++;
                                            setTimeout(tryRender, 200);
                                        }
                                    };
                                    tryRender();
                                }
                             }">
                        <svg x-ref="barcode" class="barcode-element" style="max-width: 100%; image-rendering: pixelated; image-rendering: -webkit-optimize-contrast; shape-rendering: crispEdges;"></svg>
                    </div>

                    <!-- Footer -->
                    <div style="text-align: center; font-size: 11px; margin-top: 10px;">
                        <div style="font-weight: bold;">Thank You for Your Visit!</div>
                        <div style="font-weight: bold;">Return will be accepted within 3 days</div>
                        <div style="font-weight: bold;">Visit Us Again</div>
                        <div style="margin: 12px auto 0 auto; width: 80%; border-top: 1px solid #000; border-bottom: 1px solid #000; height: 3px;"></div>
                    </div>
                </div>
            </div>

            {{-- Footer Actions --}}
            <div class="px-5 pb-5 pt-3 bg-slate-50 border-t border-slate-100 flex flex-wrap justify-center gap-3 shrink-0">
                <button
                    class="px-6 py-2.5 bg-white border-2 border-slate-200 rounded-xl text-[10px] font-black uppercase tracking-widest text-slate-500 hover:bg-slate-50 transition-colors"
                    wire:click="createNewSale">Close &amp; New</button>
                @if($createdSale && $createdSale->customer_display_phone && $createdSale->customer_display_phone !== 'xxxxx')
                <button
                    class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-emerald-600/20 flex items-center gap-1.5 transition-colors"
                    wire:click="sendSaleSms({{ $createdSale->id }})" wire:loading.attr="disabled">
                    <span class="material-symbols-outlined text-base">sms</span> Send SMS
                </button>
                @endif
                <button
                    class="px-8 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-slate-300 flex items-center gap-2 transition-colors"
                    onclick="printInvoice()">
                    <span class="material-symbols-outlined text-base">print</span> Print Invoice
                </button>
                <button
                    class="px-8 py-2.5 bg-[#161b97] hover:bg-yellow-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-yellow-500/20 transition-colors"
                    wire:click="downloadInvoice">Download PDF</button>
            </div>
        </div>
        @endif

        {{-- POS REPORT MODAL (Close Register) --}}
        @if($showCloseRegisterModal)
        <div
            class="bg-white rounded-3xl shadow-2xl w-full max-w-xl overflow-hidden relative transform transition-all border border-slate-100">
            <div class="bg-slate-900 p-8 text-center relative overflow-hidden">
                <div
                    class="absolute inset-0 opacity-10 bg-[url('https://JaffnaGold.lk/logo.png')] bg-center bg-no-repeat bg-contain scale-150">
                </div>
                <h3 class="text-xl font-black text-white uppercase tracking-[0.2em] relative z-10">Terminal Summary</h3>
                <p class="text-slate-400 text-[10px] font-bold mt-2 relative z-10">{{ date('d M Y | H:i') }}</p>
            </div>
            <div class="p-8 space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                        <label class="text-[8px] font-black text-slate-300 uppercase tracking-widest block mb-1">Session
                            Inflow</label>
                        <span class="text-lg font-black text-slate-800">Rs.
                            {{ number_format($sessionSummary['opening_cash'] ?? 0, 2) }}</span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                        <label class="text-[8px] font-black text-slate-300 uppercase tracking-widest block mb-1">Total
                            Turnover</label>
                        <span class="text-lg font-black text-[#e67e22]">Rs.
                            {{ number_format($sessionSummary['total_pos_sales'] ?? 0, 2) }}</span>
                    </div>
                </div>
                <div class="space-y-3 pt-4 border-t border-slate-50">
                    <div
                        class="flex justify-between items-center text-xs font-bold text-slate-500 py-1 transition-all hover:bg-slate-50 px-2 rounded">
                        <span>Terminal Cash Offset:</span>
                        <span class="text-slate-800">Rs.
                            {{ number_format($sessionSummary['pos_cash_sales'] ?? 0, 2) }}</span>
                    </div>
                    <div
                        class="flex justify-between items-center text-xs font-bold text-slate-500 py-1 transition-all hover:bg-slate-50 px-2 rounded">
                        <span>Internal Expenses:</span>
                        <span class="text-red-500">Rs. {{ number_format($sessionSummary['expenses'] ?? 0, 2) }}</span>
                    </div>
                </div>
                <div
                    class="p-6 bg-[#e67e22] rounded-2xl flex items-center justify-between text-white shadow-xl shadow-orange-500/20">
                    <span class="text-[10px] font-black uppercase tracking-[0.2em]">Liquid Cash in Hand</span>
                    <span class="text-2xl font-black tracking-tighter">Rs.
                        {{ number_format($sessionSummary['expected_cash'] ?? 0, 2) }}</span>
                </div>
                <div class="pt-2">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Managerial
                        Notes</label>
                    <textarea
                        class="w-full p-3 bg-slate-50 border-2 border-slate-100 rounded-xl text-xs font-bold outline-none italic"
                        rows="2" wire:model="closeRegisterNotes" placeholder="Log terminal anomalies..."></textarea>
                </div>
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-100 flex gap-3">
                <button
                    class="flex-1 py-4 bg-white border border-slate-200 text-slate-400 font-black rounded-xl uppercase tracking-widest text-[10px] shadow-sm"
                    wire:click="$set('showCloseRegisterModal', false)">Lock Review</button>
                <button
                    class="flex-1 py-4 bg-slate-800 text-white font-black rounded-xl uppercase tracking-widest text-[10px] shadow-xl shadow-slate-200"
                    wire:click="closeRegisterAndRedirect">Finalize Close</button>
            </div>
        </div>
        @endif
    </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('POS System Loaded');

            // Real-time Clock Implementation
            function updateClock() {
                const el = document.getElementById('posClock');
                if (!el) return;
                const now = new Date();
                el.innerText = now.getHours().toString().padStart(2, '0') + ':' +
                    now.getMinutes().toString().padStart(2, '0') + ':' +
                    now.getSeconds().toString().padStart(2, '0');
            }
            setInterval(updateClock, 1000);
            updateClock();

            // Native Post-load adjustments
            const initLayout = () => {
                const grid = document.getElementById('productGridContainer');
                if (grid) {
                    grid.style.scrollBehavior = 'smooth';
                }
            };
            initLayout();

            // Keyboard Logic
            document.addEventListener('keydown', (e) => {
                if (e.ctrlKey && e.key === 'Enter') {
                    e.preventDefault();
                    if (@json(count($cart)) > 0 && !@this.isProcessing) {
                        @this.validateAndCreateSale();
                    }
                }
                if (e.key === 'F10') {
                    e.preventDefault();
                    if (@json(count($cart)) > 0 && !@this.isProcessing) {
                        @this.validateAndCreateSale();
                    }
                }
            });
        });

        // Direct Silent Print Invoice Function - QZ Tray 80mm Thermal Printer (No Popup Window / No Printer Dialog)
        function printInvoice(saleId) {
            if (saleId && typeof window.directPrintSaleThermal === 'function') {
                window.directPrintSaleThermal(saleId);
                return;
            }
            const printEl = document.getElementById('printableInvoice');
            if (printEl && typeof window.directPrintDomElement === 'function') {
                window.directPrintDomElement(printEl);
                return;
            }
            const latestId = @json($lastSaleId ?? null);
            if (latestId && typeof window.directPrintSaleThermal === 'function') {
                window.directPrintSaleThermal(latestId);
            }
        }

        // Make printInvoice available globally
        window.printInvoice = printInvoice;
        console.log('printInvoice function registered globally');
    </script>
</div>
<script>
    // Enforce uniform product and cart image sizes after DOM loads
    document.addEventListener('DOMContentLoaded', function() {
        // Product grid images inside the aspect container: fill and crop
        document.querySelectorAll('.aspect-[4/3] img').forEach(function(img) {
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'cover';
            img.style.objectPosition = 'center';
        });

        // Cart thumbnails: fixed square size
        document.querySelectorAll('table tbody img').forEach(function(img) {
            img.style.width = '32px';
            img.style.height = '32px';
            img.style.objectFit = 'cover';
            img.style.objectPosition = 'center';
        });
    });
</script>