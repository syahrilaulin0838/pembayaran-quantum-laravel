<?php require 'navbar.php'; ?>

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
            <a href="{{ asset('assets/') }}">Semua Kelas</a>
        </nav>
    </div>
</header>