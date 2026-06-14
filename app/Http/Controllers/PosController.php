<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    // Menampilkan halaman kasir utama
    public function index()
    {
        // Tampilkan semua produk agar kasir tahu produk apa saja yang ada (termasuk yang habis)
        $products = Product::orderBy('category')->orderBy('name')->get();
        
        // Ambil 10 transaksi terakhir beserta detail produknya untuk panel riwayat
        $recentTransactions = Transaction::with(['details.product', 'user'])
            ->latest()
            ->take(10)
            ->get();

        return view('pos.index', compact('products', 'recentTransactions'));
    }

    // Menyimpan transaksi dari kasir
    public function store(Request $request)
    {
        $request->validate([
            'cart' => 'required|array',
            'cart.*.product_id' => 'required|exists:products,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:CASH,QRIS,CARD',
            'cash_amount' => 'nullable|numeric|min:0'
        ]);

        try {
            $transaction = DB::transaction(function () use ($request) {
                $totalPrice = 0;
                
                // 1. Validasi stok & hitung total harga
                foreach ($request->cart as $item) {
                    $product = Product::findOrFail($item['product_id']);
                    
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Stok produk '{$product->name}' tidak mencukupi! (Sisa: {$product->stock}, Diminta: {$item['quantity']})");
                    }
                    
                    $totalPrice += $product->price * $item['quantity'];
                }

                // Hitung Pajak 10% dan Service Charge 5%
                $taxAmount = round($totalPrice * 0.10);
                $serviceCharge = round($totalPrice * 0.05);
                $grandTotal = $totalPrice + $taxAmount + $serviceCharge;

                // 2. Simpan ke tabel transaksi
                $transaction = Transaction::create([
                    'invoice_number' => 'INV-' . time() . '-' . rand(100, 999),
                    'total_price' => $grandTotal,
                    'payment_method' => $request->payment_method,
                    'user_id' => 1, // Kasir utama (ID 1) yang diseed
                ]);

                // 3. Simpan ke detail transaksi & potong stok
                foreach ($request->cart as $item) {
                    $product = Product::findOrFail($item['product_id']);
                    
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price' => $product->price
                    ]);

                    // Potong stok produk
                    $product->decrement('stock', $item['quantity']);
                }

                return $transaction;
            });

            // Redirect dengan pesan sukses dan ID transaksi agar struk belanja dapat dimunculkan
            return redirect()->route('pos.index')
                ->with('success', 'Transaksi Berhasil!')
                ->with('success_transaction_id', $transaction->id)
                ->with('cash_amount', $request->cash_amount);

        } catch (\Exception $e) {
            return redirect()->route('pos.index')
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }
}