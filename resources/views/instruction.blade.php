Of course. I've added **DANA, BRI, and BNI** to the bank transfer options and corrected the copy-paste functionality for all buttons.

Here's the updated code:

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instruksi Pembayaran - Quantum Telecommunication</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />

    <style>
        .payment-page-container {
            max-width: 800px;
            margin: 2rem auto;
            animation: fadeZoomIn 0.8s ease forwards;
        }

        .instruction-card {
            background-color: var(--background-light);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .card-header {
            padding: 1.5rem 2rem;
            background-color: #0f3fb9ff;
            border-bottom: 1px solid var(--border-color);
        }

        .card-header h2 {
            margin: 0;
            font-size: 1.5rem;
            color: #ffffff; /* Mengubah warna teks header agar kontras */
        }

        .card-header p {
            margin: 0.25rem 0 0 0;
            color: #e2e8f0; /* Mencerahkan warna sub-teks header */
        }

        .card-body {
            padding: 2rem;
        }

        .order-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f8fafc;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }

        .order-id, .order-amount {
            font-size: 1rem;
        }

        .order-id span, .order-amount span {
            display: block;
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 0.25rem;
        }
        
        .order-id strong {
            font-family: 'Poppins', monospace;
            font-size: 1.1rem;
            color: var(--primary-color);
        }

        .order-amount strong {
            font-size: 1.5rem;
            color: var(--accent-color);
        }
        
        .copy-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            margin-left: 10px;
            opacity: 0.6;
            transition: opacity 0.3s;
        }
        .copy-btn:hover {
            opacity: 1;
        }
        
        /* Penyesuaian agar ikon copy sejajar dengan teks */
        .order-id strong, .bank-details {
            display: flex;
            align-items: center;
        }

        .tabs {
            display: flex;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
        }
        .tab-link {
            padding: 0.75rem 1.5rem;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            margin-bottom: -1px;
            font-weight: 600;
            color: var(--text-light);
            transition: all 0.3s;
        }
        .tab-link.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
        }
        
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
            animation: fadeZoomIn 0.5s;
        }

        .bank-list .bank-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        .bank-logo {
            width: 80px;
            margin-right: 1.5rem;
            object-fit: contain; /* Memastikan logo tidak terdistorsi */
            height: 25px; /* Menyamakan tinggi logo */
        }
        .bank-details p {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 600;
        }
        .bank-details span {
            font-size: 0.9rem;
            color: var(--text-light);
        }
        .bank-item .copy-btn {
            margin-left: auto;
        }

        .qris-content {
            text-align: center;
        }
        .qris-content img {
            max-width: 250px;
            border: 1px solid var(--border-color);
            padding: 10px;
            border-radius: 12px;
        }

        .confirmation-section {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: #f8fafc;
            border-radius: 12px;
            text-align: center;
        }
        .confirmation-section p {
            margin: 0 0 1rem 0;
        }
        .confirmation-box {
            background-color: var(--background-light);
            padding: 1rem;
            border-radius: 8px;
            border: 1px dashed #ced4da;
            display: inline-block;
            text-align: left;
        }
        
        #copy-feedback {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--secondary-color, #28a745); /* Fallback color */
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.5s, transform 0.5s;
            pointer-events: none;
        }
        #copy-feedback.show {
            opacity: 1;
            transform: translateX(-50%) translateY(-10px);
        }
    </style>
