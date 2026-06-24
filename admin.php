<?php
session_start(); // Memulai session untuk menyimpan data login pengguna.
include "koneksi.php";  // Menghubungkan file lain agar kode dapat digunakan bersama.

// Cek apakah admin sudah login, jika belum kembalikan ke halaman login
if (!isset($_SESSION['login'])) { // Mengecek apakah session login belum ada.
    header("Location: login.php");  // Mengarahkan pengguna ke halaman lain.
    exit; // Baris kode digunakan sebagai bagian dari proses program website.
}

// Menggunakan nama tabel asli dari phpMyAdmin Anda
$nama_tabel = "destinasi"; // Menyimpan nama tabel database ke dalam variabel.
$pesan_aksi = ""; // Variabel untuk menyimpan pesan sukses atau error.

// ----------------------------------------------------
// PROSES CRUD 1: TAMBAH DATA WISATA BARU
// ----------------------------------------------------
if (isset($_POST['tambah_wisata'])) { // Mengecek apakah tombol tambah_wisata sudah ditekan pengguna.
    $nama_wisata = mysqli_real_escape_string($conn, $_POST['nama_wisata']); // Mengambil input nama wisata lalu mengamankan data dari karakter berbahaya.
    $link_wisata = mysqli_real_escape_string($conn, $_POST['link_wisata']); // Mengambil input link wisata lalu mengamankan data sebelum masuk database.
    
    $nama_file   = $_FILES['gambar']['name']; // Mengambil nama file gambar yang diupload pengguna.
    $tmp_file    = $_FILES['gambar']['tmp_name']; // Mengambil lokasi sementara file upload sebelum dipindahkan.
    
    $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp']; // Membuat daftar format gambar yang diperbolehkan.
    $ekstensi_file  = explode('.', $nama_file); // Memisahkan nama file berdasarkan tanda titik (.).
    $ekstensi_file  = strtolower(end($ekstensi_file)); // Mengambil ekstensi file lalu mengubahnya menjadi huruf kecil.
    
    if (!in_array($ekstensi_file, $ekstensi_valid)) { // Mengecek apakah format file tidak sesuai daftar yang diizinkan.
        $pesan_aksi = "<div class='alert-error'>Format file harus JPG, JPEG, PNG, atau WEBP!</div>"; // Menampilkan pesan error jika format file salah.
    } else {
        // Disimpan ke dalam folder gambar/ sesuai struktur folder Anda
        $nama_gambar_baru = 'gambar/' . uniqid() . '.' . $ekstensi_file; // Membuat nama file baru yang unik agar tidak bentrok dengan file lain.
        
        if (move_uploaded_file($tmp_file, $nama_gambar_baru)) { // Memindahkan file upload ke folder gambar/.
            $query_insert = "INSERT INTO $nama_tabel (nama_wisata, gambar, link_wisata) VALUES ('$nama_wisata', '$nama_gambar_baru', '$link_wisata')"; // Perintah SQL menambahkan data wisata ke database.
            if (mysqli_query($conn, $query_insert)) { // Menjalankan query insert ke database.
                $pesan_aksi = "<div class='alert-sukses'><i class='fa-solid fa-circle-check'></i> Sukses! Destinasi baru berhasil ditambahkan.</div>"; // Menampilkan pesan sukses jika data berhasil disimpan.
            } else {
                $pesan_aksi = "<div class='alert-error'>Gagal menyimpan ke database: " . mysqli_error($conn) . "</div>"; // Menampilkan pesan error jika gagal menyimpan data.
            }
        } else {
            $pesan_aksi = "<div class='alert-error'>Gagal mengunggah file gambar ke folder gambar/.</div>"; // Menampilkan pesan error jika upload gambar gagal.
        }
    }
}

