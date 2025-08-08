<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kelas - Quantum Telecommunication</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <header>
        {{-- Anda bisa include header parsial di sini jika mau --}}
    </header>

    <main>
        {{-- JavaScript akan mengisi konten detail kelas di dalam div ini --}}
        <div class="container" id="detail-kelas-content">
            <h2>Memuat detail kelas...</h2>
        </div>
    </main>

    <footer>
        {{-- Anda bisa include footer parsial di sini jika mau --}}
    </footer>

    {{-- Panggil main.js di akhir body --}}
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>