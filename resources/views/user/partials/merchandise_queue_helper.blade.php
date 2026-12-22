    if (typeof window.initMerchandiseUserQueue !== 'function') {
        window.initMerchandiseUserQueue = function(config) {
            const prefix = config.prefix;
            const productLabel = config.productLabel || 'Merchandise Custom';
            const whatsappNumber = config.whatsappNumber || '6285212821022';
            const grandTotalEl = config.grandTotalEl || null;
            const whatsappAnchor = config.whatsappAnchor || null;
            const onMessageChange = typeof config.onMessageChange === 'function' ? config.onMessageChange : null;

            const activeSubtotalEl = document.getElementById(prefix + 'ActiveItemSubtotal');
            const addBtn = document.getElementById(prefix + 'BtnAddToQueue');
            const clearBtn = document.getElementById(prefix + 'BtnClearQueue');
            const queuePanel = document.getElementById(prefix + 'UserQueuePanel');
            const queueListEl = document.getElementById(prefix + 'UserQueueList');
            const queueBadgeEl = document.getElementById(prefix + 'UserQueueCountBadge');
            const queueSubtotalEl = document.getElementById(prefix + 'UserQueueSubtotal');

            let queue = [];
            let nextId = 1;
            let latestActive = null;

            function formatRp(num) {
                return 'Rp ' + new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 0
                }).format(Math.round(Number(num) || 0));
            }

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function applyMessage(msg) {
                const formatted = window.formatCatalogWaOrderText ? window.formatCatalogWaOrderText(msg || '') : (msg || '');
                if (onMessageChange) {
                    onMessageChange(formatted);
                }
                if (whatsappAnchor) {
                    whatsappAnchor.href = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(formatted)}`;
                }
            }

            function refresh() {
                const hasQueue = queue.length > 0;
                if (!hasQueue) {
                    if (queuePanel) queuePanel.hidden = true;
                    if (queueListEl) queueListEl.innerHTML = '';
                    if (latestActive) {
                        if (grandTotalEl) {
                            grandTotalEl.textContent = latestActive.subtotal > 0 ? formatRp(latestActive.subtotal) : (latestActive.fallbackTotalText || 'Rp 0');
                        }
                        applyMessage(latestActive.singleWhatsappMessage || '');
                    }
                    return;
                }

                if (queuePanel) queuePanel.hidden = false;
                if (queueBadgeEl) queueBadgeEl.textContent = `${queue.length} Item`;

                if (queueListEl) {
                    queueListEl.innerHTML = queue.map((it, idx) => `
                        <div class="rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50/90 dark:bg-white/[0.04] p-3 space-y-1.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-zinc-900 dark:text-white leading-snug break-words">
                                        #${idx + 1} &middot; ${escapeHtml(it.title)}
                                    </p>
                                    <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0] mt-0.5 leading-relaxed break-words">
                                        ${escapeHtml(it.specsSummary)}
                                    </p>
                                </div>
                                <div class="flex flex-col items-end gap-1 shrink-0">
                                    <strong class="text-xs font-bold text-zinc-900 dark:text-white whitespace-nowrap">
                                        ${formatRp(it.subtotal)}
                                    </strong>
                                    <button type="button" data-remove-merch-queue-id="${it.queueId}" title="Hapus item"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold text-red-500 hover:bg-red-500/10 transition cursor-pointer">
                                        <i class="bi bi-trash3"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `).join('');
                }

                const combinedTotal = queue.reduce((sum, it) => sum + (Number(it.subtotal) || 0), 0);
                if (queueSubtotalEl) queueSubtotalEl.textContent = formatRp(combinedTotal);
                if (grandTotalEl) grandTotalEl.textContent = formatRp(combinedTotal);

                const itemBlocks = queue.map((it, idx) => [
                    `*${idx + 1}. ${it.title}*`,
                    `   Spesifikasi: ${it.specsSummary}`,
                    `   Subtotal: ${formatRp(it.subtotal)}`
                ].join('\n')).join('\n\n');

                const multiMsg = [
                    `Halo Cipta Grafika, saya ingin melanjutkan pemesanan ${productLabel}:`,
                    '',
                    `Jumlah Item: ${queue.length} item`,
                    '',
                    'Rincian Pesanan:',
                    itemBlocks,
                    '',
                    `Total Estimasi Gabungan: *${formatRp(combinedTotal)}*`,
                    '',
                    'Mohon info jadwal produksi dan proses selanjutnya. Terima kasih!'
                ].join('\n');

                applyMessage(multiMsg);
            }

            if (addBtn) {
                addBtn.addEventListener('click', function() {
                    if (!latestActive || !(Number(latestActive.subtotal) > 0)) return;
                    queue.push({
                        queueId: nextId++,
                        title: latestActive.title || productLabel,
                        specsSummary: latestActive.specsSummary || '-',
                        subtotal: Number(latestActive.subtotal) || 0
                    });
                    refresh();
                    const origHtml = addBtn.innerHTML;
                    addBtn.innerHTML = '<i class="bi bi-check-circle-fill"></i> <span>Ditambahkan ke Daftar!</span>';
                    setTimeout(() => { addBtn.innerHTML = origHtml; }, 1400);
                });
            }

            if (clearBtn) {
                clearBtn.addEventListener('click', function() {
                    queue = [];
                    refresh();
                });
            }

            if (queueListEl) {
                queueListEl.addEventListener('click', function(e) {
                    const removeBtn = e.target.closest('[data-remove-merch-queue-id]');
                    if (!removeBtn) return;
                    const id = parseInt(removeBtn.getAttribute('data-remove-merch-queue-id'), 10);
                    queue = queue.filter(it => it.queueId !== id);
                    refresh();
                });
            }

            window.__getCatalogBasketSnapshot = function() {
                const list = queue.length > 0
                    ? queue
                    : (latestActive && Number(latestActive.subtotal) > 0 ? [latestActive] : []);
                return list.map(it => ({
                    title: it.title || productLabel,
                    specs: it.specsSummary || '',
                    qty: Math.max(1, parseInt(it.qty, 10) || 1),
                    unit: it.unit || 'pcs',
                    subtotal: Number(it.subtotal) || 0
                }));
            };

            return {
                syncActiveItem: function(item) {
                    latestActive = item || null;
                    if (activeSubtotalEl) {
                        activeSubtotalEl.textContent = item && Number(item.subtotal) > 0
                            ? formatRp(item.subtotal)
                            : 'Rp 0';
                    }
                    if (addBtn) {
                        addBtn.disabled = !(item && Number(item.subtotal) > 0);
                    }
                    refresh();
                },
                hasItems: function() {
                    return queue.length > 0;
                }
            };
        };
    }