// ----------------------------------------------------
// PROSES CRUD 2: HAPUS DATA WISATA
// ----------------------------------------------------
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') { // Mengecek apakah ada aksi hapus dari URL.
    $id_hapus = mysqli_real_escape_string($conn, $_GET['id']); // Mengambil ID data yang akan dihapus lalu diamankan.
    
    $query_cari = "SELECT gambar FROM $nama_tabel WHERE id = '$id_hapus'"; // Mengambil data gambar berdasarkan ID.
    $hasil_cari = mysqli_query($conn, $query_cari); // Menjalankan query pencarian data.
    
    if ($hasil_cari && mysqli_num_rows($hasil_cari) > 0) { // Mengecek apakah data ditemukan di database.
        $data_wisata = mysqli_fetch_assoc($hasil_cari); // Mengambil data hasil query menjadi array.
        $file_gambar_lama = $data_wisata['gambar']; // Mengambil nama file gambar lama.
        
        if (file_exists($file_gambar_lama)) { // Mengecek apakah file gambar ada di folder komputer.
            unlink($file_gambar_lama); // Menghapus file gambar fisik dari folder server.
        }
        
        $query_delete = "DELETE FROM $nama_tabel WHERE id = '$id_hapus'"; // Membuat query SQL untuk menghapus data.
        if (mysqli_query($conn, $query_delete)) { // Menjalankan query hapus data.
            header("Location: admin.php"); // Mengarahkan ulang ke halaman admin setelah data dihapus.
            exit; // Menghentikan program.
        }
    }
}

