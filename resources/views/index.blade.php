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
            <nav id="team-section">
                <a href="{{ url('/') }} " id="nav-beranda">Beranda</a>
                <a href="#team-section">Semua Kelas</a>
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
          
        </section id="team-section">
          <div style="text-align: center; margin-top: 40px;" data-aos="fade-up" data-aos-delay="300">
                <a href="#team-section" class="btn btn-secondary">Lihat Semua Kelas</a>
            </div>
    </main>

    <footer>
        <div class="card social-wrapper">
  <a href="https://www.instagram.com/quantum.telecommunication/" class="socialContainer containerOne">
    <svg class="socialSvg instagramSvg" viewBox="0 0 16 16"> <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"></path> </svg>
  </a>
  
  <a href="https://web.facebook.com/profile.php?id=100087446982173" class="socialContainer containerTwo">
    <svg class="socialSvg facebookSvg" viewBox="0 0 512 512"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M512 256C512 114.6 397.4 0 256 0S0 114.6 0 256C0 376 82.7 476.8 194.2 504.5l0-170.3-52.8 0 0-78.2 52.8 0 0-33.7c0-87.1 39.4-127.5 125-127.5 16.2 0 44.2 3.2 55.7 6.4l0 70.8c-6-.6-16.5-1-29.6-1-42 0-58.2 15.9-58.2 57.2l0 27.8 83.6 0-14.4 78.2-69.3 0 0 175.9C413.8 494.8 512 386.9 512 256z"/></svg>             </a>
    
  <a href="https://www.youtube.com/@quantumtelecom41" class="socialContainer containerThree">
    <svg class="socialSvg youtubeSvg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M581.7 188.1C575.5 164.4 556.9 145.8 533.4 139.5C490.9 128 320.1 128 320.1 128C320.1 128 149.3 128 106.7 139.5C83.2 145.8 64.7 164.4 58.4 188.1C47 231 47 320.4 47 320.4C47 320.4 47 409.8 58.4 452.7C64.7 476.3 83.2 494.2 106.7 500.5C149.3 512 320.1 512 320.1 512C320.1 512 490.9 512 533.5 500.5C557 494.2 575.5 476.3 581.8 452.7C593.2 409.8 593.2 320.4 593.2 320.4C593.2 320.4 593.2 231 581.8 188.1zM264.2 401.6L264.2 239.2L406.9 320.4L264.2 401.6z"/></svg>
  </a>
  
  <a href="https://wa.me/quantumika" class="socialContainer containerFour">
    <svg class="socialSvg whatsappSvg" viewBox="0 0 16 16"> <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"></path> </svg>
  </a>
</div>             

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
