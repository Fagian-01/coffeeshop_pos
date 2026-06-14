<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop POS - Premium Edition</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Courier+Prime&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS v4 Play CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <!-- Custom CSS Styles -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
            background-color: #fcfbf7;
        }
        .font-receipt {
            font-family: 'Courier Prime', monospace;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.02);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(139, 92, 26, 0.2);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(139, 92, 26, 0.4);
        }
        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }
            #print-receipt-modal, #print-receipt-modal * {
                visibility: visible;
            }
            #print-receipt-modal {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                background: white;
                box-shadow: none;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="text-slate-800 antialiased overflow-hidden">

    <div class="flex h-screen w-screen overflow-hidden">
        
        <!-- SIDEBAR NAVIGATION -->
        <aside class="w-24 bg-stone-900 flex flex-col justify-between items-center py-6 border-r border-stone-800 shrink-0 z-20">
            <div class="flex flex-col items-center gap-8 w-full">
                <!-- Logo -->
                <div class="w-12 h-12 rounded-2xl bg-amber-700/10 flex items-center justify-center border border-amber-600/30 shadow-inner">
                    <span class="text-2xl">☕</span>
                </div>

                <!-- Navigation Buttons -->
                <nav class="flex flex-col gap-4 w-full px-2">
                    <button onclick="switchTab('pos')" id="btn-tab-pos" class="flex flex-col items-center justify-center py-3 rounded-2xl bg-amber-700 text-white shadow-lg transition-all duration-300 group cursor-pointer">
                        <span class="text-xl mb-1 group-hover:scale-110 transition-transform">🛒</span>
                        <span class="text-[10px] font-bold tracking-wider uppercase">Kasir</span>
                    </button>
                    
                    <button onclick="toggleHistoryDrawer(true)" class="flex flex-col items-center justify-center py-3 rounded-2xl text-stone-400 hover:bg-stone-800 hover:text-amber-500 transition-all duration-300 group cursor-pointer">
                        <span class="text-xl mb-1 group-hover:scale-110 transition-transform">📋</span>
                        <span class="text-[10px] font-medium tracking-wider uppercase">Riwayat</span>
                    </button>
                </nav>
            </div>

            <!-- Profile Info -->
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full bg-amber-900 border-2 border-amber-600 flex items-center justify-center text-white font-bold text-sm shadow-md" title="Kasir Utama">
                    KU
                </div>
            </div>
        </aside>

        <!-- MAIN LAYOUT -->
        <main class="flex-1 flex overflow-hidden relative">
            
            <!-- LEFT PANEL: PRODUCTS MENU -->
            <section class="flex-1 flex flex-col p-6 overflow-hidden">
                <!-- Header / Greeting -->
                <header class="flex justify-between items-center mb-6 shrink-0">
                    <div>
                        <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight flex items-center gap-2">
                            <span>Kopi Kenangan Senja</span>
                            <span class="text-amber-600 font-normal text-sm px-2.5 py-1 bg-amber-50 border border-amber-200/60 rounded-full">POS System</span>
                        </h1>
                        <p class="text-xs text-stone-500 mt-1 font-medium" id="live-clock"></p>
                    </div>
                </header>

                <!-- Search & Categories Filter -->
                <div class="flex flex-col sm:flex-row gap-4 mb-6 shrink-0">
                    <!-- Search Input -->
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                            🔍
                        </div>
                        <input type="text" id="search-input" oninput="filterProducts()" placeholder="Cari kopi, teh, muffin..." 
                               class="w-full bg-white border border-stone-200 rounded-2xl pl-10 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 shadow-sm transition">
                    </div>

                    <!-- Category Tabs -->
                    <div class="flex bg-stone-100 p-1.5 rounded-2xl border border-stone-200/50 shadow-inner overflow-x-auto whitespace-nowrap">
                        <button onclick="filterCategory('all')" id="cat-all" class="category-tab px-5 py-2 rounded-xl text-xs font-semibold bg-white text-amber-900 shadow-sm cursor-pointer transition">
                            Semua Menu
                        </button>
                        <button onclick="filterCategory('Coffee')" id="cat-Coffee" class="category-tab px-5 py-2 rounded-xl text-xs font-semibold text-stone-600 hover:text-stone-900 cursor-pointer transition">
                            ☕ Kopi
                        </button>
                        <button onclick="filterCategory('Non-Coffee')" id="cat-Non-Coffee" class="category-tab px-5 py-2 rounded-xl text-xs font-semibold text-stone-600 hover:text-stone-900 cursor-pointer transition">
                            🍵 Non-Kopi
                        </button>
                        <button onclick="filterCategory('Food')" id="cat-Food" class="category-tab px-5 py-2 rounded-xl text-xs font-semibold text-stone-600 hover:text-stone-900 cursor-pointer transition">
                            🍰 Makanan
                        </button>
                    </div>
                </div>

                <!-- Alert Messages (Success/Error) -->
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl mb-4 shrink-0 flex items-center gap-3 animate-fade-in shadow-sm">
                        <span class="text-lg">✅</span>
                        <span class="text-xs font-semibold">{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl mb-4 shrink-0 flex items-center gap-3 animate-fade-in shadow-sm">
                        <span class="text-lg">⚠️</span>
                        <span class="text-xs font-semibold">{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Product Grid (Scrollable) -->
                <div class="flex-1 overflow-y-auto pr-1">
                    <div id="product-grid" class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 pb-6">
                        @foreach($products as $product)
                            @php
                                $emoji = '☕';
                                if ($product->category === 'Non-Coffee') $emoji = '🍵';
                                if ($product->category === 'Food') $emoji = '🍰';
                                $isOutOfStock = $product->stock <= 0;
                            @endphp
                            <div data-id="{{ $product->id }}"
                                 data-name="{{ $product->name }}"
                                 data-category="{{ $product->category }}"
                                 data-price="{{ $product->price }}"
                                 data-stock="{{ $product->stock }}"
                                 onclick="{{ $isOutOfStock ? 'void(0)' : 'addToCart(' . $product->id . ', \'' . addslashes($product->name) . '\', ' . $product->price . ', ' . $product->stock . ')' }}"
                                 class="product-card bg-white rounded-2xl border border-stone-150 p-4 shadow-sm flex flex-col justify-between transition-all duration-300 relative select-none
                                        {{ $isOutOfStock ? 'opacity-60 cursor-not-allowed border-dashed bg-stone-50' : 'hover:shadow-md hover:border-amber-400 cursor-pointer active:scale-95' }}">
                                
                                <!-- Card Header -->
                                <div class="flex justify-between items-start mb-4">
                                    <!-- Category Icon/Badge -->
                                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center border border-amber-100 text-lg shadow-sm">
                                        {{ $emoji }}
                                    </div>
                                    <!-- Stock Badge -->
                                    @if($isOutOfStock)
                                        <span class="bg-rose-100 text-rose-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-rose-200">Habis</span>
                                    @else
                                        <span class="bg-amber-50 text-amber-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-amber-100">Stok: {{ $product->stock }}</span>
                                    @endif
                                </div>

                                <!-- Card Content -->
                                <div>
                                    <h3 class="font-bold text-stone-900 text-sm tracking-tight line-clamp-2">{{ $product->name }}</h3>
                                    <div class="text-[11px] text-stone-400 font-semibold uppercase mt-1">{{ $product->category }}</div>
                                </div>

                                <!-- Card Footer -->
                                <div class="mt-4 pt-3 border-t border-stone-50 flex justify-between items-center">
                                    <span class="font-extrabold text-amber-700 text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @if(!$isOutOfStock)
                                        <button class="w-8 h-8 rounded-lg bg-amber-600 hover:bg-amber-700 text-white flex items-center justify-center shadow-md shadow-amber-600/10 cursor-pointer transition">
                                            +
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- RIGHT PANEL: CART & CHECKOUT -->
            <section class="w-[380px] bg-white border-l border-stone-200/80 shadow-2xl flex flex-col justify-between shrink-0 z-10">
                <!-- Cart Header -->
                <div class="p-6 border-b border-stone-100 flex justify-between items-center shrink-0">
                    <div>
                        <h2 class="text-lg font-bold text-stone-900 tracking-tight">Pesanan Baru</h2>
                        <p class="text-[10px] text-stone-400 font-bold uppercase tracking-wider mt-0.5" id="cart-invoice-placeholder">Invoice: Auto-Generated</p>
                    </div>
                    <button onclick="clearCart()" class="text-xs text-rose-600 font-semibold hover:text-rose-800 cursor-pointer transition">
                        Reset
                    </button>
                </div>

                <!-- Scrollable Cart Items -->
                <form action="{{ route('pos.store') }}" method="POST" id="checkout-form" class="flex-1 flex flex-col justify-between overflow-hidden">
                    @csrf
                    
                    <div id="cart-items" class="flex-1 overflow-y-auto p-6 space-y-4">
                        <!-- Empty State -->
                        <div class="h-full flex flex-col items-center justify-center text-center py-12" id="cart-empty-state">
                            <span class="text-4xl mb-3 opacity-60">🛍️</span>
                            <h3 class="font-bold text-stone-700 text-sm">Keranjang Kosong</h3>
                            <p class="text-xs text-stone-400 max-w-[200px] mt-1">Pilih menu di sebelah kiri untuk ditambahkan.</p>
                        </div>
                    </div>

                    <!-- Cart Summary & Payment Details -->
                    <div class="p-6 bg-stone-50 border-t border-stone-100 shrink-0 space-y-4">
                        <!-- Fee Calculations -->
                        <div class="space-y-1.5 text-xs text-stone-500 font-medium">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span id="summary-subtotal">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pajak (10%)</span>
                                <span id="summary-tax">Rp 0</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Biaya Layanan (5%)</span>
                                <span id="summary-service">Rp 0</span>
                            </div>
                            <div class="flex justify-between text-base font-extrabold text-stone-900 pt-2 border-t border-dashed border-stone-200">
                                <span>Total Tagihan</span>
                                <span id="summary-grandtotal">Rp 0</span>
                            </div>
                        </div>

                        <!-- Payment Method Visual Radio Cards -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-stone-600 uppercase tracking-wider">Metode Pembayaran</label>
                            <input type="hidden" name="payment_method" id="selected-payment-method" value="CASH">
                            <div class="grid grid-cols-3 gap-2">
                                <button type="button" onclick="selectPaymentMethod('CASH')" id="pay-btn-CASH" 
                                        class="py-2.5 rounded-xl border-2 border-amber-600 bg-amber-50 text-amber-900 font-bold text-xs flex flex-col items-center justify-center gap-1 shadow-sm transition cursor-pointer">
                                    <span>💵</span>
                                    <span>Tunai</span>
                                </button>
                                <button type="button" onclick="selectPaymentMethod('QRIS')" id="pay-btn-QRIS" 
                                        class="py-2.5 rounded-xl border-2 border-stone-200 hover:border-stone-300 text-stone-600 font-bold text-xs flex flex-col items-center justify-center gap-1 transition cursor-pointer">
                                    <span>📱</span>
                                    <span>QRIS</span>
                                </button>
                                <button type="button" onclick="selectPaymentMethod('CARD')" id="pay-btn-CARD" 
                                        class="py-2.5 rounded-xl border-2 border-stone-200 hover:border-stone-300 text-stone-600 font-bold text-xs flex flex-col items-center justify-center gap-1 transition cursor-pointer">
                                    <span>💳</span>
                                    <span>Debit/Kredit</span>
                                </button>
                            </div>
                        </div>

                        <!-- CASH AMOUNT INPUT & CHANGE CALCULATOR -->
                        <div id="cash-calculator-container" class="space-y-2">
                            <div class="flex justify-between items-center">
                                <label class="block text-xs font-bold text-stone-600 uppercase tracking-wider">Uang Diterima (Rp)</label>
                                <div class="flex gap-1">
                                    <button type="button" onclick="quickCash(50000)" class="text-[10px] font-bold px-2 py-0.5 bg-stone-200 hover:bg-stone-300 text-stone-700 rounded-md cursor-pointer">50K</button>
                                    <button type="button" onclick="quickCash(100000)" class="text-[10px] font-bold px-2 py-0.5 bg-stone-200 hover:bg-stone-300 text-stone-700 rounded-md cursor-pointer">100K</button>
                                    <button type="button" onclick="quickCash('exact')" class="text-[10px] font-bold px-2 py-0.5 bg-amber-600 hover:bg-amber-700 text-white rounded-md cursor-pointer">Pas</button>
                                </div>
                            </div>
                            <input type="number" name="cash_amount" id="cash-amount-input" oninput="calculateChange()" placeholder="Masukkan nominal uang" 
                                   class="w-full bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 shadow-sm transition">
                            
                            <div class="flex justify-between items-center text-xs pt-1">
                                <span class="font-medium text-stone-500">Kembalian:</span>
                                <span id="change-display" class="font-extrabold text-stone-900">Rp 0</span>
                            </div>
                        </div>

                        <!-- Checkout Submit Button -->
                        <button type="submit" id="checkout-submit-btn" disabled 
                                class="w-full bg-amber-600 hover:bg-amber-700 disabled:bg-stone-200 disabled:text-stone-400 disabled:cursor-not-allowed text-white font-extrabold py-3.5 rounded-2xl shadow-lg shadow-amber-600/10 cursor-pointer transition text-sm">
                            Proses Transaksi
                        </button>
                    </div>
                </form>
            </section>
            
            <!-- RECENT TRANSACTIONS DRAWER -->
            <div id="history-drawer" class="absolute inset-y-0 right-0 w-[420px] bg-white border-l border-stone-200 shadow-2xl z-30 translate-x-full transition-transform duration-300 ease-in-out flex flex-col justify-between">
                <div class="p-6 border-b border-stone-100 flex justify-between items-center shrink-0">
                    <div>
                        <h2 class="text-lg font-bold text-stone-900 tracking-tight">Riwayat Transaksi</h2>
                        <p class="text-xs text-stone-400 mt-0.5">10 Transaksi terakhir hari ini</p>
                    </div>
                    <button onclick="toggleHistoryDrawer(false)" class="w-8 h-8 rounded-full hover:bg-stone-100 flex items-center justify-center text-stone-500 hover:text-stone-800 cursor-pointer transition">
                        ✕
                    </button>
                </div>

                <!-- History Items (Scrollable) -->
                <div class="flex-1 overflow-y-auto p-6 space-y-4">
                    @forelse($recentTransactions as $tx)
                        <div class="border border-stone-100 rounded-2xl p-4 bg-stone-50/50 hover:bg-stone-50 transition flex flex-col justify-between gap-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="font-bold text-xs text-stone-900 font-mono">{{ $tx->invoice_number }}</div>
                                    <div class="text-[10px] text-stone-400 font-medium mt-0.5">{{ $tx->created_at->format('d M Y, H:i') }}</div>
                                </div>
                                <span class="px-2 py-0.5 text-[9px] font-bold uppercase rounded-md border 
                                             {{ $tx->payment_method === 'CASH' ? 'bg-emerald-50 text-emerald-800 border-emerald-100' : ($tx->payment_method === 'QRIS' ? 'bg-indigo-50 text-indigo-800 border-indigo-100' : 'bg-amber-50 text-amber-800 border-amber-100') }}">
                                    {{ $tx->payment_method }}
                                </span>
                            </div>

                            <div class="text-[11px] text-stone-500 max-h-16 overflow-y-auto space-y-1 font-medium bg-white p-2.5 rounded-lg border border-stone-100">
                                @foreach($tx->details as $d)
                                    <div class="flex justify-between">
                                        <span class="truncate max-w-[180px]">{{ $d->product->name ?? 'Produk Terhapus' }}</span>
                                        <span>x{{ $d->quantity }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex justify-between items-center border-t border-dashed border-stone-200/60 pt-2.5">
                                <div>
                                    <span class="text-[10px] text-stone-400 block font-semibold uppercase">Total Belanja</span>
                                    <span class="text-xs font-extrabold text-stone-900">Rp {{ number_format($tx->total_price, 0, ',', '.') }}</span>
                                </div>
                                <button onclick="viewReceipt({{ $tx->id }})" class="px-3 py-1.5 text-[10px] font-bold bg-amber-600 hover:bg-amber-700 text-white rounded-lg cursor-pointer transition flex items-center gap-1 shadow-sm">
                                    <span>🖨️</span> Struk
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center py-16 text-stone-400">
                            <span class="text-4xl mb-2">📄</span>
                            <p class="text-xs font-bold text-stone-600">Belum ada transaksi</p>
                            <p class="text-[11px] text-stone-400 mt-0.5">Transaksi yang berhasil akan dicatat di sini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </main>
    </div>

    <!-- THERMAL RECEIPT MODAL (POPUP) -->
    <div id="receipt-modal-backdrop" class="fixed inset-0 bg-black/60 backdrop-blur-xs flex items-center justify-center z-50 {{ session('success_transaction_id') ? '' : 'hidden' }} no-print">
        <div class="bg-white w-[350px] max-h-[85vh] rounded-3xl overflow-hidden flex flex-col justify-between shadow-2xl animate-scale-up">
            <!-- Modal Scrollable Content -->
            <div class="p-6 overflow-y-auto flex-1 bg-stone-50">
                <!-- Thermal paper layout container -->
                <div id="print-receipt-modal" class="bg-white border border-stone-200 p-5 rounded-lg shadow-sm font-receipt text-xs text-stone-800 leading-tight">
                    <div class="text-center space-y-1 mb-4">
                        <h3 class="font-bold text-sm tracking-wide uppercase">KOPI KENANGAN SENJA</h3>
                        <p class="text-[9px]">Ruko Senja Indah, No. 42, Jakarta</p>
                        <p class="text-[9px]">Telp: 0812-3456-7890</p>
                        <div class="border-t border-dashed border-stone-300 my-2"></div>
                    </div>
                    
                    @php
                        $receiptTx = null;
                        if(session('success_transaction_id')) {
                            $receiptTx = \App\Models\Transaction::with('details.product')->find(session('success_transaction_id'));
                        }
                    @endphp

                    @if($receiptTx)
                        <div class="space-y-1 mb-3 text-[10px]">
                            <div class="flex justify-between">
                                <span>No: {{ $receiptTx->invoice_number }}</span>
                                <span>{{ $receiptTx->created_at->format('d/m/y H:i') }}</span>
                            </div>
                            <div>Kasir: Kasir Utama</div>
                            <div class="flex justify-between">
                                <span>Bayar: {{ $receiptTx->payment_method }}</span>
                                <span>Status: LUNAS</span>
                            </div>
                        </div>

                        <div class="border-t border-dashed border-stone-300 my-2"></div>

                        <!-- Item list -->
                        <div class="space-y-2 mb-3">
                            @foreach($receiptTx->details as $det)
                                <div>
                                    <div class="font-semibold">{{ $det->product->name ?? 'Produk Terhapus' }}</div>
                                    <div class="flex justify-between text-[10px] pl-2 mt-0.5">
                                        <span>{{ $det->quantity }} x Rp {{ number_format($det->price, 0, ',', '.') }}</span>
                                        <span>Rp {{ number_format($det->price * $det->quantity, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-dashed border-stone-300 my-2"></div>

                        <!-- Price summary -->
                        <div class="space-y-1 text-[10px]">
                            @php
                                // Hitung total dasar untuk mendapatkan rincian pajak
                                $baseTotal = 0;
                                foreach($receiptTx->details as $det) {
                                    $baseTotal += $det->price * $det->quantity;
                                }
                                $tax = round($baseTotal * 0.1);
                                $service = round($baseTotal * 0.05);
                                $cashAmount = session('cash_amount') ?? $receiptTx->total_price;
                                $changeAmount = $cashAmount - $receiptTx->total_price;
                            @endphp
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($baseTotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pajak (10%)</span>
                                <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Layanan (5%)</span>
                                <span>Rp {{ number_format($service, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between font-bold border-t border-dashed border-stone-200 pt-1 text-xs">
                                <span>TOTAL</span>
                                <span>Rp {{ number_format($receiptTx->total_price, 0, ',', '.') }}</span>
                            </div>
                            
                            @if($receiptTx->payment_method === 'CASH')
                                <div class="flex justify-between mt-1 pt-1 border-t border-dotted border-stone-200">
                                    <span>Tunai</span>
                                    <span>Rp {{ number_format($cashAmount, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Kembalian</span>
                                    <span>Rp {{ number_format($changeAmount > 0 ? $changeAmount : 0, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>
                    @else
                        <!-- Placeholder for JS dynamically rendered receipts -->
                        <div id="receipt-js-render" class="space-y-1"></div>
                    @endif

                    <div class="border-t border-dashed border-stone-300 my-3"></div>
                    <div class="text-center space-y-1">
                        <p class="font-bold text-[10px] tracking-wide">TERIMA KASIH</p>
                        <p class="text-[8px] text-stone-500">Silakan Kunjungi Kami Kembali</p>
                    </div>
                </div>
            </div>

            <!-- Footer buttons -->
            <div class="p-6 border-t border-stone-100 bg-white flex gap-3 shrink-0">
                <button onclick="printReceipt()" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 rounded-2xl flex items-center justify-center gap-1.5 shadow-md shadow-amber-600/10 cursor-pointer transition text-xs">
                    <span>🖨️</span> Cetak Struk
                </button>
                <button onclick="closeReceiptModal()" class="flex-1 bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold py-3 rounded-2xl cursor-pointer transition text-xs text-center">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- JS SCRIPTS -->
    <script>
        let cart = [];
        let paymentMethod = 'CASH';

        // Display current clock
        function updateClock() {
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const now = new Date();
            const dayName = days[now.getDay()];
            const day = now.getDate();
            const monthName = months[now.getMonth()];
            const year = now.getFullYear();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            document.getElementById('live-clock').innerText = `${dayName}, ${day} ${monthName} ${year} | ${hours}:${minutes}:${seconds}`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Switch screen (POS Dashboard vs History tab)
        function switchTab(tab) {
            if (tab === 'pos') {
                toggleHistoryDrawer(false);
            }
        }

        // Toggle Right Sidebar History Drawer
        function toggleHistoryDrawer(show) {
            const drawer = document.getElementById('history-drawer');
            if (show) {
                drawer.classList.remove('translate-x-full');
            } else {
                drawer.classList.add('translate-x-full');
            }
        }

        // Filter product by Category
        function filterCategory(category) {
            // Update active states on category buttons
            const tabs = document.querySelectorAll('.category-tab');
            tabs.forEach(tab => {
                tab.classList.remove('bg-white', 'text-amber-900', 'shadow-sm');
                tab.classList.add('text-stone-600', 'hover:text-stone-900');
            });

            const activeTab = document.getElementById(`cat-${category}`);
            if (activeTab) {
                activeTab.classList.remove('text-stone-600', 'hover:text-stone-900');
                activeTab.classList.add('bg-white', 'text-amber-900', 'shadow-sm');
            }

            // Perform filtering
            filterProducts();
        }

        // Search & Filter helper
        function filterProducts() {
            const searchQuery = document.getElementById('search-input').value.toLowerCase().trim();
            
            // Get active category from the tab that has shadow-sm
            let activeCategory = 'all';
            const tabs = document.querySelectorAll('.category-tab');
            tabs.forEach(tab => {
                if (tab.classList.contains('shadow-sm')) {
                    activeCategory = tab.id.replace('cat-', '');
                }
            });

            const cards = document.querySelectorAll('.product-card');
            cards.forEach(card => {
                const name = card.getAttribute('data-name').toLowerCase();
                const category = card.getAttribute('data-category');
                
                const matchesSearch = name.includes(searchQuery);
                const matchesCategory = (activeCategory === 'all' || category === activeCategory);

                if (matchesSearch && matchesCategory) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Cart functions
        function addToCart(id, name, price, stock) {
            const existingItem = cart.find(item => item.product_id === id);
            
            if (existingItem) {
                if (existingItem.quantity >= stock) {
                    alert(`Stok tidak mencukupi. Sisa stok ${name}: ${stock}`);
                    return;
                }
                existingItem.quantity++;
            } else {
                if (stock <= 0) {
                    alert(`Produk ${name} sudah habis.`);
                    return;
                }
                cart.push({ product_id: id, name: name, price: price, quantity: 1, maxStock: stock });
            }
            renderCart();
        }

        function updateQuantity(id, change) {
            const item = cart.find(item => item.product_id === id);
            if (item) {
                const targetQuantity = item.quantity + change;
                if (targetQuantity <= 0) {
                    cart = cart.filter(i => i.product_id !== id);
                } else if (targetQuantity > item.maxStock) {
                    alert(`Mencapai batas maksimum stok. Sisa stok ${item.name}: ${item.maxStock}`);
                    return;
                } else {
                    item.quantity = targetQuantity;
                }
            }
            renderCart();
        }

        function deleteItem(id) {
            cart = cart.filter(item => item.product_id !== id);
            renderCart();
        }

        function clearCart() {
            if (confirm('Apakah Anda yakin ingin mengosongkan keranjang?')) {
                cart = [];
                renderCart();
            }
        }

        // Select Payment Method
        function selectPaymentMethod(method) {
            paymentMethod = method;
            document.getElementById('selected-payment-method').value = method;
            
            // Toggle visual indicators
            const methods = ['CASH', 'QRIS', 'CARD'];
            methods.forEach(m => {
                const btn = document.getElementById(`pay-btn-${m}`);
                if (m === method) {
                    btn.className = "py-2.5 rounded-xl border-2 border-amber-600 bg-amber-50 text-amber-900 font-bold text-xs flex flex-col items-center justify-center gap-1 shadow-sm transition cursor-pointer";
                } else {
                    btn.className = "py-2.5 rounded-xl border-2 border-stone-200 hover:border-stone-300 text-stone-600 font-bold text-xs flex flex-col items-center justify-center gap-1 transition cursor-pointer";
                }
            });

            // Toggle Cash Amount input logic
            const cashCalc = document.getElementById('cash-calculator-container');
            const cashInput = document.getElementById('cash-amount-input');
            if (method === 'CASH') {
                cashCalc.style.display = 'block';
                cashInput.required = true;
            } else {
                cashCalc.style.display = 'none';
                cashInput.required = false;
                cashInput.value = '';
            }
            
            validateCheckout();
        }

        // Quick cash amounts helper
        function quickCash(amount) {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = Math.round(subtotal * 0.10);
            const service = Math.round(subtotal * 0.05);
            const grandTotal = subtotal + tax + service;

            const cashInput = document.getElementById('cash-amount-input');
            if (amount === 'exact') {
                cashInput.value = grandTotal;
            } else {
                cashInput.value = amount;
            }
            calculateChange();
        }

        // Realtime change calculator
        function calculateChange() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = Math.round(subtotal * 0.10);
            const service = Math.round(subtotal * 0.05);
            const grandTotal = subtotal + tax + service;

            const cashVal = parseFloat(document.getElementById('cash-amount-input').value) || 0;
            const changeDisplay = document.getElementById('change-display');

            if (paymentMethod === 'CASH') {
                const change = cashVal - grandTotal;
                if (change >= 0) {
                    changeDisplay.innerText = 'Rp ' + Math.round(change).toLocaleString('id-ID');
                    changeDisplay.className = "font-extrabold text-emerald-600";
                } else {
                    changeDisplay.innerText = 'Uang Kurang';
                    changeDisplay.className = "font-extrabold text-rose-600";
                }
            } else {
                changeDisplay.innerText = 'Rp 0';
                changeDisplay.className = "font-extrabold text-stone-900";
            }

            validateCheckout();
        }

        // Form checkout validation
        function validateCheckout() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = Math.round(subtotal * 0.10);
            const service = Math.round(subtotal * 0.05);
            const grandTotal = subtotal + tax + service;

            const cashVal = parseFloat(document.getElementById('cash-amount-input').value) || 0;
            const submitBtn = document.getElementById('checkout-submit-btn');

            let isValid = true;

            // Must have items in cart
            if (cart.length === 0) isValid = false;

            // If cash payment, must have sufficient money
            if (paymentMethod === 'CASH' && cashVal < grandTotal) isValid = false;

            submitBtn.disabled = !isValid;
        }

        // Render Cart items in HTML
        function renderCart() {
            const container = document.getElementById('cart-items');
            
            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="h-full flex flex-col items-center justify-center text-center py-12" id="cart-empty-state">
                        <span class="text-4xl mb-3 opacity-60">🛍️</span>
                        <h3 class="font-bold text-stone-700 text-sm">Keranjang Kosong</h3>
                        <p class="text-xs text-stone-400 max-w-[200px] mt-1">Pilih menu di sebelah kiri untuk ditambahkan.</p>
                    </div>
                `;
                document.getElementById('cart-invoice-placeholder').innerText = 'Invoice: Auto-Generated';
                document.getElementById('summary-subtotal').innerText = 'Rp 0';
                document.getElementById('summary-tax').innerText = 'Rp 0';
                document.getElementById('summary-service').innerText = 'Rp 0';
                document.getElementById('summary-grandtotal').innerText = 'Rp 0';
                document.getElementById('cash-amount-input').value = '';
                document.getElementById('change-display').innerText = 'Rp 0';
                validateCheckout();
                return;
            }

            document.getElementById('cart-invoice-placeholder').innerText = 'INV-NEW-' + Math.floor(Date.now() / 1000);

            container.innerHTML = '';
            let subtotal = 0;

            cart.forEach((item, index) => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;

                container.innerHTML += `
                    <div class="flex items-center gap-3.5 bg-stone-50 border border-stone-150 p-3.5 rounded-2xl shadow-xs transition hover:border-amber-300 select-none">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-xs text-stone-900 truncate">${item.name}</h4>
                            <span class="text-[10px] text-amber-700 font-extrabold mt-0.5 block">Rp ${item.price.toLocaleString('id-ID')}</span>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="updateQuantity(${item.product_id}, -1)" class="w-6 h-6 rounded-md bg-white border border-stone-200 font-extrabold text-xs flex items-center justify-center text-stone-600 hover:bg-stone-100 cursor-pointer shadow-xs">-</button>
                            <span class="text-xs font-bold text-stone-900 w-4 text-center">${item.quantity}</span>
                            <button type="button" onclick="updateQuantity(${item.product_id}, 1)" class="w-6 h-6 rounded-md bg-white border border-stone-200 font-extrabold text-xs flex items-center justify-center text-stone-600 hover:bg-stone-100 cursor-pointer shadow-xs">+</button>
                        </div>

                        <button type="button" onclick="deleteItem(${item.product_id})" class="text-stone-300 hover:text-rose-600 font-bold text-base cursor-pointer px-1.5 transition">
                            🗑️
                        </button>
                        
                        <input type="hidden" name="cart[${index}][product_id]" value="${item.product_id}">
                        <input type="hidden" name="cart[${index}][quantity]" value="${item.quantity}">
                    </div>
                `;
            });

            // Calculate fees
            const tax = Math.round(subtotal * 0.10);
            const service = Math.round(subtotal * 0.05);
            const grandTotal = subtotal + tax + service;

            document.getElementById('summary-subtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('summary-tax').innerText = 'Rp ' + tax.toLocaleString('id-ID');
            document.getElementById('summary-service').innerText = 'Rp ' + service.toLocaleString('id-ID');
            document.getElementById('summary-grandtotal').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');

            calculateChange();
        }

        // Receipt Modal popup controls
        function closeReceiptModal() {
            document.getElementById('receipt-modal-backdrop').classList.add('hidden');
        }

        function printReceipt() {
            window.print();
        }

        // Reprint history struk dynamically using AJAX/Fetch details OR render static structures
        function viewReceipt(txId) {
            // Kita render tampilan loader pada modal
            const backdrop = document.getElementById('receipt-modal-backdrop');
            const container = document.getElementById('print-receipt-modal');
            
            backdrop.classList.remove('hidden');
            container.innerHTML = `<p class="text-center py-8 font-receipt">Memuat struk #${txId}...</p>`;

            // Fetch data detail transaksi
            fetch(`/api/transactions/${txId}`)
                .then(response => {
                    if (!response.ok) throw new Error("Gagal mengambil data");
                    return response.json();
                })
                .then(data => {
                    renderStrukHtml(data);
                })
                .catch(err => {
                    // Fallback jika API route tidak terdaftar, kita fetch langsung dari Laravel context atau print static template
                    console.error("API error, fallback to client calculation template.", err);
                    alert("Gagal memuat detail struk dari server. Silakan coba lagi.");
                    backdrop.classList.add('hidden');
                });
        }

        function renderStrukHtml(tx) {
            const container = document.getElementById('print-receipt-modal');
            const dateStr = new Date(tx.created_at).toLocaleString('id-ID', {hour12: false}).replace(/\//g, '-');
            
            let subtotal = 0;
            let itemsHtml = '';
            
            tx.details.forEach(det => {
                const itemTotal = det.price * det.quantity;
                subtotal += itemTotal;
                itemsHtml += `
                    <div>
                        <div class="font-semibold">${det.product ? det.product.name : 'Produk Terhapus'}</div>
                        <div class="flex justify-between text-[10px] pl-2 mt-0.5">
                            <span>${det.quantity} x Rp ${det.price.toLocaleString('id-ID')}</span>
                            <span>Rp ${itemTotal.toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                `;
            });

            const tax = Math.round(subtotal * 0.1);
            const service = Math.round(subtotal * 0.05);
            const grandTotal = tx.total_price;
            
            // Taksir cash paid jika tidak tercatat di DB
            const cashAmount = tx.payment_method === 'CASH' ? grandTotal : 0;
            const changeAmount = 0;

            container.innerHTML = `
                <div class="text-center space-y-1 mb-4">
                    <h3 class="font-bold text-sm tracking-wide uppercase">KOPI KENANGAN SENJA</h3>
                    <p class="text-[9px]">Ruko Senja Indah, No. 42, Jakarta</p>
                    <p class="text-[9px]">Telp: 0812-3456-7890</p>
                    <div class="border-t border-dashed border-stone-300 my-2"></div>
                </div>
                
                <div class="space-y-1 mb-3 text-[10px]">
                    <div class="flex justify-between">
                        <span>No: ${tx.invoice_number}</span>
                        <span>${dateStr}</span>
                    </div>
                    <div>Kasir: Kasir Utama</div>
                    <div class="flex justify-between">
                        <span>Bayar: ${tx.payment_method}</span>
                        <span>Status: LUNAS</span>
                    </div>
                </div>

                <div class="border-t border-dashed border-stone-300 my-2"></div>

                <!-- Item list -->
                <div class="space-y-2 mb-3">
                    ${itemsHtml}
                </div>

                <div class="border-t border-dashed border-stone-300 my-2"></div>

                <!-- Price summary -->
                <div class="space-y-1 text-[10px]">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Pajak (10%)</span>
                        <span>Rp ${tax.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Layanan (5%)</span>
                        <span>Rp ${service.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="flex justify-between font-bold border-t border-dashed border-stone-200 pt-1 text-xs">
                        <span>TOTAL</span>
                        <span>Rp ${grandTotal.toLocaleString('id-ID')}</span>
                    </div>
                    
                    ${tx.payment_method === 'CASH' ? `
                        <div class="flex justify-between mt-1 pt-1 border-t border-dotted border-stone-200">
                            <span>Tunai</span>
                            <span>Rp ${grandTotal.toLocaleString('id-ID')}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Kembalian</span>
                            <span>Rp 0</span>
                        </div>
                    ` : ''}
                </div>

                <div class="border-t border-dashed border-stone-300 my-3"></div>
                <div class="text-center space-y-1">
                    <p class="font-bold text-[10px] tracking-wide">TERIMA KASIH</p>
                    <p class="text-[8px] text-stone-500">Silakan Kunjungi Kami Kembali</p>
                </div>
            `;
        }

        // Set default payment method on page load
        selectPaymentMethod('CASH');
    </script>
</body>
</html>
