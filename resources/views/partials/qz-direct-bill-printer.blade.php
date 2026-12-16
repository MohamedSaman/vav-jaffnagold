@php
    $savedServerBillPrinter = '';
    try {
        $savedServerBillPrinter = \App\Models\Setting::where('key', 'pos_bill_printer_name')->value('value') ?? '';
    } catch (\Throwable $e) {
        $savedServerBillPrinter = '';
    }

    $qzRoutesConfig = [
        'cert' => route('qz.certificate'),
        'certDownload' => route('qz.certificate.download'),
        'sign' => route('qz.sign'),
        'savePrinter' => route('qz.printer.save'),
        'saleThermalBase' => url('/bill-print/sale'),
        'quotationThermalBase' => url('/bill-print/quotation'),
        'goldPlatingThermalBase' => url('/bill-print/gold-plating'),
        'dummySaleThermal' => route('bill-print.dummy-sale'),
    ];

    $qzShopMetaConfig = [
        'name' => config('shop.name', 'JAFFNA GOLD COVERING'),
        'branch' => config('shop.branch', 'Vavuniya Branch'),
        'address' => config('shop.address', 'No.51, Tharmalingam Road, Vavuniya'),
        'phone' => config('shop.phone', '0761919650'),
        'hotline' => config('shop.hotline', '0242223878'),
        'email' => config('shop.email', 'info@jaffnagold.com'),
    ];

    $qzCsrfToken = csrf_token();
@endphp

<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.min.js" defer onerror="(function(){var s=document.createElement('script');s.src='https://unpkg.com/qz-tray@2.2.4/qz-tray.js';document.head.appendChild(s);})()"></script>

