let db = {
    tb_pengguna: [],
    tb_kategori: [],
    tb_barang: [],
    tb_supplier: [],
    tb_gudang: [],
    tb_pelanggan: [],
    tb_barang_masuk: [],
    tb_barang_keluar: [],
    tb_pengiriman: []
};

let currentSession = { role: null, userId: null };

// =========================================================
// VALIDASI REAL-TIME DUPLIKASI ID / KODE PRIMARY KEY
// =========================================================
function isIdDuplicate(tableName, keyField, val) {
    if (!val) return false;
    const upperVal = val.trim().toUpperCase();
    return (db[tableName] || []).some(item => String(item[keyField]).toUpperCase() === upperVal);
}

function checkDuplicateId(inputId, tableName, keyField, errorElId) {
    const inputEl = document.getElementById(inputId);
    const errorEl = document.getElementById(errorElId);
    if (!inputEl || !errorEl) return false;

    // Abaikan validasi duplikat saat sedang mengedit barang
    const editModeEl = document.getElementById('barang-edit-mode');
    if (inputId === 'barang-kode' && editModeEl && editModeEl.value === 'edit') {
        errorEl.classList.add('hidden');
        inputEl.classList.remove('border-rose-500', 'focus:ring-rose-500', 'bg-rose-50/40');
        return false;
    }

    const duplicate = isIdDuplicate(tableName, keyField, inputEl.value);
    if (duplicate) {
        errorEl.classList.remove('hidden');
        inputEl.classList.add('border-rose-500', 'focus:ring-rose-500', 'bg-rose-50/40');
        return true;
    } else {
        errorEl.classList.add('hidden');
        inputEl.classList.remove('border-rose-500', 'focus:ring-rose-500', 'bg-rose-50/40');
        return false;
    }
}

// =========================================================
// JAM & TANGGAL REAL-TIME (FORMAT INDONESIA)
// =========================================================
function updateRealtimeDateTime() {
    const now = new Date();
    const dateOptions = {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    };
    const formattedDate = now.toLocaleDateString('id-ID', dateOptions);
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    const formattedClock = `${hours}:${minutes}:${seconds} WIB`;

    const appDateEl = document.getElementById('realtime-date');
    const appClockEl = document.getElementById('realtime-clock');
    const landingDateEl = document.getElementById('landing-realtime-date');
    const landingClockEl = document.getElementById('landing-realtime-clock');
    const footerYearEl = document.getElementById('footer-year');

    if (appDateEl) appDateEl.textContent = formattedDate;
    if (appClockEl) appClockEl.textContent = formattedClock;
    if (landingDateEl) landingDateEl.textContent = formattedDate;
    if (landingClockEl) landingClockEl.textContent = formattedClock;
    if (footerYearEl) footerYearEl.textContent = now.getFullYear();
}

