<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kelas - Quantum Telecommunication</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <div id="bg-particles"></div>


    <header>
        <div class="container nav-container">
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo Quantum Telecommunication">
                <div class="logo-text">
                    <span class="logo-text-main">QUANTUM</span>
                    <span class="logo-text-sub">TELECOMMUNICATION</span>
                </div>
            </a>
            <nav>
                <a href="index.html"class="btn">Beranda</a>
                <a href="kelas.html">Semua Kelas</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container" id="detail-kelas-content">
            <h2>Memuat detail kelas...</h2>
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