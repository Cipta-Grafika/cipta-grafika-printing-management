    document.addEventListener('DOMContentLoaded', function() {
        // Elements
        const variantButtons = document.querySelectorAll('.akrilik-choice-variant');
        const quickQtyButtons = document.querySelectorAll('.akrilik-quick-qty');
        const quantityInput = document.getElementById('akrilikUvQuantityInput');

        const summaryMaterial = document.getElementById('akrilikUvSummaryMaterial');
        const summaryVariant = document.getElementById('akrilikUvSummaryVariant');
        const summarySpec = document.getElementById('akrilikUvSummarySpec');
        const minOrderBadge = document.getElementById('akrilikUvMinOrderBadge');
        const summaryQty = document.getElementById('akrilikUvSummaryQty');
        const summaryUnitPrice = document.getElementById('akrilikUvSummaryUnitPrice');
        const grandTotalText = document.getElementById('akrilikUvEstimateGrandTotal');
        const continueBtn = document.getElementById('akrilikUvContinueOrderButton');

        const whatsappNumber = '6285212821022';
        let latestEstimationMessage = '';
        const akrilikProductLabel = @json(($estimator['akrilikVariantGroup'] ?? null) === 'akrilik' ? 'Akrilik UV' : (($estimator['akrilikVariantGroup'] ?? null) === 'ganci' ? 'Gantungan Kunci Custom' : 'Akrilik UV & Gantungan Kunci'));
        const akrilikQueue = typeof window.initMerchandiseUserQueue === 'function'
            ? window.initMerchandiseUserQueue({
                prefix: 'akrilikUv',
                productLabel: akrilikProductLabel,
                whatsappNumber: whatsappNumber,
                grandTotalEl: grandTotalText,
                onMessageChange: (msg) => { latestEstimationMessage = msg; }
            })
            : null;

        // Master Data Dinamis dari Database (m_akrilik_uv_pricings) - tanpa bergantung pada ID lokal
        const dbItems = @json($akrilikUvItems ?? []);

        function getAkrilikVariantKey(name) {
            const n = String(name || '').toLowerCase();
            if (n.includes('standee')) return 'standee';
            if (n.includes('plastik')) return 'gantungan_plastik';
            if (n.includes('1 muka')) return 'gantungan_1muka';
            return 'gantungan_2muka';
        }

        function resolveAkrilikUvTier(variantKey, qty) {
            const candidates = Array.isArray(dbItems)
                ? dbItems.filter(i => getAkrilikVariantKey(i.name) === variantKey)
                : [];
            if (candidates.length > 0) {
                const q = Math.max(1, parseInt(qty, 10) || 1);
                return candidates.find(t => {
                    const min = parseInt(t.min_qty ?? 1, 10);
                    const max = (t.max_qty !== null && t.max_qty !== undefined && t.max_qty !== '')
                        ? parseInt(t.max_qty, 10)
                        : Infinity;
                    return q >= min && q <= max;
                }) || candidates[candidates.length - 1];
            }
            const fallbacks = {
                'gantungan_1muka': { name: 'Gantungan Kunci Acrylic 1 Muka', spec_label: '1 Muka (1 Lapis Akrilik 3mm)', tier_label: '1 - 12 pcs', min_order_qty: 12, price: 8000 },
                'gantungan_2muka': { name: 'Gantungan Kunci Acrylic 2 Muka', spec_label: '2 Muka (1 Lapis Akrilik 3mm)', tier_label: '1 - 12 pcs', min_order_qty: 12, price: 10000 },
                'gantungan_plastik': { name: 'Gantungan Kunci Bahan Plastik', spec_label: 'Bahan Plastik Custom', tier_label: '1 - 12 pcs', min_order_qty: 12, price: 7500 },
                'standee': { name: 'Standee / Plakat Mini Akrilik UV 2 Muka', spec_label: '2 Muka (1 Lapis Akrilik 3mm + Dudukan)', tier_label: 'Semua Qty', min_order_qty: 1, price: 20000 }
            };
            return fallbacks[variantKey] || fallbacks['gantungan_1muka'];
        }

        let selectedVariant = @json(($estimator['akrilikVariantGroup'] ?? null) === 'akrilik' ? 'standee' : 'gantungan_1muka');
        let currentQty = parseInt(quantityInput?.value || @json(($estimator['akrilikVariantGroup'] ?? null) === 'akrilik' ? 1 : 12));

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(number);
        }

        function calculateEstimation() {
            if (isNaN(currentQty) || currentQty < 1) currentQty = 1;

            const currentItem = resolveAkrilikUvTier(selectedVariant, currentQty);
            const unitPrice = parseFloat(currentItem.price) || 0;
            const grandTotal = unitPrice * currentQty;
            const matLabel = selectedVariant === 'gantungan_plastik' ? 'Bahan Plastik Custom' : 'Akrilik Bening 3 mm';
            const tierOrSpec = currentItem.tier_label ? `${currentItem.tier_label} · ${currentItem.spec_label || ''}` : (currentItem.spec_label || 'Standar');
            const minOrder = parseInt(currentItem.min_order_qty ?? 1, 10) || 1;

            // Update UI
            if (summaryMaterial) summaryMaterial.textContent = matLabel;
            if (summaryVariant) summaryVariant.textContent = currentItem.name;
            if (summarySpec) summarySpec.textContent = tierOrSpec;
            if (minOrderBadge) minOrderBadge.textContent = `Min. Order: ${minOrder} pcs`;
            if (summaryQty) summaryQty.textContent = `${currentQty} pcs`;
            if (summaryUnitPrice) summaryUnitPrice.textContent = `${formatRupiah(unitPrice)} / pcs`;
            if (grandTotalText) grandTotalText.textContent = formatRupiah(grandTotal);

            // Siapkan Pesan WhatsApp & Multi-Item Queue
            const singleMsg =
                `Halo Cipta Grafika, saya ingin konsultasi dan pesan ${akrilikProductLabel}:\n\n` +
                `*Rincian Estimasi Pesanan:*\n` +
                `• Produk: ${currentItem.name}\n` +
                `• Material & Spesifikasi: ${matLabel} · ${tierOrSpec}\n` +
                `• Jumlah Pesanan: ${currentQty} pcs\n` +
                `• Harga Satuan: ${formatRupiah(unitPrice)} / pcs\n` +
                `• Total Estimasi: *${formatRupiah(grandTotal)}*\n\n` +
                `Mohon informasi mengenai pengiriman file desain dan estimasi waktu pembuatannya. Terima kasih!`;

            if (akrilikQueue) {
                akrilikQueue.syncActiveItem({
                    title: currentItem.name,
                    specsSummary: `${matLabel} · ${currentItem.tier_label || currentItem.spec_label || ''} · ${currentQty} pcs · ${formatRupiah(unitPrice)}/pcs`,
                    subtotal: grandTotal,
                    singleWhatsappMessage: singleMsg
                });
            } else {
                latestEstimationMessage = singleMsg;
            }
        }

        // Variant Button Listener
        variantButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                variantButtons.forEach(b => {
                    b.setAttribute('aria-checked', 'false');
                    b.classList.remove('is-active', 'border-accent', 'bg-accent/5');
                });
                this.setAttribute('aria-checked', 'true');
                this.classList.add('is-active', 'border-accent', 'bg-accent/5');
                selectedVariant = this.getAttribute('data-variant');
                calculateEstimation();
            });
        });

        // Quick Qty Listeners
        quickQtyButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                quickQtyButtons.forEach(b => b.classList.remove('is-active'));
                this.classList.add('is-active');
                currentQty = parseInt(this.getAttribute('data-qty'));
                if (quantityInput) quantityInput.value = currentQty;
                calculateEstimation();
            });
        });

        // Quantity Input Listener
        if (quantityInput) {
            quantityInput.addEventListener('input', function() {
                currentQty = parseInt(this.value) || 1;
                quickQtyButtons.forEach(btn => {
                    btn.classList.toggle('is-active', parseInt(btn.getAttribute('data-qty')) === currentQty);
                });
                calculateEstimation();
            });
        }

        // WhatsApp Button Listener
        if (continueBtn) {
            continueBtn.addEventListener('click', function() {
                const formattedMsg = window.formatCatalogWaOrderText ? window.formatCatalogWaOrderText(latestEstimationMessage) : latestEstimationMessage;
                const encodedMsg = encodeURIComponent(formattedMsg);
                const url = `https://wa.me/${whatsappNumber}?text=${encodedMsg}`;
                window.open(url, '_blank');
            });
        }

        // Initial Calculation
        calculateEstimation();
    });
