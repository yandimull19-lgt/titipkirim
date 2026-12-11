(function() {
    let pendingBayarForm = null;

    function extractRowInfo(el, indexFallback) {
        const row = el.closest('tr') || el.closest('[class*="border-b"]') || el.parentElement.parentElement;
        const lines = row ? row.innerText.split('\n').map(s => s.trim()).filter(Boolean) : [];
        const barang = el.dataset.barang || lines[0] || 'Paket Titipan';
        const ruteLine = el.dataset.rute || lines.find(l => l.includes('â†’') || l.includes('->')) || 'Rute Pengiriman';
        const nomMatch = row ? row.innerText.match(/Rp\s*[\d.,]+/) : null;
        const nominalStr = el.dataset.nominal ? ('Rp ' + Number(el.dataset.nominal).toLocaleString('id-ID')) : (nomMatch ? nomMatch[0] : 'Rp 0');
        const nominalNum = el.dataset.nominal || (nomMatch ? nomMatch[0].replace(/[^\d]/g, '') : '0');
        const statusLine = lines.find(l => l.toLowerCase().includes('lunas')) || '';
        const metodeMatch = statusLine.match(/\(([^)]+)\)/);
        const metode = el.dataset.metode || (metodeMatch ? metodeMatch[1] : 'DANA');
        const id = el.dataset.id || String(indexFallback + 1);
        return {
            id,
            barang,
            ruteLine,
            nominalStr,
            nominalNum,
            metode,
            tanggal: el.dataset.tanggal || new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })
        };
    }

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('button, a');
        if (!btn) return;
        const txt = btn.textContent.trim();

        // 1. Tombol Edit
        if (btn.classList.contains('btn-trigger-edit-pay') || txt.includes('Edit')) {
            e.preventDefault();
            e.stopPropagation();
            const allEdits = Array.from(document.querySelectorAll('button, a')).filter(b => b.textContent.includes('Edit'));
            const idx = allEdits.indexOf(btn);
            const info = extractRowInfo(btn, idx >= 0 ? idx : 0);

            document.getElementById('formEditPembayaran').action = '/pembayaran/' + info.id + '/edit-metode';
            document.getElementById('editPaySubtitle').textContent = 'Paket: ' + info.barang;
            const sel = document.getElementById('editPayMetode');
            const mUp = info.metode.toUpperCase();
            sel.value = Array.from(sel.options).find(o => mUp.includes(o.value.toUpperCase()))?.value || 'DANA';
            document.getElementById('editPayNominal').value = info.nominalNum;
            document.getElementById('modalEditPembayaran').style.display = 'flex';
            return;
        }

                                // 2. Tombol Kuitansi (Menampilkan Ongkos Dasar + Kos Jalan + Total Pengirim)
        if (btn.classList.contains('btn-trigger-kuitansi') || txt.includes('Kuitansi')) {
            e.preventDefault();
            e.stopPropagation();
            const allKuis = Array.from(document.querySelectorAll('button, a')).filter(b => b.textContent.includes('Kuitansi'));
            const idx = allKuis.indexOf(btn);
            const info = extractRowInfo(btn, idx >= 0 ? idx : 0);
            const row = btn.closest('tr') || btn.closest('[class*="border-b"]') || btn.parentElement.parentElement;
            const rowText = row ? row.innerText : '';

            const beratMatch = rowText.match(/(?:Berat\s*|[\(])([\d.,]+)\s*kg/i);
            const beratNum = parseFloat(btn.dataset.berat || (beratMatch ? beratMatch[1].replace(',', '.') : '1')) || 1;
            const ongkosDasar = parseInt(btn.dataset.tarifpengirim || "0", 10) || Math.round(beratNum * 15000);

            let kosJalan = parseInt(btn.dataset.kosjalan || '0', 10) || 0;
            if (kosJalan === 0) {
                const totalVal = parseInt(String(info.nominalStr || '0').replace(/[^\d]/g, ''), 10) || 0;
                if (totalVal > ongkosDasar) {
                    kosJalan = totalVal - ongkosDasar;
                }
            }

            const totalDibayar = ongkosDasar + kosJalan;
            const pid = String(btn.dataset.id || info.id).padStart(5, '0');
            const ruteMatch = rowText.match(/([^\n•]+→[^\n•]+)/);
            const ruteClean = (btn.dataset.rute && btn.dataset.rute.trim() !== '→' && !btn.dataset.rute.includes('Rute Pengiriman'))
                ? btn.dataset.rute
                : (ruteMatch ? ruteMatch[1].trim() : info.ruteLine.replace(/•\s*Berat.*$/i, '').trim());

            document.getElementById('kuiNoResi').textContent = '#INV-TK-' + pid;
            document.getElementById('kuiTanggal').textContent = info.tanggal;
            if (document.getElementById('kuiPenerima')) document.getElementById('kuiPenerima').textContent = btn.dataset.penerima || 'Penerima Terdaftar';
            if (document.getElementById('kuiTraveler')) document.getElementById('kuiTraveler').textContent = btn.dataset.traveler || 'Traveler TitipKirim';
            document.getElementById('kuiBarang').textContent = btn.dataset.barang || info.barang;
            document.getElementById('kuiRute').textContent = ruteClean;
            if (document.getElementById('kuiBerat')) document.getElementById('kuiBerat').textContent = beratNum + ' kg';
            document.getElementById('kuiMetode').textContent = info.metode;

            if (document.getElementById('kuiRumusBerat')) document.getElementById('kuiRumusBerat').textContent = 'Ditentukan Pengirim • ' + beratNum + ' kg';
            if (document.getElementById('kuiOngkosDasar')) document.getElementById('kuiOngkosDasar').textContent = 'Rp ' + ongkosDasar.toLocaleString('id-ID');
            if (document.getElementById('kuiOngkosPengirim')) document.getElementById('kuiOngkosPengirim').textContent = 'Rp ' + ongkosDasar.toLocaleString('id-ID');
            if (document.getElementById('kuiKosJalan')) document.getElementById('kuiKosJalan').textContent = 'Rp ' + kosJalan.toLocaleString('id-ID');
            document.getElementById('kuiTotal').textContent = 'Rp ' + totalDibayar.toLocaleString('id-ID');

            const qrPayload = `LUNAS|INV-TK-${pid}|OngkosDasar:Rp${ongkosDasar}|KosJalan:Rp${kosJalan}|Total:Rp${totalDibayar}`;
            document.getElementById('kuiMiniQr').src = 'https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=' + encodeURIComponent(qrPayload);
            document.getElementById('modalKuitansiPembayaran').style.display = 'flex';
            return;
        }

        // 3. Konfirmasi Sudah Bayar pada Modal Barcode
        if (btn.id === 'btnConfirmBarcodePay' && pendingBayarForm) {
            pendingBayarForm.dataset.confirmedQr = '1';
            pendingBayarForm.submit();
            return;
        }

        // 4. Cetak / Simpan PDF Kuitansi (Langsung via @media print agar tidak blank)
        if (btn.id === 'btnPrintKuitansi') {
            let printStyle = document.getElementById('tk-print-kuitansi-style');
            if (!printStyle) {
                printStyle = document.createElement('style');
                printStyle.id = 'tk-print-kuitansi-style';
                printStyle.textContent = `
                    @media print {
                        body * { visibility: hidden !important; }
                        #modalKuitansiPembayaran, #printableKuitansiArea, #printableKuitansiArea * {
                            visibility: visible !important;
                        }
                        #modalKuitansiPembayaran {
                            position: fixed !important;
                            inset: 0 !important;
                            background: #ffffff !important;
                            display: flex !important;
                            align-items: flex-start !important;
                            justify-content: center !important;
                            padding-top: 20px !important;
                        }
                        #printableKuitansiArea {
                            box-shadow: none !important;
                            border: 1px solid #cbd5e1 !important;
                            width: 100% !important;
                            max-width: 460px !important;
                            -webkit-print-color-adjust: exact !important;
                            print-color-adjust: exact !important;
                        }
                        .no-print-kui { display: none !important; }
                    }
                `;
                document.head.appendChild(printStyle);
            }
            window.print();
        }
    }, true);

    // 5. Intercept Tombol Bayar (DANA / OVO / GoPay / QRIS / Transfer Bank)
    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (form.id === 'formEditPembayaran' || form.dataset.confirmedQr === '1') return;
        const sel = form.querySelector('select');
        const btn = form.querySelector('button[type="submit"]');
        if (sel && btn && btn.textContent.trim().toLowerCase() === 'bayar') {
            const metode = sel.value || 'DANA';
            if (metode.toUpperCase().includes('COD')) return;
            e.preventDefault();
            pendingBayarForm = form;
            const info = extractRowInfo(form, 0);
            const mUp = metode.toUpperCase();
            const hdr = document.getElementById('qrHeaderBg');
            const bdg = document.getElementById('qrMethodBadge');
            const inf = document.getElementById('qrAccountInfo');

            if (mUp.includes('DANA')) {
                hdr.style.background = 'linear-gradient(135deg,#118eea,#0066b2)';
                bdg.textContent = 'DANA E-WALLET';
                inf.innerHTML = 'Scan menggunakan aplikasi <strong>DANA</strong> (a.n. <strong>TitipKirim Official</strong>).';
            } else if (mUp.includes('OVO')) {
                hdr.style.background = 'linear-gradient(135deg,#4c3494,#372275)';
                bdg.textContent = 'OVO PAYMENT';
                inf.innerHTML = 'Scan menggunakan aplikasi <strong>OVO</strong>.';
            } else if (mUp.includes('GOPAY')) {
                hdr.style.background = 'linear-gradient(135deg,#00aed6,#00880d)';
                bdg.textContent = 'GOPAY QR';
                inf.innerHTML = 'Scan menggunakan aplikasi <strong>GoPay / Gojek</strong>.';
            } else if (mUp.includes('TRANSFER')) {
                hdr.style.background = 'linear-gradient(135deg,#1e3a8a,#1d4ed8)';
                bdg.textContent = 'TRANSFER BANK';
                inf.innerHTML = 'Scan QR M-Banking atau Transfer ke <strong>BRI 0058-01-009821-53-4</strong>.';
            } else {
                hdr.style.background = 'linear-gradient(135deg,#dc2626,#991b1b)';
                bdg.textContent = 'QRIS NASIONAL';
                inf.innerHTML = 'Scan dengan <strong>QRIS</strong> (DANA, OVO, GoPay, M-Banking).';
            }

            document.getElementById('qrItemTitle').textContent = info.barang;
            document.getElementById('qrNominalText').textContent = info.nominalStr;
            document.getElementById('qrBarcodeImg').src = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' + encodeURIComponent('TITIPKIRIM|' + metode + '|' + info.barang + '|' + info.nominalStr);
            document.getElementById('modalBarcodePembayaran').style.display = 'flex';
        }
    }, true);
})();