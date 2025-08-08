<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->name ?? 'Detail Kelas' }} - Quantum Telecommunication</title>

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    
    <style>
        .detail-page-main {
            padding: 2rem 0;
            animation: fadeIn 0.8s ease-out;
        }

        .breadcrumb {
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .breadcrumb a {
            color: var(--primary-color, #0f3fb9ff);
            text-decoration: none;
        }
        
        .breadcrumb span {
            color: var(--text-light, #6c757d);
        }

        .detail-container {
            display: grid;
            grid-template-columns: 1fr 350px; /* Layout 2 kolom */
            gap: 2.5rem;
            align-items: flex-start;
        }

        .course-main-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .course-main-content .short-desc {
            font-size: 1.1rem;
            color: var(--text-light, #6c757d);
            margin-bottom: 2rem;
        }
        
        .course-main-content .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-top: 2.5rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid var(--border-color, #e0e0e0);
            padding-bottom: 0.5rem;
        }

        .course-main-content .long-desc p {
            line-height: 1.7;
        }

        .curriculum-list .module {
            background-color: #f8fafc;
            border: 1px solid var(--border-color, #e0e0e0);
            border-radius: 8px;
            padding: 1rem 1.5rem;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
        }
        
        .curriculum-list .module-icon {
            margin-right: 1rem;
            color: var(--primary-color, #0f3fb9ff);
        }

        /* Sidebar Card */
        .course-sidebar {
            position: sticky;
            top: 2rem;
        }

        .sidebar-card {
            border: 1px solid var(--border-color, #e0e0e0);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .sidebar-card .card-media img {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
        }

        .sidebar-card .card-body {
            padding: 1.5rem;
        }

        .sidebar-card .price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--accent-color, #dc3545);
            margin-bottom: 1rem;
        }
        
        .sidebar-card .btn-enroll {
            width: 100%;
            text-align: center;
            padding: 0.8rem;
            font-size: 1.1rem;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin-top: 1.5rem;
        }

        .info-list li {
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            margin-bottom: 0.75rem;
            color: var(--text-light, #6c757d);
        }
        
        .info-list li svg {
            margin-right: 0.75rem;
            color: var(--primary-color, #0f3fb9ff);
            flex-shrink: 0;
        }

        /* Media Query untuk Responsif */
        @media (max-width: 992px) {
            .detail-container {
                grid-template-columns: 1fr; /* Jadi 1 kolom di tablet */
            }
        }
        
        @media (max-width: 768px) {
            .course-main-content h1 {
                font-size: 2rem;
            }
        }
    </style>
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
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ url('/#semua-kelas') }}">Semua Kelas</a>
            </nav>
        </div>
    </header>

    <main class="container detail-page-main">
        
        <div class="breadcrumb" data-aos="fade-down">
            <a href="{{ url('/') }}">Beranda</a> &nbsp;/&nbsp; 
            <a href="{{ url('/#semua-kelas') }}">Semua Kelas</a> &nbsp;/&nbsp; 
            <span>{{ $course->name ?? 'Detail Kelas' }}</span>
        </div>

        <div class="detail-container">
            
            <div class="course-main-content">
                <h1 data-aos="fade-up">{{ $course->name ?? 'Nama Kelas Belum Tersedia' }}</h1>
                <p class="short-desc" data-aos="fade-up" data-aos-delay="100">{{ $course->short_description ?? 'Deskripsi singkat mengenai kelas ini.' }}</p>

                <div class="long-desc" data-aos="fade-up" data-aos-delay="200">
                    <h2 class="section-title">Deskripsi Lengkap</h2>
                    <p>{{ $course->long_description ?? 'Deskripsi lengkap tentang apa yang akan dipelajari, untuk siapa kelas ini, dan tujuan pembelajaran.' }}</p>
                </div>
                
                <div class="curriculum" data-aos="fade-up" data-aos-delay="300">
                    <h2 class="section-title">Materi yang Akan Dipelajari</h2>
                    <div class="curriculum-list">
                        @forelse ($course->modules ?? [] as $module)
                            <div class="module">
                                <div class="module-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                                </div>
                                <span>{{ $module->name }}</span>
                            </div>
                        @empty
                            <div class="module">
                                <span>Materi akan segera diperbarui.</span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <aside class="course-sidebar" data-aos="fade-left" data-aos-delay="200">
                <div class="sidebar-card">
                    <div class="card-media">
                        <img src="{{ asset($course->image_path ?? 'assets/img/default-kelas.jpg') }}" alt="{{ $course->name ?? 'Gambar Kelas' }}">
                    </div>
                    <div class="card-body">
                        <p class="price">Rp {{ number_format($course->price ?? 0, 0, ',', '.') }}</p>
                        <a href="{{ url('/checkout') }}?course_id={{ $course->id ?? '' }}" class="btn btn-primary btn-enroll">Daftar Sekarang</a>

                        <ul class="info-list">
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                <span>Untuk {{ $course->level ?? 'Semua Level' }}</span>
                            </li>
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                <span>Akses Seumur Hidup</span>
                            </li>
                             <li>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v15H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                                <span>Sertifikat Kelulusan</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <footer>
        <div class="card social-wrapper">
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