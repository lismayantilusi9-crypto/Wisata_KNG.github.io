<?php
session_start(); // Memulai session untuk mempertahankan status login pengguna di halaman beranda ini.

if (!isset($_SESSION['login'])) { // Mengecek apakah pengguna belum memiliki session login (belum masuk akun).
    header("Location: login.php"); // Mengarahkan paksa pengunjung kembali ke halaman login jika mencoba masuk tanpa izin.
    exit; // Menghentikan seluruh rangkaian proses eksekusi script PHP di bawahnya seketika.
}
?>
<html lang="id"> <head> <meta charset="UTF-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0" /> 
    <title>Pesona Wisata Kuningan</title> 

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <style>
        /* Mengatur setelan dasar jenis huruf, menghapus ruang jarak bawaan, dan mencegah konten bocor ke samping. */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Mengatur wadah logo di header agar teks dan gambar sejajar secara horizontal menggunakan flexbox. */
        .logo {
            display: flex;          
            align-items: center;    
            gap: 15px;              
            font-weight: 700;       
            font-size: 1.5rem;      
            color: #2d3436;         
        }

        /* Mengatur dimensi lebar gambar logo atas agar proporsional dan tidak terlalu besar. */
         .logo img {
            width: 60px;           
            height: auto;
            display: block;         
        }

        /* Mendesain bilah navigasi atas (header) agar melayang mengikuti scroll layar (sticky) dan memberi bayangan tipis. */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 10%;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Memberikan jarak renggang antar menu link navigasi dan menebalkan tulisan teksnya. */
        .nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #333;
            font-weight: 600;
        }

        /* Mendesain area banner utama (hero section) dengan warna latar abu-abu halus dan posisi konten seimbang. */
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 50px 10%;
            background: #f9f9f9;
        }

        /* Mengatur ukuran huruf judul besar di halaman beranda menjadi sangat mencolok. */
        .hero-text h1 {
            font-size: 3rem;
            color: #2d3436;
        }

        /* Mendesain tombol tautan agar berbentuk lonjong melengkung dengan warna latar belakang hijau sukses. */
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #198754;
            color: #fff;
            text-decoration: none;
            border-radius: 30px;
            margin-top: 20px;
        }

        /* Mengatur tata letak galeri destinasi wisata menjadi bentuk grid kotak-kotak yang otomatis menyesuaikan lebar layar. */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 50px 10%;
        }

        /* Mendesain kotak pembungkus kartu tempat wisata (card) dengan latar putih dan sudut melengkung halus. */
        .product-card {
            background: #fff;
            border-radius: 15px;
            padding: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
        }

        /* Mengatur foto di dalam kartu wisata agar tingginya seragam dan gambarnya terpotong rapi (tidak gepeng). */
        .product-card img {
            width: 100%;
            border-radius: 10px;
            height: 200px;
            object-fit: cover;
        }

        /* Mendesain bagian bawah website (footer) dengan warna gelap arang dan teks rata tengah. */
        footer {
            text-align: center;
            padding: 30px;
            background: #2d3436;
            color: #fff;
        }

        /* Mendesain posisi tombol WhatsApp agar melayang tetap di sudut kanan bawah layar monitor. */
        .whatsapp-floating-btn {
            position: fixed;
            bottom: 30px;
            right: 90px;
            background-color: #25d366;
            color: #fff;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 2px 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        /* Memberikan efek membesar sedikit saat kursor mouse diarahkan tepat di atas tombol WhatsApp. */
        .whatsapp-floating-btn:hover {
            transform: scale(1.1);
            background-color: #20ba5a;
            color: #fff;
        }
    </style>
</head> 
<body> <header class="header">
        <div class="logo">
            <img src="gambar/logo.png" alt="Logo" width="60"/> WISATA KUNINGAN
        </div>

        <nav class="nav">
            <a href="#home">Beranda</a>
            <a href="#destinasi">Destinasi</a>
            <a href="logout.php" style="color: #d63031;">Logout</a>
        </nav>
    </header>

    <section id="home" class="hero">
        <div class="hero-text" data-aos="fade-right">
            <h1>Cek Pesona <br>Wisata Kuningan</h1>
            <p>Temukan keindahan alam dan budaya di kaki Gunung Ciremai.</p>
            <a href="#destinasi" class="btn">Lihat Destinasi</a>
        </div>
        <img src="gambar/gambar.png" width="400" data-aos="fade-left" alt="Banner Wisata" />
    </section>

    <section id="destinasi" class="grid">
    <?php
    require 'koneksi.php'; // Menghubungkan koneksi database agar query data MySQL bisa dijalankan di halaman ini.
    
    $result = mysqli_query($conn, "SELECT * FROM destinasi"); // Mengambil seluruh baris rekaman data dari tabel destinasi.
    
    $delay = 0; // Menyiapkan variabel awal angka milidetik delay untuk jeda waktu bergantian animasi AOS.
    while ($row = mysqli_fetch_assoc($result)) : // Membuka perulangan (while) untuk memecah data wisata menjadi array asosiatif per baris.
        
        // --- LOGIKA FIX JALUR GAMBAR PINTAR ---
        $gambar_db = $row['gambar']; // Menyimpan nama atau jalur file gambar yang tertulis di dalam database.
        $nama_file_saja = basename($gambar_db); // Mengisolasi nama file asli agar bersih dari embel-embel folder.
        
        // Cek apakah kolom di database sudah mengandung teks 'gambar/' atau belum untuk mencegah folder ganda.
        if (strpos($gambar_db, 'gambar/') !== false) {
            $jalur_gambar = $gambar_db; // Jika sudah ada kata 'gambar/', pakai jalurnya langsung dari database secara utuh.
        } else {
            $jalur_gambar = "gambar/" . $nama_file_saja; // Jika belum ada, tambahkan string 'gambar/' secara otomatis di depannya.
        }
    ?>
        <a href="<?= htmlspecialchars($row['link_wisata']); ?>" target="_blank" style="text-decoration: none; color: inherit;">
            
            <div data-aos="fade-up" data-aos-delay="<?= $delay; ?>" class="product-card" style="cursor: pointer;">
                <img src="<?= $jalur_gambar; ?>" alt="<?= htmlspecialchars($row['nama_wisata']); ?>" />
                <h3><?= htmlspecialchars($row['nama_wisata']); ?></h3>
                
                <small style="color: #198754; font-weight: 600; display: block; margin-top: 5px;">Lihat Lokasi/Situs →</small>
            </div>

        </a>
    <?php 
        $delay += 100; // Menambahkan durasi delay 100 milidetik di setiap perulangan kartu agar animasinya muncul berurutan rapi.
    endwhile; // Menutup akhir dari baris perintah perulangan data pariwisata (while).
    ?>
</section>

    <footer>© 2026 Portal Wisata Kuningan - Kelompok5</footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Mengaktifkan sistem kerja library animasi AOS saat halaman digulirkan ke bawah.
        AOS.init({
            duration: 1000, // Durasi pergerakan animasi diatur berjalan selama 1000 milidetik (1 detik).
            once: true // Animasi hanya akan bergerak sekali saja saat pertama kali discroll (tidak berulang-ulang).
        });
        // Mencetak pesan penanda ke dalam sistem log konsol browser bahwa halaman sukses dimuat penuh.
        console.log("Aplikasi Wisata Kuningan Berhasil Dimuat");
    </script>
    
    <a href="https://wa.me/6285860419863?text=Halo%20Admin,%20saya%20ingin%20tanya%20seputar%20Wisata%20Kuningan" 
       class="whatsapp-floating-btn" 
       target="_blank" 
       rel="noopener noreferrer">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
            <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79 1.1c4.368 0 7.926-3.56 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c1.1-4.147 4.544-7.52 8.71-7.52a6.55 6.55 0 0 1 4.66 1.931 6.55 6.55 0 0 1 1.928 4.66c-.004 4.147-3.356 7.519-7.494 7.519q-.185-.001-.366-.01zm2.85-4.87c-.16-.081-1.002-.494-1.16-.552-.16-.058-.276-.081-.392.081-.116.162-.447.552-.548.667-.101.115-.203.13-.362.05-.16-.08-.675-.249-1.286-.795-.477-.424-.799-.949-.893-1.109-.094-.16-.01-.247.07-.327.073-.072.16-.186.24-.279.08-.093.107-.156.16-.261.054-.105.027-.197-.013-.279-.04-.082-.392-.947-.538-1.293-.142-.343-.288-.297-.392-.302-.102-.005-.219-.005-.336-.005-.117 0-.307.043-.467.218-.16.175-.611.597-.611 1.454s.624 1.69.712 1.809c.088.12 1.226 1.872 2.97 2.623.415.178.739.284.992.364.417.132.796.114 1.096.07.334-.049 1.002-.41 1.143-.806.142-.397.142-.736.1-.806-.042-.07-.156-.11-.317-.19"/>
        </svg>
    </a>
</body> 
</html>