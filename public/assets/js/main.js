// Aset data untuk semua kelas kita
const dataSemuaKelas = {
    webdev: {
        judul: "Kelas Online quantum telecomunication",
        tagline: "Bangun pondasi karir digital Anda dari mana saja, kapan saja.",
        deskripsi: "Kursus online Materi disampaikan lewat LIVE STREAMING di group FB tertutup. Jadi bisa diikuti darimanapun. Untuk pembahasan serta bedah kasus di group WA khusus peserta. Video siaran ulangnya bisa dan bisa didownload",
        instruktur: "TOMI SUDIARNO",
        materi: "hardware, software dan bisnis",
        durasi: "25x pertemuan ( 2 jam live/sesi)",
        harga: "Rp 800.000",
        gambar: "/assets/img/kelas-online.jpg",
        silabus: [
            { modul: "1: Konsultasi dan bedah kasus Via WA", detail: "Konsultasi dilakukan melalui grup WA atau chat pribadi." },
            { modul: "2: Penyampaian materi selama 25x pertemuan", detail: "Program ini mencakup total 25 kali pertemuan untuk penyampaian seluruh materi" },
            { modul: "3: Belajar Jam 19.30 - 21.30 WIB", detail: "Sesi pembelajaran terjadwal setiap hari pada malam hari, yaitu dari pukul 19.30 hingga 21.30 WIB.Setiap pertemuan berlangsung selama 2 jam" },
            { modul: "4: Konsultasi Bebas di Luar Jam Belajar:", detail: "Di luar jam belajar, peserta diperbolehkan berkonsultasi secara bebas terkait materi, tugas, atau kasus yang dihadapi.." }
        ]
    },
    datasci: {
        judul: "Kelas Offline Data Science",
        tagline: "Pengalaman belajar tatap muka yang intensif dan kolaboratif.",
        deskripsi: "Kelas tatap muka ini memberikan Anda kesempatan untuk belajar langsung dari praktisi industri, berdiskusi, dan mengerjakan proyek secara tim. Fokus pada penguasaan analisis data menggunakan Python dan tools relevan lainnya.",
        instruktur: "TOMI SUDIARNO",
        materi: "hardware, software dan bisnis.",
        durasi: "10 hari pelathan 2minggu magang",
        harga: "Rp 4.000.000",
        gambar: "/assets/img/kelas-offline.jpg",
        silabus: [
            { modul: "1: Materi disampaikan dalam kelas tatap muka", detail: "Pembelajaran dilakukan secara langsung (offline) di dalam kelas bersama instruktur, bukan melalui online atau daring." },
            { modul: "2: Teori 30% Praktik 70%", detail: "Materi tidak hanya disampaikan melalui penjelasan teori, tapi lebih banyak diarahkan pada praktik langsung." },
            { modul: "3: Durasi Belajar 8 jam", detail: "Setiap sesi pembelajaran berlangsung selama 8 jam penuh dalam sehari." },
            { modul: "4: Selesai pembelajaran bebas praktik", detail: "Peserta diperbolehkan untuk tetap datang dan berlatih setelah program selesai." }
        ]
    }
};

document.addEventListener('DOMContentLoaded', function () {
    const params = new URLSearchParams(window.location.search);
    const kelasId = params.get('id');
    const kelas = dataSemuaKelas[kelasId];

    const detailContainer = document.getElementById('detail-kelas-content');
    const paymentContainer = document.getElementById('konten-pembayaran');

    // === DETAIL KELAS ===
    if (detailContainer && kelas) {
        let silabusHTML = '<div class="accordion-container">';
        kelas.silabus.forEach(item => {
            silabusHTML += `<details class="accordion-item"><summary class="accordion-header">${item.modul}</summary><div class="accordion-content"><p>${item.detail}</p></div></details>`;
        });
        silabusHTML += '</div>';

        detailContainer.innerHTML = `
            <section class="kelas-hero">
                <a href="/" class="btn-secondary">← Beranda</a>
                <h1>${kelas.judul}</h1>
                <p class="kelas-tagline">${kelas.tagline}</p>
            </section>
            <div class="detail-layout">
                <div class="detail-kolom-kiri">
                    <h2>Deskripsi Kelas</h2>
                    <p>${kelas.deskripsi}</p>
                    <h2>Apa yang Akan Anda Pelajari?</h2>
                    ${silabusHTML}
                </div>
                <div class="detail-kolom-kanan">
                    <div class="info-card">
                        <img src="${kelas.gambar}" alt="${kelas.judul}" class="info-card-img">
                        <div class="info-card-body">
                            <div class="info-item"><strong>Instruktur:</strong> ${kelas.instruktur}</div>
                            <div class="info-item"><strong>Materi:</strong> ${kelas.materi}</div>
                            <div class="info-item"><strong>Durasi:</strong> ${kelas.durasi}</div>
                            <div class="info-item harga">${kelas.harga}</div>
                            <a href="/pembayaran?id=${kelasId}" class="btn btn-primary btn-block">Daftar Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>`;

        // Tambahkan efek animasi fade-in
        detailContainer.classList.add('fade-in');
        setTimeout(() => detailContainer.classList.add('show'), 50);
    }

    // === HALAMAN PEMBAYARAN ===
    if (paymentContainer && kelas) {
        paymentContainer.innerHTML = `
            <div class="kelas-hero">
                <a href="/" class="btn-secondary">← Beranda</a>
                <h1>Konfirmasi & Pembayaran</h1>
            </div>
            <div class="layout-pembayaran">
                <div class="form-pembayaran">
                    <h3>Lengkapi Data Diri</h3>
                    <form id="form-pembayaran">
                        <div class="form-group">
                            <label for="nama-lengkap">Nama Lengkap</label>
                            <input type="text" id="nama-lengkap" name="nama" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="whatsapp">Nomor WhatsApp</label>
                            <input type="tel" id="whatsapp" name="whatsapp" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Lanjutkan Pembayaran</button>
                    </form>
                </div>
                <div class="ringkasan-pembayaran">
                    <div class="info-card">
                        <img src="${kelas.gambar}" alt="${kelas.judul}" class="info-card-img">
                        <div class="info-card-body">
                            <h3>Ringkasan Pesanan</h3>
                            <p><strong>Kelas:</strong><br>${kelas.judul}</p>
                            <div class="info-item harga">${kelas.harga}</div>
                        </div>
                    </div>
                </div>
            </div>`;

        // Animasi fade-in
        paymentContainer.classList.add('fade-in');
        setTimeout(() => paymentContainer.classList.add('show'), 50);

        const form = document.getElementById('form-pembayaran');
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const nama = document.getElementById('nama-lengkap').value;
            const email = document.getElementById('email').value;
            const whatsapp = document.getElementById('whatsapp').value;

            // Redirect ke halaman checkout manual
            const query = new URLSearchParams({
                id: kelasId,
                nama: nama,
                email: email,
                whatsapp: whatsapp
            }).toString();

            window.location.href = `/checkout?${query}`;
        });
    }

    // Smooth scroll nav beranda
    const navBeranda = document.getElementById('nav-beranda');
    if (navBeranda) {
        navBeranda.addEventListener('click', function (event) {
            if (window.location.pathname === '/') {
                event.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    }

    // Efek fade-out saat klik tombol beranda
    document.addEventListener('click', function (e) {
        if (e.target.matches('.btn-secondary')) {
            e.preventDefault();
            document.body.classList.add('fade-out');
            setTimeout(() => {
                window.location.href = e.target.href;
            }, 300);
        }
    });
});
