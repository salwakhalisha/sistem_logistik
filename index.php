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

    <script src="app.js?v=4"></script>
</body>
</html>