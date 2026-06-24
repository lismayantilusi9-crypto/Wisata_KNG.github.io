<?php
session_start(); // Memulai session untuk mempertahankan status data pengguna antar halaman.
require 'koneksi.php'; // Menyisipkan file koneksi database secara wajib agar halaman ini bisa terhubung ke MySQL.

// 1. Tangkap ID wisata yang diklik pengguna dari URL
if (!isset($_GET['id'])) { // Memeriksa jika parameter 'id' di dalam URL tidak ditemukan atau kosong.
    header("Location: index.php"); // Mengarahkan paksa pengunjung kembali ke halaman utama jika mencoba masuk tanpa ID.
    exit; // Menghentikan eksekusi kode program di bawahnya seketika.
}

$id = $_GET['id']; // Mengambil nilai angka ID dari URL untuk disimpan ke dalam variabel lokal.

// 2. Ambil data spesifik destinasi dari database berdasarkan ID-nya
$result = mysqli_query($conn, "SELECT * FROM destinasi WHERE id = $id"); // Menjalankan query MySQL untuk mengambil data tempat wisata yang memiliki ID yang cocok.

// Jika ID tidak ditemukan di database, kembalikan ke index
if (mysqli_num_rows($result) === 0) { // Memeriksa apakah jumlah baris data yang dihasilkan query bernilai 0 (data tidak ada).
    header("Location: index.php"); // Mengalihkan pengunjung kembali ke halaman beranda karena ID wisata palsu/tidak ada.
    exit; // Menghentikan seluruh proses script PHP halaman ini.
}

$row = mysqli_fetch_assoc($result); // Mengonversi record data wisata yang ditemukan menjadi bentuk array asosiatif.
?>
<html lang="id"> <head> <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title><?= $row['nama_wisata']; ?> - Detail Wisata</title> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" /> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> 
    
    <style> 
        /* Mengatur font global halaman, warna latar belakang abu-abu soft, dan warna teks utama. */
        body { font-family: 'Poppins', sans-serif; background: #f9f9f9; color: #2d3436; } 
        /* Mendesain kotak artikel putih di tengah dengan lengkungan sudut dan bayangan tipis. */
        .blog-container { max-width: 800px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); } 
        /* Mengatur gambar wisata agar lebar penuh, tinggi maksimal 450px, tidak gepeng, dan membulat di sudutnya. */
        .blog-img { width: 100%; max-height: 450px; object-fit: cover; border-radius: 10px; margin-bottom: 25px; } 
        /* Mendesain judul artikel tulisan nama wisata menjadi besar dan sangat tebal. */
        .blog-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 15px; } 
        /* Mengatur teks deskripsi artikel agar berukuran pas, berjarak renggang antar baris, dan rata kanan-kiri. */
        .blog-content { font-size: 1.1rem; line-height: 1.8; text-align: justify; color: #444; } 
    </style>
</head> 
<body> <div class="container"> 
        <div class="blog-container"> 
            <a href="index.php" class="btn btn-success btn-sm mb-4">← Kembali ke Beranda</a> 
            
            <h1 class="blog-title"><?= $row['nama_wisata']; ?></h1> 
            <hr> 

            <img src="gambar/<?= $row['gambar']; ?>" class="blog-img" alt="<?= $row['nama_wisata']; ?>"> 

            <div class="blog-content"> 
                <?php 
                // Jika deskripsi masih kosong di database, tampilkan teks default
                if (empty($row['deskripsi'])) { // Mengecek apakah kolom deskripsi wisata tersebut di database bernilai kosong.
                    echo "<p class='text-muted'><em>Deskripsi mengenai tempat wisata ini belum ditambahkan oleh Admin.</em></p>"; // Mencetak tulisan miring berwarna abu-abu jika belum ada deskripsi.
                } else { // Jalur alternatif jika kolom teks deskripsi di database terisi dan ada datanya.
                    // nl2br berfungsi agar saat kamu menekan 'Enter' di database, teksnya tetap ganti baris di HTML
                    echo nl2br($row['deskripsi']); // Mencetak data isi teks deskripsi asli sekaligus mengonversi enter/spasi baru menjadi tag break (<br>) HTML otomatis.
                }
                ?> // Menutup tag kode program logika PHP.
            </div> </div> </div> </body> </html> ```