function getTodayLocalDateISO() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function togglePasswordVisibility() {
    const input = document.getElementById('login-admin-password');
    const icon = document.getElementById('eye-icon');
    if (!input || !icon) return;
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

// =========================================================
// PELACAKAN RESI PELANGGAN DI HALAMAN DEPAN (TANPA LOGIN)
// =========================================================
async function handleTrackResi(e) {
    if (e) e.preventDefault();
    const inputEl = document.getElementById('input-cek-resi');
    const noResi = inputEl.value.trim().toUpperCase();
    inputEl.value = noResi;

    if (!noResi) return;

    const btn = document.getElementById('btn-cek-resi');
    const resultBox = document.getElementById('tracking-result-box');
    const errorBox = document.getElementById('tracking-error-box');

    btn.disabled = true;
    btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> <span>Mencari...</span>`;
    resultBox.classList.add('hidden');
    errorBox.classList.add('hidden');

    try {
        const res = await fetch(`api.php?action=track_resi&no_resi=${encodeURIComponent(noResi)}`);
        const json = await res.json();

        if (json.status === 'success' && json.shipment) {
            const s = json.shipment;
            document.getElementById('trk-no-resi').textContent = s.no_resi;
            document.getElementById('trk-barang').textContent = `${s.nama_barang} (${s.kode_barang})`;
            document.getElementById('trk-jumlah').textContent = `${s.jumlah_keluar} ${s.satuan}`;
            document.getElementById('trk-kurir').textContent = s.id_kurir;
            document.getElementById('trk-tanggal').textContent = s.tanggal_kirim;
            document.getElementById('trk-gudang').textContent = `${s.nama_gudang} (${s.lokasi_gudang})`;
            document.getElementById('trk-penerima').textContent = s.nama_pelanggan;
            document.getElementById('trk-alamat').textContent = `${s.alamat_tujuan} • Telp: ${s.no_telp_pelanggan}`;

            const badge = document.getElementById('trk-status-badge');
            const badgeStyles = {
                'Diproses': 'bg-slate-100 text-slate-700 border-slate-300',
                'Dalam Perjalanan': 'bg-amber-100 text-amber-800 border-amber-300',
                'Terkirim': 'bg-emerald-100 text-emerald-800 border-emerald-300'
            };
            badge.className = `px-3.5 py-1.5 rounded-full text-xs font-bold border ${badgeStyles[s.status_pengiriman] || 'bg-slate-100 text-slate-700'}`;
            badge.textContent = s.status_pengiriman;

            // Update visual 3 tahap pengiriman
            const step1 = document.getElementById('step-diproses');
            const step2 = document.getElementById('step-perjalanan');
            const step3 = document.getElementById('step-terkirim');

            const inactiveCls = 'p-2.5 rounded-xl border bg-slate-50 border-slate-200 text-slate-400 font-semibold';
            const activeCls = 'p-2.5 rounded-xl border bg-emerald-50 border-emerald-400 text-emerald-700 font-bold shadow-xs';

            step1.className = activeCls;
            step2.className = (s.status_pengiriman === 'Dalam Perjalanan' || s.status_pengiriman === 'Terkirim') ? activeCls : inactiveCls;
            step3.className = (s.status_pengiriman === 'Terkirim') ? activeCls : inactiveCls;

            resultBox.classList.remove('hidden');
        } else {
            document.getElementById('tracking-error-text').textContent = json.message || 'Nomor resi tidak ditemukan.';
            errorBox.classList.remove('hidden');
        }
    } catch (err) {
        document.getElementById('tracking-error-text').textContent = 'Gagal terhubung ke server: ' + err.message;
        errorBox.classList.remove('hidden');
    } finally {
        btn.disabled = false;
        btn.innerHTML = `<i class="fa-solid fa-search"></i> <span>Lacak Resi</span>`;
    }
}

// =========================================================
// CETAK RESI PENGIRIMAN (ADMIN / STAF)
// =========================================================
function openPrintResiById(idPengiriman) {
    const p = db.tb_pengiriman.find(item => item.id_pengiriman === idPengiriman);
    if (!p) return showToast('Data pengiriman tidak ditemukan!', 'error');

    const keluar = db.tb_barang_keluar.find(k => k.id_keluar === p.id_keluar);
    const brg = keluar ? getBarang(keluar.kode_barang) : null;
    const plg = keluar ? getPelanggan(keluar.id_pelanggan) : null;
    const gdg = keluar ? db.tb_gudang.find(g => g.id_gudang === keluar.id_gudang) : null;
    const petugas = keluar ? getPenggunaName(keluar.id_pengguna) : '-';

    document.getElementById('resi-print-kurir').textContent = p.id_kurir;
    document.getElementById('resi-print-id').textContent = `ID: ${p.id_pengiriman}`;
    document.getElementById('resi-print-nomor').textContent = p.no_resi;
    if (typeof JsBarcode !== 'undefined') {
        JsBarcode("#resi-print-barcode", p.no_resi, {
            format: "CODE128",
            lineColor: "#0f172a",
            width: 1.8,
            height: 48,
            displayValue: false,
            margin: 4
        });
    }

    document.getElementById('resi-print-gudang-nama').textContent = gdg ? gdg.nama_gudang : (keluar ? keluar.id_gudang : '-');
    document.getElementById('resi-print-gudang-lokasi').textContent = gdg ? gdg.lokasi_gudang : '-';
    document.getElementById('resi-print-tanggal').textContent = p.tanggal_kirim;

    document.getElementById('resi-print-penerima-nama').textContent = plg ? plg.nama_pelanggan : (keluar ? keluar.id_pelanggan : '-');
    document.getElementById('resi-print-penerima-telp').textContent = plg ? `Telp: ${plg.no_telp_pelanggan}` : '-';
    document.getElementById('resi-print-penerima-alamat').textContent = plg ? plg.alamat_tujuan : '-';

    document.getElementById('resi-print-kode-barang').textContent = keluar ? keluar.kode_barang : '-';
    document.getElementById('resi-print-nama-barang').textContent = brg ? brg.nama_barang : '-';
    document.getElementById('resi-print-qty').textContent = keluar ? `${keluar.jumlah_keluar} ${brg ? brg.satuan : 'Unit'}` : '-';

    document.getElementById('resi-print-id-keluar').textContent = p.id_keluar;
    document.getElementById('resi-print-petugas').textContent = petugas;
    document.getElementById('resi-print-status').textContent = p.status_pengiriman;
    document.getElementById('resi-print-waktu-cetak').textContent = new Date().toLocaleString('id-ID');

    document.getElementById('modal-cetak-resi').classList.remove('hidden');
}

function openPrintResiByKeluar(idKeluar) {
    const p = db.tb_pengiriman.find(item => item.id_keluar === idKeluar);
    if (!p) return showToast('Resi untuk transaksi ini belum tersedia.', 'error');
    openPrintResiById(p.id_pengiriman);
}

function closeModalResi() {
    document.getElementById('modal-cetak-resi').classList.add('hidden');
}

// =========================================================
// KONEKSI DATABASE ADMIN (MYSQL)
// =========================================================
async function loadFromMySQL(notify = false) {
    const appBadge = document.getElementById('db-status-badge');
    try {
        const res = await fetch('api.php?action=get_all');
        const json = await res.json();
        if (json.status === 'success') {
            db = json.data;
            refreshAllUI();

            if (appBadge) {
                appBadge.className = "hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium border border-emerald-200";
                appBadge.innerHTML = `<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> MySQL 3NF Terhubung`;
            }
            if (notify) showToast('Data berhasil disinkronkan dari MySQL!', 'info');
        } else {
            throw new Error(json.message);
        }
    } catch (err) {
        showToast('Gagal memuat database: ' + err.message, 'error');
    }
}

async function postToAPI(action, payload) {
    try {
        const res = await fetch(`api.php?action=${action}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        return await res.json();
    } catch (err) {
        return { status: 'error', message: err.message };
    }
}

