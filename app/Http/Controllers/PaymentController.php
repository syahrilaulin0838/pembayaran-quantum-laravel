<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Konfigurasi Midtrans dari .env
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createTransaction(Request $request)
    {
        // Data kelas dan harga
        $kelasData = [
            'webdev' => [
                'judul' => 'Kelas Online Web Development',
                'harga' => 800000
            ],
            'datasci' => [
                'judul' => 'Kelas Offline Data Science',
                'harga' => 4000000
            ],
        ];

        // Validasi ID kelas
        $kelasId = $request->kelasId;
        if (!isset($kelasData[$kelasId])) {
            return response()->json(['error' => 'Kelas tidak valid.'], 404);
        }

        $kelas = $kelasData[$kelasId];

        // Parameter transaksi Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => 'QUANTUM-' . time(),
                'gross_amount' => $kelas['harga'],
            ],
            'customer_details' => [
                'first_name' => $request->name,
                'email' => $request->email,
            ],
            'item_details' => [[
                'id' => $kelasId,
                'price' => $kelas['harga'],
                'quantity' => 1,
                'name' => $kelas['judul'],
            ]],
            'callbacks' => [
                'finish' => url('/'), // Ganti jika ada halaman finish khusus
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return response()->json(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
