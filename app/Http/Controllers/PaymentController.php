<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Xendit\Xendit; // Tetap gunakan ini untuk set API Key
use Xendit\Invoice; // Kita panggil class Invoice secara spesifik

class PaymentController extends Controller
{
    public function __construct()
    {
        // Cara set API Key untuk Xendit v2.x
        Xendit::setApiKey(env('XENDIT_API_KEY'));
    }

    public function createTransaction(Request $request)
    {
        // Data kelas (sebaiknya disimpan di database)
        $kelasData = [
            'webdev' => ['judul' => 'Kelas Online Web Development', 'harga' => 800000],
            'datasci' => ['judul' => 'Kelas Offline Data Science', 'harga' => 4000000],
        ];

        // Validasi untuk memastikan kelasId ada
        if (!isset($kelasData[$request->kelasId])) {
            return response()->json(['error' => 'Kelas tidak valid.'], 404);
        }
        
        $kelas = $kelasData[$request->kelasId];

        // Buat parameter untuk Xendit Invoice
        $params = [
            'external_id' => 'QUANTUM-' . time(),
            'amount' => $kelas['harga'],
            'payer_email' => $request->email,
            'description' => 'Pembayaran untuk ' . $kelas['judul'],
            'success_redirect_url' => url('/'),
        ];

        try {
            // Cara membuat Invoice di Xendit v2.x
            $invoice = Invoice::create($params);
            
            // Kembalikan URL pembayaran ke frontend
            return response()->json(['invoice_url' => $invoice['invoice_url']]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}