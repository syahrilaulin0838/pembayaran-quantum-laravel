<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Kelas</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; margin-top: 50px; background-color: #f8f9fa; }
        .container { display: flex; gap: 30px; }
        .form-card, .summary-card { background-color: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .form-card { width: 450px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 15px; background-color: #0d6efd; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
        button:hover { background-color: #0b5ed7; }
        .summary-card h3 { margin-top: 0; }
        .price { font-size: 24px; color: #198754; font-weight: bold; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <h2>Lengkapi Data Diri</h2>
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap Anda" required>

                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" placeholder="contoh@email.com" required>

                <label for="whatsapp">Nomor WhatsApp</label>
                <input type="text" id="whatsapp" name="whatsapp" placeholder="081234567890" required>

                <button type="submit">Lanjutkan Pembayaran</button>
            </form>
        </div>

        <div class="summary-card">
            <h3>Ringkasan Pesanan</h3>
            <p>Kelas:</p>
            <p><strong>Kelas Online quantum telecommunication</strong></p>
            <p class="price">Rp 800.000</p>
        </div>
    </div>
</body>
</html>