import QrScanner from 'qr-scanner';

const root = document.getElementById('gate');

if (root) {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const urls = {
        check: root.dataset.checkUrl,
        confirm: root.dataset.confirmUrl,
    };
    const video = document.getElementById('gate-video');
    const startBtn = document.getElementById('gate-start');
    const switchBtn = document.getElementById('gate-switch');
    const flashBtn = document.getElementById('gate-flash');
    const camError = document.getElementById('gate-cam-error');
    const manualForm = document.getElementById('gate-manual');
    const manualCode = document.getElementById('gate-code');
    const panel = document.getElementById('gate-result');
    const orderCountEl = document.getElementById('gate-order-count');
    const visitorCountEl = document.getElementById('gate-visitor-count');

    let scanner = null;
    let cameras = [];
    let camIndex = 0;
    let flashOn = false;
    let busy = false;
    let currentCode = null;

    /* ---------- Swal shorthand ---------- */
    const Swal = window.Swal;

    function swalBase(opts) {
        return Swal.mixin({
            confirmButtonColor: '#1E6B3B',
            cancelButtonColor: '#6b7280',
            customClass: { popup: 'rounded-2xl' },
            ...opts,
        });
    }

    /* ---------- feedback audio & getar ---------- */
    function feedback(ok) {
        if (navigator.vibrate) {
            navigator.vibrate(ok ? [80] : [120, 60, 120]);
        }
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.value = ok ? 880 : 280;
            gain.gain.value = 0.08;
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + (ok ? 0.12 : 0.22));
        } catch (_) {
            // Abaikan jika browser memblokir audio
        }
    }

    /* ---------- komunikasi dengan server ---------- */
    async function post(url, code) {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ code }),
        });

        if (res.status === 419) throw new Error('Sesi berakhir. Muat ulang halaman lalu login kembali.');
        if (res.status === 403) throw new Error('Anda tidak berhak memakai fitur ini.');
        if (res.status === 429) throw new Error('Terlalu banyak permintaan. Tunggu sebentar.');
        if (!res.ok) throw new Error('Permintaan gagal (' + res.status + ').');

        return res.json();
    }

    /* ---------- helper build HTML ringkasan tiket ---------- */
    function buildOrderHtml(order) {
        const rows = [
            ['Kode booking', order.booking_code],
            ['Jenis', order.type === 'school' ? 'Paket sekolah' : 'Tiket umum'],
            order.school_name ? ['Sekolah', order.school_name] : null,
            ['Tanggal kunjungan', order.visit_date],
            ['Jumlah pengunjung', String(order.visitor_count)],
            ...order.items.map((i) => [i.name + (i.bonus ? ' (bonus)' : ''), i.quantity + ' tiket']),
        ]
            .filter(Boolean)
            .map(
                ([label, value]) =>
                    `<tr>
                        <td style="text-align:left;padding:4px 8px;color:#6b7280;font-size:0.82rem">${label}</td>
                        <td style="text-align:right;padding:4px 8px;font-weight:600;font-size:0.82rem">${value}</td>
                    </tr>`
            )
            .join('');

        return `<table style="width:100%;border-collapse:collapse;margin-top:8px">${rows}</table>`;
    }

    /* ---------- tampilan panel HTML (secondary / fallback) ---------- */
    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    }

    function row(label, value) {
        const r = el('div', 'gate-result__row');
        r.append(el('span', 'gate-result__label', label), el('span', 'gate-result__value', value));
        return r;
    }

    function button(label, className, onClick) {
        const b = el('button', className, label);
        b.type = 'button';
        b.addEventListener('click', onClick);
        return b;
    }

    function showPanel(data, confirmed = false) {
        panel.replaceChildren();
        panel.hidden = false;
        panel.className = 'gate-result ' + (data.valid ? 'gate-result--ok' : 'gate-result--deny');

        const titleText = confirmed ? '✓ Tercatat masuk' : data.valid ? '✓ Tiket valid' : '✕ Tiket ditolak';

        panel.append(el('h2', 'gate-result__title', titleText), el('p', 'gate-result__message', data.message));

        if (data.valid && data.order) {
            const o = data.order;
            panel.append(row('Kode booking', o.booking_code));
            panel.append(row('Jenis', o.type === 'school' ? 'Paket sekolah' : 'Tiket umum'));
            if (o.school_name) panel.append(row('Sekolah', o.school_name));
            panel.append(row('Tanggal kunjungan', o.visit_date));
            panel.append(row('Jumlah pengunjung', String(o.visitor_count)));
            o.items.forEach((i) => {
                panel.append(row(i.name + (i.bonus ? ' (bonus)' : ''), i.quantity + ' tiket'));
            });
        }

        const actions = el('div', 'gate-result__actions');
        actions.append(button('Pindai berikutnya', 'gate__btn gate__btn--secondary', resume));
        panel.append(actions);
    }

    /* ---------- SweetAlert flows ---------- */

    /**
     * Tampilkan popup tiket valid → tanyakan konfirmasi masuk.
     */
    async function swalCheckValid(data) {
        const result = await Swal.fire({
            icon: 'success',
            title: '✅ Tiket Valid',
            html: `<p style="margin-bottom:4px">${data.message}</p>${buildOrderHtml(data.order)}`,
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-door-open"></i>&nbsp; Izinkan Masuk',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#1E6B3B',
            cancelButtonColor: '#6b7280',
            reverseButtons: true,
            focusConfirm: true,
            customClass: { popup: 'rounded-2xl' },
            allowOutsideClick: false,
        });

        if (result.isConfirmed) {
            await doConfirm();
        } else {
            resume();
        }
    }

    /**
     * Tampilkan popup tiket ditolak sesuai kode alasan.
     */
    function swalDenied(data) {
        const configs = {
            tidak_ditemukan: {
                icon: 'error',
                title: 'Tiket Tidak Ditemukan',
                confirmButtonColor: '#B3261E',
            },
            belum_lunas: {
                icon: 'warning',
                title: 'Pembayaran Belum Lunas',
                confirmButtonColor: '#d97706',
            },
            belum_waktunya: {
                icon: 'info',
                title: 'Tiket Belum Berlaku',
                confirmButtonColor: '#1E6B3B',
            },
            kedaluwarsa: {
                icon: 'error',
                title: 'Tiket Kedaluwarsa',
                confirmButtonColor: '#B3261E',
            },
            sudah_digunakan: {
                icon: 'error',
                title: 'Tiket Sudah Digunakan',
                confirmButtonColor: '#B3261E',
            },
        };

        const cfg = configs[data.code] ?? { icon: 'error', title: 'Tiket Ditolak', confirmButtonColor: '#B3261E' };

        Swal.fire({
            icon: cfg.icon,
            title: cfg.title,
            text: data.message,
            confirmButtonText: 'Pindai Berikutnya',
            confirmButtonColor: cfg.confirmButtonColor,
            customClass: { popup: 'rounded-2xl' },
        }).then(() => resume());
    }

    /**
     * Popup sukses setelah masuk tercatat.
     */
    function swalConfirmed(data) {
        Swal.fire({
            icon: 'success',
            title: '🎉 Selamat Datang!',
            html: `<p style="font-size:1rem;margin-bottom:6px">${data.message}</p>${data.order ? buildOrderHtml(data.order) : ''}`,
            confirmButtonText: 'Pindai Berikutnya',
            confirmButtonColor: '#1E6B3B',
            timer: 6000,
            timerProgressBar: true,
            customClass: { popup: 'rounded-2xl' },
            allowOutsideClick: false,
        }).then(() => resume());
    }

    /**
     * Popup error jaringan / server.
     */
    function swalError(message) {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: message,
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#B3261E',
            customClass: { popup: 'rounded-2xl' },
        }).then(() => resume());
    }

    /* ---------- alur ---------- */
    async function handleCode(code) {
        currentCode = code;
        try {
            const data = await post(urls.check, code);
            feedback(data.valid);

            if (data.valid) {
                await swalCheckValid(data);
            } else {
                swalDenied(data);
            }
        } catch (e) {
            feedback(false);
            swalError(e.message);
        }
    }

    async function doConfirm() {
        try {
            const data = await post(urls.confirm, currentCode);
            feedback(data.valid);

            if (data.valid) {
                // Update live counter
                if (data.order && orderCountEl && visitorCountEl) {
                    orderCountEl.textContent = String(parseInt(orderCountEl.textContent || '0', 10) + 1);
                    visitorCountEl.textContent = String(
                        parseInt(visitorCountEl.textContent || '0', 10) + Number(data.order.visitor_count || 0)
                    );
                }
                swalConfirmed(data);
            } else {
                // Race condition: sudah digunakan orang lain
                swalDenied(data);
            }
        } catch (e) {
            feedback(false);
            swalError(e.message);
        }
    }

    function resume() {
        panel.hidden = true;
        currentCode = null;
        setTimeout(() => {
            busy = false;
        }, 1500);
    }

    function onDecode(result) {
        if (busy) return;
        busy = true;
        handleCode(result.data);
    }

    /* ---------- kamera ---------- */
    async function updateFlashAvailability() {
        if (!scanner || !flashBtn) return;
        try {
            const hasFlash = await scanner.hasFlash();
            flashBtn.hidden = !hasFlash;
            flashOn = false;
            flashBtn.textContent = 'Senter';
        } catch (_) {
            flashBtn.hidden = true;
        }
    }

    async function startScanner() {
        camError.hidden = true;

        try {
            if (!window.isSecureContext) {
                throw new Error('Kamera hanya dapat dipakai lewat HTTPS. Gunakan alamat https:// atau input manual.');
            }
            if (!(await QrScanner.hasCamera())) {
                throw new Error('Perangkat ini tidak memiliki kamera. Gunakan input manual.');
            }

            scanner = new QrScanner(video, onDecode, {
                preferredCamera: 'environment',
                returnDetailedScanResult: true,
                highlightScanRegion: true,
                maxScansPerSecond: 5,
            });

            await scanner.start();

            cameras = await QrScanner.listCameras(true);
            startBtn.hidden = true;
            switchBtn.hidden = cameras.length < 2;
            await updateFlashAvailability();
        } catch (e) {
            const denied = e && (e.name === 'NotAllowedError' || String(e).includes('Permission'));
            camError.textContent = denied
                ? 'Izin kamera ditolak. Aktifkan izin kamera di pengaturan browser, lalu coba lagi.'
                : e.message || 'Kamera tidak dapat dibuka.';
            camError.hidden = false;
        }
    }

    startBtn.addEventListener('click', startScanner);

    switchBtn.addEventListener('click', async () => {
        if (!cameras.length || !scanner) return;
        camIndex = (camIndex + 1) % cameras.length;
        await scanner.setCamera(cameras[camIndex].id);
        await updateFlashAvailability();
    });

    if (flashBtn) {
        flashBtn.addEventListener('click', async () => {
            if (!scanner) return;
            try {
                if (flashOn) {
                    await scanner.turnFlashOff();
                    flashOn = false;
                    flashBtn.textContent = 'Senter';
                } else {
                    await scanner.turnFlashOn();
                    flashOn = true;
                    flashBtn.textContent = 'Matikan senter';
                }
            } catch (_) {
                // Abaikan jika perangkat tidak mendukung kontrol flash
            }
        });
    }

    manualForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const code = manualCode.value.trim();
        if (!code || busy) return;
        busy = true;
        manualCode.value = '';
        handleCode(code);
    });
}
