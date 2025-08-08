<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pembayaran - Quantum Telecommunication</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

 <!-- <script type="text/javascript"
  src="https://app.sandbox.midtrans.com/snap/snap.js"
  data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script> -->

  <style>
    :root {
      --primary-color: #004aad;
      --background-light: #ffffff;
      --border-color: #d1d5db;
      --text-dark: #1f2937;
    }

    @keyframes fadeZoomIn {
      0% {
        opacity: 0;
        transform: scale(0.95) translateY(20px);
      }
      100% {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
    }

    .layout-pembayaran {
      display: flex;
      gap: 2rem;
      align-items: flex-start;
      margin-top: 2rem;
      animation: fadeZoomIn 0.8s ease forwards;
    }

    .form-pembayaran {
      flex: 2;
      background: var(--background-light);
      padding: 2rem;
      border-radius: 12px;
      border: 1px solid var(--border-color);
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
      opacity: 0;
      animation: fadeZoomIn 0.8s ease forwards;
      animation-delay: 0.2s;
      animation-fill-mode: forwards;
    }

    .ringkasan-pembayaran {
      flex: 1;
      opacity: 0;
      animation: fadeZoomIn 0.8s ease forwards;
      animation-delay: 0.4s;
      animation-fill-mode: forwards;
    }

    .ringkasan-pembayaran .info-card {
      position: sticky;
      top: 120px;
    }

    .form-pembayaran h3 {
      margin-top: 0;
      margin-bottom: 1.5rem;
      color: var(--text-dark);
      font-size: 1.5rem;
      border-left: 4px solid var(--primary-color);
      padding-left: 1rem;
    }

    .form-group {
      margin-bottom: 1.25rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: var(--text-dark);
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      font-size: 1rem;
      box-sizing: border-box;
      transition: border-color 0.3s, box-shadow 0.3s, transform 0.2s;
    }

    .form-group input:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.2);
      transform: scale(1.02);
    }

    @media (max-width: 768px) {
      .layout-pembayaran {
        flex-direction: column;
      }
      .ringkasan-pembayaran .info-card {
        position: static;
        top: auto;
      }
    }
  </style>
</head>
<body>
  <div id="bg-particles"></div>

  <header>
    <div class="container nav-container">
      <a href="{{ url('/') }}" class="logo">
        <img src="{{ asset('assets/img/logo.png') }}" alt="Logo Quantum Telecommunication" />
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
    <div class="container" id="konten-pembayaran">
      <h2>Memuat detail pembayaran...</h2>
    </div>
  </main>

  <footer>
    <div class="container footer-bottom">
      <p>&copy; 2025 Quantum Telecommunication. All Rights Reserved.</p>
    </div>
  </footer>

  <script src="{{ asset('assets/js/main.js') }}"></script>
  
</body>
</html>