// Mengambil data terbaru dari tabel destinasi
$query  = "SELECT * FROM $nama_tabel ORDER BY id DESC"; // Mengambil semua data wisata dari database berdasarkan ID terbaru.
$result = mysqli_query($conn, $query); // Menjalankan query untuk mengambil data.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengelola Wisata Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* GLOBAL STYLING */
        /* Mengatur reset margin dan jenis font default seluruh halaman. */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Montserrat', sans-serif; }
        /* Mengatur warna latar belakang halaman dan warna teks utama. */
        body { background-color: #ffffff; color: #2d3748; min-height: 100vh; }

        /* NAVBAR GRADASI HIJAU PREMIUM */
        /* Mendesain navigasi atas dengan efek warna gradasi hijau, bayangan, dan menempel di layar atas. */
        .premium-navbar {
            background: linear-gradient(135deg, #1b7a4c 0%, #155d3a 100%); 
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(27, 122, 76, 0.15);
            border-bottom: 4px solid #ffd700;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        /* Mengatur posisi logo dan teks judul di navbar agar sejajar menyamping. */
        .navbar-brand { display: flex; align-items: center; gap: 18px; }
        /* Mengatur ukuran dimensi foto logo di navbar admin. */
        .navbar-brand img { width: 52px; height: 52px; object-fit: contain; }

        /* TULISAN JURAGAN DASHBOARD YANG REQ BAGUS */
        /* Memberikan desain teks tebal, huruf kapital, dan efek bayangan pada judul dashboard. */
        .navbar-brand h1 {
            color: #ffffff;
            font-size: 1.45rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Mengatur jarak antar tombol navigasi (Review Web dan Out). */
        .nav-buttons { display: flex; gap: 12px; }
        /* Kerangka dasar bentuk tombol navigasi atas agar melengkung dan berbayangan. */
        .btn-nav {
            padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; display: flex; align-items: center; gap: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        /* Mengatur warna kuning untuk tombol review website. */
        .btn-preview { background-color: #ffd700; color: #2d3748; }
        /* Mengubah warna kuning menjadi lebih cerah saat kursor menempel. */
        .btn-preview:hover { background-color: #ffea00; }
        /* Mengatur warna merah untuk tombol log out admin. */
        .btn-out { background-color: #d32f2f; color: #ffffff; }
        /* Mengubah warna merah menjadi lebih terang saat kursor menempel. */
        .btn-out:hover { background-color: #f44336; }

        /* Mengatur lebar konten utama agar rapi di tengah halaman. */
        .container { max-width: 1150px; margin: 40px auto; padding: 0 20px; }
        
        /* Membuat desain kotak putih modern berbayangan tebal untuk pembungkus form dan tabel. */
        .luxury-card {
            background: #ffffff; border-radius: 14px; padding: 35px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05); border: 1px solid #eef2f5; margin-bottom: 40px; position: relative;
        }
        /* Menambahkan hiasan garis vertikal hijau eksklusif di sisi sebelah kiri kotak card. */
        .luxury-card::before {
            content: ''; position: absolute; top: 0; left: 0; width: 6px; height: 100%;
            background: linear-gradient(to bottom, #1b7a4c, #155d3a);
            border-top-left-radius: 14px; border-bottom-left-radius: 14px;
        }

        /* Desain teks judul di dalam card kotak putih. */
        .card-title { color: #1b7a4c; font-size: 1.25rem; font-weight: 700; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; text-transform: uppercase; }
        /* Membagi area input menjadi dua kolom sejajar kiri dan kanan. */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        /* Memaksa input link koordinat maps agar memanjang penuh memakan dua kolom. */
        .full-row { grid-column: 1 / -1; }
        /* Desain teks petunjuk di atas kotak input. */
        .form-label { font-size: 0.8rem; font-weight: 700; color: #4a5568; text-transform: uppercase; margin-bottom: 8px; display: block; }
        
        /* Mendesain kotak input ketikan teks agar melengkung modern. */
        .input-premium { width: 100%; padding: 14px; border: 1.5px solid #cbd5e0; border-radius: 8px; font-size: 0.9rem; outline: none; background-color: #f8fafc; }
        /* Mengubah border input menjadi warna hijau menyala saat diklik admin. */
        .input-premium:focus { border-color: #1b7a4c; background-color: #ffffff; }

        /* Mendesain tombol simpan dengan gradasi warna hijau penuh dari kiri ke kanan. */
        .btn-submit-green {
            background: linear-gradient(135deg, #1b7a4c 0%, #155d3a 100%); color: #ffffff; border: none; padding: 15px; border-radius: 8px; font-size: 0.95rem; font-weight: 700; text-transform: uppercase; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 10px; width: 100%; margin-top: 15px;
        }

        /* Pembungkus tabel agar bisa digeser ke samping jika dibuka di layar smartphone. */
        .table-responsive { width: 100%; overflow-x: auto; border-radius: 10px; border: 1px solid #e2e8f0; }
        /* Desain dasar layout tabel data. */
        .premium-table { width: 100%; border-collapse: collapse; background: #ffffff; text-align: left; }
        /* Desain baris kepala judul kolom tabel. */
        .premium-table th { background-color: #f7fafc; color: #4a5568; padding: 15px 20px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; border-bottom: 2px solid #edf2f7; }
        /* Desain baris isi data di dalam tabel. */
        .premium-table td { padding: 15px 20px; border-bottom: 1px solid #edf2f7; font-size: 0.9rem; vertical-align: middle; }

        /* Mengatur ukuran kecil (thumbnail) foto wisata yang tampil di tabel admin. */
        .img-preview { width: 95px; height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e0; }
        /* Mengatur jarak agar tombol edit dan hapus tidak dempetan. */
        .action-container { display: flex; gap: 8px; }
        /* Desain tombol aksi data. */
        .btn-action { padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        /* Memberikan warna kuning soft pada tombol edit di tabel. */
        .btn-edit-table { background: #fff8e1; color: #f57f17; border: 1px solid #ffe082; }
        /* Memberikan warna merah soft pada tombol hapus di tabel. */
        .btn-delete-table { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }

        /* Desain kotak notifikasi berwarna hijau jika data sukses masuk. */
        .alert-sukses { background-color: #e8f5e9; border-left: 4px solid #1b7a4c; color: #155d3a; padding: 15px; margin-bottom: 20px; font-weight: 600; }
        /* Desain kotak notifikasi berwarna merah jika sistem mendeteksi kesalahan. */
        .alert-error { background-color: #ffebee; border-left: 4px solid #c62828; color: #b71c1c; padding: 15px; margin-bottom: 20px; font-weight: 600; }
    </style>
</head>
<body>

    <nav class="premium-navbar">
        <div class="navbar-brand">
            <img src="gambar/logo%20luar.png" alt="Logo Kuda">
            <h1>Dashboard Pengelola</h1>
        </div>
        <div class="nav-buttons">
            <a href="index.php" class="btn-nav btn-preview"><i class="fa-solid fa-magnifying-glass"></i> Review Web</a>
            <a href="logout.php" class="btn-nav btn-out"><i class="fa-solid fa-right-from-bracket"></i> Out</a>
        </div>
    </nav>

    <div class="container">
        <?php echo $pesan_aksi; // Menampilkan variabel notifikasi sukses/gagal di layar admin. ?>

        <div class="luxury-card">
            <h2 class="card-title"><i class="fa-solid fa-circle-plus"></i> Tambah Destinasi Wisata Baru</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nama Destinasi Wisata</label>
                        <input type="text" name="nama_wisata" class="input-premium" placeholder="Contoh: Situ Cicerem..." required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pilih Foto Gambar</label>
                        <input type="file" name="gambar" class="input-premium" required>
                    </div>
                    <div class="form-group full-row">
                        <label class="form-label">Link Koordinat Google Maps</label>
                        <input type="url" name="link_wisata" class="input-premium" placeholder="https://maps.google.com/..." required>
                    </div>
                </div>
                <button type="submit" name="tambah_wisata" class="btn-submit-green">
                    Simpan Wisata ke Layar Utama <i class="fa-solid fa-cloud-arrow-up"></i>
                </button>
            </form>
        </div>

        <div class="luxury-card">
            <h2 class="card-title"><i class="fa-solid fa-folder-tree"></i> Daftar Wisata Aktif Saat Ini</h2>
            <div class="table-responsive">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">No</th> <th style="width: 120px;">Visual Gambar</th> <th>Nama Wisata</th> <th>Tautan Peta</th> <th style="width: 180px; text-align: center;">Aksi Data</th> </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; // Membuat variabel counter nomor urut tabel dimulai dari 1.
                        if ($result && mysqli_num_rows($result) > 0) { // Mengecek jika data hasil query dari database ada dan lebih dari 0.
                            while($row = mysqli_fetch_assoc($result)) { // Melakukan perulangan array data selama baris di database masih tersedia.
                                
                                $gambar_db = $row['gambar']; // Menyimpan data path file gambar database ke variabel lokal.
                                $nama_file_saja = basename($gambar_db); // Memotong path folder dan mengambil nama asli file gambarnya saja.
                                
                                // Memastikan path selalu mengarah ke folder gambar/ Anda
                                if (strpos($gambar_db, 'gambar/') !== false) { // Cek apakah teks string nama gambar mengandung folder 'gambar/'.
                                    $gambar_tampil = $gambar_db; // Jika ya, gunakan data path asli dari database.
                                } else {
                                    $gambar_tampil = 'gambar/' . $nama_file_saja; // Jika tidak, tambahkan teks folder 'gambar/' di depannya secara manual.
                                }
                        ?>
                        <tr>
                            <td style="text-align: center; font-weight: 600; color: #718096;"><?php echo $no++; // Mencetak nomor urut lalu menambah nilainya +1 secara otomatis. ?></td>
                            <td><img src="<?php echo htmlspecialchars($gambar_tampil); // Mengubah karakter khusus gambar menjadi teks HTML aman saat dicetak. ?>" class="img-preview" alt="Foto Wisata"></td>
                            <td style="font-weight: 700; color: #2d3748;"><?php echo htmlspecialchars($row['nama_wisata']); // Mencetak nama destinasi wisata dengan aman di dalam kolom tabel. ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars($row['link_wisata']); // Mencetak alamat link url destinasi google maps. ?>" target="_blank" style="color: #1b7a4c; font-weight: 600; text-decoration: none;">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Tautan Link
                                </a>
                            </td>
                            <td>
                                <div class="action-container" style="justify-content: center;">
                                    <a href="edit.php?id=<?php echo $row['id']; // Mengarahkan ke file edit.php dengan membawa parameter ID data terkait. ?>" class="btn-action btn-edit-table">Edit</a>
                                    <a href="admin.php?aksi=hapus&id=<?php echo $row['id']; // Mengarahkan perintah ke fungsi hapus di atas dengan membawa ID data terkait. ?>" class="btn-action btn-delete-table" onclick="return confirm('Apakah Anda yakin?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            } // Menutup kurung kurawal proses perulangan data (while loop).
                        } else { // Kondisi cadangan jika ternyata tidak ada data sama sekali di dalam database.
                        ?>
                        <tr><td colspan='5' style='text-align: center; color: #a0aec0; padding: 30px;'>Belum ada data destinasi wisata di database.</td></tr>
                        <?php
                        } // Menutup kurung kurawal kondisi pengecekan data (if else).
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>