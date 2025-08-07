// Aset data untuk semua kelas kita
const dataSemuaKelas = {
    // Data untuk Kelas Online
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
    // Data untuk Kelas Offline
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
            { modul: "2: Teori 30% Praktik 70%", detail: "Materi tidak hanya disampaikan melalui penjelasan teori, tapi lebih banyak diarahkan pada praktik langsung. Misalnya, setelah penjelasan konsep, peserta langsung mengerjakan latihan, simulasi, atau proyek kecil." },
            { modul: "3: Durasi Belajar 8 jam", detail: "Setiap sesi pembelajaran berlangsung selama 8 jam penuh dalam sehari, dengan jeda istirahat sesuai kebutuhan (biasanya ada break siang dan istirahat singkat)." },
            { modul: "4: Selesai pembelajaran bebas praktik", detail: "Setelah program pembelajaran utama selesai, peserta diperbolehkan (dan difasilitasi) untuk tetap datang dan menggunakan tempat atau peralatan untuk berlatih sendiri tanpa dipungut biaya tambahan." }
        ]
    }
};

// Fungsi ini dijalankan ketika halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const params = new URLSearchParams(window.location.search);
    const kelasId = params.get('id');
    const kelas = dataSemuaKelas[kelasId];

    const detailContainer = document.getElementById('detail-kelas-content');
    const paymentContainer = document.getElementById('konten-pembayaran');

    // === LOGIKA UNTUK HALAMAN DETAIL KELAS ===
    if (detailContainer && kelas) {
        let silabusHTML = '<div class="accordion-container">';
        kelas.silabus.forEach(item => {
            silabusHTML += `<details class="accordion-item"><summary class="accordion-header">${item.modul}</summary><div class="accordion-content"><p>${item.detail}</p></div></details>`;
        });
        silabusHTML += '</div>';

        detailContainer.innerHTML = `
            <section class="kelas-hero">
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
    }

    // === LOGIKA UNTUK HALAMAN PEMBAYARAN ===
    if (paymentContainer && kelas) {
        paymentContainer.innerHTML = `
            <div class="kelas-hero">
                <h1>Konfirmasi & Pembayaran</h1>
            </div>
            <div class="layout-pembayaran">
                <div class="form-pembayaran">
                    <h3>Lengkapi Data Diri</h3>
                    <form id="form-pembayaran">
                        <div class="form-group"><label for="nama-lengkap">Nama Lengkap</label><input type="text" id="nama-lengkap" name="nama" required></div>
                        <div class="form-group"><label for="email">Alamat Email</label><input type="email" id="email" name="email" required></div>
                        <div class="form-group"><label for="whatsapp">Nomor WhatsApp</label><input type="tel" id="whatsapp" name="whatsapp" required></div>
                    </form>
                </div>
                <div class="ringkasan-pembayaran">
                    <div class="info-card">
                         <img src="${kelas.gambar}" alt="${kelas.judul}" class="info-card-img">
                         <div class="info-card-body">
                            <h3>Ringkasan Pesanan</h3>
                            <p><strong>Kelas:</strong><br>${kelas.judul}</p>
                            <div class="info-item harga">${kelas.harga}</div>
                            <button type="submit" form="form-pembayaran" class="btn btn-primary btn-block">Lanjutkan Pembayaran</button>
                         </div>
                    </div>
                </div>
            </div>`;

        const form = document.getElementById('form-pembayaran');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = {
                kelasId: kelasId,
                name: document.getElementById('nama-lengkap').value,
                email: document.getElementById('email').value,
                whatsapp: document.getElementById('whatsapp').value,
            };

            fetch('/api/payment/create', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(formData),
            })
            .then(response => response.json())
            .then(data => {
                if (data.snap_token) {
                    window.snap.pay(data.snap_token, {
                        onSuccess: function(result){
                            alert("Pembayaran berhasil!");
                            console.log(result);
                        },
                        onPending: function(result){
                            alert("Menunggu pembayaran.");
                            console.log(result);
                        },
                        onError: function(result){
                            alert("Terjadi kesalahan.");
                            console.error(result);
                        },
                        onClose: function(){
                            alert("Kamu menutup popup pembayaran.");
                        }
                    });
                } else {
                    alert('Gagal membuat transaksi: ' + (data.error || 'Silakan cek kembali data Anda.'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan koneksi ke server. Pastikan server Laravel berjalan.');
            });
        });
    }

    // --- SMOOTH SCROLL TOMBOL NAV BERANDA ---
    const navBeranda = document.getElementById('nav-beranda');
    if (navBeranda) {
        navBeranda.addEventListener('click', function(event) {
            if (window.location.pathname === '/') {
                event.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        });
    }
});
