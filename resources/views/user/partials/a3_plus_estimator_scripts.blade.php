document.addEventListener('DOMContentLoaded', function() {
    const previewUrl = "{{ route('user_preview_a3plus_estimation') }}";
    const getMaterialsUrl = "{{ route('user_get_materials_a3plus') }}";
    const csrfToken = @json(csrf_token());
    const whatsappNumber = '6285212821022';
    const defaultCategoryName = @json($categoryName ?? ($product['title'] ?? 'Digital Print A3+'));

    let appliedPromoCode = '';
    let activePromoMeta = null;
    let previewRequest = null;
    let previewTimer = null;
    let latestEstimationMessage = '';
    let latestActiveResult = null;
    let a3QuotationQueue = [];
    let a3QueueSeq = 1;

    function formatRupiah(num) {
        const n = Number(num) || 0;
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function roundUpToThousand(amount) {
        const rounded = Math.round((Number(amount) || 0) * 100) / 100;
        if (rounded <= 0) return 0;
        return Math.ceil(rounded / 1000) * 1000;
    }

    /* =====================================================================
       PILL BUTTON GENERATOR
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
        buttonGroup.className = 'estimator-choice-grid';
        buttonGroup.setAttribute('role', 'radiogroup');
        if (label) {
            buttonGroup.setAttribute('aria-labelledby', labelId);
        }

        element.insertAdjacentElement('afterend', buttonGroup);

        function renderButtons() {
            const selectedValue = select.val();
            buttonGroup.replaceChildren();

            let activeCatFilter = 'all';
            let matSearch = '';
            if (element.id === 'a3_material_id') {
                const activeFilterBtn = document.querySelector('#a3MaterialCategoryFilter [aria-pressed="true"]');
                if (activeFilterBtn) {
                    activeCatFilter = activeFilterBtn.getAttribute('data-a3-cat-filter') || 'all';
                }
                const searchInput = document.getElementById('a3MaterialSearchInput');
                if (searchInput) {
                    matSearch = (searchInput.value || '').trim().toLowerCase();
                }
            }

            const visibleOptions = Array.from(element.options)
                .filter(option => {
                    if (option.value === '') return false;
                    if (element.id === 'a3_material_id') {
                        const optCat = String(option.getAttribute('data-category-id') || '');
                        if (activeCatFilter !== 'all' && optCat !== String(activeCatFilter)) {
                            return false;
                        }
                        if (matSearch && !option.text.trim().toLowerCase().includes(matSearch)) {
                            return false;
                        }
                    }
                    return true;
                });

            if (element.id === 'a3_material_id' && visibleOptions.length === 0) {
                const emptyHint = document.createElement('p');
                emptyHint.className = 'text-xs text-zinc-500 dark:text-[#9fb0d0] py-2';
                emptyHint.textContent = 'Tidak ada material yang cocok dengan pencarian.';
                buttonGroup.appendChild(emptyHint);
                buttonGroup.hidden = false;
                return;
            }

            visibleOptions.forEach(option => {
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

        select.on('change a3-filter-refresh', renderButtons);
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
       MULTI-UKURAN DALAM 1 MATERIAL (LAYOUT SIZE ROWS)
       ===================================================================== */
    const layoutSizeRowsEl = document.getElementById('a3LayoutSizeRows');
    const addSizeRowBtn = document.getElementById('btnAddUserA3SizeRow');

    function getA3SizeRows() {
        if (!layoutSizeRowsEl) return [];
        return Array.from(layoutSizeRowsEl.querySelectorAll('[data-size-row]')).map(row => ({
            row,
            lengthInput: row.querySelector('[data-size-length]'),
            widthInput: row.querySelector('[data-size-width]'),
            qtyInput: row.querySelector('[data-size-qty]')
        }));
    }

    function updateA3SizeRowControls() {
        const isLayoutActive = $('#a3_is_display').val() !== '1' && modeSelect.val() === 'layout';
        const rows = getA3SizeRows();
        rows.forEach((r, idx) => {
            if (r.lengthInput) r.lengthInput.required = isLayoutActive;
            if (r.widthInput) r.widthInput.required = isLayoutActive;
            if (r.qtyInput) r.qtyInput.required = isLayoutActive;
            const badge = r.row.querySelector('.a3-size-row-badge');
            if (badge) badge.textContent = `Ukuran #${idx + 1}`;
            const removeBtn = r.row.querySelector('.btn-remove-user-a3-size');
            if (removeBtn) removeBtn.hidden = idx === 0;
        });
    }

    function addA3SizeRow() {
        if (!layoutSizeRowsEl) return;
        const idx = getA3SizeRows().length + 1;
        const row = document.createElement('div');
        row.className = 'a3-user-size-row p-3.5 rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-zinc-50 dark:bg-[#16294d]/50 space-y-2.5';
        row.setAttribute('data-size-row', '');
        row.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span class="a3-size-row-badge text-[11px] font-bold uppercase tracking-wider text-accent">Ukuran #${idx}</span>
                <button type="button" class="btn-remove-user-a3-size inline-flex items-center gap-1 text-xs font-semibold text-red-500 hover:text-red-400 cursor-pointer">
                    <i class="bi bi-trash3"></i>
                    <span>Hapus</span>
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-zinc-600 dark:text-[#9fb0d0] mb-1.5">
                        Panjang Jadi (cm) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" min="0.1" step="0.1" placeholder="Contoh: 9" required data-size-length
                            class="w-full bg-white dark:bg-[#0f1d38] border border-zinc-300 dark:border-[#2e4c84] text-zinc-900 dark:text-white text-sm rounded-xl px-3.5 py-2.5 pr-10 focus:border-accent focus:outline-none">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-zinc-500 dark:text-[#9fb0d0]">cm</span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-600 dark:text-[#9fb0d0] mb-1.5">
                        Lebar Jadi (cm) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" min="0.1" step="0.1" placeholder="Contoh: 5.5" required data-size-width
                            class="w-full bg-white dark:bg-[#0f1d38] border border-zinc-300 dark:border-[#2e4c84] text-zinc-900 dark:text-white text-sm rounded-xl px-3.5 py-2.5 pr-10 focus:border-accent focus:outline-none">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-zinc-500 dark:text-[#9fb0d0]">cm</span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-600 dark:text-[#9fb0d0] mb-1.5">
                        Jumlah Jadi (pcs) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" min="1" step="1" placeholder="Contoh: 100" required data-size-qty
                        class="w-full bg-white dark:bg-[#0f1d38] border border-zinc-300 dark:border-[#2e4c84] text-zinc-900 dark:text-white text-sm rounded-xl px-3.5 py-2.5 focus:border-accent focus:outline-none">
                </div>
            </div>
        `;
        layoutSizeRowsEl.appendChild(row);
        updateA3SizeRowControls();
        updateLiveImposition();
        scheduleEstimation();
    }

    if (layoutSizeRowsEl) {
        layoutSizeRowsEl.addEventListener('input', function(e) {
            if (e.target.matches('[data-size-length], [data-size-width], [data-size-qty]')) {
                updateLiveImposition();
                scheduleEstimation();
            }
        });

        layoutSizeRowsEl.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.btn-remove-user-a3-size');
            if (!removeBtn) return;
            removeBtn.closest('[data-size-row]')?.remove();
            updateA3SizeRowControls();
            updateLiveImposition();
            scheduleEstimation();
        });
    }

    if (addSizeRowBtn) {
        addSizeRowBtn.addEventListener('click', addA3SizeRow);
    }

    /* =====================================================================
       IMPOSISI REALTIME (SINGLE & MULTI-UKURAN) & SUMMARY PAKET DISPLAY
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

    function pruneUserA3FreeRectangles(rectangles, eps) {
        const pruned = [];
        for (let i = 0; i < rectangles.length; i++) {
            const rect = rectangles[i];
            let contained = false;
            for (let j = 0; j < rectangles.length; j++) {
                if (i === j) continue;
                const other = rectangles[j];
                const isContained =
                    rect.x >= other.x - eps &&
                    rect.y >= other.y - eps &&
                    rect.x + rect.width <= other.x + other.width + eps &&
                    rect.y + rect.height <= other.y + other.height + eps;

                if (
                    isContained &&
                    (
                        rect.x > other.x + eps ||
                        rect.y > other.y + eps ||
                        rect.width < other.width - eps ||
                        rect.height < other.height - eps ||
                        j < i
                    )
                ) {
                    contained = true;
                    break;
                }
            }
            if (!contained) {
                pruned.push(rect);
            }
        }
        return pruned;
    }

    function isUserA3ScoreBetter(a, b) {
        if (!b) return true;
        for (let i = 0; i < a.length; i++) {
            if (a[i] < b[i] - 1e-9) return true;
            if (a[i] > b[i] + 1e-9) return false;
        }
        return false;
    }

    function computeClientMixedA3Layout(sizeItems, gapCm) {
        const safeGapCm = Math.max(0, Number(gapCm) || 0);
        const printableL = 47.5;
        const printableW = 31.5;
        const eps = 1e-9;
        const previewLimit = 500;

        const items = sizeItems.map((item, idx) => ({
            index: idx,
            length: Number(item.length),
            width: Number(item.width),
            qty: Math.max(0, parseInt(item.qty, 10) || 0)
        }));

        const products = [];
        const remaining = {};

        for (const item of items) {
            if (!(item.length > 0 && item.width > 0 && item.qty > 0)) {
                return {
                    valid: false,
                    reason: 'Setiap ukuran harus memiliki panjang, lebar, dan jumlah pcs yang valid.'
                };
            }
            const fitsNormal = item.length <= printableL + eps && item.width <= printableW + eps;
            const fitsRotated = item.width <= printableL + eps && item.length <= printableW + eps;
            if (!fitsNormal && !fitsRotated) {
                return {
                    valid: false,
                    reason: `Ukuran #${item.index + 1} (${item.length} × ${item.width} cm) melebihi area cetak A3+.`
                };
            }
            products.push({
                index: item.index,
                length: item.length,
                width: item.width,
                area: item.length * item.width
            });
            remaining[item.index] = item.qty;
        }

        products.sort((a, b) => {
            if (b.area !== a.area) return b.area - a.area;
            const maxB = Math.max(b.length, b.width);
            const maxA = Math.max(a.length, a.width);
            if (maxB !== maxA) return maxB - maxA;
            if (b.length !== a.length) return b.length - a.length;
            return a.index - b.index;
        });

        const sheetPatterns = [];
        let totalSheets = 0;

        while (Object.values(remaining).some(q => q > 0)) {
            let freeRectangles = [{
                x: 0,
                y: 0,
                width: printableL + safeGapCm,
                height: printableW + safeGapCm
            }];
            const sheetItemsMap = new Map();
            const sheetLayout = [];

            for (const product of products) {
                const idx = product.index;
                while (remaining[idx] > 0) {
                    let best = null;
                    let bestScore = null;
                    let bestCount = 0;

                    for (const free of freeRectangles) {
                        const orientations = [
                            [product.length, product.width],
                            [product.width, product.length]
                        ];
                        for (const [len, wid] of orientations) {
                            const fitColumns = Math.floor((free.width + eps) / (len + safeGapCm));
                            const fitRows = Math.floor((free.height + eps) / (wid + safeGapCm));
                            if (fitColumns < 1 || fitRows < 1) continue;

                            const placedCount = Math.min(remaining[idx], fitColumns * fitRows);
                            const columns = Math.min(fitColumns, placedCount);
                            const rows = Math.ceil(placedCount / columns);
                            const placedWidth = columns * (len + safeGapCm);
                            const placedHeight = rows * (wid + safeGapCm);
                            const remainingWidth = Math.max(0, free.width - placedWidth);
                            const remainingHeight = Math.max(0, free.height - placedHeight);
                            const score = [
                                Math.min(remainingWidth, remainingHeight),
                                Math.max(remainingWidth, remainingHeight),
                                (free.width * free.height) - (placedWidth * placedHeight)
                            ];

                            if (
                                placedCount > bestCount ||
                                (placedCount === bestCount && isUserA3ScoreBetter(score, bestScore))
                            ) {
                                bestCount = placedCount;
                                bestScore = score;
                                best = {
                                    rectangle: {
                                        x: free.x,
                                        y: free.y,
                                        width: placedWidth,
                                        height: placedHeight
                                    },
                                    qty: placedCount,
                                    columns,
                                    length: len,
                                    width: wid,
                                    rotated: len === product.width && wid === product.length
                                };
                            }
                        }
                    }

                    if (!best) break;

                    const used = best.rectangle;
                    const usedRight = used.x + used.width;
                    const usedBottom = used.y + used.height;
                    const newFreeRectangles = [];

                    for (const free of freeRectangles) {
                        const freeRight = free.x + free.width;
                        const freeBottom = free.y + free.height;

                        const intersects =
                            used.x < freeRight - eps &&
                            usedRight > free.x + eps &&
                            used.y < freeBottom - eps &&
                            usedBottom > free.y + eps;

                        if (!intersects) {
                            newFreeRectangles.push(free);
                            continue;
                        }

                        const splits = [
                            { x: free.x, y: free.y, width: free.width, height: used.y - free.y },
                            { x: free.x, y: usedBottom, width: free.width, height: freeBottom - usedBottom },
                            { x: free.x, y: free.y, width: used.x - free.x, height: free.height },
                            { x: usedRight, y: free.y, width: freeRight - usedRight, height: free.height }
                        ];

                        for (const split of splits) {
                            if (split.width > eps && split.height > eps) {
                                newFreeRectangles.push(split);
                            }
                        }
                    }

                    freeRectangles = pruneUserA3FreeRectangles(newFreeRectangles, eps);
                    const visibleCount = Math.min(best.qty, previewLimit - sheetLayout.length);
                    for (let placedIdx = 0; placedIdx < visibleCount; placedIdx++) {
                        sheetLayout.push({
                            index: idx,
                            x: used.x + (placedIdx % best.columns) * (best.length + safeGapCm),
                            y: used.y + Math.floor(placedIdx / best.columns) * (best.width + safeGapCm),
                            length: best.length,
                            width: best.width,
                            rotated: best.rotated
                        });
                    }

                    remaining[idx] -= best.qty;
                    sheetItemsMap.set(idx, (sheetItemsMap.get(idx) || 0) + best.qty);
                }
            }

            if (sheetItemsMap.size === 0) {
                return { valid: false, reason: 'Gagal menyusun layout gabungan.' };
            }

            let repetitions = Number.MAX_SAFE_INTEGER;
            for (const [idx, qty] of sheetItemsMap.entries()) {
                repetitions = Math.min(repetitions, Math.floor((remaining[idx] + qty) / qty));
            }
            repetitions = Math.max(1, repetitions);

            for (const [idx, qty] of sheetItemsMap.entries()) {
                remaining[idx] -= qty * (repetitions - 1);
            }

            const sheetItems = Array.from(sheetItemsMap.entries()).map(([idx, q]) => ({
                index: idx,
                length: items[idx].length,
                width: items[idx].width,
                qty: q
            }));

            sheetPatterns.push({
                repeat_count: repetitions,
                items: sheetItems,
                layout: sheetLayout
            });

            totalSheets += repetitions;
            if (totalSheets > 5000) break;
        }

        const firstSheetPcs = sheetPatterns[0]?.items.reduce((s, it) => s + it.qty, 0) || 0;
        const totalPcs = items.reduce((s, it) => s + it.qty, 0);

        return {
            valid: true,
            isMixed: true,
            totalSheets,
            totalPcs,
            firstSheetPcs,
            layoutPreview: sheetPatterns[0]?.layout || [],
            firstSheetItems: sheetPatterns[0]?.items || [],
            layoutPreviewSheets: sheetPatterns
        };
    }

    function updateLiveImposition() {
        const mode = modeSelect.val();
        if (mode !== 'layout') return;

        const sizeRows = getA3SizeRows();
        const gapInfo = getA3CuttingGapInfo();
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

        if (sizeRows.length > 1) {
            const parsedItems = sizeRows.map(r => ({
                length: parseFloat(r.lengthInput?.value) || 0,
                width: parseFloat(r.widthInput?.value) || 0,
                qty: parseInt(r.qtyInput?.value, 10) || 0
            }));

            const allComplete = parsedItems.every(it => it.length > 0 && it.width > 0 && it.qty > 0);
            if (!allComplete) {
                $('#a3ImpositionUp').text('Lengkapi semua ukuran');
                $('#a3ImpositionSheets').text('—');
                updateUserA3LayoutPreview({ valid: false });
                return;
            }

            const mixed = computeClientMixedA3Layout(parsedItems, gapInfo.gapCm);
            if (!mixed.valid) {
                $('#a3ImpositionUp').text(mixed.reason || 'Ukuran melebihi area cetak A3+');
                $('#a3ImpositionSheets').text('—');
                updateUserA3LayoutPreview({ valid: false });
                return;
            }

            $('#a3ImpositionUp').text(`Layout gabungan (${parsedItems.length} ukuran · ${mixed.firstSheetPcs} pcs di lbr 1)`);
            $('#a3ImpositionSheets').text(`${mixed.totalSheets.toLocaleString('id-ID')} Lembar`);
            updateUserA3LayoutPreview({
                valid: true,
                isMixed: true,
                itemLabel: materialSelect.find('option:selected').text().trim() || 'Item Aktif',
                length: parsedItems[0].length,
                width: parsedItems[0].width,
                qty: mixed.totalPcs,
                gapCm: gapInfo.gapCm,
                gapMm: gapInfo.gapMm,
                gapLabel: gapInfo.label,
                upPerSheet: mixed.firstSheetPcs,
                totalSheets: mixed.totalSheets,
                orientation: 'Mixed',
                sizeItems: parsedItems,
                firstSheetItems: mixed.firstSheetItems,
                layoutPreview: mixed.layoutPreview,
                layoutPreviewSheets: mixed.layoutPreviewSheets
            });
            return;
        }

        const length = parseFloat($('#a3_length').val()) || 0;
        const width = parseFloat($('#a3_width').val()) || 0;
        const qty = parseInt($('#a3_qty').val(), 10) || 0;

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

        if (rawUp > 0 && qty > 0) {
            const totalSheets = Math.ceil(qty / rawUp);
            $('#a3ImpositionUp').text(`${rawUp} pcs (${orientation})`);
            $('#a3ImpositionSheets').text(`${totalSheets.toLocaleString('id-ID')} Lembar`);
            updateUserA3LayoutPreview({
                valid: true,
                isMixed: false,
                itemLabel: materialSelect.find('option:selected').text().trim() || 'Item Aktif',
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
            $('#a3ImpositionUp').text(length > 0 && width > 0 ? 'Ukuran melebihi lembar A3+' : '—');
            $('#a3ImpositionSheets').text('—');
            updateUserA3LayoutPreview({ valid: false });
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
        updateA3SizeRowControls();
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

    colorSelect.on('change', function() {
        const selectedColor = $(this).val();
        const categoryId = $('#a3_category_id').val();

        if (!selectedColor) {
            materialSelect.empty().append(new Option('Pilih material...', ''));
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
                    materialSelect.empty().append(new Option('Pilih material...', ''));
                    res.data.forEach(function(m) {
                        materialSelect.append(new Option(m.name, m.id));
                    });
                    materialSelect.val('').trigger('change');
                }
            }
        });
    });

    $('#a3_display_qty').on('input change', function() {
        updateDisplayPackageSummary();
        scheduleEstimation();
    });

    $(document).on('click', '#a3MaterialCategoryFilter [data-a3-cat-filter]', function() {
        $('#a3MaterialCategoryFilter [data-a3-cat-filter]').each(function() {
            $(this).attr('aria-pressed', 'false')
                .removeClass('bg-zinc-900 dark:bg-accent text-white border-zinc-900 dark:border-accent shadow-sm')
                .addClass('bg-white dark:bg-white/[0.06] text-zinc-700 dark:text-slate-200 border-zinc-200 dark:border-white/15');
            $(this).find('span:last')
                .removeClass('bg-white/20 text-white')
                .addClass('bg-zinc-100 dark:bg-white/10 text-zinc-500 dark:text-slate-300');
        });
        $(this).attr('aria-pressed', 'true')
            .removeClass('bg-white dark:bg-white/[0.06] text-zinc-700 dark:text-slate-200 border-zinc-200 dark:border-white/15')
            .addClass('bg-zinc-900 dark:bg-accent text-white border-zinc-900 dark:border-accent shadow-sm');
        $(this).find('span:last')
            .removeClass('bg-zinc-100 dark:bg-white/10 text-zinc-500 dark:text-slate-300')
            .addClass('bg-white/20 text-white');
        materialSelect.trigger('a3-filter-refresh');
    });

    $(document).on('input', '#a3MaterialSearchInput', function() {
        const hasVal = ($(this).val() || '').length > 0;
        $('#btnClearA3MaterialSearch').prop('hidden', !hasVal);
        materialSelect.trigger('a3-filter-refresh');
    });

    $(document).on('click', '#btnClearA3MaterialSearch', function() {
        $('#a3MaterialSearchInput').val('');
        $(this).prop('hidden', true);
        materialSelect.trigger('a3-filter-refresh');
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
       PROMO CODE HANDLERS
       ===================================================================== */
    const promoCodeInput = $('#a3_promo_code');

    promoCodeInput.on('input', function() {
        const start = this.selectionStart;
        const end = this.selectionEnd;
        this.value = this.value.toUpperCase();
        this.setSelectionRange(start, end);
        appliedPromoCode = '';
        activePromoMeta = null;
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
        activePromoMeta = null;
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
       MULTI-ITEM QUEUE + PREVIEW LAYOUT PER ITEM
       ===================================================================== */
    function buildQueueItemFromResponse(d, isDisplay, rawQty) {
        const totalSheets = Number(d.total_sheets) || 1;
        const totalPcs = Number(d.qty) || totalSheets;
        const itemSubtotal = Number(d.subtotal) || 0;
        const colorSide = d.color_side || ((d.print_color || 'Full Color') + ' · ' + (d.print_side || '1 Sisi'));

        let specsParts = [];
        if (isDisplay) {
            const pkgCount = parseInt(rawQty, 10) || 1;
            const unitName = @js($estimator['packageUnit'] ?? 'Box');
            specsParts = [
                d.print_side || '1 Sisi',
                `${pkgCount} ${unitName} (${totalPcs.toLocaleString('id-ID')} pcs)`,
                `${totalSheets.toLocaleString('id-ID')} Lembar A3+`,
                d.finishing_summary || 'Termasuk Box KN & Die Cut'
            ];
        } else if (d.production_mode === 'Direct Sheet') {
            specsParts = [
                colorSide,
                `${totalSheets.toLocaleString('id-ID')} Lembar A3+ (Direct Sheet)`,
                d.lamination_name && d.lamination_name !== 'Tanpa Laminasi' ? d.lamination_name : null,
                d.cutting_name && d.cutting_name !== 'Tanpa Cutting' ? d.cutting_name : null
            ].filter(Boolean);
        } else {
            specsParts = [
                colorSide,
                d.finished_size || '-',
                `${totalPcs.toLocaleString('id-ID')} pcs (${totalSheets.toLocaleString('id-ID')} lbr A3+)`,
                d.lamination_name && d.lamination_name !== 'Tanpa Laminasi' ? d.lamination_name : null,
                d.cutting_name && d.cutting_name !== 'Tanpa Cutting' ? d.cutting_name : null
            ].filter(Boolean);
        }

        const clonedLayoutState = (!isDisplay && d.production_mode !== 'Direct Sheet' && userA3LayoutState && userA3LayoutState.valid)
            ? JSON.parse(JSON.stringify(userA3LayoutState))
            : null;

        return {
            queueId: a3QueueSeq++,
            isDisplay,
            categoryName: d.category_name || defaultCategoryName,
            materialName: d.material_name || 'Digital Print A3+',
            colorSide,
            productionMode: d.production_mode || 'Hitung Layout',
            finishedSize: d.finished_size || '-',
            impositionInfo: d.imposition_info || `${totalSheets} Lembar A3+`,
            qtyPcs: totalPcs,
            totalSheets,
            subtotal: itemSubtotal,
            pricePerSheet: d.unit_price_sheet || (totalSheets > 0 ? itemSubtotal / totalSheets : itemSubtotal),
            laminationName: d.lamination_name || 'Tanpa Laminasi',
            cuttingName: d.cutting_name || 'Tanpa Cutting',
            finishingSummary: d.finishing_summary || '',
            leadTime: d.lead_time || '1 hari kerja',
            specsSummary: specsParts.join(' · '),
            layoutState: clonedLayoutState
        };
    }

    function refreshUserA3SummaryTotals() {
        const hasQueue = a3QuotationQueue.length > 0;
        const queuePanel = document.getElementById('a3UserQueuePanel');
        const queueListEl = document.getElementById('a3UserQueueList');
        const adjBox = document.getElementById('a3GlobalAdjustmentBox');
        const discRow = document.getElementById('a3EstimateDiscountRow');
        const roundRow = document.getElementById('a3EstimateRoundingRow');
        const grandTotalEl = document.getElementById('a3EstimateGrandTotal');
        const perPcsEl = document.getElementById('a3EstimatePerPcs');
        const continueBtn = document.getElementById('a3ContinueOrderButton');

        if (!hasQueue && !latestActiveResult) {
            if (queuePanel) queuePanel.hidden = true;
            if (adjBox) adjBox.hidden = true;
            if (grandTotalEl) grandTotalEl.textContent = '—';
            if (perPcsEl) perPcsEl.textContent = '';
            if (continueBtn) continueBtn.disabled = true;
            latestEstimationMessage = '';
            return;
        }

        let baseSubtotal = 0;
        let totalSheetsAll = 0;

        if (hasQueue) {
            if (queuePanel) queuePanel.hidden = false;
            baseSubtotal = a3QuotationQueue.reduce((s, it) => s + (Number(it.subtotal) || 0), 0);
            totalSheetsAll = a3QuotationQueue.reduce((s, it) => s + (Number(it.totalSheets) || 0), 0);

            $('#a3UserQueueCountBadge').text(`${a3QuotationQueue.length} Item`);
            $('#a3UserQueueTotalSheets').text(`${totalSheetsAll.toLocaleString('id-ID')} Lbr`);
            $('#a3UserQueueSubtotal').text(formatRupiah(baseSubtotal));
            $('#a3GrandTotalTitle').text(`Total Estimasi Gabungan (${a3QuotationQueue.length} Item)`);
            $('#a3ContinueOrderLabel').text(`Lanjutkan Pesanan (${a3QuotationQueue.length} Item) →`);

            if (queueListEl) {
                queueListEl.innerHTML = a3QuotationQueue.map((it, idx) => {
                    const layoutBtnHtml = (it.layoutState && it.layoutState.valid)
                        ? `<button type="button" data-preview-a3-queue-id="${it.queueId}" title="Lihat Preview Layout Item #${idx + 1}"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-white/15 bg-white dark:bg-white/[0.06] hover:border-accent dark:hover:border-accent text-zinc-700 dark:text-white text-[11px] font-semibold transition cursor-pointer shrink-0 whitespace-nowrap">
                                <i class="bi bi-grid-3x3-gap text-accent"></i>
                                <span>Layout</span>
                           </button>`
                        : '';

                    return `
                        <div class="p-3 rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50/90 dark:bg-white/[0.04] space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-1.5 min-w-0 flex-1">
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-accent/15 text-accent shrink-0">#${idx + 1}</span>
                                    <span class="text-xs font-bold text-zinc-900 dark:text-white leading-snug break-words">${escapeHtml(it.materialName)}</span>
                                </div>
                                <button type="button" data-remove-a3-queue-id="${it.queueId}" title="Hapus item"
                                    class="p-1 rounded-md text-zinc-400 hover:text-red-500 hover:bg-red-500/10 transition cursor-pointer shrink-0">
                                    <i class="bi bi-trash3 text-xs"></i>
                                </button>
                            </div>

                            <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0] leading-relaxed break-words">
                                ${escapeHtml(it.specsSummary)}
                            </p>

                            <div class="pt-2 border-t border-dashed border-zinc-200 dark:border-white/10 flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold text-accent whitespace-nowrap">${formatRupiah(it.subtotal)}</span>
                                ${layoutBtnHtml}
                            </div>
                        </div>
                    `;
                }).join('');
            }
        } else {
            if (queuePanel) queuePanel.hidden = true;
            baseSubtotal = Number(latestActiveResult.subtotal) || 0;
            totalSheetsAll = Number(latestActiveResult.total_sheets) || 0;
            $('#a3GrandTotalTitle').text('Total Estimasi');
            $('#a3ContinueOrderLabel').text('Lanjutkan Pesanan →');
        }

        let discountAmount = 0;
        let roundingAmount = 0;
        let grandTotal = 0;

        if (hasQueue) {
            if (activePromoMeta && Number(activePromoMeta.percentage) > 0) {
                discountAmount = Math.round(baseSubtotal * (Number(activePromoMeta.percentage) / 100));
            }
            const afterDiscount = Math.max(0, baseSubtotal - discountAmount);
            if (discountAmount > 0) {
                grandTotal = Math.round(afterDiscount);
                roundingAmount = 0;
            } else {
                grandTotal = roundUpToThousand(afterDiscount);
                roundingAmount = Math.max(0, grandTotal - afterDiscount);
            }
        } else {
            discountAmount = Number(latestActiveResult.discount_amount) || 0;
            roundingAmount = Number(latestActiveResult.rounding_amount) || 0;
            grandTotal = Number(latestActiveResult.grand_total) || 0;
        }

        const hasAdj = discountAmount > 0 || roundingAmount > 0;
        if (adjBox) adjBox.hidden = !hasAdj;

        if (discountAmount > 0 && activePromoMeta) {
            if (discRow) { discRow.hidden = false; $(discRow).show(); }
            $('#a3EstimateDiscountLabel').text(`Diskon ${activePromoMeta.percentage}% (${activePromoMeta.code})`);
            $('#a3EstimateDiscountAmount').text(`-${formatRupiah(discountAmount)}`);
        } else if (discRow) {
            discRow.hidden = true;
            $(discRow).hide();
        }

        if (roundingAmount > 0) {
            if (roundRow) { roundRow.hidden = false; $(roundRow).show(); }
            $('#a3EstimateRoundingAmount').text(`+${formatRupiah(roundingAmount)}`);
        } else if (roundRow) {
            roundRow.hidden = true;
            $(roundRow).hide();
        }

        if (grandTotalEl) grandTotalEl.textContent = formatRupiah(grandTotal);

        if (!hasQueue && latestActiveResult && latestActiveResult.production_mode !== 'Direct Sheet' && latestActiveResult.price_per_pcs > 0) {
            if (perPcsEl) perPcsEl.textContent = `${formatRupiah(latestActiveResult.price_per_pcs)} / pcs`;
        } else if (hasQueue) {
            if (perPcsEl) perPcsEl.textContent = `Total ${totalSheetsAll.toLocaleString('id-ID')} Lembar A3+`;
        } else if (perPcsEl) {
            perPcsEl.textContent = '';
        }

        let orderLines = [];
        if (hasQueue) {
            const itemBlocks = a3QuotationQueue.map((it, idx) => [
                `*${idx + 1}. ${it.materialName}*`,
                `   Spesifikasi: ${it.specsSummary}`,
                `   Subtotal: ${formatRupiah(it.subtotal)}`
            ].join('\n')).join('\n\n');

            orderLines = [
                'Halo Cipta Grafika, saya ingin memesan cetak digital A3+:',
                '',
                'Kategori Produk: ' + defaultCategoryName,
                'Mesin: Digital Print A3+',
                `Jumlah Item: ${a3QuotationQueue.length} item (${totalSheetsAll.toLocaleString('id-ID')} lembar A3+)`,
                '',
                'Rincian Pesanan:',
                itemBlocks,
                '',
                discountAmount > 0 ? `Subtotal: ${formatRupiah(baseSubtotal)}` : null,
                (discountAmount > 0 && activePromoMeta) ? `Promo: ${activePromoMeta.code} (${activePromoMeta.percentage}%)` : null,
                discountAmount > 0 ? `Diskon: -${formatRupiah(discountAmount)}` : null,
                roundingAmount > 0 ? `Pembulatan ke atas (Rp 1.000): +${formatRupiah(roundingAmount)}` : null,
                `Total Estimasi: *${formatRupiah(grandTotal)}*`,
                '',
                'Mohon info proses selanjutnya. Terima kasih.'
            ].filter(line => line !== null);
        } else {
            const d = latestActiveResult;
            const isDisplay = $('#a3_is_display').val() === '1';
            if (isDisplay) {
                const pkgCount = parseInt($('#a3_display_qty').val(), 10) || 1;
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

            if (discountAmount > 0 && activePromoMeta) {
                orderLines.push('Promo: ' + activePromoMeta.code + ' (' + activePromoMeta.percentage + '%)');
                orderLines.push('Diskon: -' + formatRupiah(discountAmount));
            }
            if (roundingAmount > 0) {
                orderLines.push('Pembulatan ke atas (Rp 1.000): +' + formatRupiah(roundingAmount));
            }

            orderLines.push(
                '',
                'Total Estimasi: ' + formatRupiah(grandTotal) + (d.price_per_pcs > 0 ? ' (' + formatRupiah(d.price_per_pcs) + ' / pcs)' : ''),
                'Estimasi Waktu: ' + (d.lead_time || '1 hari kerja'),
                '',
                'Mohon info proses selanjutnya. Terima kasih.'
            );
        }

        latestEstimationMessage = orderLines.join('\n');
        if (continueBtn) continueBtn.disabled = false;
    }

    document.getElementById('btnAddUserA3ItemToQueue')?.addEventListener('click', function() {
        if (!latestActiveResult) return;
        const isDisplay = $('#a3_is_display').val() === '1';
        const rawQty = isDisplay ? ($('#a3_display_qty').val() || 1) : ($('#a3_qty').val() || 1);
        const qItem = buildQueueItemFromResponse(latestActiveResult, isDisplay, rawQty);
        a3QuotationQueue.push(qItem);
        refreshUserA3SummaryTotals();

        const btn = $(this);
        const origHtml = btn.html();
        btn.html('<i class="bi bi-check-circle-fill"></i> <span>Ditambahkan ke Daftar!</span>');
        setTimeout(() => btn.html(origHtml), 1400);
    });

    document.getElementById('a3UserQueueList')?.addEventListener('click', function(e) {
        const previewBtn = e.target.closest('[data-preview-a3-queue-id]');
        if (previewBtn) {
            const qId = parseInt(previewBtn.getAttribute('data-preview-a3-queue-id'), 10);
            const idx = a3QuotationQueue.findIndex(it => it.queueId === qId);
            if (idx !== -1 && a3QuotationQueue[idx].layoutState) {
                openUserA3LayoutModal(
                    a3QuotationQueue[idx].layoutState,
                    `Preview Layout Item #${idx + 1} · ${a3QuotationQueue[idx].materialName}`
                );
            }
            return;
        }

        const removeBtn = e.target.closest('[data-remove-a3-queue-id]');
        if (!removeBtn) return;
        const id = parseInt(removeBtn.getAttribute('data-remove-a3-queue-id'), 10);
        a3QuotationQueue = a3QuotationQueue.filter(it => it.queueId !== id);
        refreshUserA3SummaryTotals();
    });

    document.getElementById('btnClearUserA3Queue')?.addEventListener('click', function() {
        a3QuotationQueue = [];
        refreshUserA3SummaryTotals();
    });

    /* =====================================================================
       AJAX ESTIMATION PREVIEW
       ===================================================================== */
    function fetchA3Estimation() {
        const isDisplay = $('#a3_is_display').val() === '1';
        const materialId = materialSelect.val();
        const side = sideSelect.val();
        const mode = isDisplay ? 'display' : modeSelect.val();
        const color = isDisplay ? 'fc' : colorSelect.val();

        if (isDisplay) {
            if (!side || !materialId) {
                let missing = [];
                if (!side) missing.push('sisi cetak');
                if (!materialId) missing.push('varian bahan');
                latestActiveResult = null;
                $('#a3EstimateStatus')
                    .text('Silakan pilih ' + missing.join(' dan ') + ' untuk melihat estimasi.')
                    .removeClass('text-red-500')
                    .prop('hidden', false).show();
                $('#a3EstimateBreakdown').prop('hidden', true).hide();
                refreshUserA3SummaryTotals();
                return;
            }
        } else {
            if (!mode || !side || !materialId) {
                let missing = [];
                if (!mode) missing.push('mode produksi');
                if (!side) missing.push('sisi cetak');
                if (!materialId) missing.push('material');
                latestActiveResult = null;
                $('#a3EstimateStatus')
                    .text('Silakan pilih ' + missing.join(', ') + ' untuk melihat estimasi.')
                    .removeClass('text-red-500')
                    .prop('hidden', false).show();
                $('#a3EstimateBreakdown').prop('hidden', true).hide();
                refreshUserA3SummaryTotals();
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
            category_id: $('#a3_material_id option:selected').attr('data-category-id') || $('#a3_category_id').val(),
            display_product_id: $('#a3_display_product_id').val()
        };

        if (!isDisplay && mode === 'layout') {
            const sizeRows = getA3SizeRows();
            if (sizeRows.length === 0 || sizeRows.some(r =>
                Number(r.lengthInput?.value) <= 0 ||
                Number(r.widthInput?.value) <= 0 ||
                Number(r.qtyInput?.value) <= 0
            )) {
                latestActiveResult = null;
                $('#a3EstimateStatus')
                    .text('Lengkapi panjang, lebar, dan jumlah pada semua baris ukuran.')
                    .removeClass('text-red-500')
                    .prop('hidden', false).show();
                $('#a3EstimateBreakdown').prop('hidden', true).hide();
                refreshUserA3SummaryTotals();
                return;
            }

            if (sizeRows.length > 1) {
                payload.size_items = sizeRows.map(r => ({
                    length: r.lengthInput.value,
                    width: r.widthInput.value,
                    qty: r.qtyInput.value
                }));
            }
        }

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
                    latestActiveResult = null;
                    $('#a3EstimateStatus')
                        .text(res.message || 'Gagal menghitung estimasi.')
                        .addClass('text-red-500')
                        .prop('hidden', false).show();
                    $('#a3EstimateBreakdown').prop('hidden', true).hide();
                    updateUserA3LayoutPreview({ valid: false });
                    refreshUserA3SummaryTotals();
                    return;
                }

                const d = res.data;
                latestActiveResult = d;
                activePromoMeta = d.promo || null;

                $('#a3EstimateStatus')
                    .text('Estimasi diperbarui otomatis berdasarkan konfigurasi saat ini.')
                    .removeClass('text-red-500')
                    .prop('hidden', false).show();

                $('#a3EstimateBreakdown').prop('hidden', false).show();

                if (isDisplay) {
                    const pkgCount = parseInt(qty) || 1;
                    const unitName = @js($estimator['packageUnit'] ?? 'Box');
                    const unitPrice = d.unit_price_sheet || (pkgCount > 0 ? (d.print_subtotal / pkgCount) : 0);

                    const itemLabel = d.material_name
                        ? (d.material_name + (d.print_side ? ` · ${d.print_side}` : ''))
                        : (d.production_mode || 'Paket Display');
                    $('#a3EstimatePrintLabel').text(itemLabel);
                    $('#a3EstimatePrintMeta').text(`${pkgCount} ${unitName} (${d.qty} pcs) × ${formatRupiah(unitPrice)} / ${unitName}`);
                    $('#a3EstimatePrintAmount').text(formatRupiah(d.print_subtotal));

                    $('#a3EstimateLaminationRow').prop('hidden', true).hide();
                    $('#a3EstimateCuttingRow').prop('hidden', true).hide();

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
                        $('#a3ImpositionUp').text(d.imposition_info || '—');
                        $('#a3ImpositionSheets').text(`${Number(d.total_sheets || 0).toLocaleString('id-ID')} Lembar`);
                    }
                    $('#a3EstimatePrintAmount').text(formatRupiah(d.print_subtotal));

                    if (d.lamination_subtotal > 0) {
                        $('#a3EstimateLaminationRow').prop('hidden', false).show();
                        $('#a3EstimateLaminationLabel').text(d.lamination_name || 'Laminasi');
                        $('#a3EstimateLaminationMeta').text(`${d.total_sheets} lembar × ${formatRupiah(d.lamination_subtotal / d.total_sheets)} / lembar`);
                        $('#a3EstimateLaminationAmount').text(formatRupiah(d.lamination_subtotal));
                    } else {
                        $('#a3EstimateLaminationRow').prop('hidden', true).hide();
                    }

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

                    if (mode === 'layout' && Array.isArray(d.layout_preview) && d.layout_preview.length > 0) {
                        const gapInfo = getA3CuttingGapInfo();
                        const currentFormSizes = getA3SizeRows().map(r => ({
                            length: parseFloat(r.lengthInput?.value) || 0,
                            width: parseFloat(r.widthInput?.value) || 0,
                            qty: parseInt(r.qtyInput?.value, 10) || 0
                        })).filter(it => it.length > 0 && it.width > 0 && it.qty > 0);

                        const resolvedSizeItems = (Array.isArray(d.size_items) && d.size_items.length > 0)
                            ? d.size_items
                            : currentFormSizes;

                        updateUserA3LayoutPreview({
                            valid: true,
                            isMixed: resolvedSizeItems.length > 1,
                            itemLabel: d.material_name || 'Item Aktif',
                            length: parseFloat($('#a3_length').val()) || 0,
                            width: parseFloat($('#a3_width').val()) || 0,
                            qty: Number(d.qty) || 1,
                            gapCm: gapInfo.gapCm,
                            gapMm: Number(d.cutting_gap_mm ?? gapInfo.gapMm),
                            gapLabel: gapInfo.label,
                            upPerSheet: Number(d.up_count) || 1,
                            totalSheets: Number(d.total_sheets) || 1,
                            orientation: d.orientation || 'Normal',
                            sizeItems: resolvedSizeItems,
                            firstSheetItems: d.first_sheet_items || [],
                            layoutPreview: d.layout_preview || [],
                            layoutPreviewSheets: d.layout_preview_sheets || []
                        });
                    }
                }

                $('#a3ActiveItemSubtotal').text(formatRupiah(d.subtotal));

                if (d.promo && d.discount_amount > 0) {
                    setPromoStatus(`Promo ${d.promo.code} diterapkan: diskon ${d.promo.percentage}%.`, false);
                    $('#a3RemovePromoCode').removeAttr('hidden').prop('hidden', false).show();
                } else if (appliedPromoCode) {
                    setPromoStatus('Kode promo diterapkan.', false);
                } else {
                    setPromoStatus(promoCodeInput.val() ? 'Klik Terapkan untuk memeriksa kode promo.' : 'Diskon dihitung dari master promo setelah kode diterapkan.', false);
                }

                refreshUserA3SummaryTotals();
            },
            error: function(xhr) {
                if (xhr.statusText === 'abort') return;
                latestActiveResult = null;
                let errorMsg = 'Gagal menghitung estimasi.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMsg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }

                if (appliedPromoCode && errorMsg.toLowerCase().includes('promo')) {
                    activePromoMeta = null;
                    setPromoStatus(errorMsg, true);
                } else {
                    $('#a3EstimateStatus').text(errorMsg).addClass('text-red-500').show();
                }
                $('#a3EstimateBreakdown').prop('hidden', true).hide();
                refreshUserA3SummaryTotals();
            }
        });
    }

    /* =====================================================================
       PREVIEW LAYOUT A3+ (MENDUKUNG ITEM AKTIF & TIAP ITEM DI DAFTAR PESANAN)
       ===================================================================== */
    let userA3LayoutState = { valid: false };
    let modalUserA3ActiveState = { valid: false };
    let userA3PreviewPage = 0;
    let userA3PreviewMode = 'slider';
    const userA3MixedPaletteLight = [
        { stroke: '#2563eb', fill: 'rgba(37, 99, 235, 0.14)', text: '#1e3a8a', dot: '#2563eb' },
        { stroke: '#ea580c', fill: 'rgba(234, 88, 12, 0.14)', text: '#9a3412', dot: '#ea580c' },
        { stroke: '#059669', fill: 'rgba(5, 150, 105, 0.14)', text: '#065f46', dot: '#059669' },
        { stroke: '#9333ea', fill: 'rgba(147, 51, 234, 0.14)', text: '#581c87', dot: '#9333ea' },
        { stroke: '#e11d48', fill: 'rgba(225, 29, 72, 0.14)', text: '#881337', dot: '#e11d48' },
        { stroke: '#0891b2', fill: 'rgba(8, 145, 178, 0.14)', text: '#164e63', dot: '#0891b2' }
    ];
    const userA3MixedPaletteDark = [
        { stroke: '#c2a857', fill: 'rgba(194, 168, 87, 0.24)', text: '#f8fafc', dot: '#c2a857' },
        { stroke: '#fb923c', fill: 'rgba(251, 146, 60, 0.22)', text: '#ffedd5', dot: '#fb923c' },
        { stroke: '#34d399', fill: 'rgba(52, 211, 153, 0.22)', text: '#d1fae5', dot: '#34d399' },
        { stroke: '#c084fc', fill: 'rgba(192, 132, 252, 0.22)', text: '#f3e8ff', dot: '#c084fc' },
        { stroke: '#fb7185', fill: 'rgba(251, 113, 133, 0.22)', text: '#ffe4e6', dot: '#fb7185' },
        { stroke: '#38bdf8', fill: 'rgba(56, 189, 248, 0.22)', text: '#e0f2fe', dot: '#38bdf8' }
    ];

    function getUserA3PageCount(state) {
        if (!state || !state.valid) return 1;
        if (Array.isArray(state.layoutPreviewSheets) && state.layoutPreviewSheets.length > 0) {
            return state.layoutPreviewSheets.reduce((tot, s) => tot + Math.max(1, Number(s.repeat_count) || 1), 0);
        }
        return Math.max(1, Number(state.totalSheets) || 1);
    }

    function getUserA3PageData(state, pageIndex) {
        if (!state || !state.valid) return { placements: [], items: [] };
        if (Array.isArray(state.layoutPreviewSheets) && state.layoutPreviewSheets.length > 0) {
            let rem = pageIndex;
            for (const sheet of state.layoutPreviewSheets) {
                const rep = Math.max(1, Number(sheet.repeat_count) || 1);
                if (rem < rep) {
                    return {
                        placements: Array.isArray(sheet.layout) ? sheet.layout : [],
                        items: Array.isArray(sheet.items) ? sheet.items : []
                    };
                }
                rem -= rep;
            }
            return { placements: [], items: [] };
        }
        if (Array.isArray(state.layoutPreview) && state.layoutPreview.length > 0 && pageIndex === 0) {
            return {
                placements: state.layoutPreview,
                items: state.firstSheetItems || []
            };
        }
        return {
            placements: buildUserA3SheetPlacements(state, pageIndex),
            items: []
        };
    }

    function buildUserA3SheetPlacements(state, sheetIndex) {
        if (!state || !state.valid || !state.upPerSheet || state.upPerSheet <= 0) return [];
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
                    index: 0,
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
        const palette = isDark ? userA3MixedPaletteDark : userA3MixedPaletteLight;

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

        const sheetFill = isDark ? 'rgba(255, 255, 255, 0.03)' : 'rgba(15, 23, 42, 0.02)';
        const sheetStroke = isDark ? '#4b6ba8' : '#94a3b8';
        const printStroke = isDark ? 'rgba(159, 176, 208, 0.45)' : 'rgba(100, 116, 139, 0.45)';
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

        placements.forEach((p, idx) => {
            const colorIdx = Number.isFinite(Number(p.index)) ? Number(p.index) : 0;
            const style = palette[colorIdx % palette.length];
            const boxX = printX + Number(p.x) * scale;
            const boxY = printY + Number(p.y) * scale;
            const boxW = Number(p.length) * scale;
            const boxH = Number(p.width) * scale;

            ctx.fillStyle = style.fill;
            ctx.fillRect(boxX, boxY, boxW, boxH);

            ctx.strokeStyle = style.stroke;
            ctx.lineWidth = Math.max(1.5, canvasWidth / 700);
            ctx.strokeRect(boxX, boxY, boxW, boxH);

            if (boxW >= 18 && boxH >= 16) {
                const fontSize = Math.max(8, Math.min(28, boxW * 0.34, boxH * 0.42));
                ctx.fillStyle = style.text;
                ctx.font = `700 ${Math.round(fontSize)}px sans-serif`;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                const labelTxt = state && state.isMixed
                    ? `U${colorIdx + 1}`
                    : String(p.number || (idx + 1));
                ctx.fillText(labelTxt, boxX + boxW / 2, boxY + boxH / 2, Math.max(10, boxW - 8));
            }
        });
    }

    function renderUserA3ModalContent() {
        const state = modalUserA3ActiveState;
        if (!state || !state.valid) return;

        const isDark = document.documentElement.classList.contains('dark');
        const palette = isDark ? userA3MixedPaletteDark : userA3MixedPaletteLight;
        const largeCanvas = document.getElementById('userA3LayoutPreviewLarge');
        const pageLabel = document.getElementById('userA3LayoutPreviewPageLabel');
        const prevBtn = document.getElementById('btnUserA3PreviewPrev');
        const nextBtn = document.getElementById('btnUserA3PreviewNext');
        const legendEl = document.getElementById('userA3LayoutPreviewLegend');
        const verticalEl = document.getElementById('userA3LayoutPreviewVertical');
        const pageCount = getUserA3PageCount(state);

        if (legendEl) {
            const gapBadge = state.gapMm > 0
                ? `<span class="px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-300 font-semibold">Gap +${state.gapMm} mm</span>`
                : '';

            if (state.isMixed && Array.isArray(state.sizeItems) && state.sizeItems.length > 0) {
                const sizeChips = state.sizeItems.map((si, idx) => {
                    const c = palette[idx % palette.length];
                    return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-zinc-100 dark:bg-[#0f1d38] border border-zinc-200 dark:border-[#2e4c84] text-zinc-700 dark:text-[#9fb0d0] font-semibold">
                        <span style="width:9px;height:9px;border-radius:9999px;background:${c.dot};display:inline-block;"></span>
                        U${idx + 1}: ${si.length} &times; ${si.width} cm (${si.qty} pcs)
                    </span>`;
                }).join('');
                legendEl.innerHTML = `${sizeChips}<span class="px-2.5 py-1 rounded-full bg-accent/15 text-accent font-semibold">Total ${state.totalSheets.toLocaleString('id-ID')} lembar</span>${gapBadge}`;
            } else {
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
        }

        if (userA3PreviewMode === 'slider') {
            userA3PreviewPage = Math.max(0, Math.min(pageCount - 1, userA3PreviewPage));
            const pageData = getUserA3PageData(state, userA3PreviewPage);
            drawUserA3LayoutCanvas(largeCanvas, pageData.placements, state);
            if (pageLabel) {
                pageLabel.textContent = `Lembar ${userA3PreviewPage + 1} dari ${pageCount.toLocaleString('id-ID')} (${pageData.placements.length} pcs)`;
            }
            if (prevBtn) prevBtn.disabled = userA3PreviewPage <= 0;
            if (nextBtn) nextBtn.disabled = userA3PreviewPage >= pageCount - 1;
        } else if (verticalEl) {
            verticalEl.innerHTML = '';
            const maxSheetsToRender = Math.min(pageCount, 20);
            for (let i = 0; i < maxSheetsToRender; i++) {
                const pageData = getUserA3PageData(state, i);
                const card = document.createElement('div');
                card.className = 'rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-transparent p-3 space-y-2';
                const head = document.createElement('div');
                head.className = 'flex items-center justify-between text-xs font-semibold text-zinc-700 dark:text-[#9fb0d0]';
                head.innerHTML = `<span>Lembar ${i + 1}</span><span>${pageData.placements.length} pcs</span>`;
                const c = document.createElement('canvas');
                c.width = 1200;
                c.height = 800;
                c.className = 'w-full mx-auto object-contain rounded-lg block';
                c.style.cssText = 'max-width: 500px; max-height: 44vh; aspect-ratio: 3 / 2; height: auto;';
                card.appendChild(head);
                card.appendChild(c);
                verticalEl.appendChild(card);
                drawUserA3LayoutCanvas(c, pageData.placements, state);
            }
            if (pageCount > maxSheetsToRender) {
                const note = document.createElement('p');
                note.className = 'text-xs text-center text-zinc-500 dark:text-[#9fb0d0] py-2';
                note.textContent = `Menampilkan ${maxSheetsToRender} lembar pertama dari total ${pageCount.toLocaleString('id-ID')} lembar.`;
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

    function openUserA3LayoutModal(state, customTitle) {
        const modal = document.getElementById('modalUserA3LayoutPreview');
        if (!modal || !state || !state.valid) return;

        modalUserA3ActiveState = state;
        userA3PreviewPage = 0;

        const titleEl = document.getElementById('userA3LayoutPreviewTitle');
        if (titleEl) {
            titleEl.textContent = customTitle || 'Preview Layout Lembar A3+';
        }

        modal.style.display = 'flex';
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        setUserA3PreviewMode(userA3PreviewMode);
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
                label.textContent = userA3LayoutState.isMixed
                    ? `Layout gabungan · ${userA3LayoutState.totalSheets.toLocaleString('id-ID')} lembar`
                    : `${userA3LayoutState.upPerSheet} pcs/lembar · ${userA3LayoutState.totalSheets.toLocaleString('id-ID')} lembar`;
            }
            if (meta) {
                meta.textContent = userA3LayoutState.isMixed
                    ? `${userA3LayoutState.sizeItems.length} Ukuran`
                    : `${userA3LayoutState.length} × ${userA3LayoutState.width} cm`;
            }
            const firstPageData = getUserA3PageData(userA3LayoutState, 0);
            drawUserA3LayoutCanvas(thumb, firstPageData.placements, userA3LayoutState);
        } else {
            btn.disabled = true;
            if (label) label.textContent = 'Lengkapi ukuran untuk melihat preview';
            if (meta) meta.textContent = '32.5 × 48.5 cm';
            drawUserA3LayoutCanvas(thumb, [], userA3LayoutState);
        }

        const modal = document.getElementById('modalUserA3LayoutPreview');
        if (modal && modal.style.display === 'flex' && modalUserA3ActiveState.valid) {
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
            openUserA3LayoutModal(
                userA3LayoutState,
                `Preview Layout Item Aktif · ${userA3LayoutState.itemLabel || 'Digital Print A3+'}`
            );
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
            if (userA3PreviewPage < getUserA3PageCount(modalUserA3ActiveState) - 1) {
                userA3PreviewPage++;
                renderUserA3ModalContent();
            }
        });
        document.querySelectorAll('[data-user-a3-preview-mode]').forEach(btn => {
            btn.addEventListener('click', function() {
                setUserA3PreviewMode(this.getAttribute('data-user-a3-preview-mode'));
            });
        });

        const themeObserver = new MutationObserver(function() {
            updateUserA3LayoutPreview(userA3LayoutState);
            if (a3QuotationQueue.length > 0) {
                refreshUserA3SummaryTotals();
            }
            if (modal.style.display === 'flex' && modalUserA3ActiveState.valid) {
                renderUserA3ModalContent();
            }
        });
        themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    })();

    window.__getCatalogBasketSnapshot = function() {
        if (typeof a3QuotationQueue !== 'undefined' && a3QuotationQueue.length > 0) {
            return a3QuotationQueue.map(it => ({
                title: it.materialName || defaultCategoryName || 'Digital Print A3+',
                specs: it.specsSummary || '',
                qty: Math.max(1, Number(it.sheetsNeeded) || 1),
                unit: 'lbr A3+',
                subtotal: Number(it.subtotal) || 0
            }));
        }
        if (typeof latestActiveResult !== 'undefined' && latestActiveResult && Number(latestActiveResult.grand_total) > 0) {
            const d = latestActiveResult;
            const matName = $('#a3_material_id option:selected').text().trim() || defaultCategoryName || 'Digital Print A3+';
            const sideText = ($('#a3_print_side').val() === '2') ? '2 Sisi' : '1 Sisi';
            const lamText = $('#a3_lamination_id option:selected').text().trim();
            const cutText = $('#a3_cutting_id option:selected').text().trim();
            const qtyVal = Number(d.total_pcs || d.sheets_needed || $('#a3_display_qty').val() || 1);
            const unitVal = d.production_mode === 'Direct Sheet' ? 'lbr A3+' : 'pcs';
            const specs = [matName, sideText, lamText && !lamText.includes('Tanpa') ? lamText : '', cutText && !cutText.includes('Tanpa') ? cutText : '', `${d.sheets_needed || 1} lbr A3+`].filter(Boolean).join(' · ');
            return [{
                title: matName,
                specs,
                qty: Math.max(1, qtyVal),
                unit: unitVal,
                subtotal: Number(d.grand_total) || 0
            }];
        }
        return [];
    };

    /* =====================================================================
       CONTINUE TO WHATSAPP
       ===================================================================== */
    $('#a3ContinueOrderButton').on('click', function() {
        if ($(this).prop('disabled') || !latestEstimationMessage) return;
        const formattedMsg = window.formatCatalogWaOrderText ? window.formatCatalogWaOrderText(latestEstimationMessage) : latestEstimationMessage;
        const waUrl = 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(formattedMsg);
        window.open(waUrl, '_blank', 'noopener,noreferrer');
    });

    // Inisialisasi awal
    updateA3SizeRowControls();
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