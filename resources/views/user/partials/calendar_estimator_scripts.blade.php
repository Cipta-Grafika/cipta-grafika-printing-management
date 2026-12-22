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

        const loadingIndicator = document.getElementById('calendarEstimateLoading');
        const summaryType = document.getElementById('calendarSummaryType');
        const summarySize = document.getElementById('calendarSummarySize');
        const summaryMaterial = document.getElementById('calendarSummaryMaterial');
        const summaryLeaf = document.getElementById('calendarSummaryLeaf');
        const summaryFinishing = document.getElementById('calendarSummaryFinishing');
        const summaryQty = document.getElementById('calendarSummaryQty');
        const summaryUnitPrice = document.getElementById('calendarSummaryUnitPrice');
        const activeItemSubtotalText = document.getElementById('calendarActiveItemSubtotal');
        const grandTotalText = document.getElementById('calendarEstimateGrandTotal');
        const grandTotalTitle = document.getElementById('calendarGrandTotalTitle');
        const noteText = document.getElementById('calendarEstimateNote');

        const methodBadge = document.getElementById('calendarMethodBadge');
        const methodIcon = document.getElementById('calendarMethodIcon');
        const methodTitle = document.getElementById('calendarMethodTitle');
        const methodDesc = document.getElementById('calendarMethodDesc');
        const continueBtn = document.getElementById('calendarContinueOrderButton');
        const continueBtnText = document.getElementById('calendarContinueBtnText');
        const addQueueBtn = document.getElementById('btnAddUserCalendarItemToQueue');
        const whatsappNumber = '6285212821022';
        let latestEstimationMessage = '';
        const csrfToken = @json(csrf_token());

        // Promo Code Elements
        const promoCodeInput = document.getElementById('calendar_promo_code');
        const applyPromoBtn = document.getElementById('calendarApplyPromoCode');
        const removePromoBtn = document.getElementById('calendarRemovePromoCode');
        const promoStatus = document.getElementById('calendarPromoCodeStatus');

        const discountSection = document.getElementById('calendarDiscountSummarySection');
        const subtotalText = document.getElementById('calendarEstimateSubtotal');
        const discountLabel = document.getElementById('calendarEstimateDiscountLabel');
        const discountAmountText = document.getElementById('calendarEstimateDiscountAmount');
        const roundingRow = document.getElementById('calendarEstimateRoundingRow');
        const roundingAmountText = document.getElementById('calendarEstimateRoundingAmount');

        let appliedPromoCode = '';
        let activePromoMeta = null;

        // Multi-Item Queue State (Khusus Kategori Kalender)
        let latestActiveCalendarPayload = null;
        let calendarQueue = [];
        let calendarQueueSeq = 1;

        // State Variables Item Aktif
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
        let currentQty = parseInt(quantityInput?.value || 300, 10);
        let debounceTimer = null;

        const leafDescMap = {
            1: '1 Lembar (Poster 1 Muka)',
            2: '2 Lembar (6 Bulanan / Semester)',
            3: '3 Lembar (4 Bulanan / Triwulan)',
            4: '4 Lembar (3 Bulanan / Caturwulan)',
            6: '6 Lembar (2 Bulanan Tanpa Cover)',
            7: '7 Lembar (2 Bulanan + Cover Depan)',
            12: '12 Lembar (1 Bulanan Tanpa Cover)',
            13: '13 Lembar (1 Bulanan + Cover Depan)'
        };

        function formatRupiah(number) {
            if (number === null || number === undefined || isNaN(number)) return 'Rp 0';
            return 'Rp ' + Math.round(number).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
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
                selectedProductId = parseInt(firstMatched.getAttribute('data-product-id'), 10);
                selectedProductName = firstMatched.getAttribute('data-product-name');
                selectedSizeLabel = firstMatched.getAttribute('data-size');
                selectedCalWidth = parseFloat(firstMatched.getAttribute('data-width')) || 30;
                selectedCalHeight = parseFloat(firstMatched.getAttribute('data-height')) || 42;
            }
        }

        function autoSelectMaterialForType(type) {
            let targetMatBtn = null;
            if (type === 'meja') {
                if (selectedMaterialId === 1 || selectedMaterialId === 2) {
                    targetMatBtn = document.querySelector('.cal-choice-mat[data-material-id="4"]') ||
                                   document.querySelector('.cal-choice-mat[data-material-id="5"]');
                }
            } else {
                if (selectedMaterialId > 2) {
                    targetMatBtn = document.querySelector('.cal-choice-mat[data-material-id="2"]') ||
                                   document.querySelector('.cal-choice-mat[data-material-id="1"]');
                }
            }

            if (targetMatBtn) {
                materialButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                targetMatBtn.setAttribute('aria-checked', 'true');
                selectedMaterialId = parseInt(targetMatBtn.getAttribute('data-material-id'), 10);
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
                selectedProductId = parseInt(this.getAttribute('data-product-id'), 10);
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
                selectedMaterialId = parseInt(this.getAttribute('data-material-id'), 10);
                selectedMaterialName = this.getAttribute('data-material-name');
                calculateCalendar();
            });
        });

        // 4. Event: Pilih Lembar Isi
        leafButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                leafButtons.forEach(b => b.setAttribute('aria-checked', 'false'));
                this.setAttribute('aria-checked', 'true');
                selectedLeafCount = parseInt(this.getAttribute('data-leaf'), 10);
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

        // 8. Event: Quick Package QTY
        pkgButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                pkgButtons.forEach(b => b.classList.remove('is-active'));
                this.classList.add('is-active');

                const qty = parseInt(this.getAttribute('data-qty'), 10);
                currentQty = qty;
                if (quantityInput) quantityInput.value = qty;
                calculateCalendar();
            });
        });

        // 9. Event: Input Kuantitas Manual
        if (quantityInput) {
            quantityInput.addEventListener('input', function() {
                const val = parseInt(this.value, 10);
                if (val && val >= 1) {
                    currentQty = val;
                    pkgButtons.forEach(b => {
                        b.classList.toggle('is-active', parseInt(b.getAttribute('data-qty'), 10) === val);
                    });
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        calculateCalendar();
                    }, 400);
                }
            });
        }

        // 10. Promo Code Handlers
        function setPromoStatus(msg, isError = false) {
            if (!promoStatus) return;
            promoStatus.textContent = msg;
            promoStatus.className = 'mt-2 text-xs ' + (isError
                ? 'text-red-500 font-medium'
                : (appliedPromoCode ? 'text-emerald-600 dark:text-emerald-400 font-medium' : 'text-zinc-500 dark:text-zinc-400'));
        }

        if (promoCodeInput) {
            promoCodeInput.addEventListener('input', function() {
                const start = this.selectionStart;
                const end = this.selectionEnd;
                this.value = this.value.toUpperCase();
                this.setSelectionRange(start, end);
                appliedPromoCode = '';
                activePromoMeta = null;
                if (this.value) {
                    if (removePromoBtn) removePromoBtn.removeAttribute('hidden');
                } else {
                    if (removePromoBtn) removePromoBtn.setAttribute('hidden', '');
                }
                setPromoStatus('Klik Terapkan untuk memeriksa kode promo.', false);
                refreshCalendarSummaryTotals();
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
                calculateCalendar();
            });
        }

        if (removePromoBtn) {
            removePromoBtn.addEventListener('click', function() {
                if (promoCodeInput) promoCodeInput.value = '';
                appliedPromoCode = '';
                activePromoMeta = null;
                this.setAttribute('hidden', '');
                setPromoStatus('Kode promo dihapus.', false);
                calculateCalendar();
            });
        }

        /* =====================================================================
           MULTI-ITEM QUEUE (KALENDER DINDING & MEJA)
           ===================================================================== */
        function buildCalendarQueueItem(payload) {
            const {
                data,
                method,
                calendarType,
                productName,
                sizeLabel,
                calWidth,
                calHeight,
                materialName,
                leafCount,
                lamination,
                finishing,
                supportType,
                qty
            } = payload;

            const typeLabel = calendarType === 'meja' ? 'Kalender Meja' : 'Kalender Dinding';
            const leafDisplay = leafDescMap[leafCount] || `${leafCount} Lembar`;
            const lamLabel = lamination === 'none' ? 'Tanpa Laminasi' : `Laminasi ${lamination.toUpperCase()}`;
            const finDisplay = calendarType === 'meja'
                ? `Spiral Kawat + Dudukan ${supportType === 'printing_fc' ? 'Print FC' : 'Hardcover'}`
                : (data.finishing_detail?.name || 'Jepit Klem Seng (Auto)');
            const routeLabel = method === 'digital' ? 'Digital A3+' : 'Offset SM52';
            const itemSubtotal = Number(data.totals?.subtotal ?? data.recommended_total_offer) || 0;
            const unitPrice = qty > 0 ? Math.round(itemSubtotal / qty) : Number(data.recommended_price_pcs || 0);

            return {
                queueId: calendarQueueSeq++,
                calendarType,
                typeLabel,
                productName,
                sizeLabel: data.size_label || sizeLabel,
                materialName,
                leafCount,
                leafDisplay,
                lamination,
                lamLabel,
                finishing,
                finDisplay,
                supportType,
                qty,
                method,
                routeLabel,
                subtotal: itemSubtotal,
                unitPrice,
                specsSummary: `${materialName} · ${leafCount} Lbr · ${lamLabel} · ${finDisplay} · ${qty.toLocaleString('id-ID')} pcs (${routeLabel})`,
                mockupSnapshot: {
                    calendarType,
                    productName,
                    sizeLabel: data.size_label || sizeLabel,
                    calWidth,
                    calHeight,
                    materialName,
                    leafCount,
                    finishing,
                    supportType,
                    calcData: JSON.parse(JSON.stringify(data))
                }
            };
        }

        function refreshCalendarSummaryTotals() {
            const hasQueue = calendarQueue.length > 0;
            const queuePanel = document.getElementById('calendarUserQueuePanel');
            const queueListEl = document.getElementById('calendarUserQueueList');

            if (!hasQueue && !latestActiveCalendarPayload) {
                if (queuePanel) queuePanel.hidden = true;
                if (discountSection) discountSection.style.display = 'none';
                if (grandTotalText) grandTotalText.textContent = 'Rp -';
                if (noteText) noteText.textContent = '';
                if (continueBtn) continueBtn.disabled = true;
                latestEstimationMessage = '';
                return;
            }

            let baseSubtotal = 0;
            let totalPcsAll = 0;

            if (hasQueue) {
                if (queuePanel) queuePanel.hidden = false;
                baseSubtotal = calendarQueue.reduce((sum, it) => sum + (Number(it.subtotal) || 0), 0);
                totalPcsAll = calendarQueue.reduce((sum, it) => sum + (Number(it.qty) || 0), 0);

                const countBadge = document.getElementById('calendarUserQueueCountBadge');
                const totalPcsEl = document.getElementById('calendarUserQueueTotalPcs');
                const queueSubEl = document.getElementById('calendarUserQueueSubtotal');
                if (countBadge) countBadge.textContent = `${calendarQueue.length} Item`;
                if (totalPcsEl) totalPcsEl.textContent = `${totalPcsAll.toLocaleString('id-ID')} Pcs`;
                if (queueSubEl) queueSubEl.textContent = formatRupiah(baseSubtotal);
                if (grandTotalTitle) grandTotalTitle.textContent = `Total Estimasi Gabungan (${calendarQueue.length} Item)`;
                if (continueBtnText) continueBtnText.textContent = `Lanjutkan Pesanan (${calendarQueue.length} Item) via WhatsApp`;

                if (queueListEl) {
                    queueListEl.innerHTML = calendarQueue.map((it, idx) => `
                        <div class="p-3 rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50/90 dark:bg-white/[0.04] space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-1.5 min-w-0 flex-1">
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-accent/15 text-accent shrink-0">#${idx + 1}</span>
                                    <span class="text-xs font-bold text-zinc-900 dark:text-white leading-snug break-words">${escapeHtml(it.typeLabel)} · ${escapeHtml(it.productName)}</span>
                                </div>
                                <button type="button" data-remove-cal-queue-id="${it.queueId}" title="Hapus item"
                                    class="p-1 rounded-md text-zinc-400 hover:text-red-500 hover:bg-red-500/10 transition cursor-pointer shrink-0">
                                    <i class="bi bi-trash3 text-xs"></i>
                                </button>
                            </div>

                            <p class="text-[11px] text-zinc-500 dark:text-zinc-400 leading-relaxed break-words">
                                ${escapeHtml(it.specsSummary)}
                            </p>

                            <div class="pt-2 border-t border-dashed border-zinc-200 dark:border-white/10 flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold text-accent whitespace-nowrap">${formatRupiah(it.subtotal)}</span>
                                <button type="button" data-preview-cal-queue-id="${it.queueId}" title="Lihat Mockup Halaman Item #${idx + 1}"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-white/15 bg-white dark:bg-white/[0.06] hover:border-accent dark:hover:border-accent text-zinc-700 dark:text-white text-[11px] font-semibold transition cursor-pointer shrink-0 whitespace-nowrap">
                                    <i class="bi bi-calendar3 text-accent"></i>
                                    <span>Mockup</span>
                                </button>
                            </div>
                        </div>
                    `).join('');
                }
            } else {
                if (queuePanel) queuePanel.hidden = true;
                const d = latestActiveCalendarPayload.data;
                baseSubtotal = Number(d.totals?.subtotal ?? d.recommended_total_offer) || 0;
                totalPcsAll = Number(latestActiveCalendarPayload.qty) || 0;
                if (grandTotalTitle) grandTotalTitle.textContent = 'Total Estimasi Harga';
                if (continueBtnText) continueBtnText.textContent = 'Lanjutkan Pesanan via WhatsApp';
            }

            // Hitung Diskon Promo & Pembulatan Global
            let discountAmount = 0;
            let roundingAmount = 0;
            let grandTotal = baseSubtotal;

            if (activePromoMeta && Number(activePromoMeta.percentage) > 0) {
                discountAmount = Math.round(baseSubtotal * (Number(activePromoMeta.percentage) / 100));
                const afterDiscount = Math.max(0, baseSubtotal - discountAmount);
                grandTotal = Math.ceil(afterDiscount / 1000) * 1000;
                roundingAmount = Math.max(0, grandTotal - afterDiscount);
            }

            if (discountAmount > 0 && activePromoMeta) {
                if (discountSection) discountSection.style.display = 'block';
                if (subtotalText) subtotalText.textContent = formatRupiah(baseSubtotal);
                if (discountLabel) discountLabel.textContent = `Diskon (${activePromoMeta.code} - ${activePromoMeta.percentage}%):`;
                if (discountAmountText) discountAmountText.textContent = `- ${formatRupiah(discountAmount)}`;
                if (roundingAmount > 0) {
                    if (roundingRow) roundingRow.style.display = 'flex';
                    if (roundingAmountText) roundingAmountText.textContent = `+ ${formatRupiah(roundingAmount)}`;
                } else if (roundingRow) {
                    roundingRow.style.display = 'none';
                }
            } else if (discountSection) {
                discountSection.style.display = 'none';
            }

            if (grandTotalText) grandTotalText.textContent = formatRupiah(grandTotal);
            if (noteText) {
                noteText.textContent = hasQueue
                    ? `Total gabungan dari ${calendarQueue.length} item (${totalPcsAll.toLocaleString('id-ID')} pcs)`
                    : '';
            }

            // Susun Pesan WhatsApp (Multi-Item vs Single Item)
            if (hasQueue) {
                const itemBlocks = calendarQueue.map((it, idx) =>
                    `*${idx + 1}. ${it.typeLabel} — ${it.productName} (${it.sizeLabel})*\n` +
                    `   • Bahan & Isi: ${it.materialName} · ${it.leafDisplay}\n` +
                    `   • Laminasi & Finishing: ${it.lamLabel} · ${it.finDisplay}\n` +
                    `   • Jumlah & Jalur: ${it.qty.toLocaleString('id-ID')} pcs (${it.routeLabel})\n` +
                    `   • Subtotal: ${formatRupiah(it.subtotal)}`
                ).join('\n\n');

                let promoWaLine = '';
                if (discountAmount > 0 && activePromoMeta) {
                    promoWaLine = `• Subtotal Gabungan: ${formatRupiah(baseSubtotal)}\n` +
                        `• Diskon Promo: ${activePromoMeta.name} (${activePromoMeta.code} - ${activePromoMeta.percentage}%)\n` +
                        `• Hemat Diskon: - ${formatRupiah(discountAmount)}\n` +
                        (roundingAmount > 0 ? `• Pembulatan ke atas: + ${formatRupiah(roundingAmount)}\n` : '');
                }

                latestEstimationMessage = `Halo Cipta Grafika, saya ingin memesan Cetak Kalender (${calendarQueue.length} item):\n\n` +
                    `${itemBlocks}\n\n` +
                    promoWaLine +
                    `• Total Estimasi: *${formatRupiah(grandTotal)}* (Total ${totalPcsAll.toLocaleString('id-ID')} pcs)\n\n` +
                    `Mohon dibantu info pengiriman dan proses pemesanannya. Terima kasih!`;
            } else if (latestActiveCalendarPayload) {
                const {
                    data: d,
                    method,
                    calendarType,
                    productName,
                    sizeLabel,
                    materialName,
                    leafCount,
                    lamination,
                    supportType,
                    qty
                } = latestActiveCalendarPayload;
                const typeLabel = calendarType === 'meja' ? 'Kalender Meja' : 'Kalender Dinding';
                const leafDisplay = leafDescMap[leafCount] || `${leafCount} Lembar`;
                const lamLabel = lamination === 'none' ? 'Tanpa Laminasi' : `Laminasi ${lamination.toUpperCase()}`;
                const unitPrice = qty > 0 ? Math.round(grandTotal / qty) : 0;
                let supportStr = '';
                if (calendarType === 'meja') {
                    supportStr = `\n• Model Dudukan: ${supportType === 'printing_fc' ? 'Printing Full Color' : 'Hardcover Polos Linen'}`;
                }

                let promoWaLine = '';
                if (discountAmount > 0 && activePromoMeta) {
                    promoWaLine = `• Subtotal: ${formatRupiah(baseSubtotal)}\n` +
                        `• Diskon Promo: ${activePromoMeta.name} (${activePromoMeta.code} - ${activePromoMeta.percentage}%)\n` +
                        `• Hemat Diskon: - ${formatRupiah(discountAmount)}\n`;
                }

                latestEstimationMessage = `Halo Cipta Grafika, saya ingin memesan Cetak ${typeLabel}:\n\n` +
                    `• Jenis: ${typeLabel}\n` +
                    `• Ukuran: ${productName} (${d.size_label || sizeLabel})\n` +
                    `• Bahan Kertas: ${materialName}\n` +
                    `• Lembar Isi: ${leafDisplay}\n` +
                    `• Laminasi: ${lamLabel}` +
                    supportStr + `\n` +
                    `• Finishing: ${calendarType === 'meja' ? 'Spiral Kawat Duduk' : (d.finishing_detail?.name || 'Jepit Klem Seng')}\n` +
                    `• Jumlah: ${qty.toLocaleString('id-ID')} pcs\n` +
                    promoWaLine +
                    `• Total Estimasi: ${formatRupiah(grandTotal)} (${formatRupiah(unitPrice)} / pcs)\n` +
                    `• Rekomendasi Jalur: ${method === 'digital' ? 'Digital Print A3+' : 'Mesin Offset SM52'}\n\n` +
                    `Mohon dibantu info pengiriman dan proses pemesanannya. Terima kasih!`;
            }

            if (continueBtn) continueBtn.disabled = false;
        }

        if (addQueueBtn) {
            addQueueBtn.addEventListener('click', function() {
                if (!latestActiveCalendarPayload) return;
                const qItem = buildCalendarQueueItem(latestActiveCalendarPayload);
                calendarQueue.push(qItem);
                refreshCalendarSummaryTotals();

                const origHtml = addQueueBtn.innerHTML;
                addQueueBtn.innerHTML = '<i class="bi bi-check-circle-fill"></i> <span>Ditambahkan ke Daftar!</span>';
                setTimeout(() => {
                    addQueueBtn.innerHTML = origHtml;
                }, 1400);
            });
        }

        document.getElementById('calendarUserQueueList')?.addEventListener('click', function(e) {
            const previewBtn = e.target.closest('[data-preview-cal-queue-id]');
            if (previewBtn) {
                const qId = parseInt(previewBtn.getAttribute('data-preview-cal-queue-id'), 10);
                const idx = calendarQueue.findIndex(it => it.queueId === qId);
                if (idx !== -1 && calendarQueue[idx].mockupSnapshot) {
                    openUserCalendarMockupModal(
                        calendarQueue[idx].mockupSnapshot,
                        `Preview Halaman Item #${idx + 1} · ${calendarQueue[idx].productName}`
                    );
                }
                return;
            }

            const removeBtn = e.target.closest('[data-remove-cal-queue-id]');
            if (!removeBtn) return;
            const id = parseInt(removeBtn.getAttribute('data-remove-cal-queue-id'), 10);
            calendarQueue = calendarQueue.filter(it => it.queueId !== id);
            refreshCalendarSummaryTotals();
        });

        document.getElementById('btnClearUserCalendarQueue')?.addEventListener('click', function() {
            calendarQueue = [];
            refreshCalendarSummaryTotals();
        });

        // 11. Kalkulasi AJAX Kalender
        async function calculateCalendar() {
            if (!selectedProductId || !selectedMaterialId) return;
            if (loadingIndicator) loadingIndicator.style.display = 'flex';
            if (addQueueBtn) addQueueBtn.disabled = true;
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
                    refreshCalendarSummaryTotals();
                    return;
                }

                if (!res.success) {
                    console.error('Calculation Error:', res.message);
                    if (appliedPromoCode) {
                        activePromoMeta = null;
                        setPromoStatus(res.message || 'Kode promo tidak valid.', true);
                    }
                    refreshCalendarSummaryTotals();
                    return;
                }

                const d = res.data;
                const method = res.method;
                activePromoMeta = d.promo || null;

                latestActiveCalendarPayload = {
                    data: d,
                    method,
                    calendarType: selectedCalendarType,
                    productName: selectedProductName,
                    sizeLabel: selectedSizeLabel,
                    calWidth: selectedCalWidth,
                    calHeight: selectedCalHeight,
                    materialName: selectedMaterialName,
                    leafCount: selectedLeafCount,
                    lamination: selectedLamination,
                    finishing: selectedFinishing,
                    supportType: selectedSupportType,
                    qty: currentQty
                };

                const leafDisplay = leafDescMap[selectedLeafCount] || `${selectedLeafCount} Lembar`;

                // Update Summary Info Item Aktif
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

                const itemSubtotal = Number(d.totals?.subtotal ?? d.recommended_total_offer) || 0;
                const unitPrice = currentQty > 0 ? Math.round(itemSubtotal / currentQty) : Number(d.recommended_price_pcs || 0);
                if (summaryUnitPrice) summaryUnitPrice.textContent = formatRupiah(unitPrice) + ' / pcs';
                if (activeItemSubtotalText) activeItemSubtotalText.textContent = formatRupiah(itemSubtotal);
                if (addQueueBtn) addQueueBtn.disabled = false;

                if (d.promo && d.totals?.discount_amount > 0) {
                    setPromoStatus(`Kode promo ${d.promo.code} diterapkan (-${d.promo.percentage}%).`, false);
                } else if (!appliedPromoCode) {
                    setPromoStatus(promoCodeInput?.value ? 'Klik Terapkan untuk memeriksa kode promo.' : 'Diskon otomatis dihitung setelah kode promo diterapkan.', false);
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

                updateUserCalendarLayoutPreview(d);
                refreshCalendarSummaryTotals();

            } catch (err) {
                console.error('AJAX Error:', err);
                refreshCalendarSummaryTotals();
            } finally {
                if (loadingIndicator) loadingIndicator.style.display = 'none';
            }
        }

        /* =====================================================================
           PREVIEW VISUALISASI STRUKTUR HALAMAN KALENDER (ITEM AKTIF & DAFTAR)
           ===================================================================== */
        const CAL_MONTHS = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        const CAL_MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        let userCalPreviewPage = 0;
        let lastCalCalcData = null;
        let activeModalCalSnapshot = null;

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

        function resolveEffectiveCalFinishingFor(snap) {
            const calType = snap ? snap.calendarType : selectedCalendarType;
            const supType = snap ? snap.supportType : selectedSupportType;
            const finType = snap ? snap.finishing : selectedFinishing;
            const matName = snap ? snap.materialName : selectedMaterialName;
            const calcRef = snap ? snap.calcData : lastCalCalcData;

            if (calType === 'meja') {
                return {
                    key: 'spiral_meja',
                    label: supType === 'printing_fc'
                        ? 'Spiral Wire-O + Dudukan Print Full Color'
                        : 'Spiral Wire-O + Dudukan Hardcover Linen'
                };
            }
            if (finType === 'spiral_hanger') {
                return { key: 'spiral_hanger', label: 'Spiral Wire + Hanger' };
            }
            if (finType === 'mata_itik') {
                return { key: 'mata_itik', label: 'Mata Itik / Eyelet' };
            }
            if (finType === 'jepit_kaleng') {
                return { key: 'jepit_kaleng', label: 'Jepit Kaleng / Seng' };
            }
            const detailName = String(calcRef?.finishing_detail?.name || '').toLowerCase();
            if (detailName.includes('spiral')) {
                return { key: 'spiral_hanger', label: 'Spiral Wire + Hanger (Auto)' };
            }
            if (detailName.includes('mata')) {
                return { key: 'mata_itik', label: 'Mata Itik (Auto)' };
            }
            const matLower = String(matName || '').toLowerCase();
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

        function renderCalendarMockupFromSnapshot(snap, customTitle) {
            const canvas = document.getElementById('userCalMockupCanvas');
            if (!canvas || !snap) return;

            const sheets = getCalendarSheetsStructure(snap.leafCount);
            userCalPreviewPage = Math.max(0, Math.min(sheets.length - 1, userCalPreviewPage));
            const sheet = sheets[userCalPreviewPage];
            const fin = resolveEffectiveCalFinishingFor(snap);
            const isDesk = snap.calendarType === 'meja';
            const calW = Math.max(10, Number(snap.calWidth) || 30);
            const calH = Math.max(10, Number(snap.calHeight) || 42);
            const fitScale = Math.min(420 / calW, 460 / calH);
            const mockupW = Math.round(calW * fitScale);
            canvas.style.width = `min(100%, ${mockupW}px)`;
            canvas.style.maxWidth = `${mockupW}px`;

            const titleEl = document.getElementById('userCalendarPreviewModalTitle');
            const pageLabel = document.getElementById('userCalPreviewPageLabel');
            const roleLabel = document.getElementById('userCalPreviewSheetRole');
            const prevBtn = document.getElementById('btnUserCalPreviewPrev');
            const nextBtn = document.getElementById('btnUserCalPreviewNext');
            const subtitleEl = document.getElementById('userCalendarPreviewModalSubtitle');

            if (titleEl) {
                titleEl.textContent = customTitle || `Preview Susunan Lembar · ${snap.productName}`;
            }
            if (pageLabel) pageLabel.textContent = `Lembar ${userCalPreviewPage + 1} dari ${sheets.length}`;
            if (roleLabel) roleLabel.textContent = sheet.title;
            if (prevBtn) prevBtn.disabled = userCalPreviewPage <= 0;
            if (nextBtn) nextBtn.disabled = userCalPreviewPage >= sheets.length - 1;
            if (subtitleEl) {
                subtitleEl.textContent = `${isDesk ? 'Kalender Meja' : 'Kalender Dinding'} · ${snap.productName} · ${fin.label}`;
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
                    <div class="h-7 rounded-b-xl border border-t-0 ${snap.supportType === 'hardcover_polos'
                        ? 'border-zinc-700 bg-zinc-900 text-zinc-200 dark:border-[#4b6ba8] dark:bg-[#0b162c]'
                        : 'border-accent/50 bg-accent/15 text-zinc-800 dark:text-white'} flex items-center justify-center px-3">
                        <span class="text-[10px] font-bold tracking-wide truncate">
                            ${snap.supportType === 'hardcover_polos'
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
                        renderCalendarMockupFromSnapshot(activeModalCalSnapshot?.snap, activeModalCalSnapshot?.customTitle);
                    });
                });
            }
        }

        function openUserCalendarMockupModal(snap, customTitle) {
            const modal = document.getElementById('modalUserCalendarLayoutPreview');
            if (!modal || !snap) return;
            activeModalCalSnapshot = { snap, customTitle };
            userCalPreviewPage = 0;
            renderCalendarMockupFromSnapshot(snap, customTitle);
            modal.style.display = 'flex';
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function getCurrentActiveCalendarSnapshot() {
            return {
                calendarType: selectedCalendarType,
                productName: selectedProductName,
                sizeLabel: selectedSizeLabel,
                calWidth: selectedCalWidth,
                calHeight: selectedCalHeight,
                materialName: selectedMaterialName,
                leafCount: selectedLeafCount,
                finishing: selectedFinishing,
                supportType: selectedSupportType,
                calcData: lastCalCalcData
            };
        }

        function updateUserCalendarLayoutPreview(calcData) {
            if (calcData) lastCalCalcData = calcData;
            const sheets = getCalendarSheetsStructure(selectedLeafCount);
            const hasCover = sheets[0]?.isCover;
            const fin = resolveEffectiveCalFinishingFor(null);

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
            if (modal && modal.style.display === 'flex' && activeModalCalSnapshot) {
                renderCalendarMockupFromSnapshot(activeModalCalSnapshot.snap, activeModalCalSnapshot.customTitle);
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
                const activeSnap = getCurrentActiveCalendarSnapshot();
                openUserCalendarMockupModal(
                    activeSnap,
                    `Preview Halaman Item Aktif · ${activeSnap.productName}`
                );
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
                    renderCalendarMockupFromSnapshot(activeModalCalSnapshot?.snap, activeModalCalSnapshot?.customTitle);
                }
            });
            document.getElementById('btnUserCalPreviewNext')?.addEventListener('click', function() {
                const total = getCalendarSheetsStructure(activeModalCalSnapshot?.snap?.leafCount || selectedLeafCount).length;
                if (userCalPreviewPage < total - 1) {
                    userCalPreviewPage++;
                    renderCalendarMockupFromSnapshot(activeModalCalSnapshot?.snap, activeModalCalSnapshot?.customTitle);
                }
            });
        })();

        window.__getCatalogBasketSnapshot = function() {
            if (calendarQueue.length > 0) {
                return calendarQueue.map(it => ({
                    title: `${it.typeLabel} · ${it.productName}`,
                    specs: it.specsSummary || '',
                    qty: Math.max(1, Number(it.qty) || 1),
                    unit: 'pcs',
                    subtotal: Number(it.subtotal) || 0
                }));
            }
            if (typeof latestActiveCalendarPayload !== 'undefined' && latestActiveCalendarPayload) {
                const single = buildCalendarQueueItem(latestActiveCalendarPayload);
                return [{
                    title: `${single.typeLabel} · ${single.productName}`,
                    specs: single.specsSummary || '',
                    qty: Math.max(1, Number(single.qty) || 1),
                    unit: 'pcs',
                    subtotal: Number(single.subtotal) || 0
                }];
            }
            return [];
        };

        // WhatsApp Order Button Event
        if (continueBtn) {
            continueBtn.addEventListener('click', function(e) {
                if (this.disabled || !latestEstimationMessage) {
                    e.preventDefault();
                    return;
                }
                const formattedMsg = window.formatCatalogWaOrderText ? window.formatCatalogWaOrderText(latestEstimationMessage) : latestEstimationMessage;
                const waUrl = 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(formattedMsg);
                window.open(waUrl, '_blank', 'noopener,noreferrer');
            });
        }

        // Inisialisasi awal saat halaman dibuka
        filterProductsByCategory(selectedCalendarType);
        const activeMat = document.querySelector('.cal-choice-mat[aria-checked="true"]') || materialButtons[0];
        if (activeMat) {
            selectedMaterialId = parseInt(activeMat.getAttribute('data-material-id'), 10);
            selectedMaterialName = activeMat.getAttribute('data-material-name');
        }
        updateUserCalendarLayoutPreview();
        calculateCalendar();
    });