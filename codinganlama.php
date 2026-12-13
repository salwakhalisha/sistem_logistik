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
    <!-- VIEW 1: LANDING PAGE (CEK RESI PELANGGAN & LOGIN ADMIN)   -->
    <!-- ========================================================= -->
    <div id="landing-view" class="min-h-screen flex flex-col justify-between bg-gradient-to-br from-slate-900 via-brand-navy to-brand-dark text-white">
        <header class="max-w-7xl w-full mx-auto px-6 py-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-amber-500 text-brand-navy flex items-center justify-center font-bold text-xl shadow-lg">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <h1 class="font-bold text-xl tracking-tight leading-none">SILOG <span class="text-amber-400">PRO</span></h1>
                    <p class="text-xs text-blue-200 mt-1">PT. Chintaka Bumi Pertiwi</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="hidden sm:block text-right">
                    <p id="landing-realtime-date" class="text-xs font-semibold text-white">Memuat tanggal...</p>
                    <p id="landing-realtime-clock" class="text-[11px] font-mono text-amber-300">--:--:-- WIB</p>
                </div>
                <span id="landing-db-status" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-medium border border-emerald-400/30">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Portal Siap
                </span>
            </div>
        </header>

        <main class="max-w-6xl w-full mx-auto px-6 py-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-400/30 text-xs font-semibold">
                    Sistem Informasi Logistik & Inventaris Terintegrasi
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold mt-4 tracking-tight leading-tight">
                    Portal Logistik & Pelacakan <span class="text-amber-400">SILOG</span>
                </h2>
                <p class="text-sm sm:text-base text-blue-100/90 mt-3">
                    Pelanggan dapat melacak status paket secara langsung menggunakan Nomor Resi tanpa perlu login.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- KOLOM KIRI (7 KOLOM): PELACAKAN RESI PELANGGAN -->
                <div class="lg:col-span-7 bg-white text-slate-800 rounded-3xl p-7 sm:p-8 shadow-2xl border border-white/20">
                    <div class="flex items-center gap-3.5 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-magnifying-glass-location"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md">Layanan Pelanggan</span>
                            <h3 class="text-xl font-bold text-slate-900 mt-1">Lacak Pesanan & Pengiriman</h3>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Masukkan <strong>Nomor Resi</strong> yang tertera pada bukti pengiriman Anda untuk melihat detail barang dan posisi status paket secara real-time.
                    </p>

                    <form onsubmit="handleTrackResi(event)" class="mt-5 flex flex-col sm:flex-row gap-2.5">
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <i class="fa-solid fa-barcode"></i>
                            </span>
                            <input type="text" id="input-cek-resi" required class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 text-sm font-mono uppercase bg-slate-50 focus:bg-white focus:ring-2 focus:ring-emerald-600 outline-none">
                        </div>
                        <button type="submit" id="btn-cek-resi" class="py-3 px-6 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl text-sm shadow-md transition flex items-center justify-center gap-2 shrink-0">
                            <i class="fa-solid fa-search"></i>
                            <span>Lacak Resi</span>
                        </button>
                    </form>

                    <!-- HASIL PELACAKAN RESI -->
                    <div id="tracking-result-box" class="hidden mt-6 pt-6 border-t border-slate-200 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                            <div>
                                <p class="text-[11px] text-slate-500 uppercase font-semibold">Nomor Resi</p>
                                <p id="trk-no-resi" class="font-mono text-base font-extrabold text-brand-navy">-</p>
                            </div>
                            <span id="trk-status-badge" class="px-3.5 py-1.5 rounded-full text-xs font-bold border">-</span>
                        </div>

                        <!-- Progress Bar Status Pengiriman -->
                        <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
                            <div id="step-diproses" class="p-2.5 rounded-xl border bg-slate-50 text-slate-400 font-semibold">
                                <i class="fa-solid fa-box-open block text-sm mb-1"></i>
                                1. Diproses
                            </div>
                            <div id="step-perjalanan" class="p-2.5 rounded-xl border bg-slate-50 text-slate-400 font-semibold">
                                <i class="fa-solid fa-truck-fast block text-sm mb-1"></i>
                                2. Dalam Perjalanan
                            </div>
                            <div id="step-terkirim" class="p-2.5 rounded-xl border bg-slate-50 text-slate-400 font-semibold">
                                <i class="fa-solid fa-circle-check block text-sm mb-1"></i>
                                3. Terkirim
                            </div>
                        </div>

                        <!-- Detail Barang & Rute -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="p-3.5 rounded-xl bg-blue-50/60 border border-blue-100">
                                <p class="text-[10px] font-bold uppercase text-brand-navy mb-1">Detail Pesanan</p>
                                <p id="trk-barang" class="font-bold text-slate-800 text-sm">-</p>
                                <p class="text-slate-600 mt-1">Jumlah: <strong id="trk-jumlah">-</strong></p>
                                <p class="text-slate-600">Kurir: <strong id="trk-kurir">-</strong> • Tgl Kirim: <strong id="trk-tanggal">-</strong></p>
                            </div>
                            <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-100">
                                <p class="text-[10px] font-bold uppercase text-emerald-800 mb-1">Rute Pengiriman</p>
                                <p class="text-slate-600">Dari: <strong id="trk-gudang" class="text-slate-800">-</strong></p>
                                <p class="text-slate-600 mt-1">Penerima: <strong id="trk-penerima" class="text-slate-800">-</strong></p>
                                <p id="trk-alamat" class="text-[11px] text-slate-500 mt-0.5">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- PESAN JIKA RESI TIDAK DITEMUKAN -->
                    <div id="tracking-error-box" class="hidden mt-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-lg shrink-0"></i>
                        <p id="tracking-error-text">Nomor resi tidak ditemukan.</p>
                    </div>
                </div>

                <!-- KOLOM KANAN (5 KOLOM): LOGIN ADMIN / STAF GUDANG -->
                <div class="lg:col-span-5 bg-white text-slate-800 rounded-3xl p-7 sm:p-8 shadow-2xl border border-white/20">
                    <div class="flex items-center gap-3.5 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-brand-navy flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-brand-light bg-blue-50 px-2.5 py-0.5 rounded-md">Akses Internal</span>
                            <h3 class="text-xl font-bold text-slate-900 mt-1">Login Admin / Staf</h3>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Masuk menggunakan akun petugas untuk mengelola stok gudang & mencetak resi pengiriman.
                    </p>

                    <form onsubmit="loginAsAdmin(event)" class="mt-5 space-y-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                            <input type="text" id="login-admin-username" required placeholder="Masukkan username" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-brand-navy outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                            <div class="relative">
                                <input type="password" id="login-admin-password" required placeholder="Masukkan password" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-slate-50 focus:bg-white focus:ring-2 focus:ring-brand-navy outline-none pr-10">
                                <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-600">
                                    <i id="eye-icon" class="fa-solid fa-eye text-xs"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" id="btn-login-admin" class="mt-2 w-full py-3 px-5 bg-brand-navy hover:bg-brand-dark text-white font-semibold rounded-xl text-sm shadow-md transition flex items-center justify-center gap-2">
                            <span>Masuk Dashboard Admin</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </main>

        <footer class="max-w-7xl w-full mx-auto px-6 py-5 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-xs text-blue-200/80 gap-2">
            <p>Kelompok 6 • Kelas A3 • Sistem Basis Data — Universitas Malikussaleh</p>
            <p>PT. Chintaka Bumi Pertiwi © <span id="footer-year">2026</span></p>
        </footer>
    </div>

    <!-- ========================================================= -->
    <!-- VIEW 2: DASHBOARD UTAMA ADMIN / STAF GUDANG               -->
    <!-- ========================================================= -->
    <div id="app-view" class="hidden">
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

    <script>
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

        let currentSession = {
            role: null,
            userId: null
        };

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
            if (inputId === 'barang-kode' && document.getElementById('barang-edit-mode').value === 'edit') {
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
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                return await res.json();
            } catch (err) {
                return {
                    status: 'error',
                    message: err.message
                };
            }
        }

        async function loginAsAdmin(e) {
            if (e) e.preventDefault();
            const username = document.getElementById('login-admin-username').value.trim();
            const password = document.getElementById('login-admin-password').value;
            const btn = document.getElementById('btn-login-admin');

            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Memverifikasi...`;

            const res = await postToAPI('login_admin', {
                username,
                password
            });

            btn.disabled = false;
            btn.innerHTML = `<span>Masuk Dashboard Admin</span> <i class="fa-solid fa-arrow-right"></i>`;

            if (res.status !== 'success') {
                return showToast(res.message || 'Username atau password salah!', 'error');
            }

            document.getElementById('login-admin-password').value = '';
            await bukaDashboardAdmin(res.user);
            showToast(`Selamat datang, ${res.user.nama_lengkap}!`);
        }

        async function bukaDashboardAdmin(usr) {
            currentSession = {
                role: 'admin',
                userId: usr.id_pengguna
            };

            document.getElementById('sidebar-user-name').textContent = usr.nama_lengkap;
            document.getElementById('sidebar-user-role').innerHTML = `<span class="w-2 h-2 rounded-full bg-emerald-400 inline-block shrink-0"></span> ${usr.jabatan} (${usr.id_pengguna})`;
            document.getElementById('sidebar-avatar').textContent = usr.nama_lengkap.substring(0, 2).toUpperCase();

            await loadFromMySQL();

            document.getElementById('masuk-pengguna').value = usr.id_pengguna;
            document.getElementById('keluar-pengguna').value = usr.id_pengguna;

            document.getElementById('landing-view').classList.add('hidden');
            document.getElementById('app-view').classList.remove('hidden');
            switchTab('dashboard');
        }

        async function logoutToLanding() {
            await fetch('api.php?action=logout');
            currentSession = {
                role: null,
                userId: null
            };
            document.getElementById('app-view').classList.add('hidden');
            document.getElementById('landing-view').classList.remove('hidden');
            showToast('Anda telah keluar dari sesi admin.', 'info');
        }

        const tabMetadata = {
            dashboard: {
                title: 'Dashboard Utama',
                sub: 'Ringkasan inventaris, mutasi stok, dan status logistik terkini'
            },
            barang: {
                title: 'Data Master Barang & Kategori',
                sub: 'Kelola data barang dan kategori'
            },
            masuk: {
                title: 'Transaksi Barang Masuk',
                sub: 'Pencatatan penerimaan stok dari supplier ke gudang'
            },
            keluar: {
                title: 'Transaksi Barang Keluar',
                sub: 'Pencatatan pengeluaran stok ke pelanggan'
            },
            pengiriman: {
                title: 'Manajemen Pengiriman & Cetak Resi',
                sub: 'Pelacakan resi, cetak label pengiriman, dan pembaruan status'
            },
            master: {
                title: 'Data Master Relasi',
                sub: 'Kelola entitas pendukung: Supplier, Gudang, Pelanggan, dan Pengguna'
            }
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
            if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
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
            let grandMasuk = 0,
                grandKeluar = 0;

            const itemStats = db.tb_barang.map(b => {
                const masuk = db.tb_barang_masuk.filter(m => m.kode_barang === b.kode_barang).reduce((s, x) => s + Number(x.jumlah_masuk), 0);
                const keluar = db.tb_barang_keluar.filter(k => k.kode_barang === b.kode_barang).reduce((s, x) => s + Number(x.jumlah_keluar), 0);
                grandMasuk += masuk;
                grandKeluar += keluar;
                return {
                    ...b,
                    masuk,
                    keluar
                };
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
                ...db.tb_barang_masuk.map(m => ({
                    id: m.id_masuk,
                    jenis: 'Masuk',
                    tanggal: m.tanggal_masuk,
                    kode_barang: m.kode_barang,
                    jumlah: `+${m.jumlah_masuk}`,
                    gudang: m.id_gudang,
                    petugas: m.id_pengguna
                })),
                ...db.tb_barang_keluar.map(k => ({
                    id: k.id_keluar,
                    jenis: 'Keluar',
                    tanggal: k.tanggal_keluar,
                    kode_barang: k.kode_barang,
                    jumlah: `-${k.jumlah_keluar}`,
                    gudang: k.id_gudang,
                    petugas: k.id_pengguna
                }))
            ].sort((a, b) => b.tanggal.localeCompare(a.tanggal)).slice(0, 6);

            document.getElementById('recent-activity-tbody').innerHTML = combined.length === 0 ?
                `<tr><td colspan="7" class="py-6 text-center text-xs text-slate-400">Belum ada riwayat transaksi.</td></tr>` :
                combined.map(act => {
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

            document.getElementById('barang-tbody').innerHTML = filtered.length === 0 ?
                `<tr><td colspan="7" class="py-6 text-center text-xs text-slate-400">Data barang kosong. Tambahkan kategori dulu (ikon +) lalu tambah barang.</td></tr>` :
                filtered.map(b => {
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

            const res = await postToAPI('add_kategori', {
                id_kategori,
                nama_kategori
            });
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
            document.getElementById('keluar-stok-hint').textContent = brg ?
                `Stok tersedia saat ini: ${brg.stok_saat_ini} ${brg.satuan}` :
                'Stok tersedia: -';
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
            const res = await postToAPI('update_status', {
                id_pengiriman,
                status_pengiriman
            });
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
            document.getElementById('masuk-tanggal').value = today;
            document.getElementById('keluar-tanggal').value = today;

            // Cek apakah admin masih memiliki sesi aktif di server PHP
            try {
                const sessionRes = await fetch('api.php?action=check_session').then(r => r.json());
                if (sessionRes.status === 'logged_in' && sessionRes.user) {
                    await bukaDashboardAdmin(sessionRes.user);
                }
            } catch (err) {
                console.warn('Gagal mengecek sesi:', err);
            }
        };
    </script>
</body>

</html>