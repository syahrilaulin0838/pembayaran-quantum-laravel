<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $kelasId = $request->query('id');
        $nama = $request->query('nama');
        $email = $request->query('email');
        $whatsapp = $request->query('whatsapp');

        return view('checkout', compact('kelasId', 'nama', 'email', 'whatsapp'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'whatsapp' => 'required|string|max:20',
        ]);

        $amount = 800000;
        $kelasId = $request->input('kelas_id', 'webdev');

        $transaction = Transaction::create([
            'order_id' => 'QT-' . time() . Str::upper(Str::random(4)),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->input('whatsapp'), // ✅ disimpan ke kolom phone
            'course_id' => $kelasId,
            'amount' => $amount,
            'status' => 'pending',
        ]);

        return redirect()->route('checkout.instruction', ['transaction' => $transaction->order_id]);
    }

    public function instruction($orderId)
    {
        $transaction = Transaction::where('order_id', $orderId)->firstOrFail();

        return view('instruction', compact('transaction'));
    }
}
