    document.addEventListener('DOMContentLoaded', function() {
        // Elements
        const productButtons = document.querySelectorAll('.brosur-choice-prod');
        const materialButtons = document.querySelectorAll('.brosur-choice-mat');
        const sidesButtons = document.querySelectorAll('.brosur-choice-side');
        const pkgButtons = document.querySelectorAll('.brosur-pkg-btn');
        const quantityInput = document.getElementById('brosurQuantityInput');
        const unitLabel = document.getElementById('brosurUnitLabel');
        const toggleUnitBtn = document.getElementById('brosurToggleUnit');
        const qtyMeta = document.getElementById('brosurQtyMeta');

        const loadingIndicator = document.getElementById('brosurEstimateLoading');
        const breakdownWrap = document.getElementById('brosurEstimateBreakdown');
        const summarySize = document.getElementById('brosurSummarySize');
        const summaryMaterial = document.getElementById('brosurSummaryMaterial');
        const summarySides = document.getElementById('brosurSummarySides');
        const summaryQty = document.getElementById('brosurSummaryQty');
        const summaryUnitPrice = document.getElementById('brosurSummaryUnitPrice');
        const grandTotalText = document.getElementById('brosurEstimateGrandTotal');
        const perRimText = document.getElementById('brosurEstimatePerRim');

        const methodBadge = document.getElementById('brosurMethodBadge');
        const methodIcon = document.getElementById('brosurMethodIcon');
        const methodTitle = document.getElementById('brosurMethodTitle');
        const methodDesc = document.getElementById('brosurMethodDesc');
        const continueBtn = document.getElementById('brosurContinueOrderButton');
        const whatsappNumber = '6285212821022';
        let latestEstimationMessage = '';

        // Promo Code Elements
        const promoCodeInput = document.getElementById('brosur_promo_code');
        const applyPromoBtn = document.getElementById('brosurApplyPromoCode');
        const removePromoBtn = document.getElementById('brosurRemovePromoCode');
        const promoStatus = document.getElementById('brosurPromoCodeStatus');

        const discountSection = document.getElementById('brosurDiscountSummarySection');
        const subtotalRow = document.getElementById('brosurEstimateSubtotalRow');
        const subtotalText = document.getElementById('brosurEstimateSubtotal');
        const discountRow = document.getElementById('brosurEstimateDiscountRow');
        const discountLabel = document.getElementById('brosurEstimateDiscountLabel');
        const discountAmountText = document.getElementById('brosurEstimateDiscountAmount');
        const roundingRow = document.getElementById('brosurEstimateRoundingRow');
        const roundingAmountText = document.getElementById('brosurEstimateRoundingAmount');

        let appliedPromoCode = '';

        // State
        let selectedProductId = productButtons.length > 0 ? parseInt(productButtons[0].getAttribute('data-product-id')) : 8;
        let selectedProductName = productButtons.length > 0 ? productButtons[0].getAttribute('data-product-name') : 'Brosur A5';
        let selectedSizeName = productButtons.length > 0 ? productButtons[0].getAttribute('data-size') : '21.00 × 14.80 cm';

        let selectedMaterialId = materialButtons.length > 0 ? parseInt(materialButtons[0].getAttribute('data-material-id')) : 13;
        let selectedMaterialName = materialButtons.length > 0 ? materialButtons[0].getAttribute('data-material-name') : 'Art Paper 120 gsm';

        let selectedPrintSides = 1;
        let currentQty = parseInt(quantityInput?.value || 500);
        let currentQtyType = 'pieces'; // 'pieces' atau 'rims'
        let debounceTimer = null;

        function formatRupiah(number) {
            if (number === null || number === undefined || isNaN(number)) return 'Rp 0';
            return 'Rp ' + Math.round(number).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        // 1. Event: Pilih Ukuran
        productButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                productButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedProductId = parseInt(this.getAttribute('data-product-id'));
                selectedProductName = this.getAttribute('data-product-name');
                selectedSizeName = this.getAttribute('data-size');
                calculateBrosur();
            });
        });

        // 2. Event: Pilih Bahan Kertas
        materialButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                materialButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedMaterialId = parseInt(this.getAttribute('data-material-id'));
                selectedMaterialName = this.getAttribute('data-material-name');
                calculateBrosur();
            });
        });

        // 3. Event: Pilih Sisi Cetak
        sidesButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                sidesButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedPrintSides = parseInt(this.getAttribute('data-side'));
                calculateBrosur();
            });
        });

        // 4. Event: Quick Package Buttons
        pkgButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                pkgButtons.forEach(b => b.classList.remove('is-active'));
                this.classList.add('is-active');

                const qty = parseInt(this.getAttribute('data-qty'));
                const type = this.getAttribute('data-type');
                currentQty = qty;
                currentQtyType = type;

                if (quantityInput) {
                    quantityInput.value = qty;
                    unitLabel.textContent = type === 'rims' ? 'Rim' : 'Lembar';
                }

                updateQtyMeta();
                calculateBrosur();
            });
        });

        // 5. Event: Input Kuantitas Manual
        if (quantityInput) {
            quantityInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    const val = parseInt(quantityInput.value) || 1;
                    currentQty = val;
                    // Reset quick buttons active state jika tidak cocok
                    pkgButtons.forEach(b => {
                        const bQty = parseInt(b.getAttribute('data-qty'));
                        const bType = b.getAttribute('data-type');
                        b.classList.toggle('is-active', bQty === currentQty && bType === currentQtyType);
                    });
                    updateQtyMeta();
                    calculateBrosur();
                }, 400);
            });
        }

        // 6. Toggle Satuan (Rim / Lembar)
        if (toggleUnitBtn) {
            toggleUnitBtn.addEventListener('click', function() {
                if (currentQtyType === 'pieces') {
                    currentQtyType = 'rims';
                    currentQty = Math.max(1, Math.round(currentQty / 500));
                    unitLabel.textContent = 'Rim';
                } else {
                    currentQtyType = 'pieces';
                    currentQty = currentQty * 500;
                    unitLabel.textContent = 'Lembar';
                }
                if (quantityInput) {
                    quantityInput.value = currentQty;
                }
                updateQtyMeta();
                calculateBrosur();
            });
        }

        function updateQtyMeta() {
            if (!qtyMeta) return;
            if (currentQtyType === 'rims') {
                const pcs = currentQty * 500;
                qtyMeta.textContent = `= ${pcs.toLocaleString('id-ID')} lembar brosur`;
            } else {
                const rims = (currentQty / 500).toFixed(1).replace('.0', '');
                qtyMeta.textContent = currentQty >= 500 ? `(Setara ± ${rims} Rim)` : `(Paket hemat lembaran)`;
            }
        }

        /* =====================================================================
           PROMO CODE HANDLERS (KONSISTEN DENGAN A3+ & LARGE FORMAT)
           ===================================================================== */
        function setPromoStatus(msg, isError) {
            if (!promoStatus) return;
            promoStatus.textContent = msg;
            promoStatus.className = 'mt-2 text-xs ' + (isError ? 'text-red-600 dark:text-red-400' : (appliedPromoCode ? 'text-emerald-600 dark:text-emerald-400 font-medium' : 'text-zinc-500 dark:text-zinc-400'));
            if (promoCodeInput) {
                promoCodeInput.setAttribute('aria-invalid', isError ? 'true' : 'false');
            }
        }

        if (promoCodeInput) {
            promoCodeInput.addEventListener('input', function() {
                const start = this.selectionStart;
                const end = this.selectionEnd;
                this.value = this.value.toUpperCase();
                this.setSelectionRange(start, end);
                appliedPromoCode = '';
                if (this.value) {
                    if (removePromoBtn) removePromoBtn.removeAttribute('hidden');
                } else {
                    if (removePromoBtn) removePromoBtn.setAttribute('hidden', '');
                }
                setPromoStatus('Klik Terapkan untuk memeriksa kode promo.', false);
            });

            promoCodeInput.addEventListener('keydown', function(event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    if (applyPromoBtn) applyPromoBtn.click();
                }
            });
        }

        if (applyPromoBtn) {
            applyPromoBtn.addEventListener('click', function() {
                const code = promoCodeInput?.value.trim().toUpperCase() || '';
                if (!/^[A-Z0-9_-]{3,30}$/.test(code)) {
                    setPromoStatus('Masukkan kode promo 3–30 karakter: huruf, angka, - atau _, tanpa spasi.', true);
                    promoCodeInput?.focus();
                    return;
                }
                if (promoCodeInput) promoCodeInput.value = code;
                appliedPromoCode = code;
                if (removePromoBtn) removePromoBtn.removeAttribute('hidden');
                setPromoStatus('Memeriksa kode promo...', false);
                calculateBrosur();
            });
        }

        if (removePromoBtn) {
            removePromoBtn.addEventListener('click', function() {
                if (promoCodeInput) promoCodeInput.value = '';
                appliedPromoCode = '';
                this.setAttribute('hidden', '');
                setPromoStatus('Kode promo dihapus.', false);
                calculateBrosur();
            });
        }

        // 7. Kalkulasi via AJAX
        async function calculateBrosur() {
            if (loadingIndicator) loadingIndicator.style.display = 'flex';
            if (continueBtn) continueBtn.disabled = true;

            try {
                const response = await fetch("{{ route('user_preview_brosur_estimation') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: selectedProductId,
                        plano_material_id: selectedMaterialId,
                        print_sides: selectedPrintSides,
                        quantity: currentQty,
                        quantity_type: currentQtyType,
                        promo_code: appliedPromoCode || null
                    })
                });

                const res = await response.json();

                if (!res.success) {
                    console.error('Calculation Error:', res.message);
                    if (appliedPromoCode) {
                        setPromoStatus(res.message || 'Kode promo tidak valid.', true);
                    }
                    return;
                }

                const d = res.data;
                const method = res.method;

                // Update Summary Info
                if (summarySize) summarySize.textContent = `${selectedProductName} (${selectedSizeName})`;
                if (summaryMaterial) summaryMaterial.textContent = selectedMaterialName;
                if (summarySides) summarySides.textContent = selectedPrintSides === 2 ? '2 Sisi (Bolak-Balik)' : '1 Sisi (1 Muka)';

                const totalPcs = method === 'digital' ? d.specs.pieces : d.input.total_pcs;
                const totalRims = (totalPcs / 500).toFixed(1).replace('.0', '');
                if (summaryQty) {
                    summaryQty.textContent = totalPcs >= 500 ? `${totalPcs.toLocaleString('id-ID')} Lembar (${totalRims} Rim)` : `${totalPcs.toLocaleString('id-ID')} Lembar`;
                }

                const unitPrice = d.totals.selling_price_per_pcs;
                if (summaryUnitPrice) summaryUnitPrice.textContent = formatRupiah(unitPrice) + ' / pcs';

                const grandTotal = d.totals.total_selling_price;
                if (grandTotalText) grandTotalText.textContent = formatRupiah(grandTotal);

                if (perRimText) {
                    if (totalPcs >= 500 && method === 'offset') {
                        perRimText.textContent = `(${formatRupiah(d.totals.selling_price_per_rim)} / rim)`;
                    } else {
                        perRimText.textContent = `(${totalPcs} lembar × ${formatRupiah(unitPrice)})`;
                    }
                }

                // Update Promo & Discount Row
                if (d.promo && d.totals.discount_amount > 0) {
                    if (discountSection) discountSection.style.display = 'block';
                    if (subtotalRow) subtotalRow.removeAttribute('hidden');
                    if (subtotalText) subtotalText.textContent = formatRupiah(d.totals.subtotal);
                    if (discountRow) discountRow.removeAttribute('hidden');
                    if (discountLabel) discountLabel.textContent = `Diskon (${d.promo.percentage}%):`;
                    if (discountAmountText) discountAmountText.textContent = `- ${formatRupiah(d.totals.discount_amount)}`;
                    if (d.totals.rounding_amount > 0) {
                        if (roundingRow) roundingRow.style.display = 'flex';
                        if (roundingAmountText) roundingAmountText.textContent = `+ ${formatRupiah(d.totals.rounding_amount)}`;
                    } else {
                        if (roundingRow) roundingRow.style.display = 'none';
                    }
                    setPromoStatus(`Promo ${d.promo.code} diterapkan: diskon ${d.promo.percentage}%.`, false);
                } else {
                    if (discountSection) discountSection.style.display = 'none';
                    if (subtotalRow) subtotalRow.setAttribute('hidden', '');
                    if (discountRow) discountRow.setAttribute('hidden', '');
                    if (roundingRow) roundingRow.style.display = 'none';
                    if (!appliedPromoCode) {
                        setPromoStatus(promoCodeInput?.value ? 'Klik Terapkan untuk memeriksa kode promo.' : 'Diskon dihitung dari master promo setelah kode diterapkan.', false);
                    }
                }

                // Update Method Badge
                if (methodBadge && methodTitle && methodDesc && methodIcon) {
                    if (method === 'digital') {
                        methodIcon.textContent = '🖨️';
                        methodTitle.textContent = 'Metode Produksi: Digital Print A3+ (Paket Cepat)';
                        methodDesc.textContent = 'Kuantitas ini paling ekonomis & cepat dicetak menggunakan mesin Digital Print A3+ beresolusi tinggi (estimasi 1–2 hari kerja).';
                    } else {
                        methodIcon.textContent = '🏭';
                        methodTitle.textContent = 'Metode Produksi: Cetak Mesin Offset SM 52 (Cetak Massal)';
                        methodDesc.textContent = 'Kuantitas massal ini diproduksi dengan Plat CTP & Mesin Cetak Offset Heidelberg SM 52. Biaya cetak per lembar jauh lebih hemat!';
                    }
                }

                // Update WhatsApp Message
                const sidesStr = selectedPrintSides === 2 ? '2 Sisi (Bolak-Balik)' : '1 Sisi (1 Muka)';
                const qtyStr = totalPcs >= 500 ? `${totalPcs.toLocaleString('id-ID')} lembar (${totalRims} Rim)` : `${totalPcs.toLocaleString('id-ID')} lembar`;
                let promoWaLine = '';
                if (d.promo && d.totals.discount_amount > 0) {
                    promoWaLine = `• Diskon Promo: ${d.promo.name} (${d.promo.code} - ${d.promo.percentage}%)\n` +
                        `• Hemat Diskon: - ${formatRupiah(d.totals.discount_amount)}\n`;
                }

                latestEstimationMessage = `Halo Cipta Grafika, saya ingin melanjutkan pesanan Brosur:\n\n` +
                    `• Produk: ${selectedProductName} (${selectedSizeName})\n` +
                    `• Bahan Kertas: ${selectedMaterialName}\n` +
                    `• Sisi Cetak: ${sidesStr}\n` +
                    `• Jumlah: ${qtyStr}\n` +
                    (promoWaLine ? `• Subtotal: ${formatRupiah(d.totals.subtotal)}\n` + promoWaLine : '') +
                    `• Total Estimasi: ${formatRupiah(grandTotal)} (${formatRupiah(unitPrice)} / pcs)\n` +
                    `• Jalur Mesin: ${method === 'digital' ? 'Digital Print A3+ (Express)' : 'Mesin Offset SM 52 (Massal)'}\n\n` +
                    `Mohon informasi langkah selanjutnya dan jadwal produksinya. Terima kasih!`;

                if (continueBtn) {
                    continueBtn.disabled = false;
                }

                updateUserBrosurLayoutPreview(d, method);

            } catch (err) {
                console.error('AJAX Error:', err);
                if (continueBtn) continueBtn.disabled = true;
            } finally {
                if (loadingIndicator) loadingIndicator.style.display = 'none';
            }
        }

        // Event: Lanjutkan Pesanan WhatsApp
        if (continueBtn) {
            continueBtn.addEventListener('click', function() {
                if (this.disabled || !latestEstimationMessage) return;
                const waUrl = 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(latestEstimationMessage);
                window.open(waUrl, '_blank', 'noopener,noreferrer');
            });
        }

        /* =====================================================================
           PREVIEW LAYOUT CETAK BROSUR & FLYER (USER - DARK & LIGHT)
           ===================================================================== */
        let activeBrosurLayoutPayload = null;

        function drawBrosurSheetSvg(svg, sheetWidth, sheetHeight, pieceWidth, pieceHeight, count, label) {
            if (!svg) return;
            const ns = 'http://www.w3.org/2000/svg';
            const isDark = document.documentElement.classList.contains('dark');
            const viewWidth = 360;
            const viewHeight = 220;
            const padX = 24;
            const padTop = 14;
            const padBottom = 32;
            const safeCount = Math.max(1, Number(count) || 1);
            const sW = Math.max(1, Number(sheetWidth) || 32.5);
            const sH = Math.max(1, Number(sheetHeight) || 48.5);
            const pW = Math.max(1, Number(pieceWidth) || 10);
            const pH = Math.max(1, Number(pieceHeight) || 14.8);

            const scale = Math.min((viewWidth - padX * 2) / sW, (viewHeight - padTop - padBottom) / sH);
            const rectW = sW * scale;
            const rectH = sH * scale;
            const sheetX = (viewWidth - rectW) / 2;
            const sheetY = padTop + ((viewHeight - padTop - padBottom - rectH) / 2);

            const sheetFill = isDark ? 'rgba(255, 255, 255, 0.03)' : 'rgba(15, 23, 42, 0.02)';
            const sheetStroke = isDark ? '#4b6ba8' : '#94a3b8';
            const pieceFill = isDark ? 'rgba(194, 168, 87, 0.22)' : 'rgba(37, 99, 235, 0.14)';
            const pieceStroke = isDark ? '#c2a857' : '#2563eb';
            const labelColor = isDark ? '#9fb0d0' : '#475569';

            const sheet = document.createElementNS(ns, 'rect');
            sheet.setAttribute('x', sheetX);
            sheet.setAttribute('y', sheetY);
            sheet.setAttribute('width', rectW);
            sheet.setAttribute('height', rectH);
            sheet.setAttribute('rx', '6');
            sheet.setAttribute('fill', sheetFill);
            sheet.setAttribute('stroke', sheetStroke);
            sheet.setAttribute('stroke-width', '1.4');
            svg.replaceChildren(sheet);

            let best = null;
            for (const rotated of [false, true]) {
                const itemW = rotated ? pH : pW;
                const itemH = rotated ? pW : pH;
                for (let columns = 1; columns <= safeCount; columns++) {
                    const rows = Math.ceil(safeCount / columns);
                    if (columns * itemW > sW + 0.01 || rows * itemH > sH + 0.01) continue;
                    const fill = (columns * itemW / sW) * (rows * itemH / sH);
                    const balance = Math.abs((columns * itemW / sW) - (rows * itemH / sH));
                    const score = fill - balance * 0.02;
                    if (!best || score > best.score) best = { columns, rows, itemW, itemH, score };
                }
            }

            if (!best) {
                const cols = Math.ceil(Math.sqrt(safeCount));
                const rows = Math.ceil(safeCount / cols);
                best = { columns: cols, rows: rows, itemW: sW / cols, itemH: sH / rows };
            }

            const cellW = best.itemW * scale;
            const cellH = best.itemH * scale;
            const gapX = Math.max(0, (rectW - best.columns * cellW) / (best.columns + 1));
            const gapY = Math.max(0, (rectH - best.rows * cellH) / (best.rows + 1));

            for (let i = 0; i < safeCount; i++) {
                const col = i % best.columns;
                const row = Math.floor(i / best.columns);
                const piece = document.createElementNS(ns, 'rect');
                piece.setAttribute('x', sheetX + gapX + col * (cellW + gapX));
                piece.setAttribute('y', sheetY + gapY + row * (cellH + gapY));
                piece.setAttribute('width', Math.max(1, cellW));
                piece.setAttribute('height', Math.max(1, cellH));
                piece.setAttribute('rx', '3');
                piece.setAttribute('fill', pieceFill);
                piece.setAttribute('stroke', pieceStroke);
                piece.setAttribute('stroke-width', '1.2');
                svg.appendChild(piece);
            }

            const sheetLabel = document.createElementNS(ns, 'text');
            sheetLabel.setAttribute('x', viewWidth / 2);
            sheetLabel.setAttribute('y', viewHeight - 10);
            sheetLabel.setAttribute('text-anchor', 'middle');
            sheetLabel.setAttribute('fill', labelColor);
            sheetLabel.setAttribute('font-size', '11');
            sheetLabel.setAttribute('font-weight', '600');
            sheetLabel.textContent = `${sW} × ${sH} cm · ${safeCount} ${label}`;
            svg.appendChild(sheetLabel);
            svg.setAttribute('viewBox', `0 0 ${viewWidth} ${viewHeight}`);
        }

        function renderUserBrosurLayoutDiagrams() {
            if (!activeBrosurLayoutPayload) return;
            const { data, method } = activeBrosurLayoutPayload;
            const digital = method === 'digital';

            const box = document.getElementById('userBrosurLayoutPreviewBox');
            const thumbSvg = document.getElementById('userBrosurLayoutPreviewThumbnail');
            const meta = document.getElementById('userBrosurLayoutPreviewMeta');
            const label = document.getElementById('userBrosurLayoutPreviewTriggerLabel');
            if (!box || !thumbSvg) return;

            box.hidden = false;
            const up = Number(data.product?.up_per_sheet) || 1;
            const productName = data.product?.name || selectedProductName || 'Brosur';
            const materialName = data.material?.name || selectedMaterialName || '-';
            const sides = digital ? Number(data.specs?.print_sides) : Number(data.input?.print_sides);

            const modalMeta = document.getElementById('userBrosurLayoutModalMeta');
            const pressTitle = document.getElementById('userBrosurPressTitle');
            const pressCaption = document.getElementById('userBrosurPressCaption');
            const pressSvg = document.getElementById('userBrosurPressSvg');
            const planoCard = document.getElementById('userBrosurPlanoCard');
            const planoCaption = document.getElementById('userBrosurPlanoCaption');
            const planoSvg = document.getElementById('userBrosurPlanoSvg');
            const diagramsGrid = document.getElementById('userBrosurLayoutDiagrams');

            if (modalMeta) {
                modalMeta.textContent = `${productName} · ${materialName} · ${digital ? 'Digital Print A3+' : 'Offset SM 52'} · ${sides === 2 ? '2 sisi' : '1 sisi'}`;
            }

            if (digital) {
                const sizeName = String(data.product?.size_name || selectedSizeName || '').toUpperCase();
                const pieceW = Number(data.product?.final_width) || (sizeName.includes('A4') ? 21 : 14.8);
                const pieceH = Number(data.product?.final_length) || (sizeName.includes('A4') ? 29.7 : 21);
                if (meta) meta.textContent = 'Digital Print A3+';
                if (label) label.textContent = `${up} up / lembar A3+ · ${data.specs?.a3_sheets_needed || 0} lembar`;
                drawBrosurSheetSvg(thumbSvg, 32.5, 48.5, pieceW, pieceH, up, 'up');

                if (pressTitle) pressTitle.textContent = 'Susunan produk pada lembar A3+';
                if (pressCaption) pressCaption.textContent = `${data.specs?.pieces || 0} pcs · ${data.specs?.a3_sheets_needed || 0} lembar A3+ dibutuhkan`;
                drawBrosurSheetSvg(pressSvg, 32.5, 48.5, pieceW, pieceH, up, 'up');
                if (planoCard) planoCard.style.display = 'none';
                if (diagramsGrid) diagramsGrid.className = 'grid grid-cols-1 gap-4';
            } else {
                const pressW = Number(data.product?.print_sheet_width) || 32.5;
                const pressH = Number(data.product?.print_sheet_length) || 45;
                const prodW = Number(data.product?.final_width) || 10;
                const prodH = Number(data.product?.final_length) || 14.8;
                const planoYield = Number(data.product?.plano_cut_yield) || 1;
                const planoW = Number(data.material?.width) || pressW;
                const planoH = Number(data.material?.length) || pressH;

                if (meta) meta.textContent = 'Offset SM 52';
                if (label) label.textContent = `${up} up/lembar · ${planoYield} lembar/plano`;
                drawBrosurSheetSvg(thumbSvg, pressW, pressH, prodW, prodH, up, 'up');

                if (pressTitle) pressTitle.textContent = 'Susunan produk pada lembar mesin';
                if (pressCaption) pressCaption.textContent = `${prodW} × ${prodH} cm · ${up} up per lembar mesin`;
                drawBrosurSheetSvg(pressSvg, pressW, pressH, prodW, prodH, up, 'up');

                if (planoCaption) planoCaption.textContent = `${planoW} × ${planoH} cm · ${planoYield} lembar mesin per plano`;
                drawBrosurSheetSvg(planoSvg, planoW, planoH, pressW, pressH, planoYield, 'lembar mesin');
                if (planoCard) planoCard.style.display = '';
                if (diagramsGrid) diagramsGrid.className = 'grid grid-cols-1 md:grid-cols-2 gap-4';
            }
        }

        function updateUserBrosurLayoutPreview(data, method) {
            if (!data) {
                activeBrosurLayoutPayload = null;
                const box = document.getElementById('userBrosurLayoutPreviewBox');
                if (box) box.hidden = true;
                return;
            }
            activeBrosurLayoutPayload = { data, method };
            renderUserBrosurLayoutDiagrams();
        }

        (function initUserBrosurLayoutModal() {
            const modal = document.getElementById('modalUserBrosurLayoutPreview');
            const openBtn = document.getElementById('btnUserBrosurLayoutPreview');
            if (!modal || !openBtn) return;

            function closeModal() {
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            openBtn.addEventListener('click', function() {
                if (!activeBrosurLayoutPayload) return;
                renderUserBrosurLayoutDiagrams();
                modal.style.display = 'flex';
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            });

            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
            document.querySelectorAll('[data-close-user-brosur-preview]').forEach(function(btn) {
                btn.addEventListener('click', closeModal);
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.style.display === 'flex') closeModal();
            });

            const themeObserver = new MutationObserver(function() {
                if (activeBrosurLayoutPayload) {
                    renderUserBrosurLayoutDiagrams();
                }
            });
            themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
        })();

        // Inisialisasi awal saat halaman dibuka
        updateQtyMeta();
        calculateBrosur();
    });

