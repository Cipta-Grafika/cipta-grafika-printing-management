    document.addEventListener('DOMContentLoaded', function() {
        // Elements
        const typeButtons = document.querySelectorAll('.cal-choice-type');
        const productButtons = document.querySelectorAll('.cal-choice-prod');
        const materialButtons = document.querySelectorAll('.cal-choice-mat');
        const leafButtons = document.querySelectorAll('.cal-choice-leaf');
        const laminationButtons = document.querySelectorAll('.cal-choice-lam');
        const supportButtons = document.querySelectorAll('.cal-choice-support');
        const supportSection = document.getElementById('calendarSupportSection');
        const finishingButtons = document.querySelectorAll('.cal-choice-finishing');
        const finishingSection = document.getElementById('calendarFinishingSection');
        const finishingBadgeText = document.getElementById('calendarFinishingBadgeText');
        const pkgButtons = document.querySelectorAll('.cal-pkg-btn');
        const quantityInput = document.getElementById('calendarQuantityInput');
        const qtyMeta = document.getElementById('calendarQtyMeta');

        const loadingIndicator = document.getElementById('calendarEstimateLoading');
        const summaryType = document.getElementById('calendarSummaryType');
        const summarySize = document.getElementById('calendarSummarySize');
        const summaryMaterial = document.getElementById('calendarSummaryMaterial');
        const summaryLeaf = document.getElementById('calendarSummaryLeaf');
        const summaryFinishing = document.getElementById('calendarSummaryFinishing');
        const summaryQty = document.getElementById('calendarSummaryQty');
        const summaryUnitPrice = document.getElementById('calendarSummaryUnitPrice');
        const grandTotalText = document.getElementById('calendarEstimateGrandTotal');
        const noteText = document.getElementById('calendarEstimateNote');

        const methodBadge = document.getElementById('calendarMethodBadge');
        const methodIcon = document.getElementById('calendarMethodIcon');
        const methodTitle = document.getElementById('calendarMethodTitle');
        const methodDesc = document.getElementById('calendarMethodDesc');
        const continueBtn = document.getElementById('calendarContinueOrderButton');
        const continueBtnText = document.getElementById('calendarContinueBtnText');
        const whatsappNumber = '6285212821022';
        let latestEstimationMessage = '';
        const csrfToken = @json(csrf_token());

        // Promo Code Elements
        const promoCodeInput = document.getElementById('calendar_promo_code');
        const applyPromoBtn = document.getElementById('calendarApplyPromoCode');
        const removePromoBtn = document.getElementById('calendarRemovePromoCode');
        const promoStatus = document.getElementById('calendarPromoCodeStatus');

        const discountSection = document.getElementById('calendarDiscountSummarySection');
        const subtotalRow = document.getElementById('calendarEstimateSubtotalRow');
        const subtotalText = document.getElementById('calendarEstimateSubtotal');
        const discountRow = document.getElementById('calendarEstimateDiscountRow');
        const discountLabel = document.getElementById('calendarEstimateDiscountLabel');
        const discountAmountText = document.getElementById('calendarEstimateDiscountAmount');
        const roundingRow = document.getElementById('calendarEstimateRoundingRow');
        const roundingAmountText = document.getElementById('calendarEstimateRoundingAmount');

        let appliedPromoCode = '';

        // State Variables
        let selectedCalendarType = 'dinding';
        let selectedProductId = 0;
        let selectedProductName = '';
        let selectedSizeLabel = '';
        let selectedCalWidth = 30;
        let selectedCalHeight = 42;
        let selectedMaterialId = 2; // Default Art Paper 150 gsm
        let selectedMaterialName = 'Art Paper 150 gsm';
        let selectedLeafCount = 7;
        let selectedLamination = 'none';
        let selectedFinishing = 'auto';
        let selectedSupportType = 'printing_fc';
        let selectedBoardType = 'boot_30';
        let currentQty = parseInt(quantityInput?.value || 300);
        let debounceTimer = null;

        function formatRupiah(number) {
            if (number === null || number === undefined || isNaN(number)) return 'Rp 0';
            return 'Rp ' + Math.round(number).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        // 1. Filter Ukuran Berdasarkan Kategori (Dinding / Meja)
        function filterProductsByCategory(type) {
            let firstMatched = null;
            productButtons.forEach(btn => {
                const prodType = btn.getAttribute('data-calendar-type');
                if (prodType === type) {
                    btn.style.display = 'block';
                    if (!firstMatched) firstMatched = btn;
                } else {
                    btn.style.display = 'none';
                    btn.setAttribute('aria-checked', 'false');
                }
            });

            if (firstMatched) {
                productButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                firstMatched.setAttribute('aria-checked', 'true');
                selectedProductId = parseInt(firstMatched.getAttribute('data-product-id'));
                selectedProductName = firstMatched.getAttribute('data-product-name');
                selectedSizeLabel = firstMatched.getAttribute('data-size');
                selectedCalWidth = parseFloat(firstMatched.getAttribute('data-width')) || 30;
                selectedCalHeight = parseFloat(firstMatched.getAttribute('data-height')) || 42;
            }
        }

        // Helper untuk switch rekomendasi bahan kertas secara otomatis & friendly
        function autoSelectMaterialForType(type) {
            let targetMatBtn = null;
            if (type === 'meja') {
                // Untuk meja, pilih Art Carton 230 gsm (ID 4) atau 260 gsm (ID 5) jika saat ini masih Art Paper
                if (selectedMaterialId === 1 || selectedMaterialId === 2) {
                    targetMatBtn = document.querySelector('.cal-choice-mat[data-material-id="4"]') ||
                                   document.querySelector('.cal-choice-mat[data-material-id="5"]');
                }
            } else {
                // Untuk dinding, pilih Art Paper 150 gsm (ID 2) jika saat ini Art Carton tebal
                if (selectedMaterialId > 2) {
                    targetMatBtn = document.querySelector('.cal-choice-mat[data-material-id="2"]') ||
                                   document.querySelector('.cal-choice-mat[data-material-id="1"]');
                }
            }

            if (targetMatBtn) {
                materialButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                targetMatBtn.setAttribute('aria-checked', 'true');
                selectedMaterialId = parseInt(targetMatBtn.getAttribute('data-material-id'));
                selectedMaterialName = targetMatBtn.getAttribute('data-material-name');
            }
        }

        // Event: Pilih Jenis Kalender (Dinding vs Meja)
        typeButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                typeButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedCalendarType = this.getAttribute('data-type');

                if (selectedCalendarType === 'meja') {
                    if (supportSection) supportSection.style.display = 'block';
                    if (finishingSection) finishingSection.style.display = 'none';
                    document.querySelectorAll('.leaf-dinding-only').forEach(el => el.style.display = 'none');
                    // Meja tidak mendukung format 1 lembar poster atau 2 lembar semester. Jika sebelumnya 1 atau 2 lembar, switch ke 13 lembar.
                    if (selectedLeafCount === 1 || selectedLeafCount === 2) {
                        selectedLeafCount = 13;
                        leafButtons.forEach(b => b.setAttribute('aria-checked', b.getAttribute('data-leaf') === '13' ? 'true' : 'false'));
                    }
                } else {
                    if (supportSection) supportSection.style.display = 'none';
                    if (finishingSection) finishingSection.style.display = 'block';
                    document.querySelectorAll('.leaf-dinding-only').forEach(el => el.style.display = 'block');
                }

                autoSelectMaterialForType(selectedCalendarType);
                filterProductsByCategory(selectedCalendarType);
                updateUserCalendarLayoutPreview();
                calculateCalendar();
            });
        });

        // 2. Event: Pilih Ukuran Kalender
        productButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                productButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedProductId = parseInt(this.getAttribute('data-product-id'));
                selectedProductName = this.getAttribute('data-product-name');
                selectedSizeLabel = this.getAttribute('data-size');
                selectedCalWidth = parseFloat(this.getAttribute('data-width')) || 30;
                selectedCalHeight = parseFloat(this.getAttribute('data-height')) || 42;
                updateUserCalendarLayoutPreview();
                calculateCalendar();
            });
        });

        // 3. Event: Pilih Bahan Kertas
        materialButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                materialButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedMaterialId = parseInt(this.getAttribute('data-material-id'));
                selectedMaterialName = this.getAttribute('data-material-name');
                calculateCalendar();
            });
        });

        // 4. Event: Pilih Lembar Isi
        leafButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                leafButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedLeafCount = parseInt(this.getAttribute('data-leaf'));
                userCalPreviewPage = 0;
                updateUserCalendarLayoutPreview();
                calculateCalendar();
            });
        });

        // 5. Event: Pilih Laminasi
        laminationButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                laminationButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedLamination = this.getAttribute('data-lam');
                calculateCalendar();
            });
        });

        // 6. Event: Pilih Finishing Kalender (Dinding)
        finishingButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                finishingButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedFinishing = this.getAttribute('data-finishing');
                updateUserCalendarLayoutPreview();
                calculateCalendar();
            });
        });

        // 7. Event: Pilih Penopang Dudukan (Kalender Meja)
        supportButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                supportButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedSupportType = this.getAttribute('data-support');
                updateUserCalendarLayoutPreview();
                calculateCalendar();
            });
        });

        // 7. Event: Quick Package QTY
        pkgButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                pkgButtons.forEach(b => b.classList.remove('is-active'));
                this.classList.add('is-active');

                const qty = parseInt(this.getAttribute('data-qty'));
                currentQty = qty;
                if (quantityInput) quantityInput.value = qty;
                calculateCalendar();
            });
        });

        // 8. Event: Input Kuantitas Manual
        if (quantityInput) {
            quantityInput.addEventListener('input', function() {
                const val = parseInt(this.value);
                if (val && val >= 1) {
                    currentQty = val;
                    pkgButtons.forEach(b => {
                        b.classList.toggle('is-active', parseInt(b.getAttribute('data-qty')) === val);
                    });
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        calculateCalendar();
                    }, 400);
                }
            });
        }

        // 9. Promo Code Handlers
        function setPromoStatus(msg, isError = false) {
            if (!promoStatus) return;
            promoStatus.textContent = msg;
            promoStatus.className = 'mt-2 text-xs ' + (isError ? 'text-red-500 font-medium' : 'text-zinc-500 dark:text-zinc-400');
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
                calculateCalendar();
            });
        }

        if (removePromoBtn) {
            removePromoBtn.addEventListener('click', function() {
                if (promoCodeInput) promoCodeInput.value = '';
                appliedPromoCode = '';
                this.setAttribute('hidden', '');
                setPromoStatus('Kode promo dihapus.', false);
                calculateCalendar();
            });
        }

        // 10. Kalkulasi AJAX Kalender
        async function calculateCalendar() {
            if (!selectedProductId || !selectedMaterialId) return;
            if (loadingIndicator) loadingIndicator.style.display = 'flex';
            if (continueBtn) {
                continueBtn.disabled = true;
                if (continueBtnText) {
                    continueBtnText.innerHTML = '<span class="inline-block animate-spin mr-1">⏳</span> Menghitung...';
                }
            }

            try {
                const response = await fetch("{{ route('user_preview_calendar_estimation') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        _token: csrfToken,
                        calendar_type: selectedCalendarType,
                        product_id: selectedProductId,
                        material_id: selectedMaterialId,
                        leaf_count: selectedLeafCount,
                        lamination: selectedLamination,
                        finishing: selectedFinishing,
                        support_type: selectedSupportType,
                        board_type: selectedBoardType,
                        qty: currentQty,
                        promo_code: appliedPromoCode || null
                    })
                });

                const rawText = await response.text();
                let res;
                try {
                    res = JSON.parse(rawText);
                } catch (parseErr) {
                    console.error('Server returned non-JSON response:', rawText);
                    if (continueBtn) {
                        continueBtn.disabled = true;
                        if (continueBtnText) continueBtnText.textContent = 'Gagal memuat estimasi';
                    }
                    return;
                }

                if (!res.success) {
                    console.error('Calculation Error:', res.message);
                    if (appliedPromoCode) {
                        setPromoStatus(res.message || 'Kode promo tidak valid.', true);
                    }
                    if (continueBtn) {
                        continueBtn.disabled = true;
                        if (continueBtnText) continueBtnText.textContent = 'Lengkapi Pilihan Spesifikasi';
                    }
                    return;
                }

                const d = res.data;
                const method = res.method; // 'digital' atau 'offset'

                const leafDescMap = {
                    1: '1 Lembar (Poster 1 Muka)',
                    2: '2 Lembar (6 Bulanan / Semester)',
                    3: '3 Lembar (4 Bulanan / Triwulan)',
                    4: '4 Lembar (3 Bulanan / Caturwulan)',
                    6: '6 Lembar (2 Bulanan Tanpa Cover)',
                    7: '7 Lembar (2 Bulanan + Cover)',
                    12: '12 Lembar (1 Bulanan Tanpa Cover)',
                    13: '13 Lembar (1 Bulanan + Cover)'
                };
                const leafDisplay = leafDescMap[selectedLeafCount] || `${selectedLeafCount} Lembar`;

                // Update Summary Info
                if (summaryType) summaryType.textContent = selectedCalendarType === 'meja' ? 'Kalender Meja (Desk)' : 'Kalender Dinding (Wall)';
                if (summarySize) summarySize.textContent = `${selectedProductName} (${d.size_label || selectedSizeLabel})`;
                if (summaryMaterial) summaryMaterial.textContent = selectedMaterialName;
                if (summaryLeaf) summaryLeaf.textContent = leafDisplay;
                if (summaryFinishing) {
                    if (selectedCalendarType === 'meja') {
                        summaryFinishing.textContent = `Spiral Kawat + Dudukan ${selectedSupportType === 'printing_fc' ? 'Print FC' : 'Hardcover'}`;
                    } else {
                        summaryFinishing.textContent = d.finishing_detail?.name || 'Jepit Klem Seng (Auto)';
                    }
                }
                if (finishingBadgeText && d.finishing_detail) {
                    finishingBadgeText.textContent = `Finishing Aktif: ${d.finishing_detail.name} (${formatRupiah(d.finishing_detail.cost_per_pcs)}/pcs)`;
                }
                if (summaryQty) summaryQty.textContent = `${currentQty.toLocaleString('id-ID')} pcs`;

                const unitPrice = d.totals?.selling_price_per_pcs || d.recommended_price_pcs;
                if (summaryUnitPrice) summaryUnitPrice.textContent = formatRupiah(unitPrice) + ' / pcs';

                const grandTotal = d.totals?.total_selling_price || d.recommended_total_offer;
                if (grandTotalText) grandTotalText.textContent = formatRupiah(grandTotal);

                // Diskon Section
                if (d.promo && d.totals?.discount_amount > 0) {
                    if (discountSection) discountSection.style.display = 'block';
                    if (subtotalText) subtotalText.textContent = formatRupiah(d.totals.subtotal);
                    if (discountLabel) discountLabel.textContent = `Diskon (${d.promo.code} - ${d.promo.percentage}%):`;
                    if (discountAmountText) discountAmountText.textContent = '- ' + formatRupiah(d.totals.discount_amount);
                    if (d.totals.rounding_amount > 0) {
                        if (roundingRow) roundingRow.style.display = 'flex';
                        if (roundingAmountText) roundingAmountText.textContent = '+ ' + formatRupiah(d.totals.rounding_amount);
                    } else {
                        if (roundingRow) roundingRow.style.display = 'none';
                    }
                    setPromoStatus(`Kode promo ${d.promo.code} diterapkan (-${d.promo.percentage}%).`, false);
                } else {
                    if (discountSection) discountSection.style.display = 'none';
                }

                // Update Smart Method Badge
                if (methodBadge && methodTitle && methodDesc) {
                    if (method === 'digital') {
                        methodIcon.textContent = '🖨️';
                        methodTitle.textContent = 'Metode Produksi: Digital Print A3+ (Cepat & Hemat)';
                        methodDesc.textContent = d.recommendation_reason || 'Kuantitas ini paling ekonomis diproduksi dengan mesin Digital Print A3+ resolusi tinggi.';
                    } else {
                        methodIcon.textContent = '🏭';
                        methodTitle.textContent = 'Metode Produksi: Mesin Offset SM52 (Hemat Cetak Massal)';
                        methodDesc.textContent = d.recommendation_reason || 'Pesanan massal ini dicetak dengan mesin offset Heidelberg untuk harga per pcs jauh lebih hemat.';
                    }
                }

                // WhatsApp Draft Message
                const typeLabel = selectedCalendarType === 'meja' ? 'Kalender Meja' : 'Kalender Dinding';
                const lamLabel = selectedLamination === 'none' ? 'Tanpa Laminasi' : `Laminasi ${selectedLamination.toUpperCase()}`;
                let supportStr = '';
                if (selectedCalendarType === 'meja') {
                    supportStr = `\n• Model Dudukan: ${selectedSupportType === 'printing_fc' ? 'Printing Full Color' : 'Hardcover Polos Linen'}`;
                }

                let promoWaLine = '';
                if (d.promo && d.totals?.discount_amount > 0) {
                    promoWaLine = `• Diskon Promo: ${d.promo.name} (${d.promo.code} - ${d.promo.percentage}%)\n` +
                        `• Hemat Diskon: - ${formatRupiah(d.totals.discount_amount)}\n`;
                }

                latestEstimationMessage = `Halo Cipta Grafika, saya ingin memesan Cetak ${typeLabel}:\n\n` +
                    `• Jenis: ${typeLabel}\n` +
                    `• Ukuran: ${selectedProductName} (${d.size_label || selectedSizeLabel})\n` +
                    `• Bahan Kertas: ${selectedMaterialName}\n` +
                    `• Lembar Isi: ${leafDisplay}\n` +
                    `• Laminasi: ${lamLabel}` +
                    supportStr + `\n` +
                    `• Finishing: ${selectedCalendarType === 'meja' ? 'Spiral Kawat Duduk' : (d.finishing_detail?.name || 'Jepit Klem Seng')}\n` +
                    `• Jumlah: ${currentQty.toLocaleString('id-ID')} pcs\n` +
                    (promoWaLine ? `• Subtotal: ${formatRupiah(d.totals.subtotal)}\n` + promoWaLine : '') +
                    `• Total Estimasi: ${formatRupiah(grandTotal)} (${formatRupiah(unitPrice)} / pcs)\n` +
                    `• Rekomendasi Jalur: ${method === 'digital' ? 'Digital Print A3+' : 'Mesin Offset SM52'}\n\n` +
                    `Mohon dibantu info pengiriman dan proses pemesanannya. Terima kasih!`;

                if (continueBtn) {
                    continueBtn.disabled = false;
                    if (continueBtnText) {
                        continueBtnText.textContent = 'Lanjutkan Pesanan via WhatsApp';
                    }
                }

                updateUserCalendarLayoutPreview(d);

            } catch (err) {
                console.error('AJAX Error:', err);
                if (continueBtn) {
                    continueBtn.disabled = true;
                    if (continueBtnText) continueBtnText.textContent = 'Gagal memuat estimasi';
                }
            } finally {
                if (loadingIndicator) loadingIndicator.style.display = 'none';
            }
        }

        /* =====================================================================
           PREVIEW VISUALISASI STRUKTUR HALAMAN KALENDER (USER - DARK & LIGHT)
           ===================================================================== */
        const CAL_MONTHS = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        const CAL_MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        let userCalPreviewPage = 0;
        let lastCalCalcData = null;

        function getCalendarSheetsStructure(leafCount) {
            const n = parseInt(leafCount, 10) || 7;
            const sheets = [];

            if (n === 13 || n === 7) {
                sheets.push({
                    isCover: true,
                    shortLabel: 'Cover',
                    title: 'Cover Depan',
                    months: []
                });
                const perSheet = n === 13 ? 1 : 2;
                for (let m = 0; m < 12; m += perSheet) {
                    const slice = CAL_MONTHS.slice(m, m + perSheet);
                    const shortSlice = CAL_MONTHS_SHORT.slice(m, m + perSheet);
                    sheets.push({
                        isCover: false,
                        shortLabel: shortSlice.length === 1 ? shortSlice[0] : `${shortSlice[0]}–${shortSlice[shortSlice.length - 1]}`,
                        title: slice.length === 1 ? slice[0] : `${slice[0]} – ${slice[slice.length - 1]}`,
                        months: slice
                    });
                }
                return sheets;
            }

            const perSheetMap = { 12: 1, 6: 2, 4: 3, 3: 4, 2: 6, 1: 12 };
            const perSheet = perSheetMap[n] || 2;
            for (let m = 0; m < 12; m += perSheet) {
                const slice = CAL_MONTHS.slice(m, m + perSheet);
                const shortSlice = CAL_MONTHS_SHORT.slice(m, m + perSheet);
                sheets.push({
                    isCover: false,
                    shortLabel: n === 1 ? '12 Bulan' : (shortSlice.length === 1 ? shortSlice[0] : `${shortSlice[0]}–${shortSlice[shortSlice.length - 1]}`),
                    title: n === 1 ? 'Poster 12 Bulan (Januari – Desember)' : (slice.length === 1 ? slice[0] : `${slice[0]} – ${slice[slice.length - 1]}`),
                    months: slice
                });
            }
            return sheets;
        }

        function getCalendarSummarySubtitle(leafCount) {
            const map = {
                13: '13 Lembar · 1 Cover + 12 Lembar Isi (1 Bulan/lembar)',
                12: '12 Lembar · Tanpa Cover (1 Bulan/lembar)',
                7: '7 Lembar · 1 Cover + 6 Lembar Isi (2 Bulan/lembar)',
                6: '6 Lembar · Tanpa Cover (2 Bulan/lembar)',
                4: '4 Lembar · Tanpa Cover (3 Bulan/lembar)',
                3: '3 Lembar · Tanpa Cover (4 Bulan/lembar)',
                2: '2 Lembar · Tanpa Cover (6 Bulan/lembar)',
                1: '1 Lembar Poster · 12 Bulan Sekaligus (1 Muka)'
            };
            return map[leafCount] || `${leafCount} Lembar`;
        }

        function resolveEffectiveCalFinishing() {
            if (selectedCalendarType === 'meja') {
                return {
                    key: 'spiral_meja',
                    label: selectedSupportType === 'printing_fc'
                        ? 'Spiral Wire-O + Dudukan Print Full Color'
                        : 'Spiral Wire-O + Dudukan Hardcover Linen'
                };
            }
            if (selectedFinishing === 'spiral_hanger') {
                return { key: 'spiral_hanger', label: 'Spiral Wire + Hanger' };
            }
            if (selectedFinishing === 'mata_itik') {
                return { key: 'mata_itik', label: 'Mata Itik / Eyelet' };
            }
            if (selectedFinishing === 'jepit_kaleng') {
                return { key: 'jepit_kaleng', label: 'Jepit Kaleng / Seng' };
            }
            const detailName = String(lastCalCalcData?.finishing_detail?.name || '').toLowerCase();
            if (detailName.includes('spiral')) {
                return { key: 'spiral_hanger', label: 'Spiral Wire + Hanger (Auto)' };
            }
            if (detailName.includes('mata')) {
                return { key: 'mata_itik', label: 'Mata Itik (Auto)' };
            }
            const matLower = String(selectedMaterialName || '').toLowerCase();
            if (matLower.includes('carton') || matLower.includes('260') || matLower.includes('310')) {
                return { key: 'spiral_hanger', label: 'Spiral Wire + Hanger (Auto)' };
            }
            return { key: 'jepit_kaleng', label: 'Jepit Kaleng / Seng (Auto)' };
        }

        function renderTopBindingHtml(finKey) {
            if (finKey === 'spiral_meja' || finKey === 'spiral_hanger') {
                const coils = Array.from({ length: 12 }, () =>
                    '<span class="w-2 h-3.5 rounded-full border-2 border-zinc-400 dark:border-[#9fb0d0] bg-transparent inline-block"></span>'
                ).join('');
                const hanger = finKey === 'spiral_hanger'
                    ? '<div class="w-8 h-3.5 border-2 border-b-0 border-zinc-400 dark:border-[#9fb0d0] rounded-t-full mx-auto -mb-1"></div>'
                    : '';
                return `<div class="flex flex-col items-center -mb-1.5 relative z-10">${hanger}<div class="flex items-center justify-center gap-2 sm:gap-3 px-4">${coils}</div></div>`;
            }
            if (finKey === 'mata_itik') {
                return `<div class="flex items-center justify-center gap-12 sm:gap-20 pt-2 pb-1">
                    <span class="w-3.5 h-3.5 rounded-full border-[3px] border-zinc-400 dark:border-[#9fb0d0] inline-block"></span>
                    <span class="w-3.5 h-3.5 rounded-full border-[3px] border-zinc-400 dark:border-[#9fb0d0] inline-block"></span>
                </div>`;
            }
            // jepit_kaleng
            return `<div class="relative z-10 mx-2 -mb-1 flex flex-col items-center">
                <div class="w-4 h-2.5 border-2 border-b-0 border-zinc-400 dark:border-[#9fb0d0] rounded-t-full"></div>
                <div class="w-full h-3 rounded-t-md border border-zinc-400 dark:border-[#9fb0d0] bg-zinc-200/70 dark:bg-[#2e4c84]/80 flex items-center justify-center">
                    <span class="text-[8px] font-bold tracking-widest uppercase text-zinc-600 dark:text-zinc-200">KLEM SENG</span>
                </div>
            </div>`;
        }

        function buildMiniMonthCardHtml(monthName, compact) {
            const days = compact ? ['M', 'S', 'S', 'R', 'K', 'J', 'S'] : ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            const headRow = days.map((d, idx) =>
                `<span class="${idx === 0 ? 'text-red-500 dark:text-red-400' : 'text-zinc-500 dark:text-[#9fb0d0]'} font-bold">${d}</span>`
            ).join('');
            const cells = Array.from({ length: compact ? 21 : 28 }, (_, i) => {
                const dayNum = i + 1;
                const isSunday = i % 7 === 0;
                return `<span class="${isSunday ? 'text-red-500 dark:text-red-400 font-semibold' : 'text-zinc-600 dark:text-zinc-300'}">${dayNum}</span>`;
            }).join('');

            return `<div class="rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-transparent p-1.5 sm:p-2">
                <div class="text-[10px] sm:text-[11px] font-bold text-accent uppercase tracking-wide border-b border-zinc-200 dark:border-[#2e4c84] pb-1 mb-1 text-center truncate">
                    ${monthName}
                </div>
                <div class="grid grid-cols-7 gap-0.5 text-center text-[7px] sm:text-[8px] mb-0.5">${headRow}</div>
                <div class="grid grid-cols-7 gap-0.5 text-center text-[7px] sm:text-[8px] leading-tight opacity-85">${cells}</div>
            </div>`;
        }

        function renderCalendarMockup() {
            const canvas = document.getElementById('userCalMockupCanvas');
            if (!canvas) return;

            const sheets = getCalendarSheetsStructure(selectedLeafCount);
            userCalPreviewPage = Math.max(0, Math.min(sheets.length - 1, userCalPreviewPage));
            const sheet = sheets[userCalPreviewPage];
            const fin = resolveEffectiveCalFinishing();
            const isDesk = selectedCalendarType === 'meja';
            const calW = Math.max(10, Number(selectedCalWidth) || 30);
            const calH = Math.max(10, Number(selectedCalHeight) || 42);
            const fitScale = Math.min(420 / calW, 460 / calH);
            const mockupW = Math.round(calW * fitScale);
            canvas.style.width = `min(100%, ${mockupW}px)`;
            canvas.style.maxWidth = `${mockupW}px`;

            const pageLabel = document.getElementById('userCalPreviewPageLabel');
            const roleLabel = document.getElementById('userCalPreviewSheetRole');
            const prevBtn = document.getElementById('btnUserCalPreviewPrev');
            const nextBtn = document.getElementById('btnUserCalPreviewNext');
            const subtitleEl = document.getElementById('userCalendarPreviewModalSubtitle');

            if (pageLabel) pageLabel.textContent = `Lembar ${userCalPreviewPage + 1} dari ${sheets.length}`;
            if (roleLabel) roleLabel.textContent = sheet.title;
            if (prevBtn) prevBtn.disabled = userCalPreviewPage <= 0;
            if (nextBtn) nextBtn.disabled = userCalPreviewPage >= sheets.length - 1;
            if (subtitleEl) {
                subtitleEl.textContent = `${isDesk ? 'Kalender Meja' : 'Kalender Dinding'} · ${selectedProductName} · ${fin.label}`;
            }

            let innerBodyHtml = '';
            if (sheet.isCover) {
                innerBodyHtml = `
                    <div class="p-4 sm:p-6 flex-1 flex flex-col items-center justify-center text-center space-y-4">
                        <span class="px-3 py-1 rounded-full border border-accent/40 bg-accent/15 text-accent text-[10px] font-bold tracking-wider uppercase">
                            Lembar 1 · Cover Depan
                        </span>
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl border-2 border-dashed border-zinc-300 dark:border-[#4b6ba8] flex flex-col items-center justify-center text-zinc-400 dark:text-[#9fb0d0]">
                            <i class="bi bi-image text-2xl mb-1"></i>
                            <span class="text-[10px] font-semibold">Logo / Visual</span>
                        </div>
                        <div>
                            <div class="text-base sm:text-lg font-extrabold text-zinc-900 dark:text-white tracking-wide">
                                KALENDER {{ date('Y') + 1 }}
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-[#9fb0d0] mt-1 max-w-xs">
                                Halaman sampul custom branding perusahaan, foto produk, atau pesan korporat.
                            </p>
                        </div>
                    </div>
                `;
            } else {
                const mCount = sheet.months.length;
                let gridClass = 'grid-cols-1';
                if (mCount === 2) gridClass = 'grid-cols-2';
                else if (mCount === 3) gridClass = 'grid-cols-3';
                else if (mCount === 4) gridClass = 'grid-cols-2';
                else if (mCount === 6) gridClass = 'grid-cols-2 sm:grid-cols-3';
                else if (mCount === 12) gridClass = 'grid-cols-3 sm:grid-cols-4';

                const isCompact = mCount >= 4;
                const monthsHtml = sheet.months.map(m => buildMiniMonthCardHtml(m, isCompact)).join('');

                innerBodyHtml = `
                    <div class="p-2.5 sm:p-3.5 flex-1 flex flex-col justify-between gap-2.5">
                        <div class="flex-1 min-h-[72px] rounded-xl border border-dashed border-zinc-300 dark:border-[#4b6ba8] bg-zinc-50/50 dark:bg-white/[0.02] px-3 py-3 flex flex-col items-center justify-center text-center">
                            <div class="text-[11px] font-bold text-zinc-700 dark:text-white flex items-center justify-center gap-1.5">
                                <i class="bi bi-card-image text-accent"></i>
                                <span>Area Gambar / Branding Perusahaan</span>
                            </div>
                            <p class="text-[10px] text-zinc-400 dark:text-[#9fb0d0] mt-0.5">
                                Desain foto custom, logo &amp; kontak perusahaan Anda
                            </p>
                        </div>
                        <div class="grid ${gridClass} gap-1.5 sm:gap-2 shrink-0">
                            ${monthsHtml}
                        </div>
                    </div>
                `;
            }

            const deskStandHtml = isDesk ? `
                <div class="mx-auto w-[92%]">
                    <div class="h-7 rounded-b-xl border border-t-0 ${selectedSupportType === 'hardcover_polos'
                        ? 'border-zinc-700 bg-zinc-900 text-zinc-200 dark:border-[#4b6ba8] dark:bg-[#0b162c]'
                        : 'border-accent/50 bg-accent/15 text-zinc-800 dark:text-white'} flex items-center justify-center px-3">
                        <span class="text-[10px] font-bold tracking-wide truncate">
                            ${selectedSupportType === 'hardcover_polos'
                                ? 'Dudukan Hardcover · Linen Hitam Polos'
                                : 'Dudukan Karton Boot · Printing Full Color'}
                        </span>
                    </div>
                </div>
            ` : '';

            canvas.innerHTML = `
                <div class="w-full">
                    ${renderTopBindingHtml(fin.key)}
                    <div class="rounded-xl border-2 border-zinc-300 dark:border-[#4b6ba8] bg-white/60 dark:bg-[#0f1d38]/60 overflow-hidden shadow-sm flex flex-col"
                         style="aspect-ratio: ${calW} / ${calH};">
                        ${innerBodyHtml}
                    </div>
                    ${deskStandHtml}
                </div>
            `;

            // Quick jump pills
            const quickNav = document.getElementById('userCalSheetQuickNav');
            if (quickNav) {
                quickNav.innerHTML = sheets.map((s, idx) => {
                    const active = idx === userCalPreviewPage;
                    const cls = active
                        ? 'px-2.5 py-1 rounded-lg text-[11px] font-semibold border border-accent/50 bg-accent/15 text-accent cursor-pointer transition'
                        : 'px-2.5 py-1 rounded-lg text-[11px] font-medium border border-zinc-200 dark:border-[#2e4c84] text-zinc-600 dark:text-[#9fb0d0] hover:border-accent cursor-pointer transition';
                    return `<button type="button" class="${cls}" data-cal-jump="${idx}">${idx + 1}. ${s.shortLabel}</button>`;
                }).join('');

                quickNav.querySelectorAll('[data-cal-jump]').forEach(btn => {
                    btn.addEventListener('click', function() {
                        userCalPreviewPage = parseInt(this.getAttribute('data-cal-jump'), 10) || 0;
                        renderCalendarMockup();
                    });
                });
            }
        }

        function updateUserCalendarLayoutPreview(calcData) {
            if (calcData) lastCalCalcData = calcData;
            const sheets = getCalendarSheetsStructure(selectedLeafCount);
            const hasCover = sheets[0]?.isCover;
            const fin = resolveEffectiveCalFinishing();

            const metaEl = document.getElementById('userCalendarLayoutPreviewMeta');
            const titleEl = document.getElementById('userCalendarLayoutPreviewTitle');
            const descEl = document.getElementById('userCalendarLayoutPreviewTriggerLabel');
            const finEl = document.getElementById('userCalendarFinishingMiniLabel');
            const miniThumb = document.getElementById('userCalendarMiniThumb');

            if (metaEl) metaEl.textContent = `${selectedLeafCount} Lembar`;
            if (titleEl) {
                if (selectedLeafCount === 1) {
                    titleEl.textContent = '1 Lembar Poster (12 Bulan)';
                } else if (hasCover) {
                    titleEl.textContent = `1 Cover + ${sheets.length - 1} Lembar Isi`;
                } else {
                    titleEl.textContent = `${sheets.length} Lembar Isi (Tanpa Cover)`;
                }
            }
            if (descEl) descEl.textContent = getCalendarSummarySubtitle(selectedLeafCount);
            if (finEl) {
                finEl.textContent = `${selectedCalendarType === 'meja' ? 'Kalender Meja' : 'Kalender Dinding'} · ${fin.label}`;
            }

            if (miniThumb) {
                const isDesk = selectedCalendarType === 'meja';
                const w = Math.max(10, Number(selectedCalWidth) || 30);
                const h = Math.max(10, Number(selectedCalHeight) || 42);
                const thumbScale = Math.min(64 / w, 64 / h);
                miniThumb.style.width = `${Math.round(w * thumbScale)}px`;
                miniThumb.style.height = `${Math.round(h * thumbScale)}px`;
                miniThumb.innerHTML = `
                    <div class="h-2 border-b border-zinc-300 dark:border-[#4b6ba8] bg-accent/25 flex items-center justify-center gap-0.5">
                        <span class="w-1 h-1 rounded-full bg-accent"></span>
                        <span class="w-1 h-1 rounded-full bg-accent"></span>
                        <span class="w-1 h-1 rounded-full bg-accent"></span>
                    </div>
                    <div class="flex-1 p-1 flex flex-col gap-1">
                        <div class="h-3 rounded-sm border border-dashed border-zinc-300 dark:border-[#4b6ba8]"></div>
                        <div class="flex-1 grid grid-cols-2 gap-0.5">
                            <div class="rounded-[2px] bg-accent/20 border border-accent/40"></div>
                            <div class="rounded-[2px] bg-accent/20 border border-accent/40"></div>
                        </div>
                    </div>
                    ${isDesk ? '<div class="h-1.5 bg-zinc-700 dark:bg-accent/50"></div>' : ''}
                `;
            }

            const modal = document.getElementById('modalUserCalendarLayoutPreview');
            if (modal && modal.style.display === 'flex') {
                renderCalendarMockup();
            }
        }

        (function initUserCalendarLayoutModal() {
            const modal = document.getElementById('modalUserCalendarLayoutPreview');
            const openBtn = document.getElementById('btnUserCalendarLayoutPreview');
            if (!modal || !openBtn) return;

            function closeModal() {
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            openBtn.addEventListener('click', function() {
                userCalPreviewPage = 0;
                renderCalendarMockup();
                modal.style.display = 'flex';
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            });

            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
            document.querySelectorAll('[data-close-user-cal-preview]').forEach(btn => {
                btn.addEventListener('click', closeModal);
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.style.display === 'flex') closeModal();
            });

            document.getElementById('btnUserCalPreviewPrev')?.addEventListener('click', function() {
                if (userCalPreviewPage > 0) {
                    userCalPreviewPage--;
                    renderCalendarMockup();
                }
            });
            document.getElementById('btnUserCalPreviewNext')?.addEventListener('click', function() {
                const total = getCalendarSheetsStructure(selectedLeafCount).length;
                if (userCalPreviewPage < total - 1) {
                    userCalPreviewPage++;
                    renderCalendarMockup();
                }
            });
        })();

        // WhatsApp Order Button Event (Responsive & Interactive)
        if (continueBtn) {
            continueBtn.addEventListener('click', function(e) {
                if (this.disabled || !latestEstimationMessage) {
                    e.preventDefault();
                    return;
                }
                const waUrl = 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(latestEstimationMessage);
                window.open(waUrl, '_blank', 'noopener,noreferrer');
            });
        }

        // Inisialisasi awal saat halaman dibuka
        filterProductsByCategory(selectedCalendarType);
        const activeMat = document.querySelector('.cal-choice-mat[aria-checked="true"]') || materialButtons[0];
        if (activeMat) {
            selectedMaterialId = parseInt(activeMat.getAttribute('data-material-id'));
            selectedMaterialName = activeMat.getAttribute('data-material-name');
        }
        updateUserCalendarLayoutPreview();
        calculateCalendar();
    });
