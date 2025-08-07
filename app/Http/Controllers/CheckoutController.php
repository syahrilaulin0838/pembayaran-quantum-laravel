<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman form checkout.
     */
    public function show()
    {
        // Nama file view: resources/views/checkout.blade.php
        return view('checkout');
    }

    /**
     * Memproses data dari form checkout.
     */
    public function process(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'whatsapp' => 'required|string',
        ]);

        // 2. Buat transaksi baru di database
        $transaction = Transaction::create([
            'order_id' => 'QUANTUM-' . Str::upper(Str::random(8)), // Membuat ID unik contoh: QUANTUM-A1B2C3D4
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'course_name' => 'Kelas Online quantum telecommunication', // Bisa juga diambil dari form jika dinamis
            'amount' => 800000,
            'status' => 'pending',
        ]);

        // 3. Arahkan pengguna ke halaman instruksi dengan membawa data transaksi
        return redirect()->route('checkout.instruction', $transaction);
    }

    /**
     * Menampilkan halaman instruksi pembayaran.
     */
    public function instruction(Transaction $transaction)
    {
        // Laravel akan otomatis mencari transaksi berdasarkan order_id dari URL
        // Nama file view: resources/views/instruction.blade.php
        return view('instruction', compact('transaction'));
    }
}