async function loginAsAdmin(e) {
    if (e) e.preventDefault();
    const username = document.getElementById('login-admin-username').value.trim();
    const password = document.getElementById('login-admin-password').value;
    const btn = document.getElementById('btn-login-admin');

    btn.disabled = true;
    btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Memverifikasi...`;

    const res = await postToAPI('login_admin', { username, password });

    btn.disabled = false;
    btn.innerHTML = `<span>Masuk Dashboard Admin</span> <i class="fa-solid fa-arrow-right"></i>`;

    if (res.status !== 'success') {
        return showToast(res.message || 'Username atau password salah!', 'error');
    }

    document.getElementById('login-admin-password').value = '';
    sessionStorage.setItem('silog_welcome_toast', `Selamat datang, ${res.user.nama_lengkap}!`);
    window.location.href = 'dashboard.php';
}

async function bukaDashboardAdmin(usr) {
    currentSession = { role: 'admin', userId: usr.id_pengguna };

    document.getElementById('sidebar-user-name').textContent = usr.nama_lengkap;
    document.getElementById('sidebar-user-role').innerHTML = `<span class="w-2 h-2 rounded-full bg-emerald-400 inline-block shrink-0"></span> ${usr.jabatan} (${usr.id_pengguna})`;
    document.getElementById('sidebar-avatar').textContent = usr.nama_lengkap.substring(0, 2).toUpperCase();

    await loadFromMySQL();

    document.getElementById('masuk-pengguna').value = usr.id_pengguna;
    document.getElementById('keluar-pengguna').value = usr.id_pengguna;

    switchTab('dashboard');

    const welcomeMsg = sessionStorage.getItem('silog_welcome_toast');
    if (welcomeMsg) {
        sessionStorage.removeItem('silog_welcome_toast');
        showToast(welcomeMsg);
    }
}

async function logoutToLanding() {
    await fetch('api.php?action=logout');
    currentSession = { role: null, userId: null };
    sessionStorage.setItem('silog_logout_toast', 'Anda telah keluar dari sesi admin.');
    window.location.href = 'index.php';
}

const tabMetadata = {
    dashboard: { title: 'Dashboard Utama', sub: 'Ringkasan inventaris, mutasi stok, dan status logistik terkini' },
    barang: { title: 'Data Master Barang & Kategori', sub: 'Kelola data barang dan kategori' },
    masuk: { title: 'Transaksi Barang Masuk', sub: 'Pencatatan penerimaan stok dari supplier ke gudang' },
    keluar: { title: 'Transaksi Barang Keluar', sub: 'Pencatatan pengeluaran stok ke pelanggan' },
    pengiriman: { title: 'Manajemen Pengiriman & Cetak Resi', sub: 'Pelacakan resi, cetak label pengiriman, dan pembaruan status' },
    master: { title: 'Data Master Relasi', sub: 'Kelola entitas pendukung: Supplier, Gudang, Pelanggan, dan Pengguna' }
};

function switchTab(tabId) {
    const targetTab = document.getElementById(`tab-${tabId}`);
    if (!targetTab) return;

    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    targetTab.classList.remove('hidden');

    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.classList.remove('bg-white/15', 'text-white', 'shadow-sm');
        btn.classList.add('text-blue-100');
    });
    const activeBtn = document.getElementById(`nav-${tabId}`);
    if (activeBtn) {
        activeBtn.classList.add('bg-white/15', 'text-white', 'shadow-sm');
        activeBtn.classList.remove('text-blue-100');
    }

    if (tabMetadata[tabId]) {
        document.getElementById('page-title').textContent = tabMetadata[tabId].title;
        document.getElementById('page-subtitle').textContent = tabMetadata[tabId].sub;
    }

    const sidebar = document.getElementById('sidebar');
    if (sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
        toggleSidebar();
    }
}

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('-translate-x-full');
    document.getElementById('sidebar-overlay').classList.toggle('hidden');
}

function switchMasterSubtab(subId) {
    document.querySelectorAll('.master-panel').forEach(p => p.classList.add('hidden'));
    document.getElementById(`master-${subId}`).classList.remove('hidden');

    document.querySelectorAll('.subnav-btn').forEach(b => {
        b.classList.remove('bg-brand-navy', 'text-white');
        b.classList.add('text-slate-600', 'hover:bg-slate-100');
    });
    const activeSub = document.getElementById(`subnav-${subId}`);
    activeSub.classList.add('bg-brand-navy', 'text-white');
    activeSub.classList.remove('text-slate-600', 'hover:bg-slate-100');
}

function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;
    const toast = document.createElement('div');
    const styles = {
        success: 'bg-emerald-600 text-white border-emerald-700',
        error: 'bg-rose-600 text-white border-rose-700',
        info: 'bg-brand-navy text-white border-brand-dark'
    };
    const icons = {
        success: 'fa-circle-check',
        error: 'fa-circle-exclamation',
        info: 'fa-circle-info'
    };

    toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium transform transition-all duration-300 translate-x-10 opacity-0 ${styles[type]}`;
    toast.innerHTML = `<i class="fa-solid ${icons[type]} text-base"></i><span>${message}</span>`;

    container.appendChild(toast);
    requestAnimationFrame(() => toast.classList.remove('translate-x-10', 'opacity-0'));
    setTimeout(() => {
        toast.classList.add('translate-x-10', 'opacity-0');
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

const getKategoriName = (id) => (db.tb_kategori.find(k => k.id_kategori === id)?.nama_kategori || id);
const getBarang = (kode) => db.tb_barang.find(b => b.kode_barang === kode);
const getSupplierName = (id) => (db.tb_supplier.find(s => s.id_supplier === id)?.nama_supplier || id);
const getGudangName = (id) => (db.tb_gudang.find(g => g.id_gudang === id)?.nama_gudang || id);
const getPelanggan = (id) => db.tb_pelanggan.find(p => p.id_pelanggan === id);
const getPenggunaName = (id) => (db.tb_pengguna.find(u => u.id_pengguna === id)?.nama_lengkap || id);

function renderDashboard() {
    document.getElementById('stat-total-jenis').textContent = db.tb_barang.length;
    document.getElementById('stat-total-kategori').textContent = `${db.tb_kategori.length} Kategori`;

    const totalStok = db.tb_barang.reduce((sum, item) => sum + Number(item.stok_saat_ini), 0);
    document.getElementById('stat-total-stok').textContent = totalStok.toLocaleString('id-ID');
    document.getElementById('stat-total-gudang').textContent = `${db.tb_gudang.length} Gudang`;

    const lowStockItems = db.tb_barang.filter(b => Number(b.stok_saat_ini) < Number(b.stok_minimum));
    document.getElementById('stat-stok-kritis').textContent = lowStockItems.length;

    const activeShipments = db.tb_pengiriman.filter(p => p.status_pengiriman !== 'Terkirim');
    document.getElementById('stat-pengiriman-aktif').textContent = activeShipments.length;

    const lowTbody = document.getElementById('low-stock-tbody');
    if (lowStockItems.length === 0) {
        lowTbody.innerHTML = `<tr><td colspan="4" class="py-8 text-center text-xs text-slate-400"><i class="fa-solid fa-check-circle text-emerald-500 text-lg block mb-1"></i>Belum ada stok menipis</td></tr>`;
    } else {
        lowTbody.innerHTML = lowStockItems.map(item => `
            <tr class="hover:bg-rose-50/40 transition">
                <td class="py-2.5">
                    <p class="font-semibold text-slate-800 text-xs">${item.nama_barang}</p>
                    <p class="text-[11px] text-slate-400 font-mono">${item.kode_barang}</p>
                </td>
                <td class="py-2.5 text-center font-bold text-rose-600 text-xs">${item.stok_saat_ini} ${item.satuan}</td>
                <td class="py-2.5 text-center text-slate-500 text-xs">${item.stok_minimum}</td>
                <td class="py-2.5 text-right">
                    <button onclick="quickRestock('${item.kode_barang}')" class="px-2.5 py-1 bg-rose-100 hover:bg-rose-600 text-rose-700 hover:text-white rounded-lg text-[11px] font-semibold transition">+ Restock</button>
                </td>
            </tr>
        `).join('');
    }

    const chartContainer = document.getElementById('mutation-chart-container');
    let grandMasuk = 0, grandKeluar = 0;

    const itemStats = db.tb_barang.map(b => {
        const masuk = db.tb_barang_masuk.filter(m => m.kode_barang === b.kode_barang).reduce((s, x) => s + Number(x.jumlah_masuk), 0);
        const keluar = db.tb_barang_keluar.filter(k => k.kode_barang === b.kode_barang).reduce((s, x) => s + Number(x.jumlah_keluar), 0);
        grandMasuk += masuk;
        grandKeluar += keluar;
        return { ...b, masuk, keluar };
    });

    if (itemStats.length === 0) {
        chartContainer.innerHTML = `<p class="text-xs text-slate-400 py-4 text-center">Belum ada data barang di database.</p>`;
    } else {
        const maxVal = Math.max(10, ...itemStats.map(i => Math.max(i.masuk, i.keluar)));
        chartContainer.innerHTML = itemStats.slice(0, 5).map(stat => {
            const pctMasuk = Math.round((stat.masuk / maxVal) * 100);
            const pctKeluar = Math.round((stat.keluar / maxVal) * 100);
            return `
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="font-medium text-slate-700">${stat.kode_barang} - ${stat.nama_barang}</span>
                        <span class="text-slate-500 text-[11px]">Masuk: <strong class="text-emerald-600">${stat.masuk}</strong> | Keluar: <strong class="text-amber-600">${stat.keluar}</strong></span>
                    </div>
                    <div class="space-y-1">
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden"><div class="bg-emerald-500 h-2 rounded-full" style="width: ${pctMasuk}%"></div></div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden"><div class="bg-amber-500 h-2 rounded-full" style="width: ${pctKeluar}%"></div></div>
                    </div>
                </div>
            `;
        }).join('');
    }

    document.getElementById('summary-total-masuk').textContent = `${grandMasuk} Unit`;
    document.getElementById('summary-total-keluar').textContent = `${grandKeluar} Unit`;

    const combined = [
        ...db.tb_barang_masuk.map(m => ({ id: m.id_masuk, jenis: 'Masuk', tanggal: m.tanggal_masuk, kode_barang: m.kode_barang, jumlah: `+${m.jumlah_masuk}`, gudang: m.id_gudang, petugas: m.id_pengguna })),
        ...db.tb_barang_keluar.map(k => ({ id: k.id_keluar, jenis: 'Keluar', tanggal: k.tanggal_keluar, kode_barang: k.kode_barang, jumlah: `-${k.jumlah_keluar}`, gudang: k.id_gudang, petugas: k.id_pengguna }))
    ].sort((a, b) => b.tanggal.localeCompare(a.tanggal)).slice(0, 6);

    document.getElementById('recent-activity-tbody').innerHTML = combined.length === 0
        ? `<tr><td colspan="7" class="py-6 text-center text-xs text-slate-400">Belum ada riwayat transaksi.</td></tr>`
        : combined.map(act => {
            const brg = getBarang(act.kode_barang);
            const isMasuk = act.jenis === 'Masuk';
            return `
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 font-mono text-xs font-semibold text-brand-navy">${act.id}</td>
                    <td class="py-3 px-4"><span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold ${isMasuk ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}">${isMasuk ? 'Barang Masuk' : 'Barang Keluar'}</span></td>
                    <td class="py-3 px-4 text-xs text-slate-600">${act.tanggal}</td>
                    <td class="py-3 px-4 text-xs font-medium text-slate-800">${brg ? brg.nama_barang : act.kode_barang}</td>
                    <td class="py-3 px-4 text-xs font-bold ${isMasuk ? 'text-emerald-600' : 'text-amber-600'}">${act.jumlah} ${brg ? brg.satuan : ''}</td>
                    <td class="py-3 px-4 text-xs text-slate-600">${getGudangName(act.gudang)}</td>
                    <td class="py-3 px-4 text-xs text-slate-600">${getPenggunaName(act.petugas)}</td>
                </tr>
            `;
        }).join('');
}

function renderBarangTable() {
    const search = document.getElementById('search-barang').value.toLowerCase();
    const katFilter = document.getElementById('filter-kategori').value;

    const filtered = db.tb_barang.filter(b => {
        const matchSearch = b.kode_barang.toLowerCase().includes(search) || b.nama_barang.toLowerCase().includes(search);
        const matchKat = katFilter === 'ALL' || b.id_kategori === katFilter;
        return matchSearch && matchKat;
    });

    document.getElementById('barang-tbody').innerHTML = filtered.length === 0
        ? `<tr><td colspan="7" class="py-6 text-center text-xs text-slate-400">Data barang kosong. Tambahkan kategori dulu (ikon +) lalu tambah barang.</td></tr>`
        : filtered.map(b => {
            const isLow = Number(b.stok_saat_ini) < Number(b.stok_minimum);
            return `
                <tr class="hover:bg-slate-50 transition">
                    <td class="py-3 px-3 font-mono text-xs font-bold text-brand-navy">${b.kode_barang}</td>
                    <td class="py-3 px-3">
                        <p class="font-semibold text-slate-800 text-xs">${b.nama_barang}</p>
                        <p class="text-[11px] text-slate-400">Satuan: ${b.satuan}</p>
                    </td>
                    <td class="py-3 px-3"><span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg text-[11px] font-medium">${getKategoriName(b.id_kategori)}</span></td>
                    <td class="py-3 px-3 text-center font-bold text-sm ${isLow ? 'text-rose-600' : 'text-slate-800'}">${b.stok_saat_ini}</td>
                    <td class="py-3 px-3 text-center text-xs text-slate-500">${b.stok_minimum}</td>
                    <td class="py-3 px-3">
                        ${isLow
                            ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-700"><i class="fa-solid fa-triangle-exclamation text-[10px]"></i> Stok Menipis</span>`
                            : `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700"><i class="fa-solid fa-check text-[10px]"></i> Aman</span>`}
                    </td>
                    <td class="py-3 px-3 text-right">
                        <button onclick="editBarang('${b.kode_barang}')" class="px-2.5 py-1.5 bg-blue-50 hover:bg-brand-navy text-brand-navy hover:text-white rounded-lg text-xs font-medium transition">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
}

function renderTransaksiTables() {
    document.getElementById('masuk-id').value = `BM${String(db.tb_barang_masuk.length + 1).padStart(3, '0')}`;
    document.getElementById('keluar-id').value = `BK${String(db.tb_barang_keluar.length + 1).padStart(3, '0')}`;
    document.getElementById('badge-count-masuk').textContent = `${db.tb_barang_masuk.length} Transaksi`;
    document.getElementById('badge-count-keluar').textContent = `${db.tb_barang_keluar.length} Transaksi`;

    document.getElementById('masuk-tbody').innerHTML = [...db.tb_barang_masuk].reverse().map(m => {
        const brg = getBarang(m.kode_barang);
        return `
            <tr class="hover:bg-slate-50">
                <td class="py-3 px-3 font-mono text-xs font-bold text-emerald-700">${m.id_masuk}</td>
                <td class="py-3 px-3 text-xs text-slate-600">${m.tanggal_masuk}</td>
                <td class="py-3 px-3 text-xs font-semibold text-slate-800">${brg ? brg.nama_barang : m.kode_barang}</td>
                <td class="py-3 px-3 text-xs text-slate-600">${getSupplierName(m.id_supplier)}</td>
                <td class="py-3 px-3 text-xs text-slate-600">${getGudangName(m.id_gudang)}</td>
                <td class="py-3 px-3 text-xs text-slate-600">${getPenggunaName(m.id_pengguna)}</td>
                <td class="py-3 px-3 text-right font-bold text-xs text-emerald-600">+${m.jumlah_masuk} ${brg ? brg.satuan : ''}</td>
            </tr>
        `;
    }).join('');

    document.getElementById('keluar-tbody').innerHTML = [...db.tb_barang_keluar].reverse().map(k => {
        const brg = getBarang(k.kode_barang);
        const plg = getPelanggan(k.id_pelanggan);
        return `
            <tr class="hover:bg-slate-50">
                <td class="py-3 px-3 font-mono text-xs font-bold text-amber-700">${k.id_keluar}</td>
                <td class="py-3 px-3 text-xs text-slate-600">${k.tanggal_keluar}</td>
                <td class="py-3 px-3 text-xs font-semibold text-slate-800">${brg ? brg.nama_barang : k.kode_barang}</td>
                <td class="py-3 px-3 text-xs text-slate-600">${plg ? plg.nama_pelanggan : k.id_pelanggan}</td>
                <td class="py-3 px-3 text-xs text-slate-600">${getGudangName(k.id_gudang)}</td>
                <td class="py-3 px-3 text-right font-bold text-xs text-amber-600">-${k.jumlah_keluar} ${brg ? brg.satuan : ''}</td>
                <td class="py-3 px-3 text-right">
                    <button onclick="openPrintResiByKeluar('${k.id_keluar}')" title="Cetak Resi" class="px-2.5 py-1 bg-blue-50 hover:bg-brand-navy text-brand-navy hover:text-white rounded-lg text-xs font-semibold transition inline-flex items-center gap-1">
                        <i class="fa-solid fa-print"></i> Cetak
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

function renderPengirimanTable() {
    const statusFilter = document.getElementById('filter-status-kirim').value;
    const filtered = db.tb_pengiriman.filter(p => statusFilter === 'ALL' || p.status_pengiriman === statusFilter);
    const badgeStyles = {
        'Diproses': 'bg-slate-100 text-slate-700 border-slate-300',
        'Dalam Perjalanan': 'bg-amber-100 text-amber-800 border-amber-300',
        'Terkirim': 'bg-emerald-100 text-emerald-800 border-emerald-300'
    };

    document.getElementById('pengiriman-tbody').innerHTML = [...filtered].reverse().map(p => {
        const keluar = db.tb_barang_keluar.find(k => k.id_keluar === p.id_keluar);
        const brg = keluar ? getBarang(keluar.kode_barang) : null;
        const plg = keluar ? getPelanggan(keluar.id_pelanggan) : null;

        return `
            <tr class="hover:bg-slate-50">
                <td class="py-3.5 px-4 font-mono text-xs font-bold text-brand-navy">${p.id_pengiriman}</td>
                <td class="py-3.5 px-4 font-mono text-xs text-amber-700 font-semibold">${p.id_keluar}</td>
                <td class="py-3.5 px-4">
                    <p class="text-xs font-semibold text-slate-800">${brg ? `${brg.nama_barang} (${keluar.jumlah_keluar} ${brg.satuan})` : '-'}</p>
                    <p class="text-[11px] text-slate-500">Tujuan: ${plg ? `${plg.nama_pelanggan} — ${plg.alamat_tujuan}` : '-'}</p>
                </td>
                <td class="py-3.5 px-4">
                    <p class="text-xs font-semibold text-slate-700">${p.id_kurir}</p>
                    <p class="text-[11px] font-mono text-brand-light font-semibold">${p.no_resi}</p>
                </td>
                <td class="py-3.5 px-4 text-xs text-slate-600">${p.tanggal_kirim}</td>
                <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold border ${badgeStyles[p.status_pengiriman] || ''}">${p.status_pengiriman}</span></td>
                <td class="py-3.5 px-4 text-right">
                    <div class="inline-flex items-center justify-end gap-2">
                        <select onchange="updateStatusPengiriman('${p.id_pengiriman}', this.value)" class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs bg-white font-medium">
                            <option value="Diproses" ${p.status_pengiriman === 'Diproses' ? 'selected' : ''}>Diproses</option>
                            <option value="Dalam Perjalanan" ${p.status_pengiriman === 'Dalam Perjalanan' ? 'selected' : ''}>Dalam Perjalanan</option>
                            <option value="Terkirim" ${p.status_pengiriman === 'Terkirim' ? 'selected' : ''}>Terkirim</option>
                        </select>
                        <button onclick="openPrintResiById('${p.id_pengiriman}')" title="Cetak Resi Pengiriman" class="px-3 py-1.5 bg-brand-navy hover:bg-brand-dark text-white rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 shadow-xs">
                            <i class="fa-solid fa-print"></i> Cetak Resi
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function renderMasterTables() {
    document.getElementById('supplier-tbody').innerHTML = db.tb_supplier.map(s => `
        <tr class="hover:bg-slate-50"><td class="py-3 px-3 font-mono text-xs font-bold text-brand-navy">${s.id_supplier}</td><td class="py-3 px-3 text-xs font-semibold text-slate-800">${s.nama_supplier}</td><td class="py-3 px-3 text-xs text-slate-600">${s.no_telp_supplier}</td><td class="py-3 px-3 text-xs text-slate-600">${s.alamat_supplier}</td></tr>
    `).join('');

    document.getElementById('gudang-tbody').innerHTML = db.tb_gudang.map(g => `
        <tr class="hover:bg-slate-50"><td class="py-3 px-3 font-mono text-xs font-bold text-brand-navy">${g.id_gudang}</td><td class="py-3 px-3 text-xs font-semibold text-slate-800">${g.nama_gudang}</td><td class="py-3 px-3 text-xs text-slate-600">${g.lokasi_gudang}</td></tr>
    `).join('');

    document.getElementById('pelanggan-tbody').innerHTML = db.tb_pelanggan.map(p => `
        <tr class="hover:bg-slate-50"><td class="py-3 px-3 font-mono text-xs font-bold text-brand-navy">${p.id_pelanggan}</td><td class="py-3 px-3 text-xs font-semibold text-slate-800">${p.nama_pelanggan}</td><td class="py-3 px-3 text-xs text-slate-600">${p.no_telp_pelanggan}</td><td class="py-3 px-3 text-xs text-slate-600">${p.alamat_tujuan}</td></tr>
    `).join('');

    document.getElementById('pengguna-tbody').innerHTML = db.tb_pengguna.map(u => `
        <tr class="hover:bg-slate-50"><td class="py-3 px-3 font-mono text-xs font-bold text-brand-navy">${u.id_pengguna}</td><td class="py-3 px-3 text-xs font-semibold text-slate-800">${u.nama_lengkap}</td><td class="py-3 px-3"><span class="px-2 py-0.5 bg-blue-50 text-brand-navy rounded text-[11px] font-medium">${u.jabatan}</span></td><td class="py-3 px-3 font-mono text-xs text-slate-600">${u.username}</td></tr>
    `).join('');
}

function populateSelectDropdowns() {
    const katOpts = db.tb_kategori.map(k => `<option value="${k.id_kategori}">${k.id_kategori} - ${k.nama_kategori}</option>`).join('');
    document.getElementById('barang-kategori').innerHTML = katOpts || `<option value="">-- Tambah Kategori Dulu --</option>`;
    document.getElementById('filter-kategori').innerHTML = `<option value="ALL">Semua Kategori</option>` + katOpts;

    const brgOpts = db.tb_barang.map(b => `<option value="${b.kode_barang}">${b.kode_barang} - ${b.nama_barang} (Stok: ${b.stok_saat_ini} ${b.satuan})</option>`).join('');
    document.getElementById('masuk-barang').innerHTML = brgOpts;
    document.getElementById('keluar-barang').innerHTML = brgOpts;
    updateAvailableStockHint();

    document.getElementById('masuk-supplier').innerHTML = db.tb_supplier.map(s => `<option value="${s.id_supplier}">${s.id_supplier} - ${s.nama_supplier}</option>`).join('');

    const gdgOpts = db.tb_gudang.map(g => `<option value="${g.id_gudang}">${g.id_gudang} - ${g.nama_gudang}</option>`).join('');
    document.getElementById('masuk-gudang').innerHTML = gdgOpts;
    document.getElementById('keluar-gudang').innerHTML = gdgOpts;

    document.getElementById('keluar-pelanggan').innerHTML = db.tb_pelanggan.map(p => `<option value="${p.id_pelanggan}">${p.id_pelanggan} - ${p.nama_pelanggan}</option>`).join('');

    const usrOpts = db.tb_pengguna.map(u => `<option value="${u.id_pengguna}">${u.id_pengguna} - ${u.nama_lengkap}</option>`).join('');
    document.getElementById('masuk-pengguna').innerHTML = usrOpts;
    document.getElementById('keluar-pengguna').innerHTML = usrOpts;

    if (currentSession.role === 'admin' && currentSession.userId) {
        document.getElementById('masuk-pengguna').value = currentSession.userId;
        document.getElementById('keluar-pengguna').value = currentSession.userId;
    }
}

function toggleModalKategori() {
    document.getElementById('box-tambah-kategori').classList.toggle('hidden');
    checkDuplicateId('kat-id', 'tb_kategori', 'id_kategori', 'err-kat-id');
}

async function handleAddKategori() {
    const id_kategori = document.getElementById('kat-id').value.trim().toUpperCase();
    const nama_kategori = document.getElementById('kat-nama').value.trim();
    if (!id_kategori || !nama_kategori) return showToast('Lengkapi ID dan Nama Kategori!', 'error');
    if (checkDuplicateId('kat-id', 'tb_kategori', 'id_kategori', 'err-kat-id')) {
        document.getElementById('kat-id').focus();
        return;
    }

    const res = await postToAPI('add_kategori', { id_kategori, nama_kategori });
    if (res.status === 'success') {
        document.getElementById('kat-id').value = '';
        document.getElementById('kat-nama').value = '';
        toggleModalKategori();
        await loadFromMySQL();
        showToast(`Kategori ${nama_kategori} tersimpan ke MySQL!`);
    } else showToast(res.message, 'error');
}

async function handleSaveBarang(e) {
    e.preventDefault();
    const mode = document.getElementById('barang-edit-mode').value;
    if (mode === 'add' && checkDuplicateId('barang-kode', 'tb_barang', 'kode_barang', 'err-barang-kode')) {
        document.getElementById('barang-kode').focus();
        return;
    }

    const payload = {
        mode,
        kode_barang: document.getElementById('barang-kode').value.trim().toUpperCase(),
        id_kategori: document.getElementById('barang-kategori').value,
        nama_barang: document.getElementById('barang-nama').value.trim(),
        satuan: document.getElementById('barang-satuan').value.trim(),
        stok_saat_ini: parseInt(document.getElementById('barang-stok').value, 10),
        stok_minimum: parseInt(document.getElementById('barang-min').value, 10)
    };

    const res = await postToAPI('save_barang', payload);
    if (res.status === 'success') {
        resetFormBarang();
        await loadFromMySQL();
        showToast(`Barang ${payload.kode_barang} berhasil disimpan ke MySQL!`);
    } else showToast(res.message, 'error');
}

function editBarang(kode) {
    const b = getBarang(kode);
    if (!b) return;
    document.getElementById('barang-edit-mode').value = 'edit';
    document.getElementById('barang-kode').value = b.kode_barang;
    document.getElementById('barang-kode').readOnly = true;
    document.getElementById('barang-kode').classList.add('bg-slate-100');
    checkDuplicateId('barang-kode', 'tb_barang', 'kode_barang', 'err-barang-kode');
    document.getElementById('barang-kategori').value = b.id_kategori;
    document.getElementById('barang-nama').value = b.nama_barang;
    document.getElementById('barang-satuan').value = b.satuan;
    document.getElementById('barang-stok').value = b.stok_saat_ini;
    document.getElementById('barang-min').value = b.stok_minimum;

    document.getElementById('form-barang-title').textContent = `Edit Barang (${b.kode_barang})`;
    document.getElementById('btn-submit-barang').innerHTML = `<i class="fa-solid fa-check mr-1.5"></i> Update Barang`;
    document.getElementById('btn-cancel-edit').classList.remove('hidden');
}

function resetFormBarang() {
    document.getElementById('form-barang').reset();
    document.getElementById('barang-edit-mode').value = 'add';
    document.getElementById('barang-kode').readOnly = false;
    document.getElementById('barang-kode').classList.remove('bg-slate-100');
    checkDuplicateId('barang-kode', 'tb_barang', 'kode_barang', 'err-barang-kode');
    document.getElementById('form-barang-title').textContent = 'Tambah Barang Baru';
    document.getElementById('btn-submit-barang').innerHTML = `<i class="fa-solid fa-save mr-1.5"></i> Simpan Barang`;
    document.getElementById('btn-cancel-edit').classList.add('hidden');
}

function quickRestock(kode) {
    switchTab('masuk');
    document.getElementById('masuk-barang').value = kode;
    document.getElementById('masuk-jumlah').focus();
    showToast(`Silakan masukkan jumlah restock untuk ${kode}`, 'info');
}

async function handleAddBarangMasuk(e) {
    e.preventDefault();
    const payload = {
        id_masuk: document.getElementById('masuk-id').value,
        tanggal_masuk: document.getElementById('masuk-tanggal').value,
        kode_barang: document.getElementById('masuk-barang').value,
        id_supplier: document.getElementById('masuk-supplier').value,
        id_gudang: document.getElementById('masuk-gudang').value,
        id_pengguna: document.getElementById('masuk-pengguna').value,
        jumlah_masuk: parseInt(document.getElementById('masuk-jumlah').value, 10)
    };

    const res = await postToAPI('add_masuk', payload);
    if (res.status === 'success') {
        document.getElementById('masuk-jumlah').value = '';
        await loadFromMySQL();
        showToast(`Transaksi ${payload.id_masuk} tersimpan & stok diperbarui!`);
    } else showToast(res.message, 'error');
}

function updateAvailableStockHint() {
    const kode = document.getElementById('keluar-barang').value;
    const brg = getBarang(kode);
    document.getElementById('keluar-stok-hint').textContent = brg
        ? `Stok tersedia saat ini: ${brg.stok_saat_ini} ${brg.satuan}`
        : 'Stok tersedia: -';
}

async function handleAddBarangKeluar(e) {
    e.preventDefault();
    const id_keluar = document.getElementById('keluar-id').value;
    const tanggal_keluar = document.getElementById('keluar-tanggal').value;
    const kode_barang = document.getElementById('keluar-barang').value;
    const jumlah_keluar = parseInt(document.getElementById('keluar-jumlah').value, 10);

    const brg = getBarang(kode_barang);
    if (!brg) return;
    if (jumlah_keluar > Number(brg.stok_saat_ini)) {
        return showToast(`Stok tidak mencukupi! Sisa stok ${brg.nama_barang} hanya ${brg.stok_saat_ini} ${brg.satuan}.`, 'error');
    }

    const nextPgrNum = String(db.tb_pengiriman.length + 1).padStart(2, '0');
    const id_pengiriman = `PGR${nextPgrNum}`;
    const no_resi = `RESI-${tanggal_keluar.replace(/-/g, '')}-${nextPgrNum}`;

    const payload = {
        id_keluar,
        tanggal_keluar,
        kode_barang,
        id_pelanggan: document.getElementById('keluar-pelanggan').value,
        id_gudang: document.getElementById('keluar-gudang').value,
        id_pengguna: document.getElementById('keluar-pengguna').value,
        jumlah_keluar,
        id_pengiriman,
        id_kurir: document.getElementById('keluar-kurir').value.trim() || 'KUR01',
        no_resi
    };

    const res = await postToAPI('add_keluar', payload);
    if (res.status === 'success') {
        document.getElementById('keluar-jumlah').value = '';
        await loadFromMySQL();
        showToast(`Barang keluar ${id_keluar} diproses & Resi ${no_resi} siap dicetak!`);
        openPrintResiById(id_pengiriman);
    } else showToast(res.message, 'error');
}

async function updateStatusPengiriman(id_pengiriman, status_pengiriman) {
    const res = await postToAPI('update_status', { id_pengiriman, status_pengiriman });
    if (res.status === 'success') {
        await loadFromMySQL();
        showToast(`Status pengiriman ${id_pengiriman} diubah menjadi "${status_pengiriman}".`);
    } else showToast(res.message, 'error');
}

async function handleAddSupplier(e) {
    e.preventDefault();
    if (checkDuplicateId('sup-id', 'tb_supplier', 'id_supplier', 'err-sup-id')) {
        document.getElementById('sup-id').focus();
        return;
    }
    const payload = {
        id_supplier: document.getElementById('sup-id').value.trim().toUpperCase(),
        nama_supplier: document.getElementById('sup-nama').value.trim(),
        no_telp_supplier: document.getElementById('sup-telp').value.trim(),
        alamat_supplier: document.getElementById('sup-alamat').value.trim()
    };
    const res = await postToAPI('add_supplier', payload);
    if (res.status === 'success') {
        e.target.reset();
        checkDuplicateId('sup-id', 'tb_supplier', 'id_supplier', 'err-sup-id');
        await loadFromMySQL();
        showToast(`Supplier ${payload.id_supplier} tersimpan ke MySQL!`);
    } else showToast(res.message, 'error');
}

async function handleAddGudang(e) {
    e.preventDefault();
    if (checkDuplicateId('gdg-id', 'tb_gudang', 'id_gudang', 'err-gdg-id')) {
        document.getElementById('gdg-id').focus();
        return;
    }
    const payload = {
        id_gudang: document.getElementById('gdg-id').value.trim().toUpperCase(),
        nama_gudang: document.getElementById('gdg-nama').value.trim(),
        lokasi_gudang: document.getElementById('gdg-lokasi').value.trim()
    };
    const res = await postToAPI('add_gudang', payload);
    if (res.status === 'success') {
        e.target.reset();
        checkDuplicateId('gdg-id', 'tb_gudang', 'id_gudang', 'err-gdg-id');
        await loadFromMySQL();
        showToast(`Gudang ${payload.id_gudang} tersimpan ke MySQL!`);
    } else showToast(res.message, 'error');
}

async function handleAddPelanggan(e) {
    e.preventDefault();
    if (checkDuplicateId('plg-id', 'tb_pelanggan', 'id_pelanggan', 'err-plg-id')) {
        document.getElementById('plg-id').focus();
        return;
    }
    const payload = {
        id_pelanggan: document.getElementById('plg-id').value.trim().toUpperCase(),
        nama_pelanggan: document.getElementById('plg-nama').value.trim(),
        no_telp_pelanggan: document.getElementById('plg-telp').value.trim(),
        alamat_tujuan: document.getElementById('plg-alamat').value.trim()
    };
    const res = await postToAPI('add_pelanggan', payload);
    if (res.status === 'success') {
        e.target.reset();
        checkDuplicateId('plg-id', 'tb_pelanggan', 'id_pelanggan', 'err-plg-id');
        await loadFromMySQL();
        showToast(`Pelanggan ${payload.id_pelanggan} tersimpan ke MySQL!`);
    } else showToast(res.message, 'error');
}

async function handleAddPengguna(e) {
    e.preventDefault();
    if (checkDuplicateId('usr-id', 'tb_pengguna', 'id_pengguna', 'err-usr-id')) {
        document.getElementById('usr-id').focus();
        return;
    }
    const payload = {
        id_pengguna: document.getElementById('usr-id').value.trim().toUpperCase(),
        nama_lengkap: document.getElementById('usr-nama').value.trim(),
        jabatan: document.getElementById('usr-jabatan').value,
        username: document.getElementById('usr-username').value.trim(),
        password: document.getElementById('usr-password').value
    };
    const res = await postToAPI('add_pengguna', payload);
    if (res.status === 'success') {
        e.target.reset();
        checkDuplicateId('usr-id', 'tb_pengguna', 'id_pengguna', 'err-usr-id');
        await loadFromMySQL();
        showToast(`Pengguna ${payload.id_pengguna} tersimpan ke MySQL!`);
    } else showToast(res.message, 'error');
}

function refreshAllUI() {
    populateSelectDropdowns();
    renderDashboard();
    renderBarangTable();
    renderTransaksiTables();
    renderPengirimanTable();
    renderMasterTables();
}

window.onload = async function() {
    updateRealtimeDateTime();
    setInterval(updateRealtimeDateTime, 1000);

    const today = getTodayLocalDateISO();
    const masukTgl = document.getElementById('masuk-tanggal');
    const keluarTgl = document.getElementById('keluar-tanggal');
    if (masukTgl) masukTgl.value = today;
    if (keluarTgl) keluarTgl.value = today;

    const isDashboardPage = Boolean(document.getElementById('app-view'));
    const isLandingPage = Boolean(document.getElementById('landing-view'));

    const logoutMsg = sessionStorage.getItem('silog_logout_toast');
    if (logoutMsg && isLandingPage) {
        sessionStorage.removeItem('silog_logout_toast');
        showToast(logoutMsg, 'info');
    }

    // Cek apakah admin masih memiliki sesi aktif di server PHP
    try {
        const sessionRes = await fetch('api.php?action=check_session').then(r => r.json());
        if (sessionRes.status === 'logged_in' && sessionRes.user) {
            if (isLandingPage) {
                window.location.href = 'dashboard.php';
            } else if (isDashboardPage) {
                await bukaDashboardAdmin(sessionRes.user);
            }
        } else if (isDashboardPage) {
            window.location.href = 'index.php';
        }
    } catch (err) {
        console.warn('Gagal mengecek sesi:', err);
    }
};