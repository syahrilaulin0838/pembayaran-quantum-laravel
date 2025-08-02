<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quantum Telecommunication - Kelas Profesional</title>

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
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
                <a href="{{ url('/') }} " id="nav-beranda">Beranda</a>
                <a href="{{ url('/kelas') }}">Semua Kelas</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- Hero Section -->
        <section style="text-align: center; margin-bottom: 50px;">
            <h1 class="hero-title">Investasi Skill Hari Ini,<br>Kuasai Teknologi Masa Depan.</h1>
            <p style="max-width: 600px; margin: auto;">
                Kami bimbing dari NOL sampai benar-benar MAHIR. InsyaAllah mudah dipahami dan diaplikasikan bahkan oleh orang yang tidak pernah belajar elektronika sekalipun.
            </p>
        </section>

        <!-- Featured Classes Section -->
        <section class="featured-classes">
            <h2 data-aos="fade-up">Program Unggulan Kami</h2>
            <div class="kelas-grid">
                    
                <!-- Kelas Online -->
                <div class="kelas-card" data-aos="fade-up">
                    <img src="{{ asset('assets/img/kelas-online.jpg') }}" alt="Kelas Online">
                    <div class="kelas-card-content">
                        <h2>Kelas Online<br>Quantum Telecommunication</h2>
                        <p>
                            Kursus online disampaikan lewat LIVE STREAMING di grup FB tertutup. Bisa diikuti darimanapun.
                            Diskusi dan bedah kasus lewat grup WA khusus peserta. Video siaran ulang bisa ditonton kapan saja dan dapat diunduh.
                        </p>
                        <p class="harga">Rp 800.000</p>
                        <a href="{{ url('/detail-kelas') }}?id=webdev" class="btn btn-primary">Lihat Detail</a>
                    </div>
                </div>

                <!-- Kelas Offline -->
                <div class="kelas-card" data-aos="fade-up" data-aos-delay="150">
                    <img src="{{ asset('assets/img/kelas-offline.jpg') }}" alt="Kelas Offline">
                    <div class="kelas-card-content">
                        <h2>Kelas Offline<br>Quantum Telecommunication</h2>
                        <p>
                            Kursus ditempat kami tanpa batas waktu. Setelah bergabung, peserta dapat menikmati fasilitas seumur hidup dan mengulang materi sampai benar-benar menguasai.
                        </p>
                        <p class="harga">Rp 4.000.000</p>
                        <a href="{{ url('/detail-kelas') }}?id=datasci" class="btn btn-primary">Lihat Detail</a>
                    </div>
                </div>
                
            </div>
                @include('partials.team-section')
             @include('partials.gallery')
          
        </section>
          <div style="text-align: center; margin-top: 40px;" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ url('/kelas') }}" class="btn btn-secondary">Lihat Semua Kelas</a>
            </div>
    </main>

    <footer>
        <p>&copy; 2025 Quantum Telecommunication. All Rights Reserved.</p>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
        });
    </script>

    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