</head>
<body>
    <div id="bg-particles"></div>

    <header>
        <div class="container nav-container">
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Quantum Telecommunication" />
                <div class="logo-text">
                    <span class="logo-text-main">QUANTUM</span>
                    <span class="logo-text-sub">TELECOMMUNICATION</span>
                </div>
            </a>
            <nav>
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ url('/detail-kelas') }}">Semua Kelas</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="payment-page-container">
            <div class="instruction-card">
                <div class="card-header">
                    <h2>Instruksi Pembayaran</h2>
                    <p>Selesaikan dalam 24 jam untuk mengamankan tempat Anda.</p>
                </div>
                <div class="card-body">
                    <div class="order-details">
                        <div class="order-id">
                            <span>Order ID</span>
                            <strong>
                                <span id="order-id-text">{{ $transaction->order_id }}</span>
                                <button class="copy-btn" onclick="copyToClipboard('{{ $transaction->order_id }}', 'Order ID')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                </button>
                            </strong>
                        </div>
                        <div class="order-amount">
                            <span>Total Tagihan</span>
                            <strong>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="tabs">
                        <div class="tab-link active" onclick="openTab(event, 'bank-transfer')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 8px;"><path d="M3 10h18M3 6h18M3 14h18M3 18h18"/></svg>
                            Transfer Bank & E-Wallet
                        </div>
                        <div class="tab-link" onclick="openTab(event, 'qris')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 8px;"><path d="M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 0h6v6h-6z"/></svg>
                            QRIS
                        </div>
                    </div>

                    <div id="bank-transfer" class="tab-content active">
                        <p>Silakan transfer ke salah satu rekening atau e-wallet di bawah ini:</p>
                        <div class="bank-list">
                            <div class="bank-item">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia_logo.svg" alt="Logo BCA" class="bank-logo">
                                <div class="bank-details">
                                    <div>
                                        <p id="bca-number">4620681861</p>
                                        <span>a.n. ika fitrianingsih</span>
                                    </div>
                                    <button class="copy-btn" onclick="copyToClipboard('4620681861', 'Nomor Rekening BCA')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="bank-item">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg" alt="Logo Mandiri" class="bank-logo">
                                <div class="bank-details">
                                    <div>
                                       <p id="mandiri-number">135002042588</p>
                                       <span>a.n. ika fitrianingsih</span>
                                    </div>
                                    <button class="copy-btn" onclick="copyToClipboard('135002042588', 'Nomor Rekening Mandiri')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="bank-item">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/2/2e/BANK_BRI_logo.svg" alt="Logo BRI" class="bank-logo">
                                <div class="bank-details">
                                    <div>
                                       <p id="bri-number">012345678901234</p> <span>a.n. ika fitrianingsih</span>
                                    </div>
                                    <button class="copy-btn" onclick="copyToClipboard('012345678901234', 'Nomor Rekening BRI')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="bank-item">
                                <img src="https://upload.wikimedia.org/wikipedia/id/thumb/5/55/BNI_logo.svg/1200px-BNI_logo.svg.png" alt="Logo BNI" class="bank-logo">
                                <div class="bank-details">
                                     <div>
                                       <p id="bni-number">9876543210</p> <span>a.n. ika fitrianingsih</span>
                                     </div>
                                    <button class="copy-btn" onclick="copyToClipboard('9876543210', 'Nomor Rekening BNI')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="bank-item">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Logo_dana_blue.svg/2560px-Logo_dana_blue.svg.png" alt="Logo DANA" class="bank-logo">
                                <div class="bank-details">
                                    <div>
                                       <p id="dana-number">081298765432</p> <span>a.n. ika fitrianingsih</span>
                                    </div>
                                    <button class="copy-btn" onclick="copyToClipboard('081298765432', 'Nomor DANA')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="qris" class="tab-content">
                        <div class="qris-content">
                            <p>Scan menggunakan GoPay, OVO, DANA, ShopeePay, atau Mobile Banking Anda.</p>
                            <img src="{{ asset('img/kris.png') }}" alt="Kode QRIS untuk Pembayaran">
                        </div>
                    </div>

                    <div class="confirmation-section">
                        <h3>Langkah Terakhir: Konfirmasi</h3>
                        <p>Setelah membayar, silakan konfirmasi ke WhatsApp Admin di nomor <strong>081234567890</strong> dengan format:</p>
                        <div class="confirmation-box">Konfirmasi Pembayaran<br>
                            Order ID: {{ $transaction->order_id }}<br>
                            Nama: {{ $transaction->name }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
    
    <div id="copy-feedback">Tersalin!</div>

    <footer>
        <div class="container">
            <p style="text-align:center; padding-top: 20px;">&copy; 2025 Quantum Telecommunication. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Fungsi untuk Tab
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tab-link");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // Fungsi untuk menyalin teks ke clipboard
        function copyToClipboard(text, type) {
            // Gunakan navigator.clipboard API modern jika tersedia (lebih aman)
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(function() {
                    showFeedback(type + ' berhasil disalin!');
                }, function(err) {
                    showFeedback('Gagal menyalin');
                });
            } else {
                // Fallback untuk browser lama atau koneksi tidak aman
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.style.position = 'absolute';
                textarea.style.left = '-9999px';
                document.body.appendChild(textarea);
                textarea.select();
                try {
                    document.execCommand('copy');
                    showFeedback(type + ' berhasil disalin!');
                } catch (err) {
                    showFeedback('Gagal menyalin');
                }
                document.body.removeChild(textarea);
            }
        }
        
        // Fungsi untuk menampilkan notifikasi "Tersalin"
        function showFeedback(message) {
            const feedback = document.getElementById('copy-feedback');
            feedback.textContent = message;
            feedback.classList.add('show');
            setTimeout(() => {
                feedback.classList.remove('show');
            }, 2000);
        }
    </script>
</body>
</html>
``` 