document.addEventListener('DOMContentLoaded', function() {
        const previewUrl = "{{ route('user_preview_a3plus_estimation') }}";
        const getMaterialsUrl = "{{ route('user_get_materials_a3plus') }}";
        const csrfToken = @json(csrf_token());
        const whatsappNumber = '6285212821022';

        let appliedPromoCode = '';
        let previewRequest = null;
        let previewTimer = null;
        let latestEstimationMessage = '';

        function formatRupiah(num) {
            const n = Number(num) || 0;
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        }

        /* =====================================================================
           PILL BUTTON GENERATOR (SAMA SEPERTI LARGE FORMAT)
           ===================================================================== */
        function setupChoiceButtons(select) {
            const element = select[0];
            if (!element || element.tagName !== 'SELECT') return;

            const label = element.parentElement ? element.parentElement.querySelector('label') : null;
            const labelId = `a3-choice-label-${element.id}`;
            if (label) {
                label.id = labelId;
            }

            const buttonGroup = document.createElement('div');
            buttonGroup.className = 'estimator-choice-buttons';
            buttonGroup.setAttribute('role', 'radiogroup');
            if (label) {
                buttonGroup.setAttribute('aria-labelledby', labelId);
            }

            element.insertAdjacentElement('afterend', buttonGroup);

            function renderButtons() {
                const selectedValue = select.val();
                buttonGroup.replaceChildren();

                Array.from(element.options)
                    .filter(option => option.value !== '')
                    .forEach(option => {
                        const button = document.createElement('button');
                        const isSelected = option.value === selectedValue;

                        button.type = 'button';
                        button.className = 'estimator-choice-button';
                        button.textContent = option.text.trim();
                        button.dataset.value = option.value;
                        button.setAttribute('role', 'radio');
                        button.setAttribute('aria-checked', String(isSelected));
                        button.disabled = option.disabled;

                        button.addEventListener('click', function() {
                            select.val(option.value).trigger('change');
                        });

                        buttonGroup.appendChild(button);
                    });

                buttonGroup.hidden = buttonGroup.childElementCount === 0;
            }

            select.on('change', renderButtons);
            new MutationObserver(renderButtons).observe(element, {
                childList: true
            });

            element.classList.add('estimator-choice-source');
            element.setAttribute('aria-hidden', 'true');
            element.tabIndex = -1;
            renderButtons();
        }

        const modeSelect = $('#a3_production_mode');
        const colorSelect = $('#a3_print_color');
        const sideSelect = $('#a3_print_side');
        const materialSelect = $('#a3_material_id');
        const laminationSelect = $('#a3_lamination_type');
        const cuttingSelect = $('#a3_cutting_type');
        const potongOverrideSelect = $('#a3_potong_size_override');

        [
            modeSelect,
            sideSelect,
            materialSelect,
            laminationSelect,
            cuttingSelect,
            potongOverrideSelect
        ].forEach(setupChoiceButtons);

        /* =====================================================================
           IMPOSISI REALTIME (UNTUK MODE LAYOUT) & SUMMARY PAKET DISPLAY
           ===================================================================== */
        function getA3CuttingGapInfo() {
            const selectEl = cuttingSelect && cuttingSelect.length ? cuttingSelect[0] : null;
            if (!selectEl) {
                return { gapCm: 0, gapMm: 0, label: 'Tanpa Cutting' };
            }

            const val = String(cuttingSelect.val() || 'none').toLowerCase().trim();
            const selectedOpt = selectEl.options[selectEl.selectedIndex];
            const rawLabel = selectedOpt
                ? (selectedOpt.getAttribute('data-cutting-label') || selectedOpt.textContent || '').trim()
                : '';

            let gapCm = 0;
            if (selectedOpt && selectedOpt.hasAttribute('data-gap-cm')) {
                const parsed = parseFloat(selectedOpt.getAttribute('data-gap-cm'));
                gapCm = Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
            } else if (val === 'none' || val === 'potong' || val === '') {
                gapCm = 0;
            } else {
                const lowerText = `${val} ${rawLabel}`.toLowerCase();
                if (lowerText.includes('die')) {
                    gapCm = 0.5;
                } else if (lowerText.includes('kiss')) {
                    gapCm = 0.2;
                }
            }

            return {
                gapCm,
                gapMm: Math.round(gapCm * 10),
                label: rawLabel || 'Cutting'
            };
        }

        function fitA3AxisWithGap(printableAxis, pieceDim, gapCm) {
            const eps = 1e-9;
            if (pieceDim <= 0 || pieceDim > printableAxis + eps) {
                return 0;
            }
            return Math.max(0, Math.floor(((printableAxis + gapCm) / (pieceDim + gapCm)) + eps));
        }

        function updateLiveImposition() {
            const mode = modeSelect.val();
            if (mode !== 'layout') return;

            const length = parseFloat($('#a3_length').val()) || 9.0;
            const width = parseFloat($('#a3_width').val()) || 5.5;
            const qty = parseInt($('#a3_qty').val()) || 1;
            const gapInfo = getA3CuttingGapInfo();

            const sheetL = 47.5;
            const sheetW = 31.5;

            const colsNormal = fitA3AxisWithGap(sheetL, length, gapInfo.gapCm);
            const rowsNormal = fitA3AxisWithGap(sheetW, width, gapInfo.gapCm);
            const colsRotated = fitA3AxisWithGap(sheetL, width, gapInfo.gapCm);
            const rowsRotated = fitA3AxisWithGap(sheetW, length, gapInfo.gapCm);

            const upNormal = colsNormal * rowsNormal;
            const upRotated = colsRotated * rowsRotated;
            const rawUp = Math.max(upNormal, upRotated);
            const isRotated = upRotated > upNormal;
            const orientation = isRotated ? 'Rotated' : 'Normal';

            if (rawUp > 0) {
                const totalSheets = Math.ceil(qty / rawUp);
                $('#a3ImpositionUp').text(`${rawUp} pcs (${orientation})`);
                $('#a3ImpositionSheets').text(`${totalSheets.toLocaleString('id-ID')} Lembar`);
                updateUserA3LayoutPreview({
                    valid: true,
                    length,
                    width,
                    qty,
                    gapCm: gapInfo.gapCm,
                    gapMm: gapInfo.gapMm,
                    gapLabel: gapInfo.label,
                    cols: isRotated ? colsRotated : colsNormal,
                    rows: isRotated ? rowsRotated : rowsNormal,
                    pieceL: isRotated ? width : length,
                    pieceW: isRotated ? length : width,
                    upPerSheet: rawUp,
                    totalSheets,
                    orientation
                });
            } else {
                $('#a3ImpositionUp').text('Ukuran melebihi lembar A3+');
                $('#a3ImpositionSheets').text('—');
                updateUserA3LayoutPreview({ valid: false });
            }

            const gapNoteEl = document.getElementById('a3ImpositionGapNote');
            if (gapNoteEl) {
                if (gapInfo.gapMm > 0) {
                    gapNoteEl.textContent = `Jarak antar pcs: +${gapInfo.gapMm} mm (${gapInfo.label})`;
                    gapNoteEl.classList.remove('hidden');
                } else {
                    gapNoteEl.textContent = '';
                    gapNoteEl.classList.add('hidden');
                }
            }
        }

        function updateDisplayPackageSummary() {
            const isDisplay = $('#a3_is_display').val() === '1';
            if (!isDisplay) return;

            const boxCount = parseInt($('#a3_display_qty').val()) || 1;
            const basePkgQty = parseInt(@js($estimator['packageQty'] ?? 100)) || 100;
            const baseSheetQty = parseInt(@js($estimator['sheetQty'] ?? 4)) || 4;

            const totalPcs = boxCount * basePkgQty;
            const totalSheets = boxCount * baseSheetQty;

            $('#a3DisplayPackagePcs').text(`${totalPcs.toLocaleString('id-ID')} pcs`);
            $('#a3DisplayTotalSheets').text(`${totalSheets.toLocaleString('id-ID')} Lembar A3+`);
        }

        /* =====================================================================
           MODE & CUTTING VISIBILITY TOGGLES
           ===================================================================== */
        modeSelect.on('change', function() {
            const mode = $(this).val();
            if (mode === 'direct') {
                $('#a3LayoutContainer').hide();
                $('#a3DirectContainer').show();
                $('#userA3LayoutPreviewBox, #userA3LayoutPreviewDivider').hide();
            } else if (mode === 'layout') {
                $('#a3LayoutContainer').show();
                $('#a3DirectContainer').hide();
                $('#userA3LayoutPreviewBox, #userA3LayoutPreviewDivider').show();
                updateLiveImposition();
            } else {
                $('#a3LayoutContainer').hide();
                $('#a3DirectContainer').hide();
                $('#userA3LayoutPreviewBox, #userA3LayoutPreviewDivider').hide();
            }
            scheduleEstimation();
        });

        cuttingSelect.on('change', function() {
            if ($(this).val() === 'potong') {
                $('#a3PotongOverrideField').show();
            } else {
                $('#a3PotongOverrideField').hide();
                potongOverrideSelect.val('').trigger('change');
            }
            updateLiveImposition();
            scheduleEstimation();
        });

        /* =====================================================================
           WARNA CETAK -> RELOAD MATERIAL
           ===================================================================== */
        colorSelect.on('change', function() {
            const selectedColor = $(this).val();
            const categoryId = $('#a3_category_id').val();

            if (!selectedColor) {
                materialSelect.empty();
                materialSelect.append(new Option('Pilih material...', ''));
                materialSelect.val('').trigger('change');
                return;
            }

            $.ajax({
                url: getMaterialsUrl,
                type: 'GET',
                data: {
                    print_color: selectedColor,
                    category_id: categoryId
                },
                success: function(res) {
                    if (res.success && Array.isArray(res.data)) {
                        materialSelect.empty();
                        materialSelect.append(new Option('Pilih material...', ''));
                        res.data.forEach(function(m) {
                            materialSelect.append(new Option(m.name, m.id));
                        });
                        materialSelect.val('').trigger('change');
                    }
                }
            });
        });

        /* =====================================================================
           INPUT LISTENERS (RECALCULATION)
           ===================================================================== */
        $('#a3_length, #a3_width, #a3_qty').on('input change', function() {
            updateLiveImposition();
            scheduleEstimation();
        });

        $('#a3_display_qty').on('input change', function() {
            updateDisplayPackageSummary();
            scheduleEstimation();
        });

        $('#a3_sheet_qty, #a3_print_side, #a3_material_id, #a3_lamination_type, #a3_potong_size_override')
            .on('change', function() {
                scheduleEstimation();
            });

        function scheduleEstimation() {
            clearTimeout(previewTimer);
            previewTimer = setTimeout(fetchA3Estimation, 300);
        }

        /* =====================================================================
           PROMO CODE HANDLERS (KONSISTEN DENGAN LARGE FORMAT)
           ===================================================================== */
        const promoCodeInput = $('#a3_promo_code');

        promoCodeInput.on('input', function() {
            const start = this.selectionStart;
            const end = this.selectionEnd;
            this.value = this.value.toUpperCase();
            this.setSelectionRange(start, end);
            appliedPromoCode = '';
            if (this.value) {
                $('#a3RemovePromoCode').removeAttr('hidden').prop('hidden', false).show();
            } else {
                $('#a3RemovePromoCode').attr('hidden', '').prop('hidden', true).hide();
            }
            setPromoStatus('Klik Terapkan untuk memeriksa kode promo.', false);
            scheduleEstimation();
        });

        $('#a3ApplyPromoCode').on('click', function() {
            const code = promoCodeInput.val().trim().toUpperCase();
            if (!/^[A-Z0-9_-]{3,30}$/.test(code)) {
                setPromoStatus('Masukkan kode promo 3–30 karakter: huruf, angka, - atau _, tanpa spasi.', true);
                promoCodeInput.trigger('focus');
                return;
            }

            promoCodeInput.val(code);
            appliedPromoCode = code;
            $('#a3RemovePromoCode').removeAttr('hidden').prop('hidden', false).show();
            setPromoStatus('Memeriksa kode promo...', false);
            fetchA3Estimation();
        });

        promoCodeInput.on('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                $('#a3ApplyPromoCode').trigger('click');
            }
        });

        $('#a3RemovePromoCode').on('click', function() {
            promoCodeInput.val('');
            appliedPromoCode = '';
            $(this).attr('hidden', '').prop('hidden', true).hide();
            setPromoStatus('Kode promo dihapus.', false);
            fetchA3Estimation();
        });

        function setPromoStatus(msg, isError) {
            $('#a3PromoCodeStatus').text(msg)
                .toggleClass('text-red-600 dark:text-red-400', Boolean(isError))
                .toggleClass('text-emerald-600 dark:text-emerald-400', !isError && Boolean(appliedPromoCode));
            promoCodeInput.attr('aria-invalid', isError ? 'true' : 'false');
        }

        /* =====================================================================
           AJAX ESTIMATION PREVIEW
           ===================================================================== */
        function fetchA3Estimation() {
            const isDisplay = $('#a3_is_display').val() === '1';
            const materialId = materialSelect.val();
            const side = sideSelect.val();
            const mode = isDisplay ? 'display' : modeSelect.val();
            const color = isDisplay ? 'fc' : colorSelect.val();

            // Cek kelengkapan input wajib
            if (isDisplay) {
                if (!side || !materialId) {
                    let missing = [];
                    if (!side) missing.push('sisi cetak');
                    if (!materialId) missing.push('varian bahan');
                    $('#a3EstimateStatus')
                        .text('Silakan pilih ' + missing.join(' dan ') + ' untuk melihat estimasi.')
                        .removeClass('text-red-500')
                        .prop('hidden', false).show();
                    $('#a3EstimateBreakdown').prop('hidden', true).hide();
                    $('#a3EstimateGrandTotal').text('—');
                    $('#a3EstimatePerPcs').text('');
                    $('#a3ContinueOrderButton').prop('disabled', true);
                    return;
                }
            } else {
                if (!mode || !side || !materialId) {
                    let missing = [];
                    if (!mode) missing.push('mode produksi');
                    if (!side) missing.push('sisi cetak');
                    if (!materialId) missing.push('material');
                    $('#a3EstimateStatus')
                        .text('Silakan pilih ' + missing.join(', ') + ' untuk melihat estimasi.')
                        .removeClass('text-red-500')
                        .prop('hidden', false).show();
                    $('#a3EstimateBreakdown').prop('hidden', true).hide();
                    $('#a3EstimateGrandTotal').text('—');
                    $('#a3EstimatePerPcs').text('');
                    $('#a3ContinueOrderButton').prop('disabled', true);
                    return;
                }
            }

            let qty = $('#a3_qty').val();
            if (isDisplay) {
                qty = $('#a3_display_qty').val() || 1;
            }

            const payload = {
                _token: csrfToken,
                production_mode: isDisplay ? 'display' : mode,
                print_color: isDisplay ? 'fc' : color,
                print_side: side,
                material_id: materialId,
                length: isDisplay ? null : $('#a3_length').val(),
                width: isDisplay ? null : $('#a3_width').val(),
                qty: qty,
                sheet_qty: isDisplay ? null : $('#a3_sheet_qty').val(),
                lamination_type: isDisplay ? 'none' : (laminationSelect.val() || 'none'),
                cutting_type: isDisplay ? 'none' : (cuttingSelect.val() || 'none'),
                potong_size_override: isDisplay ? null : potongOverrideSelect.val(),
                promo_code: appliedPromoCode || null,
                category_id: $('#a3_category_id').val(),
                display_product_id: $('#a3_display_product_id').val()
            };

            if (previewRequest) {
                previewRequest.abort();
            }

            $('#a3EstimateStatus')
                .text('Memperbarui estimasi...')
                .removeClass('text-red-500')
                .prop('hidden', false).show();

            previewRequest = $.ajax({
                url: previewUrl,
                type: 'POST',
                data: payload,
                success: function(res) {
                    if (!res.success || !res.data) {
                        $('#a3EstimateStatus')
                            .text(res.message || 'Gagal menghitung estimasi.')
                            .addClass('text-red-500')
                            .prop('hidden', false).show();
                        $('#a3EstimateBreakdown').prop('hidden', true).hide();
                        $('#a3EstimateGrandTotal').text('—');
                        $('#a3EstimatePerPcs').text('');
                        $('#a3ContinueOrderButton').prop('disabled', true);
                        return;
                    }

                    const d = res.data;
                    $('#a3EstimateStatus')
                        .text('Estimasi diperbarui otomatis berdasarkan konfigurasi saat ini.')
                        .removeClass('text-red-500')
                        .prop('hidden', false).show();

                    $('#a3EstimateBreakdown').prop('hidden', false).show();

                    // Cetak / Paket Display row
                    if (isDisplay) {
                        const pkgCount = parseInt(qty) || 1;
                        const unitName = @js($estimator['packageUnit'] ?? 'Box');
                        const unitPrice = d.unit_price_sheet || (pkgCount > 0 ? (d.print_subtotal / pkgCount) : 0);

                        // Label informatif: Nama Produk / Varian Bahan + Sisi Cetak
                        const itemLabel = d.material_name 
                            ? (d.material_name + (d.print_side ? ` · ${d.print_side}` : ''))
                            : (d.production_mode || 'Paket Display');
                        $('#a3EstimatePrintLabel').text(itemLabel);

                        // Meta rincian: Jumlah paket (pcs) x Harga satuan / paket
                        $('#a3EstimatePrintMeta').text(`${pkgCount} ${unitName} (${d.qty} pcs) × ${formatRupiah(unitPrice)} / ${unitName}`);
                        $('#a3EstimatePrintAmount').text(formatRupiah(d.print_subtotal));

                        // Sembunyikan baris laminasi terpisah karena sudah include di paket
                        $('#a3EstimateLaminationRow').prop('hidden', true).hide();
                        $('#a3EstimateCuttingRow').prop('hidden', true).hide();

                        // Baris Finishing Paket Display (Termasuk)
                        if (d.finishing_summary) {
                            $('#a3EstimateDisplayFinishingRow').prop('hidden', false).show();
                            $('#a3EstimateDisplayFinishingLabel').text('Finishing Paket (Termasuk)');
                            $('#a3EstimateDisplayFinishingMeta').text(d.finishing_summary);
                            $('#a3EstimateDisplayFinishingAmount').text('Termasuk');
                        } else {
                            $('#a3EstimateDisplayFinishingRow').prop('hidden', true).hide();
                        }
                    } else {
                        const colorSide = d.color_side || ((d.print_color || 'Full Color') + ' · ' + (d.print_side || '1 Sisi'));
                        $('#a3EstimatePrintLabel').text((d.material_name || 'Cetak Digital A3+') + ` · ${colorSide}`);

                        if (d.production_mode === 'Direct Sheet') {
                            $('#a3EstimatePrintMeta').text(`${d.total_sheets} lembar × ${formatRupiah(d.unit_price_sheet)} / lembar`);
                        } else {
                            const impMeta = d.imposition_info ? ` · ${d.imposition_info}` : '';
                            $('#a3EstimatePrintMeta').text(`${d.qty} pcs (${d.total_sheets} lembar A3+${impMeta}) × ${formatRupiah(d.unit_price_sheet)} / lembar`);
                        }
                        $('#a3EstimatePrintAmount').text(formatRupiah(d.print_subtotal));

                        // Laminasi row
                        if (d.lamination_subtotal > 0) {
                            $('#a3EstimateLaminationRow').prop('hidden', false).show();
                            $('#a3EstimateLaminationLabel').text(d.lamination_name || 'Laminasi');
                            $('#a3EstimateLaminationMeta').text(`${d.total_sheets} lembar × ${formatRupiah(d.lamination_subtotal / d.total_sheets)} / lembar`);
                            $('#a3EstimateLaminationAmount').text(formatRupiah(d.lamination_subtotal));
                        } else {
                            $('#a3EstimateLaminationRow').prop('hidden', true).hide();
                        }

                        // Cutting row
                        if (d.cutting_subtotal > 0) {
                            $('#a3EstimateCuttingRow').prop('hidden', false).show();
                            $('#a3EstimateCuttingLabel').text(d.cutting_name || 'Cutting / Potong');
                            const cutMeta = d.production_mode === 'Direct Sheet' ? `${d.total_sheets} lembar` : `${d.qty} pcs`;
                            $('#a3EstimateCuttingMeta').text(cutMeta);
                            $('#a3EstimateCuttingAmount').text(formatRupiah(d.cutting_subtotal));
                        } else {
                            $('#a3EstimateCuttingRow').prop('hidden', true).hide();
                        }

                        $('#a3EstimateDisplayFinishingRow').prop('hidden', true).hide();
                    }

                    // Diskon row (Format: -Rp 21.750 konsisten dengan Large Format)
                    if (d.promo && d.discount_amount > 0) {
                        $('#a3EstimateDiscountRow').prop('hidden', false).show();
                        $('#a3EstimateDiscountLabel').text(`Diskon ${d.promo.percentage}% (${d.promo.code})`);
                        $('#a3EstimateDiscountAmount').text(`-${formatRupiah(d.discount_amount)}`);
                        setPromoStatus(`Promo ${d.promo.code} diterapkan: diskon ${d.promo.percentage}%.`, false);
                        $('#a3RemovePromoCode').removeAttr('hidden').prop('hidden', false).show();
                    } else {
                        $('#a3EstimateDiscountRow').prop('hidden', true).hide();
                        if (appliedPromoCode) {
                            setPromoStatus('Kode promo diterapkan.', false);
                        } else {
                            setPromoStatus(promoCodeInput.val() ? 'Klik Terapkan untuk memeriksa kode promo.' : 'Diskon dihitung dari master promo setelah kode diterapkan.', false);
                        }
                    }

                    // Rounding row (Format: +Rp 750 konsisten dengan Large Format)
                    if (d.rounding_amount > 0) {
                        $('#a3EstimateRoundingRow').prop('hidden', false).show();
                        $('#a3EstimateRoundingAmount').text(`+${formatRupiah(d.rounding_amount)}`);
                    } else {
                        $('#a3EstimateRoundingRow').prop('hidden', true).hide();
                    }

                    // Grand total
                    $('#a3EstimateGrandTotal').text(formatRupiah(d.grand_total));

                    // Price per pcs
                    if (d.production_mode !== 'Direct Sheet' && d.price_per_pcs > 0) {
                        $('#a3EstimatePerPcs').text(`${formatRupiah(d.price_per_pcs)} / pcs`);
                    } else {
                        $('#a3EstimatePerPcs').text('');
                    }

                    // WhatsApp Order Text
                    let orderLines;
                    if (isDisplay) {
                        const pkgCount = parseInt(qty) || 1;
                        const unitName = @js($estimator['packageUnit'] ?? 'Box');
                        orderLines = [
                            'Halo Cipta Grafika, saya ingin memesan cetak display:',
                            '',
                            'Produk: ' + (d.material_name || d.category_name || 'Kartu Nama'),
                            'Mesin: Digital Print A3+',
                            'Sisi Cetak: ' + (d.print_side || '1 Sisi'),
                            'Jumlah Pesanan: ' + pkgCount + ' ' + unitName + ' (' + (d.qty || 0) + ' pcs)',
                            'Kebutuhan Cetak: ' + (d.total_sheets || 0) + ' lembar A3+',
                            'Finishing: ' + (d.finishing_summary || 'Termasuk Box KN & Die Cut'),
                        ].filter(Boolean);
                    } else {
                        orderLines = [
                            'Halo Cipta Grafika, saya ingin memesan cetak digital:',
                            '',
                            'Produk: ' + (d.category_name || 'Digital Print A3+'),
                            'Mesin: Digital Print A3+',
                            'Warna: ' + (d.color_side || d.print_color),
                            'Material: ' + (d.material_name || '-'),
                            d.production_mode === 'Direct Sheet'
                                ? ('Jumlah: ' + (d.total_sheets || 0) + ' lembar A3+ (Direct Sheet)')
                                : ('Ukuran Jadi: ' + (d.finished_size || '-') + '\nJumlah: ' + (d.qty || 0).toLocaleString('id-ID') + ' pcs (' + (d.total_sheets || 0) + ' lembar A3+ / ' + (d.imposition_info || '-') + ')'),
                            d.lamination_name && d.lamination_name !== 'Tanpa Laminasi' ? ('Laminasi: ' + d.lamination_name) : null,
                            d.cutting_name && d.cutting_name !== 'Tanpa Cutting' ? ('Cutting: ' + d.cutting_name) : null,
                        ].filter(Boolean);
                    }

                    if (d.promo && d.discount_amount > 0) {
                        orderLines.push('Promo: ' + d.promo.code + ' (' + d.promo.percentage + '%)');
                        orderLines.push('Diskon: -' + formatRupiah(d.discount_amount));
                    }
                    if (d.rounding_amount > 0) {
                        orderLines.push('Pembulatan ke atas (Rp 1.000): +' + formatRupiah(d.rounding_amount));
                    }

                    orderLines.push(
                        '',
                        'Total Estimasi: ' + formatRupiah(d.grand_total) + (d.price_per_pcs > 0 ? ' (' + formatRupiah(d.price_per_pcs) + ' / pcs)' : ''),
                        'Estimasi Waktu: ' + (d.lead_time || '1 hari kerja'),
                        '',
                        'Mohon info proses selanjutnya. Terima kasih.'
                    );

                    latestEstimationMessage = orderLines.join('\n');
                    $('#a3ContinueOrderButton').prop('disabled', false);
                },
                error: function(xhr) {
                    if (xhr.statusText === 'abort') return;
                    let errorMsg = 'Gagal menghitung estimasi.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMsg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }

                    if (appliedPromoCode && errorMsg.toLowerCase().includes('promo')) {
                        setPromoStatus(errorMsg, true);
                    } else {
                        $('#a3EstimateStatus').text(errorMsg).show();
                    }
                    $('#a3ContinueOrderButton').prop('disabled', true);
                }
            });
        }

        /* =====================================================================
           PREVIEW LAYOUT A3+ (USER - DARK & LIGHT THEME)
           ===================================================================== */
        let userA3LayoutState = { valid: false };
        let userA3PreviewPage = 0;
        let userA3PreviewMode = 'slider';

        function buildUserA3SheetPlacements(state, sheetIndex) {
            if (!state || !state.valid || state.upPerSheet <= 0) return [];
            const remaining = Math.max(0, state.qty - (sheetIndex * state.upPerSheet));
            const count = Math.min(state.upPerSheet, remaining);
            const placements = [];
            let placed = 0;
            for (let r = 0; r < state.rows && placed < count; r++) {
                for (let c = 0; c < state.cols && placed < count; c++) {
                    placements.push({
                        x: c * (state.pieceL + state.gapCm),
                        y: r * (state.pieceW + state.gapCm),
                        length: state.pieceL,
                        width: state.pieceW,
                        number: (sheetIndex * state.upPerSheet) + placed + 1
                    });
                    placed++;
                }
            }
            return placements;
        }

        function drawUserA3LayoutCanvas(canvas, placements, state) {
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            const canvasWidth = canvas.width;
            const canvasHeight = canvas.height;
            const isDark = document.documentElement.classList.contains('dark');

            const sheetLength = 48.5;
            const sheetWidth = 32.5;
            const printableLength = 47.5;
            const printableWidth = 31.5;
            const padding = Math.min(canvasWidth, canvasHeight) * 0.06;
            const scale = Math.min(
                (canvasWidth - padding * 2) / sheetLength,
                (canvasHeight - padding * 2) / sheetWidth
            );
            const renderedSheetL = sheetLength * scale;
            const renderedSheetW = sheetWidth * scale;
            const sheetX = (canvasWidth - renderedSheetL) / 2;
            const sheetY = (canvasHeight - renderedSheetW) / 2;
            const printX = sheetX + ((sheetLength - printableLength) / 2) * scale;
            const printY = sheetY + ((sheetWidth - printableWidth) / 2) * scale;

            // Transparent canvas + theme-aware crisp borders
            const sheetFill = isDark ? 'rgba(255, 255, 255, 0.03)' : 'rgba(15, 23, 42, 0.02)';
            const sheetStroke = isDark ? '#4b6ba8' : '#94a3b8';
            const printStroke = isDark ? 'rgba(159, 176, 208, 0.45)' : 'rgba(100, 116, 139, 0.45)';
            const itemFill = isDark ? 'rgba(194, 168, 87, 0.22)' : 'rgba(37, 99, 235, 0.12)';
            const itemStroke = isDark ? '#c2a857' : '#2563eb';
            const labelColor = isDark ? '#f8fafc' : '#1e3a8a';
            const emptyTextColor = isDark ? '#9fb0d0' : '#64748b';

            ctx.clearRect(0, 0, canvasWidth, canvasHeight);

            ctx.fillStyle = sheetFill;
            ctx.fillRect(sheetX, sheetY, renderedSheetL, renderedSheetW);
            ctx.strokeStyle = sheetStroke;
            ctx.lineWidth = Math.max(1.5, canvasWidth / 650);
            ctx.strokeRect(sheetX, sheetY, renderedSheetL, renderedSheetW);

            ctx.setLineDash([canvasWidth / 140, canvasWidth / 110]);
            ctx.strokeStyle = printStroke;
            ctx.lineWidth = Math.max(1, canvasWidth / 900);
            ctx.strokeRect(printX, printY, printableLength * scale, printableWidth * scale);
            ctx.setLineDash([]);

            if (!Array.isArray(placements) || placements.length === 0) {
                ctx.fillStyle = emptyTextColor;
                ctx.font = `600 ${Math.max(18, canvasWidth / 36)}px sans-serif`;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(
                    state && state.valid === false ? 'Ukuran melebihi area cetak A3+' : 'Menunggu spesifikasi ukuran',
                    canvasWidth / 2,
                    canvasHeight / 2
                );
                return;
            }

            for (const p of placements) {
                const boxX = printX + p.x * scale;
                const boxY = printY + p.y * scale;
                const boxW = p.length * scale;
                const boxH = p.width * scale;

                ctx.fillStyle = itemFill;
                ctx.fillRect(boxX, boxY, boxW, boxH);

                ctx.strokeStyle = itemStroke;
                ctx.lineWidth = Math.max(1.5, canvasWidth / 700);
                ctx.strokeRect(boxX, boxY, boxW, boxH);

                if (boxW > canvasWidth * 0.04 && boxH > canvasHeight * 0.065) {
                    ctx.fillStyle = labelColor;
                    ctx.font = `700 ${Math.max(11, Math.min(22, canvasWidth / 48))}px sans-serif`;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(String(p.number), boxX + boxW / 2, boxY + boxH / 2);
                }
            }
        }

        function renderUserA3ModalContent() {
            const state = userA3LayoutState;
            if (!state || !state.valid) return;

            const largeCanvas = document.getElementById('userA3LayoutPreviewLarge');
            const pageLabel = document.getElementById('userA3LayoutPreviewPageLabel');
            const prevBtn = document.getElementById('btnUserA3PreviewPrev');
            const nextBtn = document.getElementById('btnUserA3PreviewNext');
            const legendEl = document.getElementById('userA3LayoutPreviewLegend');
            const verticalEl = document.getElementById('userA3LayoutPreviewVertical');

            if (legendEl) {
                const gapBadge = state.gapMm > 0
                    ? `<span class="px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-300 font-semibold">Gap +${state.gapMm} mm</span>`
                    : '';
                legendEl.innerHTML = `
                    <span class="px-2.5 py-1 rounded-full bg-zinc-100 dark:bg-[#0f1d38] border border-zinc-200 dark:border-[#2e4c84] text-zinc-700 dark:text-[#9fb0d0] font-semibold">
                        ${state.length} &times; ${state.width} cm (${state.orientation})
                    </span>
                    <span class="px-2.5 py-1 rounded-full bg-accent/15 text-accent font-semibold">
                        ${state.upPerSheet} pcs / lembar &middot; ${state.totalSheets.toLocaleString('id-ID')} lembar
                    </span>
                    ${gapBadge}
                `;
            }

            if (userA3PreviewMode === 'slider') {
                userA3PreviewPage = Math.max(0, Math.min(state.totalSheets - 1, userA3PreviewPage));
                const placements = buildUserA3SheetPlacements(state, userA3PreviewPage);
                drawUserA3LayoutCanvas(largeCanvas, placements, state);
                if (pageLabel) {
                    pageLabel.textContent = `Lembar ${userA3PreviewPage + 1} dari ${state.totalSheets.toLocaleString('id-ID')} (${placements.length} pcs)`;
                }
                if (prevBtn) prevBtn.disabled = userA3PreviewPage <= 0;
                if (nextBtn) nextBtn.disabled = userA3PreviewPage >= state.totalSheets - 1;
            } else if (verticalEl) {
                verticalEl.innerHTML = '';
                const maxSheetsToRender = Math.min(state.totalSheets, 20);
                for (let i = 0; i < maxSheetsToRender; i++) {
                    const placements = buildUserA3SheetPlacements(state, i);
                    const card = document.createElement('div');
                    card.className = 'rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-transparent p-3 space-y-2';
                    const head = document.createElement('div');
                    head.className = 'flex items-center justify-between text-xs font-semibold text-zinc-700 dark:text-[#9fb0d0]';
                    head.innerHTML = `<span>Lembar ${i + 1}</span><span>${placements.length} pcs</span>`;
                    const c = document.createElement('canvas');
                    c.width = 1200;
                    c.height = 800;
                    c.className = 'w-full h-auto rounded-lg block';
                    card.appendChild(head);
                    card.appendChild(c);
                    verticalEl.appendChild(card);
                    drawUserA3LayoutCanvas(c, placements, state);
                }
                if (state.totalSheets > maxSheetsToRender) {
                    const note = document.createElement('p');
                    note.className = 'text-xs text-center text-zinc-500 dark:text-[#9fb0d0] py-2';
                    note.textContent = `Menampilkan ${maxSheetsToRender} lembar pertama dari total ${state.totalSheets.toLocaleString('id-ID')} lembar.`;
                    verticalEl.appendChild(note);
                }
            }
        }

        function setUserA3PreviewMode(mode) {
            userA3PreviewMode = mode === 'vertical' ? 'vertical' : 'slider';
            const sliderEl = document.getElementById('userA3LayoutPreviewSlider');
            const verticalEl = document.getElementById('userA3LayoutPreviewVertical');
            if (sliderEl) sliderEl.style.display = userA3PreviewMode === 'slider' ? 'block' : 'none';
            if (verticalEl) verticalEl.style.display = userA3PreviewMode === 'vertical' ? 'block' : 'none';

            document.querySelectorAll('[data-user-a3-preview-mode]').forEach(btn => {
                const active = btn.getAttribute('data-user-a3-preview-mode') === userA3PreviewMode;
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                if (active) {
                    btn.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-accent/15 text-accent border border-accent/40';
                } else {
                    btn.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer text-zinc-600 dark:text-[#9fb0d0] border border-transparent hover:text-zinc-900 dark:hover:text-white';
                }
            });

            renderUserA3ModalContent();
        }

        function updateUserA3LayoutPreview(state) {
            userA3LayoutState = state || { valid: false };
            const thumb = document.getElementById('userA3LayoutPreviewThumbnail');
            const btn = document.getElementById('btnUserA3LayoutPreview');
            const label = document.getElementById('userA3LayoutPreviewTriggerLabel');
            const meta = document.getElementById('userA3LayoutPreviewMeta');
            if (!thumb || !btn) return;

            if (userA3LayoutState.valid) {
                btn.disabled = false;
                if (label) {
                    label.textContent = `${userA3LayoutState.upPerSheet} pcs/lembar · ${userA3LayoutState.totalSheets.toLocaleString('id-ID')} lembar`;
                }
                if (meta) {
                    meta.textContent = `${userA3LayoutState.length} × ${userA3LayoutState.width} cm`;
                }
                const firstPlacements = buildUserA3SheetPlacements(userA3LayoutState, 0);
                drawUserA3LayoutCanvas(thumb, firstPlacements, userA3LayoutState);
            } else {
                btn.disabled = true;
                if (label) label.textContent = 'Ukuran melebihi area cetak A3+';
                if (meta) meta.textContent = '32.5 × 48.5 cm';
                drawUserA3LayoutCanvas(thumb, [], userA3LayoutState);
            }

            const modal = document.getElementById('modalUserA3LayoutPreview');
            if (modal && modal.style.display === 'flex') {
                renderUserA3ModalContent();
            }
        }

        (function initUserA3LayoutModal() {
            const modal = document.getElementById('modalUserA3LayoutPreview');
            const openBtn = document.getElementById('btnUserA3LayoutPreview');
            if (!modal || !openBtn) return;

            function closeModal() {
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            openBtn.addEventListener('click', function() {
                if (!userA3LayoutState.valid) return;
                userA3PreviewPage = 0;
                modal.style.display = 'flex';
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                setUserA3PreviewMode(userA3PreviewMode);
            });

            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
            document.querySelectorAll('[data-close-user-a3-preview]').forEach(btn => {
                btn.addEventListener('click', closeModal);
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.style.display === 'flex') closeModal();
            });

            document.getElementById('btnUserA3PreviewPrev')?.addEventListener('click', function() {
                if (userA3PreviewPage > 0) {
                    userA3PreviewPage--;
                    renderUserA3ModalContent();
                }
            });
            document.getElementById('btnUserA3PreviewNext')?.addEventListener('click', function() {
                if (userA3PreviewPage < (userA3LayoutState.totalSheets || 1) - 1) {
                    userA3PreviewPage++;
                    renderUserA3ModalContent();
                }
            });
            document.querySelectorAll('[data-user-a3-preview-mode]').forEach(btn => {
                btn.addEventListener('click', function() {
                    setUserA3PreviewMode(this.getAttribute('data-user-a3-preview-mode'));
                });
            });

            // Re-render canvas when Light/Dark theme toggles
            const themeObserver = new MutationObserver(function() {
                updateUserA3LayoutPreview(userA3LayoutState);
            });
            themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
        })();

        /* =====================================================================
           CONTINUE TO WHATSAPP
           ===================================================================== */
        $('#a3ContinueOrderButton').on('click', function() {
            if ($(this).prop('disabled') || !latestEstimationMessage) return;
            const waUrl = 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(latestEstimationMessage);
            window.open(waUrl, '_blank', 'noopener,noreferrer');
        });

        // Inisialisasi awal
        if ($('#a3_is_display').val() === '1') {
            updateDisplayPackageSummary();
        } else {
            if (modeSelect.val() === 'layout') {
                $('#a3LayoutContainer').show();
                $('#userA3LayoutPreviewBox, #userA3LayoutPreviewDivider').show();
                updateLiveImposition();
            } else if (modeSelect.val() === 'direct') {
                $('#a3DirectContainer').show();
                $('#userA3LayoutPreviewBox, #userA3LayoutPreviewDivider').hide();
            } else {
                $('#userA3LayoutPreviewBox, #userA3LayoutPreviewDivider').hide();
            }
        }
        fetchA3Estimation();
    });
