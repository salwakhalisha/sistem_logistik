<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SILOG - Sistem Informasi Logistik & Inventaris Gudang | PT. Chintaka Bumi Pertiwi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    },
                    colors: {
                        brand: {
                            navy: '#1F4E79',
                            dark: '#163859',
                            light: '#2B6CB0',
                            gold: '#D97706',
                            emerald: '#059669'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }

            #print-resi-area,
            #print-resi-area * {
                visibility: visible !important;
            }

            #print-resi-area {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 16px !important;
                background: #ffffff !important;
                box-shadow: none !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 font-sans antialiased overflow-x-hidden">

    <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2 pointer-events-none no-print"></div>

    <!-- ========================================================= -->
    <!-- MODAL PRATINJAU & CETAK RESI PENGIRIMAN (ADMIN / STAF)    -->
    <!-- ========================================================= -->
    <div id="modal-cetak-resi" class="fixed inset-0 z-50 hidden bg-slate-900/70 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-slate-200 overflow-hidden my-auto">
            <!-- Header Modal (Tidak ikut tercetak) -->
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between no-print">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-print text-amber-400"></i>
                    <h3 class="font-bold text-sm">Pratinjau Label / Resi Pengiriman</h3>
                </div>
                <button onclick="closeModalResi()" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Area Dokumen Resi yang Dicetak -->
            <div class="p-6 bg-slate-100/70">
                <div id="print-resi-area" class="bg-white border-2 border-slate-900 rounded-xl p-5 text-slate-900 shadow-sm">
                    <!-- Kop Perusahaan & Kurir -->
                    <div class="flex items-start justify-between border-b-2 border-slate-900 pb-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-lg bg-slate-900 text-white flex items-center justify-center font-bold text-lg">
                                <i class="fa-solid fa-boxes-stacked"></i>
                            </div>
                            <div>
                                <p class="font-extrabold text-base tracking-tight leading-none">SILOG LOGISTICS</p>
                                <p class="text-[11px] font-semibold text-slate-600 mt-0.5">PT. Chintaka Bumi Pertiwi</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span id="resi-print-kurir" class="inline-block px-2.5 py-1 bg-slate-900 text-white font-mono text-xs font-bold rounded">KUR01</span>
                            <p id="resi-print-id" class="text-[11px] font-mono text-slate-600 mt-1">ID: PGR01</p>
                        </div>
                    </div>

                    <!-- Nomor Resi & Barcode -->
                    <div class="py-3.5 border-b-2 border-dashed border-slate-400 text-center">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">NOMOR RESI PENGIRIMAN</p>
                        <p id="resi-print-nomor" class="font-mono text-xl sm:text-2xl font-extrabold tracking-wider text-slate-900 mt-0.5">RESI-20261213-01</p>
                        <div class="flex justify-center mt-1">
                            <svg id="resi-print-barcode" class="max-w-full h-auto"></svg>
                        </div>
                    </div>

                    <!-- Info Pengirim & Penerima -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-3.5 border-b border-slate-300 text-xs">
                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-200">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">PENGIRIM (GUDANG ASAL)</p>
                            <p id="resi-print-gudang-nama" class="font-bold text-slate-900">-</p>
                            <p id="resi-print-gudang-lokasi" class="text-[11px] text-slate-600 mt-0.5">-</p>
                            <p class="text-[11px] text-slate-500 mt-1.5">Tgl Kirim: <strong id="resi-print-tanggal" class="text-slate-800">-</strong></p>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-200">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">PENERIMA (TUJUAN)</p>
                            <p id="resi-print-penerima-nama" class="font-bold text-slate-900">-</p>
                            <p id="resi-print-penerima-telp" class="text-[11px] font-mono text-slate-700 mt-0.5">-</p>
                            <p id="resi-print-penerima-alamat" class="text-[11px] text-slate-600 mt-0.5">-</p>
                        </div>
                    </div>

                    <!-- Rincian Barang -->
                    <div class="py-3 border-b border-slate-300">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">RINCIAN ISI PAKET</p>
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-y border-slate-300 bg-slate-100 text-[10px] uppercase">
                                    <th class="py-1.5 px-2">Kode</th>
                                    <th class="py-1.5 px-2">Nama Barang</th>
                                    <th class="py-1.5 px-2 text-right">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="resi-print-kode-barang" class="py-2 px-2 font-mono font-bold">-</td>
                                    <td id="resi-print-nama-barang" class="py-2 px-2 font-semibold">-</td>
                                    <td id="resi-print-qty" class="py-2 px-2 text-right font-bold">-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Label -->
                    <div class="pt-3 flex items-center justify-between text-[10px] text-slate-500">
                        <div>
                            <p>Ref. Transaksi: <strong id="resi-print-id-keluar" class="font-mono text-slate-800">-</strong></p>
                            <p>Petugas Gudang: <strong id="resi-print-petugas" class="text-slate-800">-</strong></p>
                        </div>
                        <div class="text-right">
                            <p>Status: <strong id="resi-print-status" class="uppercase text-slate-900">-</strong></p>
                            <p>Dicetak: <span id="resi-print-waktu-cetak">-</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi Modal (Tidak ikut tercetak) -->
            <div class="px-6 py-4 bg-white border-t border-slate-200 flex items-center justify-end gap-3 no-print">
                <button type="button" onclick="closeModalResi()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                    Tutup
                </button>
                <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-brand-navy hover:bg-brand-dark text-white text-xs font-semibold shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- VIEW 2: DASHBOARD UTAMA ADMIN / STAF GUDANG               -->
    <!-- ========================================================= -->
    <div id="app-view">
        <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden backdrop-blur-sm transition-opacity"></div>

        <div class="flex min-h-screen">
            <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-72 bg-brand-navy text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col shadow-xl">
                <div class="p-6 border-b border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-brand-navy flex items-center justify-center font-bold text-xl shadow-md">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <div>
                            <h1 class="font-bold text-lg tracking-tight leading-none">SILOG <span class="text-amber-400">PRO</span></h1>
                            <p class="text-[11px] text-blue-200 mt-1">PT. Chintaka Bumi Pertiwi</p>
                        </div>
                    </div>
                    <button onclick="toggleSidebar()" class="lg:hidden text-blue-200 hover:text-white p-2">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <div class="px-6 py-4 bg-brand-dark/50 border-b border-white/10 flex items-center gap-3">
                    <div id="sidebar-avatar" class="w-9 h-9 rounded-full bg-amber-500 text-brand-navy flex items-center justify-center font-bold text-sm shrink-0">
                        SK
                    </div>
                    <div class="overflow-hidden">
                        <p id="sidebar-user-name" class="text-sm font-medium truncate">Admin</p>
                        <p id="sidebar-user-role" class="text-xs text-amber-300 flex items-center gap-1 truncate">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block shrink-0"></span> Kepala Gudang
                        </p>
                    </div>
                </div>

                <!-- MENU ADMIN / STAF -->
                <nav id="nav-admin-menu" class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto">
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-wider text-blue-300/80 mb-2">Menu Utama</p>
                    <button onclick="switchTab('dashboard')" id="nav-dashboard" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all bg-white/15 text-white shadow-sm">
                        <i class="fa-solid fa-chart-pie w-5 text-center text-amber-400"></i>
                        <span>Dashboard Utama</span>
                    </button>
                    <button onclick="switchTab('barang')" id="nav-barang" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all">
                        <i class="fa-solid fa-box-open w-5 text-center text-blue-300"></i>
                        <span>Barang & Kategori</span>
                    </button>

                    <p class="px-3 pt-4 text-[10px] font-semibold uppercase tracking-wider text-blue-300/80 mb-2">Operasional & Logistik</p>
                    <button onclick="switchTab('masuk')" id="nav-masuk" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all">
                        <i class="fa-solid fa-arrow-right-to-bracket w-5 text-center text-emerald-400"></i>
                        <span>Barang Masuk</span>
                    </button>
                    <button onclick="switchTab('keluar')" id="nav-keluar" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all">
                        <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center text-amber-400"></i>
                        <span>Barang Keluar</span>
                    </button>
                    <button onclick="switchTab('pengiriman')" id="nav-pengiriman" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all">
                        <i class="fa-solid fa-truck-fast w-5 text-center text-sky-300"></i>
                        <span>Manajemen & Cetak Resi</span>
                    </button>

                    <button onclick="switchTab('master')" id="nav-master" class="nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-all">
                        <i class="fa-solid fa-address-book w-5 text-center text-blue-300"></i>
                        <span>Data Master Relasi</span>
                    </button>
                </nav>

                <div class="p-4 border-t border-white/10 text-xs text-blue-200/80 space-y-2">
                    <button onclick="loadFromMySQL(true)" class="w-full py-2 px-3 bg-white/10 hover:bg-emerald-600/80 text-white rounded-lg text-xs font-medium transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-rotate"></i> Refresh Data MySQL
                    </button>
                    <button onclick="logoutToLanding()" class="w-full py-2 px-3 bg-rose-600/80 hover:bg-rose-600 text-white rounded-lg text-xs font-medium transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout / Keluar
                    </button>
                </div>
            </aside>

            <div class="flex-1 lg:pl-72 flex flex-col min-w-0">
                <header class="sticky top-0 z-20 bg-white/90 backdrop-blur-md border-b border-slate-200 px-4 sm:px-8 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button onclick="toggleSidebar()" class="lg:hidden p-2.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <div>
                            <h2 id="page-title" class="text-lg sm:text-xl font-bold text-slate-800">Dashboard Utama</h2>
                            <p id="page-subtitle" class="text-xs text-slate-500 hidden sm:block">Ringkasan inventaris, mutasi stok, dan status logistik terkini</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span id="db-status-badge" class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            MySQL 3NF Terhubung
                        </span>
                        <div class="text-right">
                            <p id="realtime-date" class="text-xs font-semibold text-slate-700">Memuat tanggal...</p>
                            <p class="text-[11px] text-slate-500 flex items-center justify-end gap-1.5">
                                <span id="realtime-clock" class="font-mono font-semibold text-brand-navy">--:--:--</span>
                                <span>• Universitas Malikussaleh</span>
                            </p>
                        </div>
                    </div>
                </header>

                <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto space-y-6">

                    <!-- TAB 1: DASHBOARD UTAMA -->
                    <section id="tab-dashboard" class="tab-content hidden space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">
                            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Jenis Barang</p>
                                        <h3 id="stat-total-jenis" class="text-2xl sm:text-3xl font-bold text-brand-navy mt-1">0</h3>
                                    </div>
                                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-brand-navy flex items-center justify-center text-xl">
                                        <i class="fa-solid fa-boxes-stacked"></i>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-500 mt-3"><span class="text-emerald-600 font-semibold" id="stat-total-kategori">0 Kategori</span> terdaftar</p>
                            </div>

                            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Unit Stok</p>
                                        <h3 id="stat-total-stok" class="text-2xl sm:text-3xl font-bold text-emerald-700 mt-1">0</h3>
                                    </div>
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                                        <i class="fa-solid fa-warehouse"></i>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-500 mt-3">Akumulasi di <span class="font-semibold text-slate-700" id="stat-total-gudang">0 Gudang</span></p>
                            </div>

                            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Peringatan Stok Min.</p>
                                        <h3 id="stat-stok-kritis" class="text-2xl sm:text-3xl font-bold text-rose-600 mt-1">0</h3>
                                    </div>
                                    <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-500 mt-3">Item di bawah batas minimum</p>
                            </div>

                            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Pengiriman Aktif</p>
                                        <h3 id="stat-pengiriman-aktif" class="text-2xl sm:text-3xl font-bold text-amber-600 mt-1">0</h3>
                                    </div>
                                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                                        <i class="fa-solid fa-truck-moving"></i>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-500 mt-3">Diproses / Dalam Perjalanan</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <h3 class="font-bold text-slate-800">Ringkasan Mutasi Barang per Item</h3>
                                            <p class="text-xs text-slate-500">Perbandingan volume Barang Masuk vs Barang Keluar</p>
                                        </div>
                                        <div class="flex items-center gap-3 text-xs">
                                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-emerald-500 inline-block"></span> Masuk</span>
                                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-amber-500 inline-block"></span> Keluar</span>
                                        </div>
                                    </div>
                                    <div id="mutation-chart-container" class="space-y-4 mt-4"></div>
                                </div>
                                <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                                    <span>Total Masuk: <strong id="summary-total-masuk" class="text-emerald-700">0 Unit</strong></span>
                                    <span>Total Keluar: <strong id="summary-total-keluar" class="text-amber-700">0 Unit</strong></span>
                                </div>
                            </div>

                            <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col">
                                <div class="mb-4">
                                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                                        <i class="fa-solid fa-bell text-rose-500"></i> Peringatan Stok Minimum
                                    </h3>
                                    <p class="text-xs text-slate-500">Barang yang memerlukan pengadaan ulang</p>
                                </div>
                                <div class="flex-1 overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase">
                                                <th class="py-2.5">Barang</th>
                                                <th class="py-2.5 text-center">Stok</th>
                                                <th class="py-2.5 text-center">Min</th>
                                                <th class="py-2.5 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="low-stock-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="font-bold text-slate-800">Aktivitas Mutasi Terakhir</h3>
                                    <p class="text-xs text-slate-500">Gabungan log transaksi masuk & keluar terbaru di gudang</p>
                                </div>
                                <div class="flex gap-2">
                                    <button onclick="switchTab('masuk')" class="px-3 py-1.5 text-xs font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg transition">+ Barang Masuk</button>
                                    <button onclick="switchTab('keluar')" class="px-3 py-1.5 text-xs font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 rounded-lg transition">+ Barang Keluar</button>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50 border-y border-slate-200 text-[11px] font-semibold text-slate-500 uppercase">
                                            <th class="py-3 px-4">ID Transaksi</th>
                                            <th class="py-3 px-4">Jenis</th>
                                            <th class="py-3 px-4">Tanggal</th>
                                            <th class="py-3 px-4">Barang</th>
                                            <th class="py-3 px-4">Jumlah</th>
                                            <th class="py-3 px-4">Gudang</th>
                                            <th class="py-3 px-4">Petugas</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recent-activity-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                                </table>
                            </div>
                        </div>
                    </section>

                    <!-- TAB 2: DATA MASTER BARANG & KATEGORI -->
                    <section id="tab-barang" class="tab-content hidden space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm h-fit">
                                <h3 id="form-barang-title" class="font-bold text-slate-800 text-base mb-1">Tambah Barang Baru</h3>
                                <form id="form-barang" onsubmit="handleSaveBarang(event)" class="space-y-4">
                                    <input type="hidden" id="barang-edit-mode" value="add">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Barang</label>
                                        <input type="text" id="barang-kode" oninput="checkDuplicateId('barang-kode', 'tb_barang', 'kode_barang', 'err-barang-kode')" required placeholder="Contoh: BRG01" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm uppercase">
                                        <p id="err-barang-kode" class="hidden text-[11px] text-rose-600 font-medium mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation"></i> ID telah digunakan</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                                        <div class="flex gap-2">
                                            <select id="barang-kategori" required class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white"></select>
                                            <button type="button" onclick="toggleModalKategori()" title="Tambah Kategori Baru" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-medium">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang</label>
                                        <input type="text" id="barang-nama" required placeholder="Contoh: Kertas HVS A4 80gr" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                                    </div>
                                    <div class="grid grid-cols-3 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan</label>
                                            <input type="text" id="barang-satuan" required placeholder="Rim/Box" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Stok Awal</label>
                                            <input type="number" id="barang-stok" required min="0" value="0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Stok Min</label>
                                            <input type="number" id="barang-min" required min="1" value="10" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                                        </div>
                                    </div>
                                    <div class="pt-2 flex gap-2">
                                        <button type="submit" id="btn-submit-barang" class="flex-1 py-2.5 px-4 bg-brand-navy hover:bg-brand-dark text-white font-semibold rounded-xl text-sm">
                                            <i class="fa-solid fa-save mr-1.5"></i> Simpan Barang
                                        </button>
                                        <button type="button" id="btn-cancel-edit" onclick="resetFormBarang()" class="hidden py-2.5 px-4 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold rounded-xl text-sm">
                                            Batal
                                        </button>
                                    </div>
                                </form>

                                <div id="box-tambah-kategori" class="hidden mt-5 pt-5 border-t border-slate-200 bg-slate-50 p-4 rounded-xl">
                                    <h4 class="text-xs font-bold text-brand-navy uppercase mb-2">Tambah Kategori Baru</h4>
                                    <div class="space-y-2">
                                        <div>
                                            <input type="text" id="kat-id" oninput="checkDuplicateId('kat-id', 'tb_kategori', 'id_kategori', 'err-kat-id')" placeholder="ID Kategori (cth: KAT01)" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs uppercase bg-white">
                                            <p id="err-kat-id" class="hidden text-[11px] text-rose-600 font-medium mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation"></i> ID telah digunakan</p>
                                        </div>
                                        <input type="text" id="kat-nama" placeholder="Nama Kategori (cth: Alat Tulis Kantor)" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs bg-white">
                                        <div class="flex gap-2">
                                            <button type="button" onclick="handleAddKategori()" class="flex-1 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-medium">Simpan Kategori</button>
                                            <button type="button" onclick="toggleModalKategori()" class="py-1.5 px-3 bg-slate-200 text-slate-700 rounded-lg text-xs">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                                    <div>
                                        <h3 class="font-bold text-slate-800 text-base">Daftar Inventaris Barang</h3>

                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <input type="text" id="search-barang" onkeyup="renderBarangTable()" placeholder="Cari kode / nama..." class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs">
                                        <select id="filter-kategori" onchange="renderBarangTable()" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs bg-white">
                                            <option value="ALL">Semua Kategori</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-slate-50 border-y border-slate-200 text-[11px] font-semibold text-slate-500 uppercase">
                                                <th class="py-3 px-3">Kode</th>
                                                <th class="py-3 px-3">Nama Barang</th>
                                                <th class="py-3 px-3">Kategori</th>
                                                <th class="py-3 px-3 text-center">Stok Saat Ini</th>
                                                <th class="py-3 px-3 text-center">Min</th>
                                                <th class="py-3 px-3">Status</th>
                                                <th class="py-3 px-3 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="barang-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- TAB 3: TRANSAKSI BARANG MASUK -->
                    <section id="tab-masuk" class="tab-content hidden space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm h-fit">
                                <div class="flex items-center gap-2.5 mb-1">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center"><i class="fa-solid fa-arrow-down"></i></span>
                                    <h3 class="font-bold text-slate-800 text-base">Input Barang Masuk</h3>
                                </div>

                                <form onsubmit="handleAddBarangMasuk(event)" class="space-y-4">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">ID Masuk</label>
                                            <input type="text" id="masuk-id" readonly class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-slate-600 text-sm font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Masuk </label>
                                            <input type="date" id="masuk-tanggal" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Barang </label>
                                        <select id="masuk-barang" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white"></select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Supplier Pemasok </label>
                                        <select id="masuk-supplier" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white"></select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Gudang Tujuan </label>
                                        <select id="masuk-gudang" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white"></select>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Petugas </label>
                                            <select id="masuk-pengguna" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm bg-white"></select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Masuk </label>
                                            <input type="number" id="masuk-jumlah" required min="1" placeholder="0" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                                        </div>
                                    </div>
                                    <button type="submit" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl text-sm flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-circle-plus"></i> Catat Barang Masuk
                                    </button>
                                </form>
                            </div>

                            <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                                <div class="flex items-center justify-between mb-5">
                                    <div>
                                        <h3 class="font-bold text-slate-800 text-base">Riwayat Transaksi Barang Masuk</h3>
                                    </div>
                                    <span id="badge-count-masuk" class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-200">0 Transaksi</span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-slate-50 border-y border-slate-200 text-[11px] font-semibold text-slate-500 uppercase">
                                                <th class="py-3 px-3">ID Masuk</th>
                                                <th class="py-3 px-3">Tanggal</th>
                                                <th class="py-3 px-3">Barang</th>
                                                <th class="py-3 px-3">Supplier</th>
                                                <th class="py-3 px-3">Gudang</th>
                                                <th class="py-3 px-3">Petugas</th>
                                                <th class="py-3 px-3 text-right">Jumlah</th>
                                            </tr>
                                        </thead>
                                        <tbody id="masuk-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- TAB 4: TRANSAKSI BARANG KELUAR -->
                    <section id="tab-keluar" class="tab-content hidden space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm h-fit">
                                <div class="flex items-center gap-2.5 mb-1">
                                    <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center"><i class="fa-solid fa-arrow-up"></i></span>
                                    <h3 class="font-bold text-slate-800 text-base">Input Barang Keluar</h3>
                                </div>
                                <p class="text-xs text-slate-500 mb-5">Memvalidasi stok tersedia & membuat resi pengiriman otomatis</p>

                                <form onsubmit="handleAddBarangKeluar(event)" class="space-y-4">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">ID Keluar</label>
                                            <input type="text" id="keluar-id" readonly class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-slate-600 text-sm font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Keluar </label>
                                            <input type="date" id="keluar-tanggal" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Barang </label>
                                        <select id="keluar-barang" onchange="updateAvailableStockHint()" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white"></select>
                                        <p id="keluar-stok-hint" class="text-[11px] text-brand-navy font-medium mt-1">Stok tersedia: -</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pelanggan Tujuan </label>
                                        <select id="keluar-pelanggan" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white"></select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Gudang Asal </label>
                                        <select id="keluar-gudang" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white"></select>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Petugas </label>
                                            <select id="keluar-pengguna" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm bg-white"></select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Keluar </label>
                                            <input type="number" id="keluar-jumlah" required min="1" placeholder="0" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                                        <p class="text-[11px] font-bold text-slate-600 uppercase">Info Pengiriman </p>
                                        <div>
                                            <label class="block text-[11px] text-slate-600 mb-1">ID Kurir </label>
                                            <input type="text" id="keluar-kurir" required value="KUR01" maxlength="15" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs bg-white">
                                        </div>
                                    </div>
                                    <button type="submit" class="w-full py-3 px-4 bg-brand-navy hover:bg-brand-dark text-white font-semibold rounded-xl text-sm flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-paper-plane"></i> Proses & Buat Resi
                                    </button>
                                </form>
                            </div>

                            <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                                <div class="flex items-center justify-between mb-5">
                                    <div>
                                        <h3 class="font-bold text-slate-800 text-base">Riwayat Transaksi Barang Keluar</h3>
                                    </div>
                                    <span id="badge-count-keluar" class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold border border-amber-200">0 Transaksi</span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-slate-50 border-y border-slate-200 text-[11px] font-semibold text-slate-500 uppercase">
                                                <th class="py-3 px-3">ID Keluar</th>
                                                <th class="py-3 px-3">Tanggal</th>
                                                <th class="py-3 px-3">Barang</th>
                                                <th class="py-3 px-3">Pelanggan</th>
                                                <th class="py-3 px-3">Gudang</th>
                                                <th class="py-3 px-3 text-right">Jumlah</th>
                                                <th class="py-3 px-3 text-right">Resi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="keluar-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- TAB 5: MANAJEMEN PENGIRIMAN & CETAK RESI -->
                    <section id="tab-pengiriman" class="tab-content hidden space-y-6">
                        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                                <div>
                                    <h3 class="font-bold text-slate-800 text-base">Manajemen Pengiriman & Cetak Resi</h3>
                                    <p class="text-xs text-slate-500"> Perbarui status distribusi atau cetak label pengiriman</p>
                                </div>
                                <select id="filter-status-kirim" onchange="renderPengirimanTable()" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs bg-white font-medium">
                                    <option value="ALL">Semua Status Pengiriman</option>
                                    <option value="Diproses">Diproses</option>
                                    <option value="Dalam Perjalanan">Dalam Perjalanan</option>
                                    <option value="Terkirim">Terkirim</option>
                                </select>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50 border-y border-slate-200 text-[11px] font-semibold text-slate-500 uppercase">
                                            <th class="py-3.5 px-4">ID Pengiriman</th>
                                            <th class="py-3.5 px-4">ID Keluar</th>
                                            <th class="py-3.5 px-4">Detail Barang & Pelanggan</th>
                                            <th class="py-3.5 px-4">Kurir & No. Resi</th>
                                            <th class="py-3.5 px-4">Tgl Kirim</th>
                                            <th class="py-3.5 px-4">Status Saat Ini</th>
                                            <th class="py-3.5 px-4 text-right">Ubah Status & Cetak</th>
                                        </tr>
                                    </thead>
                                    <tbody id="pengiriman-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                                </table>
                            </div>
                        </div>
                    </section>

                    <!-- TAB 6: DATA MASTER RELASI -->
                    <section id="tab-master" class="tab-content hidden space-y-6">
                        <div class="bg-white p-2 rounded-2xl border border-slate-200/80 shadow-sm inline-flex flex-wrap gap-1">
                            <button onclick="switchMasterSubtab('supplier')" id="subnav-supplier" class="subnav-btn px-4 py-2 rounded-xl text-xs font-semibold bg-brand-navy text-white transition">
                                <i class="fa-solid fa-truck-field mr-1.5"></i> Supplier
                            </button>
                            <button onclick="switchMasterSubtab('gudang')" id="subnav-gudang" class="subnav-btn px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                                <i class="fa-solid fa-warehouse mr-1.5"></i> Gudang
                            </button>
                            <button onclick="switchMasterSubtab('pelanggan')" id="subnav-pelanggan" class="subnav-btn px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                                <i class="fa-solid fa-building-user mr-1.5"></i> Pelanggan
                            </button>
                            <button onclick="switchMasterSubtab('pengguna')" id="subnav-pengguna" class="subnav-btn px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                                <i class="fa-solid fa-users-gear mr-1.5"></i> Pengguna
                            </button>
                        </div>

                        <!-- Subtab: Supplier -->
                        <div id="master-supplier" class="master-panel grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm h-fit">
                                <h3 class="font-bold text-slate-800 text-base mb-4">Tambah Supplier Baru</h3>
                                <form onsubmit="handleAddSupplier(event)" class="space-y-3.5">
                                    <div>
                                        <input type="text" id="sup-id" oninput="checkDuplicateId('sup-id', 'tb_supplier', 'id_supplier', 'err-sup-id')" required placeholder="ID Supplier (cth: SUP01)" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm uppercase">
                                        <p id="err-sup-id" class="hidden text-[11px] text-rose-600 font-medium mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation"></i> ID telah digunakan</p>
                                    </div>
                                    <input type="text" id="sup-nama" required placeholder="Nama Supplier" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                                    <input type="text" id="sup-telp" required placeholder="No. Telepon" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                                    <textarea id="sup-alamat" required rows="2" placeholder="Alamat Supplier" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                                    <button type="submit" class="w-full py-2.5 bg-brand-navy text-white font-semibold rounded-xl text-sm">Simpan Supplier</button>
                                </form>
                            </div>
                            <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                                <h3 class="font-bold text-slate-800 text-base mb-4">Daftar Pemasok</h3>
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50 border-y border-slate-200 text-[11px] font-semibold text-slate-500 uppercase">
                                            <th class="py-3 px-3">ID</th>
                                            <th class="py-3 px-3">Nama Supplier</th>
                                            <th class="py-3 px-3">No. Telepon</th>
                                            <th class="py-3 px-3">Alamat</th>
                                        </tr>
                                    </thead>
                                    <tbody id="supplier-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Subtab: Gudang -->
                        <div id="master-gudang" class="master-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm h-fit">
                                <h3 class="font-bold text-slate-800 text-base mb-4">Tambah Lokasi Gudang</h3>
                                <form onsubmit="handleAddGudang(event)" class="space-y-3.5">
                                    <div>
                                        <input type="text" id="gdg-id" oninput="checkDuplicateId('gdg-id', 'tb_gudang', 'id_gudang', 'err-gdg-id')" required placeholder="ID Gudang (cth: GDG01)" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm uppercase">
                                        <p id="err-gdg-id" class="hidden text-[11px] text-rose-600 font-medium mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation"></i> ID telah digunakan</p>
                                    </div>
                                    <input type="text" id="gdg-nama" required placeholder="Nama Gudang" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                                    <textarea id="gdg-lokasi" required rows="2" placeholder="Lokasi Fisik Gudang" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                                    <button type="submit" class="w-full py-2.5 bg-brand-navy text-white font-semibold rounded-xl text-sm">Simpan Gudang</button>
                                </form>
                            </div>
                            <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                                <h3 class="font-bold text-slate-800 text-base mb-4">Daftar Unit Gudang</h3>
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50 border-y border-slate-200 text-[11px] font-semibold text-slate-500 uppercase">
                                            <th class="py-3 px-3">ID Gudang</th>
                                            <th class="py-3 px-3">Nama Gudang</th>
                                            <th class="py-3 px-3">Lokasi Fisik</th>
                                        </tr>
                                    </thead>
                                    <tbody id="gudang-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Subtab: Pelanggan -->
                        <div id="master-pelanggan" class="master-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm h-fit">
                                <h3 class="font-bold text-slate-800 text-base mb-4">Tambah Pelanggan Baru</h3>
                                <form onsubmit="handleAddPelanggan(event)" class="space-y-3.5">
                                    <div>
                                        <input type="text" id="plg-id" oninput="checkDuplicateId('plg-id', 'tb_pelanggan', 'id_pelanggan', 'err-plg-id')" required placeholder="ID Pelanggan (cth: PLG01)" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm uppercase">
                                        <p id="err-plg-id" class="hidden text-[11px] text-rose-600 font-medium mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation"></i> ID telah digunakan</p>
                                    </div>
                                    <input type="text" id="plg-nama" required placeholder="Nama Pelanggan" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                                    <input type="text" id="plg-telp" required placeholder="No. Telepon" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                                    <textarea id="plg-alamat" required rows="2" placeholder="Alamat Tujuan" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                                    <button type="submit" class="w-full py-2.5 bg-brand-navy text-white font-semibold rounded-xl text-sm">Simpan Pelanggan</button>
                                </form>
                            </div>
                            <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                                <h3 class="font-bold text-slate-800 text-base mb-4">Daftar Pelanggan</h3>
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50 border-y border-slate-200 text-[11px] font-semibold text-slate-500 uppercase">
                                            <th class="py-3 px-3">ID</th>
                                            <th class="py-3 px-3">Nama Pelanggan</th>
                                            <th class="py-3 px-3">No. Telepon</th>
                                            <th class="py-3 px-3">Alamat Tujuan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="pelanggan-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Subtab: Pengguna -->
                        <div id="master-pengguna" class="master-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm h-fit">
                                <h3 class="font-bold text-slate-800 text-base mb-4">Tambah Pengguna / Staff</h3>
                                <form onsubmit="handleAddPengguna(event)" class="space-y-3.5">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">ID Pengguna </label>
                                        <input type="text" id="usr-id" oninput="checkDuplicateId('usr-id', 'tb_pengguna', 'id_pengguna', 'err-usr-id')" required placeholder="USR01" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm uppercase">
                                        <p id="err-usr-id" class="hidden text-[11px] text-rose-600 font-medium mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation"></i> ID telah digunakan</p>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap </label>
                                        <input type="text" id="usr-nama" required placeholder="Nama Lengkap" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan </label>
                                        <select id="usr-jabatan" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                                            <option value="Kepala Gudang">Kepala Gudang</option>
                                            <option value="Staff Logistik">Staff Logistik</option>
                                            <option value="Admin Inventaris">Admin Inventaris</option>
                                            <option value="Operator Pengiriman">Operator Pengiriman</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Username </label>
                                        <input type="text" id="usr-username" required placeholder="username_staff" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Password </label>
                                        <input type="password" id="usr-password" required placeholder="Masukkan password" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                                    </div>
                                    <button type="submit" class="w-full py-2.5 bg-brand-navy hover:bg-brand-dark text-white font-semibold rounded-xl text-sm">Simpan Pengguna</button>
                                </form>
                            </div>
                            <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
                                <h3 class="font-bold text-slate-800 text-base mb-4">Daftar Pengguna Sistem </h3>
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50 border-y border-slate-200 text-[11px] font-semibold text-slate-500 uppercase">
                                            <th class="py-3 px-3">ID</th>
                                            <th class="py-3 px-3">Nama Lengkap</th>
                                            <th class="py-3 px-3">Jabatan</th>
                                            <th class="py-3 px-3">Username</th>
                                        </tr>
                                    </thead>
                                    <tbody id="pengguna-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                                </table>
                            </div>
                        </div>
                    </section>

                </main>
            </div>
        </div>
    </div>

    <script src="app.js?v=4"></script>
</body>
</html>