<style>
    #jg-qz-toast-container {
        position: fixed;
        bottom: 18px;
        right: 18px;
        z-index: 99999;
        display: flex;
        flex-direction: column;
        gap: 8px;
        pointer-events: none;
    }
    .jg-qz-toast {
        pointer-events: auto;
        min-width: 240px;
        max-width: 380px;
        padding: 10px 14px;
        border-radius: 12px;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 12px;
        font-weight: 700;
        color: #fff;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.22);
        display: flex;
        align-items: center;
        gap: 8px;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .jg-qz-toast-info { background: #1e293b; }
    .jg-qz-toast-success { background: #059669; }
    .jg-qz-toast-warn { background: #d97706; }
    .jg-qz-toast-error { background: #dc2626; }

    #jg-qz-setup-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(3px);
        z-index: 99998;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }
    #jg-qz-setup-backdrop.active { display: flex; }
    .jg-qz-modal {
        background: #ffffff;
        width: 100%;
        max-width: 480px;
        border-radius: 18px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
        overflow: hidden;
        color: #0f172a;
    }
    .jg-qz-modal-hdr {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color: #fff;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .jg-qz-modal-hdr h4 {
        margin: 0;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .jg-qz-modal-body { padding: 18px; font-size: 12.5px; }
    .jg-qz-status-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 12px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-bottom: 14px;
    }
    .jg-qz-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 6px;
        background: #94a3b8;
    }
    .jg-qz-dot.online { background: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2); }
    .jg-qz-dot.offline { background: #ef4444; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.18); }
    .jg-qz-select {
        width: 100%;
        padding: 9px 11px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        font-size: 12.5px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        margin-top: 5px;
    }
    .jg-qz-btn {
        border: none;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 11.5px;
        font-weight: 800;
        cursor: pointer;
        transition: filter 0.15s ease;
    }
    .jg-qz-btn:hover { filter: brightness(0.95); }
    .jg-qz-btn-primary { background: #161b97; color: #fff; }
    .jg-qz-btn-emerald { background: #059669; color: #fff; }
    .jg-qz-btn-light { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }
    .jg-qz-help-box {
        margin-top: 14px;
        padding: 11px 12px;
        border-radius: 10px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        font-size: 11.5px;
        color: #1e3a8a;
        line-height: 1.45;
    }
</style>

<script>
(function () {
    if (window.__JG_QZ_BILL_PRINTER_LOADED__) return;
    window.__JG_QZ_BILL_PRINTER_LOADED__ = true;

    const STORAGE_KEY = 'jg_qz_bill_printer_name';
    const SERVER_DEFAULT_PRINTER = @json($savedServerBillPrinter);
    const QZ_ROUTES = @json($qzRoutesConfig);
    const SHOP_META = @json($qzShopMetaConfig);
    const FALLBACK_CSRF = @json($qzCsrfToken);

    let cachedCert = null;
    let securityConfigured = false;
    let connectPromise = null;

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : FALLBACK_CSRF;
    }

    function showPrintToast(type, message, durationMs) {
        let box = document.getElementById('jg-qz-toast-container');
        if (!box) {
            box = document.createElement('div');
            box.id = 'jg-qz-toast-container';
            document.body.appendChild(box);
        }
        const el = document.createElement('div');
        el.className = 'jg-qz-toast jg-qz-toast-' + (type || 'info');
        el.textContent = message;
        box.appendChild(el);
        setTimeout(function () {
            el.style.opacity = '0';
            el.style.transform = 'translateY(8px)';
            setTimeout(function () { el.remove(); }, 260);
        }, durationMs || 2600);
    }

    function getSavedPrinterName() {
        try {
            const local = (localStorage.getItem(STORAGE_KEY) || '').trim();
            if (local) return local;
        } catch (e) {}
        return (SERVER_DEFAULT_PRINTER || '').trim();
    }

    function setSavedPrinterName(name, persistServer) {
        const clean = (name || '').trim();
        try {
            if (clean) {
                localStorage.setItem(STORAGE_KEY, clean);
            } else {
                localStorage.removeItem(STORAGE_KEY);
            }
        } catch (e) {}

        updateTopbarPrinterBadges(isQzActive(), clean);

        if (persistServer) {
            fetch(QZ_ROUTES.savePrinter, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                credentials: 'same-origin',
                body: JSON.stringify({ printer_name: clean })
            }).catch(function () {});
        }
    }

    function isQzAvailable() {
        return typeof window.qz !== 'undefined' && window.qz && window.qz.websocket;
    }

    function isQzActive() {
        return isQzAvailable() && window.qz.websocket.isActive();
    }

    function configureQzSecurity() {
        if (!isQzAvailable() || securityConfigured) return;
        securityConfigured = true;

        window.qz.security.setCertificatePromise(function (resolve, reject) {
            if (cachedCert) {
                resolve(cachedCert);
                return;
            }
            fetch(QZ_ROUTES.cert, { credentials: 'same-origin', cache: 'no-store' })
                .then(function (r) { return r.ok ? r.text() : Promise.reject(new Error('Cert HTTP ' + r.status)); })
                .then(function (cert) {
                    cachedCert = cert;
                    resolve(cert);
                })
                .catch(reject);
        });

        window.qz.security.setSignatureAlgorithm('SHA512');

        window.qz.security.setSignaturePromise(function (toSign) {
            return function (resolve, reject) {
                fetch(QZ_ROUTES.sign, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ request: toSign })
                })
                    .then(function (r) {
                        if (r.ok) return r.text();
                        return fetch(QZ_ROUTES.sign + '?request=' + encodeURIComponent(toSign), { credentials: 'same-origin' })
                            .then(function (r2) { return r2.ok ? r2.text() : Promise.reject(new Error('Sign HTTP ' + r2.status)); });
                    })
                    .then(resolve)
                    .catch(reject);
            };
        });
    }

    async function ensureQzConnected() {
        if (!isQzAvailable()) {
            await new Promise(function (r) { setTimeout(r, 350); });
            if (!isQzAvailable()) return false;
        }
        configureQzSecurity();

        if (window.qz.websocket.isActive()) {
            updateTopbarPrinterBadges(true, getSavedPrinterName());
            return true;
        }

        if (connectPromise) return connectPromise;

        connectPromise = window.qz.websocket.connect({ retries: 1, delay: 0.5 })
            .then(function () {
                connectPromise = null;
                updateTopbarPrinterBadges(true, getSavedPrinterName());
                return true;
            })
            .catch(function (err) {
                connectPromise = null;
                console.warn('QZ Tray websocket unavailable:', err);
                updateTopbarPrinterBadges(false, getSavedPrinterName());
                return false;
            });

        return connectPromise;
    }

    function isExcludedNonBillPrinter(name) {
        return /zebra|zd230|zdesigner|zd420|gk420|barcode|label|onenote|print to pdf|xps document|fax/i.test(name || '');
    }

    function isLikelyThermalReceiptPrinter(name) {
        return /pos|80|58|thermal|receipt|bill|xp-|xprinter|epson|tm-|bixolon|star|rongta|gprinter|sewoo|citizen|sprt|hozons/i.test(name || '');
    }

    async function resolveBillPrinter() {
        const connected = await ensureQzConnected();
        if (!connected) return null;

        let printers = [];
        try {
            printers = await window.qz.printers.find();
            if (!Array.isArray(printers)) printers = printers ? [printers] : [];
        } catch (e) {
            printers = [];
        }

        const saved = getSavedPrinterName();
        if (saved) {
            const exact = printers.find(function (p) { return p.toLowerCase() === saved.toLowerCase(); });
            if (exact) return exact;
            const partial = printers.find(function (p) { return p.toLowerCase().indexOf(saved.toLowerCase()) !== -1; });
            if (partial) return partial;
        }

        const receiptCandidates = printers.filter(function (p) {
            return !isExcludedNonBillPrinter(p) && isLikelyThermalReceiptPrinter(p);
        });
        if (receiptCandidates.length > 0) {
            setSavedPrinterName(receiptCandidates[0], false);
            return receiptCandidates[0];
        }

        try {
            const defPrinter = await window.qz.printers.getDefault();
            if (defPrinter && !isExcludedNonBillPrinter(defPrinter)) {
                setSavedPrinterName(defPrinter, false);
                return defPrinter;
            }
        } catch (e) {}

        const nonExcluded = printers.filter(function (p) { return !isExcludedNonBillPrinter(p); });
        if (nonExcluded.length > 0) {
            setSavedPrinterName(nonExcluded[0], false);
            return nonExcluded[0];
        }

        return printers[0] || null;
    }

    function buildCleanThermalDocument(rawHtml, fallbackBarcodeCode) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(rawHtml, 'text/html');

        // Extract barcode value from attribute or inline script before stripping scripts
        let barcodeCode = fallbackBarcodeCode || '';
        const barcodeSvg = doc.querySelector('#barcode, svg.barcode-element');
        if (barcodeSvg && barcodeSvg.getAttribute('data-barcode-value')) {
            barcodeCode = barcodeSvg.getAttribute('data-barcode-value');
        }
        if (!barcodeCode) {
            const scripts = doc.querySelectorAll('script');
            scripts.forEach(function (sc) {
                const m = (sc.textContent || '').match(/saleId\s*=\s*['"]([^'"]+)['"]/);
                if (m && m[1]) barcodeCode = m[1];
            });
        }

        // Pre-render Code128 SVG inline so QZ Tray prints crisp vector bars with zero JS execution needed
        if (barcodeSvg && barcodeCode && typeof window.JsBarcode === 'function') {
            try {
                const tempSvg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                window.JsBarcode(tempSvg, barcodeCode, {
                    format: 'CODE128',
                    width: 2,
                    height: 52,
                    displayValue: true,
                    fontSize: 13,
                    textMargin: 3,
                    font: 'Arial',
                    fontOptions: 'bold',
                    background: '#ffffff',
                    lineColor: '#000000',
                    margin: 4
                });
                tempSvg.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
                tempSvg.setAttribute('style', 'max-width: 100%; display: block; margin: 0 auto;');
                barcodeSvg.replaceWith(tempSvg);
            } catch (err) {
                console.warn('JsBarcode inline render skipped:', err);
            }
        }

        doc.querySelectorAll('script, .no-print, button').forEach(function (el) { el.remove(); });

        const container = doc.querySelector('.receipt-container') || doc.body;
        const innerReceiptHtml = container.classList && container.classList.contains('receipt-container')
            ? container.outerHTML
            : '<div class="receipt-container">' + container.innerHTML + '</div>';

        return '<!DOCTYPE html><html><head><meta charset="utf-8"><style>' +
            '@page { size: 80mm auto; margin: 0; }' +
            '* { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }' +
            'html, body { margin: 0; padding: 0; width: 76mm; background: #ffffff; color: #000000; font-family: Arial, Helvetica, sans-serif; font-size: 11px; font-weight: 700; line-height: 1.25; }' +
            '.receipt-container { width: 76mm !important; margin: 0 !important; padding: 2mm 2.5mm !important; background: #ffffff; color: #000000; box-sizing: border-box; }' +
            'table { border-collapse: collapse; width: 100%; }' +
            '</style></head><body>' + innerReceiptHtml + '</body></html>';
    }

    function printViaHiddenIframeFallback(cleanHtml) {
        let frame = document.getElementById('jg-silent-print-iframe');
        if (frame) frame.remove();

        frame = document.createElement('iframe');
        frame.id = 'jg-silent-print-iframe';
        frame.style.position = 'fixed';
        frame.style.right = '0';
        frame.style.bottom = '0';
        frame.style.width = '0';
        frame.style.height = '0';
        frame.style.border = '0';
        frame.style.opacity = '0';
        frame.style.pointerEvents = 'none';
        document.body.appendChild(frame);

        const fDoc = frame.contentWindow.document;
        fDoc.open();
        fDoc.write(cleanHtml);
        fDoc.close();

        setTimeout(function () {
            try {
                frame.contentWindow.focus();
                frame.contentWindow.print();
            } catch (err) {
                console.error('Hidden iframe fallback print failed:', err);
            }
        }, 250);
    }

    async function directPrintThermalHtml(rawHtml, fallbackBarcodeCode) {
        const cleanHtml = buildCleanThermalDocument(rawHtml, fallbackBarcodeCode);
        const printerName = await resolveBillPrinter();

        if (printerName && isQzActive()) {
            try {
                const cfg = window.qz.configs.create(printerName, {
                    units: 'mm',
                    size: { width: 80 },
                    margins: { top: 0, right: 0, bottom: 0, left: 0 },
                    colorType: 'blackwhite',
                    scaleContent: true,
                    rasterize: false
                });

                const printData = [{
                    type: 'pixel',
                    format: 'html',
                    flavor: 'plain',
                    data: cleanHtml,
                    options: { pageWidth: 76 }
                }];

                await window.qz.print(cfg, printData);
                showPrintToast('success', 'Bill sent directly to ' + printerName, 2000);
                updateTopbarPrinterBadges(true, printerName);
                return true;
            } catch (err) {
                console.error('QZ Tray direct print error:', err);
                showPrintToast('error', 'QZ Print failed (' + (err.message || err) + ')', 3800);
                return false;
            }
        }

        // QZ Tray is not running on this machine yet — use hidden iframe (no popup window!)
        showPrintToast('warn', 'QZ Tray not running — start QZ Tray for zero-dialog direct bill printing', 3600);
        printViaHiddenIframeFallback(cleanHtml);
        return false;
    }

    async function directPrintThermalUrl(url, fallbackBarcodeCode) {
        try {
            showPrintToast('info', 'Printing bill...', 1200);
            const res = await fetch(url, {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                cache: 'no-store'
            });
            if (!res.ok) {
                throw new Error('Failed to load receipt (HTTP ' + res.status + ')');
            }
            const html = await res.text();
            return await directPrintThermalHtml(html, fallbackBarcodeCode);
        } catch (err) {
            console.error('directPrintThermalUrl error:', err);
            showPrintToast('error', 'Unable to print bill: ' + (err.message || err), 3500);
            return false;
        }
    }

    window.directPrintThermalHtml = directPrintThermalHtml;
    window.directPrintThermalUrl = directPrintThermalUrl;

    window.directPrintSaleThermal = function (saleId, invoiceNo) {
        if (!saleId) return Promise.resolve(false);
        return directPrintThermalUrl(QZ_ROUTES.saleThermalBase + '/' + encodeURIComponent(saleId), invoiceNo || '');
    };

    window.directPrintQuotationThermal = function (quotationId) {
        if (!quotationId) return Promise.resolve(false);
        return directPrintThermalUrl(QZ_ROUTES.quotationThermalBase + '/' + encodeURIComponent(quotationId));
    };

    window.directPrintGoldPlatingThermal = function (orderId) {
        if (!orderId) return Promise.resolve(false);
        return directPrintThermalUrl(QZ_ROUTES.goldPlatingThermalBase + '/' + encodeURIComponent(orderId));
    };

    window.directPrintDummySaleThermal = function () {
        return directPrintThermalUrl(QZ_ROUTES.dummySaleThermal);
    };

    window.directPrintDomElement = function (elOrId, barcodeCode) {
        const target = typeof elOrId === 'string' ? document.getElementById(elOrId) : elOrId;
        if (!target) {
            showPrintToast('error', 'Bill receipt content not found.', 2500);
            return Promise.resolve(false);
        }
        const rc = target.classList && target.classList.contains('receipt-container')
            ? target
            : (target.querySelector('.receipt-container') || target);
        return directPrintThermalHtml(rc.outerHTML, barcodeCode || '');
    };

    function updateTopbarPrinterBadges(online, printerName) {
        const label = printerName ? printerName : (online ? 'Auto Bill Printer' : 'QZ Offline');
        document.querySelectorAll('[data-qz-bill-printer-dot]').forEach(function (dot) {
            dot.style.background = online ? '#10b981' : '#ef4444';
            dot.style.boxShadow = online
                ? '0 0 0 3px rgba(16, 185, 129, 0.22)'
                : '0 0 0 3px rgba(239, 68, 68, 0.18)';
        });
        document.querySelectorAll('[data-qz-bill-printer-label]').forEach(function (lbl) {
            lbl.textContent = label.length > 20 ? label.slice(0, 19) + '…' : label;
            lbl.title = printerName || 'Click to select silent thermal bill printer';
        });
    }

    function ensureSetupModalDom() {
        let backdrop = document.getElementById('jg-qz-setup-backdrop');
        if (backdrop) return backdrop;

        backdrop = document.createElement('div');
        backdrop.id = 'jg-qz-setup-backdrop';
        backdrop.innerHTML =
            '<div class="jg-qz-modal" onclick="event.stopPropagation()">' +
                '<div class="jg-qz-modal-hdr">' +
                    '<h4>Silent Thermal Bill Printer (QZ Tray)</h4>' +
                    '<button type="button" class="jg-qz-btn jg-qz-btn-light" style="padding:4px 9px;" id="jg-qz-close-btn">&times;</button>' +
                '</div>' +
                '<div class="jg-qz-modal-body">' +
                    '<div class="jg-qz-status-row">' +
                        '<div><span class="jg-qz-dot" id="jg-qz-modal-dot"></span><strong id="jg-qz-modal-status">Checking QZ Tray...</strong></div>' +
                        '<button type="button" class="jg-qz-btn jg-qz-btn-light" id="jg-qz-refresh-btn">Refresh Printers</button>' +
                    '</div>' +
                    '<div>' +
                        '<label style="font-weight:800;font-size:11px;text-transform:uppercase;color:#475569;">Select 80mm Bill / Receipt Printer</label>' +
                        '<select id="jg-qz-printer-select" class="jg-qz-select"><option value="">Detecting printers...</option></select>' +
                        '<div style="font-size:11px;color:#64748b;margin-top:5px;">Zebra barcode printers remain completely separate for label printing.</div>' +
                    '</div>' +
                    '<div style="display:flex;gap:8px;margin-top:16px;flex-wrap:wrap;">' +
                        '<button type="button" class="jg-qz-btn jg-qz-btn-primary" style="flex:1;" id="jg-qz-save-btn">Save Bill Printer</button>' +
                        '<button type="button" class="jg-qz-btn jg-qz-btn-emerald" id="jg-qz-test-btn">Test Print</button>' +
                    '</div>' +
                    '<div class="jg-qz-help-box">' +
                        '<strong>One-Time Zero-Popup Setup:</strong><br>' +
                        '1. Install &amp; run <strong>QZ Tray</strong> on this cashier PC.<br>' +
                        '2. <a href="' + QZ_ROUTES.certDownload + '" style="color:#1d4ed8;font-weight:800;text-decoration:underline;">Download JaffnaGold Trust Certificate (.crt)</a><br>' +
                        '3. Open QZ Tray &rarr; <strong>Advanced</strong> &rarr; <strong>Site Manager</strong> &rarr; click <strong>+</strong> &rarr; select the downloaded <code>.crt</code> file. Bills will print immediately with zero windows!' +
                    '</div>' +
                '</div>' +
            '</div>';

        backdrop.addEventListener('click', function () {
            backdrop.classList.remove('active');
        });
        document.body.appendChild(backdrop);

        document.getElementById('jg-qz-close-btn').addEventListener('click', function () {
            backdrop.classList.remove('active');
        });
        document.getElementById('jg-qz-refresh-btn').addEventListener('click', refreshSetupModalPrinters);
        document.getElementById('jg-qz-save-btn').addEventListener('click', function () {
            const sel = document.getElementById('jg-qz-printer-select');
            const chosen = sel ? sel.value : '';
            setSavedPrinterName(chosen, true);
            showPrintToast('success', chosen ? ('Saved Bill Printer: ' + chosen) : 'Cleared saved printer (auto-detect active)', 2400);
            backdrop.classList.remove('active');
        });
        document.getElementById('jg-qz-test-btn').addEventListener('click', async function () {
            const sel = document.getElementById('jg-qz-printer-select');
            if (sel && sel.value) {
                setSavedPrinterName(sel.value, true);
            }
            const nowStr = new Date().toLocaleString();
            const testHtml =
                '<div class="receipt-container" style="width:76mm;padding:2mm 3mm;text-align:center;font-family:Arial,sans-serif;">' +
                    '<div style="border-top:2px solid #000;border-bottom:2px solid #000;padding:4px 0;font-size:15px;font-weight:800;">' + SHOP_META.name + '</div>' +
                    '<div style="font-size:12px;font-weight:800;margin-top:2px;">' + SHOP_META.branch + '</div>' +
                    '<div style="font-size:11px;">' + SHOP_META.address + '</div>' +
                    '<div style="font-size:11px;">Tel: ' + SHOP_META.phone + ' | Hotline: ' + SHOP_META.hotline + '</div>' +
                    '<div style="font-size:11px;">Email: ' + SHOP_META.email + '</div>' +
                    '<div style="border-bottom:1px dashed #000;margin:8px 0;"></div>' +
                    '<div style="font-size:13px;font-weight:800;">DIRECT SILENT PRINT OK</div>' +
                    '<div style="font-size:10px;margin-top:4px;">' + nowStr + '</div>' +
                    '<div style="border-bottom:1px dashed #000;margin:8px 0;"></div>' +
                '</div>';
            await directPrintThermalHtml(testHtml, '');
        });

        return backdrop;
    }

    async function refreshSetupModalPrinters() {
        const dot = document.getElementById('jg-qz-modal-dot');
        const statusEl = document.getElementById('jg-qz-modal-status');
        const selectEl = document.getElementById('jg-qz-printer-select');
        if (!selectEl) return;

        statusEl.textContent = 'Connecting to QZ Tray...';
        dot.className = 'jg-qz-dot';

        const ok = await ensureQzConnected();
        if (!ok) {
            dot.className = 'jg-qz-dot offline';
            statusEl.textContent = 'QZ Tray Not Running on this PC';
            const saved = getSavedPrinterName();
            selectEl.innerHTML = '<option value="' + (saved || '') + '">' + (saved ? (saved + ' (saved)') : 'Start QZ Tray and click Refresh') + '</option>';
            return;
        }

        dot.className = 'jg-qz-dot online';
        statusEl.textContent = 'QZ Tray Connected';

        let printers = [];
        try {
            printers = await window.qz.printers.find();
            if (!Array.isArray(printers)) printers = printers ? [printers] : [];
        } catch (e) {
            printers = [];
        }

        const current = getSavedPrinterName() || (await resolveBillPrinter()) || '';
        let opts = '<option value="">-- Auto-Detect Thermal Bill Printer --</option>';
        printers.forEach(function (p) {
            const isZebra = isExcludedNonBillPrinter(p);
            const selected = (current && p.toLowerCase() === current.toLowerCase()) ? ' selected' : '';
            const tag = isZebra ? ' (Label / Virtual)' : (isLikelyThermalReceiptPrinter(p) ? ' (Thermal Receipt)' : '');
            opts += '<option value="' + p.replace(/"/g, '&quot;') + '"' + selected + '>' + p + tag + '</option>';
        });
        selectEl.innerHTML = opts;
    }

    window.openQzBillPrinterSetup = function () {
        const modal = ensureSetupModalDom();
        modal.classList.add('active');
        refreshSetupModalPrinters();
    };

    // Listen for Livewire browser events if dispatched from any PHP component
    document.addEventListener('livewire:init', function () {
        if (!window.Livewire) return;
        window.Livewire.on('direct-print-sale', function (payload) {
            const data = Array.isArray(payload) ? (payload[0] || {}) : (payload || {});
            const id = data.saleId || data.id || payload;
            if (id) window.directPrintSaleThermal(id, data.invoiceNumber || '');
        });
        window.Livewire.on('direct-print-url', function (payload) {
            const data = Array.isArray(payload) ? (payload[0] || {}) : (payload || {});
            const url = data.url || payload;
            if (url) window.directPrintThermalUrl(url);
        });
        window.Livewire.on('open-print-window', function (payload) {
            const data = Array.isArray(payload) ? (payload[0] || {}) : (payload || {});
            const url = data.url || payload;
            if (url) window.directPrintThermalUrl(url);
        });
    });

    // Warm up QZ connection silently in background on POS pages so first print is instant
    window.addEventListener('load', function () {
        updateTopbarPrinterBadges(false, getSavedPrinterName());
        setTimeout(function () {
            if (document.querySelector('.pos-billing-terminal') || document.querySelector('[data-qz-bill-printer-btn]')) {
                resolveBillPrinter();
            }
        }, 600);
    });
})();
</script>
