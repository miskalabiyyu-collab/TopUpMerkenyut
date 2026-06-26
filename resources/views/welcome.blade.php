<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Top Upz Merkenyut</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            400: '#8b5cf6',
                            500: '#7c3aed',
                            600: '#6d28d9',
                        },
                        dark: {
                            900: '#0f172a',
                            800: '#1e293b',
                            700: '#334155',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0f172a; color: #f8fafc; overflow-x: hidden; }
        .glass-panel { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .game-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; }
        .game-card:hover, .game-card.active { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(124, 58, 237, 0.4); border-color: #8b5cf6; }
        .item-card { transition: all 0.2s ease-in-out; cursor: pointer; }
        .item-card:hover, .item-card.active { background-color: rgba(124, 58, 237, 0.2); border-color: #8b5cf6; transform: scale(1.02); }
        .hero-gradient { background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        /* Smooth scrolling */
        html { scroll-behavior: smooth; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }

        /* Modal Animation */
        .modal-enter { animation: modalFadeIn 0.3s ease-out forwards; }
        .modal-exit { animation: modalFadeOut 0.3s ease-in forwards; }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes modalFadeOut {
            from { opacity: 1; transform: scale(1) translateY(0); }
            to { opacity: 0; transform: scale(0.95) translateY(10px); }
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col selection:bg-brand-500 selection:text-white relative">

    <!-- Background Elements -->
    <div class="fixed inset-0 z-[-1] pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-600 rounded-full mix-blend-multiply filter blur-[128px] opacity-20"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-pink-600 rounded-full mix-blend-multiply filter blur-[128px] opacity-20"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass-panel border-b-0 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-3 cursor-pointer" onclick="window.scrollTo(0,0)">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-400 to-pink-500 flex items-center justify-center font-bold text-xl shadow-lg shadow-brand-500/30">
                        TM
                    </div>
                    <span class="font-bold text-2xl tracking-tight hidden sm:block">Top Upz <span class="text-brand-400">Merkenyut</span></span>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="#" class="text-white hover:text-brand-400 px-3 py-2 rounded-md font-medium transition-colors">Home</a>
                        <a href="#games-section" class="text-gray-300 hover:text-brand-400 px-3 py-2 rounded-md font-medium transition-colors">Games</a>
                    </div>
                </div>
                <div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-28 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Hero / Banner -->
            <div class="relative rounded-3xl overflow-hidden glass-panel p-8 md:p-12 text-center mb-12 border border-white/10 shadow-2xl">
                <div class="relative z-10">
                    <h1 class="text-4xl md:text-6xl font-extrabold mb-4 tracking-tight">
                        Pusat <span class="hero-gradient">Top Up Game</span> Termurah
                    </h1>
                    <p class="text-lg text-gray-300 mb-8 max-w-2xl mx-auto font-light">
                        Pilih game favoritmu, masukkan ID, pilih nominal top up, dan bayar. Diamond/UC/Points akan langsung masuk ke akun kamu dalam hitungan detik!
                    </p>
                </div>
            </div>

            <!-- Step 1: Select Game -->
            <div id="games-section" class="mb-12">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-10 h-10 rounded-full bg-brand-500 flex items-center justify-center font-bold text-xl shadow-lg shadow-brand-500/50">1</div>
                    <h2 class="text-3xl font-bold">Pilih Game</h2>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 md:gap-6" id="game-list">
                    <!-- Game cards will be injected by JS -->
                </div>
            </div>

            <!-- Main Order Section (Hidden until game selected) -->
            <div id="order-section" class="hidden grid-cols-1 lg:grid-cols-3 gap-8 transition-all duration-500 opacity-0 transform translate-y-8">
                
                <!-- Left Column: User ID & Payment -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Step 2: Player ID -->
                    <div class="glass-panel p-6 rounded-2xl border border-white/10 shadow-xl">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 rounded-full bg-brand-500 flex items-center justify-center font-bold shadow-lg shadow-brand-500/50">2</div>
                            <h3 class="text-xl font-bold">Masukkan ID Player</h3>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">User ID</label>
                                <input type="text" id="input-userid" placeholder="Contoh: 12345678" class="w-full bg-dark-800 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all placeholder-gray-600 text-white">
                            </div>
                            <div id="zone-id-container">
                                <label class="block text-sm font-medium text-gray-400 mb-1">Zone ID</label>
                                <input type="text" id="input-zoneid" placeholder="Contoh: 1234" class="w-full bg-dark-800 border border-white/10 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all placeholder-gray-600 text-white">
                            </div>
                            <p class="text-xs text-brand-400 mt-2" id="id-hint">Untuk mengetahui User ID Anda, silakan klik menu profile dibagian kiri atas pada menu utama game.</p>
                        </div>
                    </div>

                    <!-- Step 4: Payment Method -->
                    <div class="glass-panel p-6 rounded-2xl border border-white/10 shadow-xl">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 rounded-full bg-brand-500 flex items-center justify-center font-bold shadow-lg shadow-brand-500/50">4</div>
                            <h3 class="text-xl font-bold">Pilih Pembayaran</h3>
                        </div>
                        <div class="space-y-4">
                            <!-- E-Wallet -->
                            <div>
                                <h4 class="text-sm font-semibold text-gray-400 mb-2 uppercase tracking-wider">E-Wallet</h4>
                                <div class="space-y-2">
                                    <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                        <input type="radio" name="payment" value="GoPay" class="absolute opacity-0 payment-radio">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-6 bg-green-500 rounded flex items-center justify-center font-bold text-[10px]">GOPAY</div>
                                            <span class="font-medium text-sm">GoPay</span>
                                        </div>
                                        <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                    </label>
                                    <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                        <input type="radio" name="payment" value="OVO" class="absolute opacity-0 payment-radio">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-6 bg-purple-600 rounded flex items-center justify-center font-bold text-[10px]">OVO</div>
                                            <span class="font-medium text-sm">OVO</span>
                                        </div>
                                        <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                    </label>
                                    <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                        <input type="radio" name="payment" value="DANA" class="absolute opacity-0 payment-radio">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-6 bg-blue-500 rounded flex items-center justify-center font-bold text-[10px]">DANA</div>
                                            <span class="font-medium text-sm">DANA</span>
                                        </div>
                                        <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                    </label>
                                    <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                        <input type="radio" name="payment" value="ShopeePay" class="absolute opacity-0 payment-radio">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-6 bg-orange-500 rounded flex items-center justify-center font-bold text-[10px]">SHOPEE</div>
                                            <span class="font-medium text-sm">ShopeePay</span>
                                        </div>
                                        <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Transfer Bank -->
                            <div>
                                <h4 class="text-sm font-semibold text-gray-400 mb-2 uppercase tracking-wider mt-4">Transfer Bank</h4>
                                <div class="space-y-2">
                                    <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                        <input type="radio" name="payment" value="Bank BCA" class="absolute opacity-0 payment-radio">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-6 bg-blue-700 rounded flex items-center justify-center font-bold text-[10px]">BCA</div>
                                            <span class="font-medium text-sm">Bank BCA</span>
                                        </div>
                                        <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                    </label>
                                    <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                        <input type="radio" name="payment" value="Bank Mandiri" class="absolute opacity-0 payment-radio">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-6 bg-yellow-600 rounded flex items-center justify-center font-bold text-[10px] text-blue-900">MANDIRI</div>
                                            <span class="font-medium text-sm">Bank Mandiri</span>
                                        </div>
                                        <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                    </label>
                                    <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                        <input type="radio" name="payment" value="Bank BNI" class="absolute opacity-0 payment-radio">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-6 bg-teal-600 rounded flex items-center justify-center font-bold text-[10px]">BNI</div>
                                            <span class="font-medium text-sm">Bank BNI</span>
                                        </div>
                                        <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                    </label>
                                    <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                        <input type="radio" name="payment" value="Bank BRI" class="absolute opacity-0 payment-radio">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-6 bg-blue-800 rounded flex items-center justify-center font-bold text-[10px]">BRI</div>
                                            <span class="font-medium text-sm">Bank BRI</span>
                                        </div>
                                        <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                    </label>
                                </div>
                            </div>

                            <!-- QRIS -->
                            <div>
                                <h4 class="text-sm font-semibold text-gray-400 mb-2 uppercase tracking-wider mt-4">Instant Payment</h4>
                                <div class="space-y-2">
                                    <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                        <input type="radio" name="payment" value="QRIS" class="absolute opacity-0 payment-radio">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-6 bg-red-600 rounded flex items-center justify-center font-bold text-[10px] italic">QRIS</div>
                                            <span class="font-medium text-sm">QRIS All Payment</span>
                                        </div>
                                        <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                    </label>
                                </div>
                                <!-- New Convenience & Mobile Payments -->
                                <div class="mt-4">
                                    <h4 class="text-sm font-semibold text-gray-400 mb-2 uppercase tracking-wider">Convenience & Mobile</h4>
                                    <div class="space-y-2">
                                        <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                            <input type="radio" name="payment" value="Tri" class="absolute opacity-0 payment-radio">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-6 bg-indigo-600 rounded flex items-center justify-center font-bold text-[10px]">TRI</div>
                                                <span class="font-medium text-sm">Kartu Tri </span>
                                            </div>
                                            <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                        </label>
                                        <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                            <input type="radio" name="payment" value="Indomaret" class="absolute opacity-0 payment-radio">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-6 bg-green-600 rounded flex items-center justify-center font-bold text-[10px]">INDO</div>
                                                <span class="font-medium text-sm">Indomaret </span>
                                            </div>
                                            <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                        </label>
                                        <label class="item-card border border-white/10 rounded-xl p-3 flex items-center justify-between cursor-pointer block relative">
                                            <input type="radio" name="payment" value="Telkomsel" class="absolute opacity-0 payment-radio">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-6 bg-orange-600 rounded flex items-center justify-center font-bold text-[10px]">TELKOMSEL</div>
                                                <span class="font-medium text-sm">Kartu Telkomsel </span>
                                            </div>
                                            <div class="w-4 h-4 rounded-full border-2 border-gray-500 flex items-center justify-center checkmark"></div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Select Package -->
                <div class="lg:col-span-2">
                    <div class="glass-panel p-6 rounded-2xl border border-white/10 shadow-xl h-full flex flex-col">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-8 rounded-full bg-brand-500 flex items-center justify-center font-bold shadow-lg shadow-brand-500/50">3</div>
                            <h3 class="text-xl font-bold">Pilih Nominal Top Up <span id="selected-game-name" class="text-brand-400"></span></h3>
                        </div>

                        <div id="packages-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-4 flex-grow content-start">
                            <!-- Packages will be injected here -->
                        </div>

                        <!-- Error Message Container -->
                        <div id="error-message" class="hidden mt-6 bg-red-500/20 border border-red-500/50 text-red-200 px-4 py-3 rounded-xl text-sm font-medium"></div>

                        <!-- Checkout Button -->
                        <div class="mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div>
                                <p class="text-gray-400 text-sm">Total Pembayaran</p>
                                <p class="text-3xl font-bold text-white" id="total-price">Rp 0</p>
                            </div>
                            <button onclick="processPayment()" id="btn-buy" class="w-full sm:w-auto bg-gradient-to-r from-brand-500 to-pink-500 hover:from-brand-600 hover:to-pink-600 text-white px-10 py-4 rounded-xl font-bold text-lg transition-all shadow-lg shadow-brand-500/30 active:scale-95 flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span>Beli Sekarang</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- QRIS Modal Overlay -->
    <div id="qris-modal" class="fixed inset-0 z-[100] flex items-center justify-center hidden bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-[#1e293b] w-full max-w-sm rounded-2xl shadow-2xl border border-white/10 overflow-hidden text-center p-6" id="qris-content">
            <h2 class="text-2xl font-bold text-white mb-2">Scan QRIS</h2>
            <p class="text-gray-400 text-sm mb-6">Silakan scan barcode di bawah menggunakan aplikasi e-Wallet atau M-Banking Anda.</p>
            <div class="bg-white p-4 rounded-xl inline-block mb-6">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=Pembayaran+QRIS" alt="QRIS Barcode" class="w-48 h-48">
            </div>
            <p class="text-gray-400 text-sm mb-1">Total Tagihan:</p>
            <p class="text-2xl font-extrabold text-brand-400 mb-6" id="qris-amount">Rp 0</p>
            <button onclick="confirmQrisPayment()" class="w-full bg-gradient-to-r from-brand-500 to-pink-500 hover:from-brand-600 hover:to-pink-600 text-white py-3 rounded-xl font-semibold transition-all shadow-lg">
                Saya Sudah Bayar
            </button>
        </div>
    </div>

    <!-- Invoice Modal Overlay -->
    <div id="invoice-modal" class="fixed inset-0 z-[100] flex items-center justify-center hidden bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-[#1e293b] w-full max-w-md rounded-2xl shadow-2xl border border-white/10 overflow-hidden" id="invoice-content">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-brand-600 to-pink-600 p-6 text-center relative">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-white mb-1">Pembayaran Berhasil!</h2>
                <p class="text-white/80 text-sm">Pesanan Anda telah diproses dan sedang dikirim.</p>
                <button onclick="closeInvoice()" class="absolute top-4 right-4 text-white/70 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body (Nota/Receipt details) -->
            <div class="p-6">
                <div class="text-center mb-6">
                    <p class="text-xs text-gray-400 mb-1">Total Pembayaran</p>
                    <p class="text-4xl font-extrabold text-brand-400" id="nota-price">Rp 0</p>
                </div>
                
                <div class="space-y-4 text-sm border-t border-b border-white/10 py-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Nomor Invoice</span>
                        <span class="font-medium" id="nota-invoice">INV-12345678</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Tanggal Transaksi</span>
                        <span class="font-medium" id="nota-date"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Game</span>
                        <span class="font-medium text-white" id="nota-game">Mobile Legends</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Item Pembelian</span>
                        <span class="font-bold text-brand-400" id="nota-item">5 Diamonds</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Player ID</span>
                        <span class="font-medium" id="nota-userid"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Metode Pembayaran</span>
                        <span class="font-medium" id="nota-payment"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Status</span>
                        <span class="font-bold text-green-400 py-1 px-2 bg-green-400/10 rounded text-xs">BERHASIL</span>
                    </div>
                </div>

                <button onclick="closeInvoice()" class="w-full bg-dark-700 hover:bg-dark-600 text-white py-3 rounded-xl font-semibold transition-colors border border-white/10">
                    Selesai & Pesan Lagi
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="glass-panel border-t border-white/10 py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex justify-center items-center gap-2 mb-4">
                <div class="w-8 h-8 rounded-lg bg-brand-500 flex items-center justify-center font-bold text-sm text-white">TM</div>
                <span class="font-bold text-lg text-white">Top Upz Merkenyut</span>
            </div>
            <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} Top Upz Merkenyut. All rights reserved. Transaksi Cepat, Aman, dan Terpercaya.</p>
        </div>
    </footer>

    <!-- Script for Dynamic Data & Payment -->
    <script>
        // Data Games with extended items (Weekly, Battle Pass, etc.)
        const games = [
            {
                id: 'mlbb',
                name: 'Mobile Legends',
                image: '{{ asset("images/mobile legend.jpg") }}',
                currency: 'Diamonds',
                hasZoneId: true,
                packages: [
                    { amount: '5', price: 1789, icon: '💎' },
                    { amount: '12', price: 3500, icon: '💎' },
                    { amount: '28', price: 8200, icon: '💎' },
                    { amount: '59', price: 17000, icon: '💎' },
                    { amount: '85', price: 24000, icon: '💎' },
                    { amount: '170', price: 48000, icon: '💎' },
                    { amount: '296', price: 83000, icon: '💎' },
                    { amount: '536', price: 145000, icon: '💎' },
                    { amount: '875', price: 240000, icon: '💎' },
                    { amount: '1414', price: 385000, icon: '💎' },
                    { amount: '2195', price: 580000, icon: '💎' },
                    { amount: 'Weekly Diamond Pass', price: 28500, icon: '🎫' },
                    { amount: 'Twilight Pass', price: 140000, icon: '🎫' },
                    { amount: 'Starlight Member', price: 145000, icon: '⭐' },
                    { amount: 'Starlight Member Plus', price: 340000, icon: '🌟' }
                ]
            },
            {
                id: 'pubgm',
                name: 'PUBG Mobile',
                image: '{{ asset("images/PUBG.jpg") }}',
                currency: 'UC',
                hasZoneId: false,
                packages: [
                    { amount: '35', price: 7500, icon: '💵' },
                    { amount: '70', price: 14500, icon: '💵' },
                    { amount: '150', price: 32000, icon: '💵' },
                    { amount: '250', price: 50000, icon: '💵' },
                    { amount: '500', price: 98000, icon: '💵' },
                    { amount: '700', price: 140000, icon: '💵' },
                    { amount: '1250', price: 245000, icon: '💵' },
                    { amount: '2500', price: 485000, icon: '💵' },
                    { amount: 'Royale Pass Upgrade', price: 145000, icon: '🎖️' },
                    { amount: 'Elite Pass Plus', price: 350000, icon: '👑' }
                ]
            },
            {
                id: 'ff',
                name: 'Free Fire',
                image: '{{ asset("images/FF.jpg") }}',
                currency: 'Diamonds',
                hasZoneId: false,
                packages: [
                    { amount: '5', price: 1000, icon: '💎' },
                    { amount: '12', price: 2000, icon: '💎' },
                    { amount: '50', price: 8000, icon: '💎' },
                    { amount: '70', price: 10000, icon: '💎' },
                    { amount: '140', price: 20000, icon: '💎' },
                    { amount: '355', price: 50000, icon: '💎' },
                    { amount: '720', price: 100000, icon: '💎' },
                    { amount: '1450', price: 200000, icon: '💎' },
                    { amount: '2180', price: 300000, icon: '💎' },
                    { amount: 'Weekly Membership', price: 30000, icon: '📅' },
                    { amount: 'Monthly Membership', price: 115000, icon: '🗓️' },
                    { amount: 'Booyah Pass Premium', price: 45000, icon: '🔥' }
                ]
            },
            {
                id: 'valo',
                name: 'Valorant',
                image: '{{ asset("images/Valorant.jpg") }}',
                currency: 'Points',
                hasZoneId: false,
                packages: [
                    { amount: '125', price: 15000, icon: 'VP' },
                    { amount: '420', price: 50000, icon: 'VP' },
                    { amount: '700', price: 80000, icon: 'VP' },
                    { amount: '1375', price: 150000, icon: 'VP' },
                    { amount: '2400', price: 250000, icon: 'VP' },
                    { amount: '4000', price: 400000, icon: 'VP' },
                    { amount: '8150', price: 800000, icon: 'VP' },
                    { amount: 'Battlepass', price: 110000, icon: '🎯' }
                ]
            },
            {
                id: 'Delta',
                name: 'Delta Force',
                image: '{{ asset("images/Delta Force.jpg") }}',
                currency: 'Delta Point',
                hasZoneId: true,
                packages: [
                    { amount: '60', price: 16000, icon: '✨' },
                    { amount: '300', price: 79000, icon: '✨' },
                    { amount: '980', price: 249000, icon: '✨' },
                    { amount: '1980', price: 479000, icon: '✨' },
                    { amount: '3280', price: 799000, icon: '✨' },
                    { amount: '6480', price: 1599000, icon: '✨' },
                    { amount: 'Blessing of the Welkin Moon', price: 79000, icon: '🌙' },
                    { amount: 'Gnostic Hymn (Battle Pass)', price: 159000, icon: '⚔️' },
                    { amount: 'Gnostic Chorus', price: 329000, icon: '🎼' }
                ]
            }
        ];

        // Format Rupiah
        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        };

        // Render Games
        const gameListContainer = document.getElementById('game-list');
        games.forEach((game, index) => {
            const card = document.createElement('div');
            card.className = 'game-card block rounded-2xl overflow-hidden glass-panel border border-white/10 relative';
            card.onclick = () => selectGame(index, card);
            card.innerHTML = `
                <div class="aspect-[4/5] relative overflow-hidden group">
                    <img src="${game.image}" alt="${game.name}" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-900 via-dark-900/40 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <h3 class="font-bold text-lg mb-0.5 truncate text-white leading-tight">${game.name}</h3>
                        <p class="text-xs text-brand-400 font-medium">${game.currency}</p>
                    </div>
                </div>
            `;
            gameListContainer.appendChild(card);
        });

        // State Variables
        let selectedGameIndex = null;
        let selectedPackageIndex = null;
        let selectedPaymentMethod = null;

        function selectGame(index, cardElement) {
            selectedGameIndex = index;
            const game = games[index];
            
            // Highlight selected game
            document.querySelectorAll('.game-card').forEach(el => el.classList.remove('active', 'ring-2', 'ring-brand-500'));
            if(cardElement) cardElement.classList.add('active', 'ring-2', 'ring-brand-500');

            // Show order section
            const orderSection = document.getElementById('order-section');
            orderSection.classList.remove('hidden');
            setTimeout(() => {
                orderSection.classList.remove('opacity-0', 'translate-y-8');
                orderSection.classList.add('opacity-100', 'translate-y-0');
            }, 50);

            // Update UI based on game
            document.getElementById('selected-game-name').innerText = `- ${game.name}`;
            
            const zoneContainer = document.getElementById('zone-id-container');
            if (game.hasZoneId) {
                zoneContainer.style.display = 'block';
            } else {
                zoneContainer.style.display = 'none';
            }

            // Render Packages
            const packagesGrid = document.getElementById('packages-grid');
            packagesGrid.innerHTML = '';
            
            game.packages.forEach((pkg, pkgIndex) => {
                const item = document.createElement('div');
                item.className = 'item-card glass-panel border border-white/10 rounded-xl p-4 text-center cursor-pointer relative overflow-hidden group flex flex-col justify-between';
                item.onclick = () => selectPackage(pkgIndex, item);
                item.innerHTML = `
                    <div class="absolute inset-0 bg-gradient-to-b from-white/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div>
                        <div class="text-2xl mb-2">${pkg.icon}</div>
                        <div class="font-bold text-white mb-1 leading-tight">${pkg.amount} <span class="text-xs font-normal text-gray-300 block mt-1">${isNaN(pkg.amount) ? '' : game.currency}</span></div>
                    </div>
                    <div class="text-brand-400 text-sm font-semibold mt-3">${formatRupiah(pkg.price)}</div>
                `;
                packagesGrid.appendChild(item);
            });

            // Reset selections
            selectedPackageIndex = null;
            updatePrice(0);
            hideError();
            
            // Scroll to order section
            orderSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function selectPackage(pkgIndex, itemElement) {
            selectedPackageIndex = pkgIndex;
            const price = games[selectedGameIndex].packages[pkgIndex].price;
            
            // Highlight selected package
            document.querySelectorAll('#packages-grid .item-card').forEach(el => el.classList.remove('active', 'ring-2', 'ring-brand-500', 'bg-brand-500/20'));
            itemElement.classList.add('active', 'ring-2', 'ring-brand-500', 'bg-brand-500/20');

            updatePrice(price);
            hideError();
        }

        function updatePrice(price) {
            const discountMethods = ['Tri', 'Indomaret', 'Telkomsel'];
            const final = discountMethods.includes(selectedPaymentMethod) ? Math.round(price * 0.95) : price;
            document.getElementById('total-price').innerText = final === 0 ? 'Rp 0' : formatRupiah(final);
        }

        // Handle payment method selection styles
        document.querySelectorAll('input[name="payment"]').forEach(radio => {
            radio.addEventListener('change', (e) => {
                selectedPaymentMethod = e.target.value;
                document.querySelectorAll('input[name="payment"]').forEach(r => {
                    r.parentElement.classList.remove('border-brand-500', 'bg-brand-500/10');
                    r.parentElement.querySelector('.checkmark').innerHTML = '';
                    r.parentElement.querySelector('.checkmark').classList.remove('border-brand-500', 'bg-brand-500');
                });
                
                if(e.target.checked) {
                    const parent = e.target.parentElement;
                    parent.classList.add('border-brand-500', 'bg-brand-500/10');
                    const checkmark = parent.querySelector('.checkmark');
                    checkmark.classList.add('border-brand-500', 'bg-brand-500');
                    checkmark.innerHTML = '<svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>';
                }
                hideError();
            });
        });

        // Error Handling
        function showError(msg) {
            const errorDiv = document.getElementById('error-message');
            errorDiv.innerText = msg;
            errorDiv.classList.remove('hidden');
        }
        function hideError() {
            document.getElementById('error-message').classList.add('hidden');
        }

        // Process Payment and Show Invoice
        function processPayment() {
            if (selectedGameIndex === null) return;
            const game = games[selectedGameIndex];
            
            const userId = document.getElementById('input-userid').value.trim();
            const zoneId = document.getElementById('input-zoneid').value.trim();

            // Validations
            if (!userId) {
                showError('Silakan masukkan User ID Player Anda terlebih dahulu.');
                return;
            }
            if (game.hasZoneId && !zoneId) {
                showError('Silakan masukkan Zone ID Player Anda terlebih dahulu.');
                return;
            }
            if (selectedPackageIndex === null) {
                showError('Silakan pilih nominal Top Up (Item) terlebih dahulu.');
                return;
            }
            if (!selectedPaymentMethod) {
                showError('Silakan pilih metode pembayaran terlebih dahulu.');
                return;
            }

            const pkg = game.packages[selectedPackageIndex];
            const btn = document.getElementById('btn-buy');
            const originalBtnContent = btn.innerHTML;
            
            // Simulate Loading
            btn.innerHTML = `<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...`;
            btn.disabled = true;

            setTimeout(() => {
                // Restore button
                btn.innerHTML = originalBtnContent;
                btn.disabled = false;

                if (selectedPaymentMethod === 'QRIS') {
                    document.getElementById('qris-amount').innerText = formatRupiah(pkg.price);
                    const qrisModal = document.getElementById('qris-modal');
                    const qrisContent = document.getElementById('qris-content');
                    qrisModal.classList.remove('hidden');
                    qrisContent.classList.remove('modal-exit');
                    qrisContent.classList.add('modal-enter');
                } else {
                    showInvoiceData(game, pkg, userId, zoneId);
                }
            }, 1500); // 1.5 seconds loading simulation
        }

        function confirmQrisPayment() {
            const qrisModal = document.getElementById('qris-modal');
            const qrisContent = document.getElementById('qris-content');
            qrisContent.classList.remove('modal-enter');
            qrisContent.classList.add('modal-exit');
            setTimeout(() => {
                qrisModal.classList.add('hidden');
                const game = games[selectedGameIndex];
                const pkg = game.packages[selectedPackageIndex];
                const userId = document.getElementById('input-userid').value.trim();
                const zoneId = document.getElementById('input-zoneid').value.trim();
                showInvoiceData(game, pkg, userId, zoneId);
            }, 300);
        }

        function showInvoiceData(game, pkg, userId, zoneId) {
            // Populate Invoice Data
            const invId = 'INV-' + Math.floor(Math.random() * 100000000);
            const today = new Date();
            const dateStr = today.toLocaleString('id-ID', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute:'2-digit' });

            // Apply 5% discount for specific payment methods
            const discountMethods = ['Tri', 'Indomaret', 'Telkomsel'];
            const finalPrice = discountMethods.includes(selectedPaymentMethod) ? Math.round(pkg.price * 0.95) : pkg.price;
            document.getElementById('nota-price').innerText = formatRupiah(finalPrice);
            document.getElementById('nota-invoice').innerText = invId;
            document.getElementById('nota-date').innerText = dateStr;
            document.getElementById('nota-game').innerText = game.name;
            document.getElementById('nota-item').innerText = pkg.amount + (isNaN(pkg.amount) ? '' : ' ' + game.currency);
            
            let fullId = userId;
            if(game.hasZoneId && zoneId) fullId += ` (${zoneId})`;
            document.getElementById('nota-userid').innerText = fullId;
            document.getElementById('nota-payment').innerText = selectedPaymentMethod;

            // Show Modal
            const modal = document.getElementById('invoice-modal');
            const content = document.getElementById('invoice-content');
            modal.classList.remove('hidden');
            content.classList.remove('modal-exit');
            content.classList.add('modal-enter');
        }

        function closeInvoice() {
            const modal = document.getElementById('invoice-modal');
            const content = document.getElementById('invoice-content');
            
            content.classList.remove('modal-enter');
            content.classList.add('modal-exit');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                // Optional: reset form or reload page
                window.location.reload(); 
            }, 300);
        }
    </script>
</body>
</html>
