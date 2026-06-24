<?php
session_start(); // Memulai session untuk mempertahankan status data login admin di halaman ini.
if (!isset($_SESSION['login'])) { // Mengecek apakah session login admin belum dibuat/terdaftar.
    header("Location: login.php"); // Mengarahkan paksa kembali ke halaman login jika admin mencoba masuk tanpa izin.
    exit; // Menghentikan seluruh rangkaian proses eksekusi script PHP di bawahnya.
}

require 'koneksi.php'; // Menyisipkan file koneksi database agar dapat menggunakan objek interaksi ke database MySQL.

// Tangkap ID data yang mau diedit dari URL layar sebelumnya
$id = $_GET['id']; // Mengambil nilai parameter ID unik objek wisata yang dikirim melalui link URL.
$result = mysqli_query($conn, "SELECT * FROM destinasi WHERE id = $id"); // Menjalankan query mengambil data destinasi yang spesifik sesuai dengan angka ID.
$data = mysqli_fetch_assoc($result); // Mengonversi record data wisata yang ditemukan ke dalam bentuk array asosiatif.

// PROSES UPDATE DATA SAAT TOMBOL DIKLIK
if (isset($_POST['update'])) { // Mengecek apakah form sudah dikirimkan dengan mendeteksi klik pada tombol bernama 'update'.
    $nama = $_POST['nama_wisata']; // Mengambil string nama wisata yang diinputkan dari kolom formulir teks.
    $link = $_POST['link_wisata']; // Mengambil string alamat tautan URL google maps wisata dari kolom formulir url.
    $gambarLama = $data['gambar']; // Menyimpan teks nama file gambar lama yang saat ini masih terdaftar di database.

    // Pengecekan: Apakah admin mengganti gambar baru?
    if ($_FILES['gambar']['error'] === 4) { // Angka 4 menandakan bahwa tidak ada file gambar baru yang diunggah oleh admin.
        $gambar = $gambarLama; // Jika tidak ada upload gambar baru, set variabel untuk tetap mempertahankan nama file foto lama.
    } else { // Kondisi jika admin memilih dan mengunggah berkas file gambar baru ke dalam form.
        $gambar = $_FILES['gambar']['name']; // Mengambil string nama asli dari file gambar baru yang diunggah.
        $tmpGambar = $_FILES['gambar']['tmp_name']; // Mengambil lokasi penyimpanan sementara file gambar baru di dalam server.
        move_uploaded_file($tmpGambar, "gambar/" . $gambar); // Memindahkan file gambar baru dari lokasi sementara ke dalam folder folder 'gambar/'.
    }

    // Eksekusi pembaruan data ke database
    mysqli_query($conn, "UPDATE destinasi SET nama_wisata='$nama', gambar='$gambar', link_wisata='$link' WHERE id=$id"); // Menjalankan perintah query SQL UPDATE untuk memperbarui rekron data di database MySQL.
    
    header("Location: admin.php"); // Mengalihkan otomatis halaman kembali ke dashboard admin utama setelah data sukses diubah.
    exit; // Menghentikan baris perintah kerja script PHP pasca pengalihan lokasi halaman.
}
?>
<html lang="id"> <head> <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Edit Destinasi Wisata</title> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" /> 
    
    <style> 
        /* Mengatur jenis font global, warna latar belakang abu-abu terang, dan jarak padding atas-bawah halaman. */
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; padding: 40px 0; } 
        /* Membatasi lebar kotak form edit maksimal 600px dan memposisikannya otomatis di tengah layar. */
        .card { max-width: 600px; margin: 0 auto; } 
    </style>
</head> 
<body> <div class="container"> 
    <div class="card p-4 shadow-sm"> 
        <h4 class="mb-4 text-warning">Ubah Info Destinasi Wisata</h4> 
        
        <form method="POST" enctype="multipart/form-data"> 
            <div class="mb-3"> 
                <label class="form-label">Nama Wisata</label> 
                <input type="text" name="nama_wisata" class="form-control" value="<?= $data['nama_wisata']; ?>" required> 
            </div> 
            
            <div class="mb-3"> 
                <label class="form-label">Gambar Saat Ini</label><br> 
                <img src="gambar/<?= $data['gambar']; ?>" width="150" class="img-thumbnail mb-2 d-block"> 
                
                <label class="form-label">Ganti Gambar Baru (Boleh Kosong)</label> 
                <input type="file" name="gambar" class="form-control"> 
            </div> 

            <div class="mb-3"> 
                <label class="form-label">Link Website / Google Maps Wisata</label> 
                <input type="url" name="link_wisata" class="form-control" value="<?= $data['link_wisata']; ?>" required> 
            </div> 
            
            <div class="d-flex gap-2"> 
                <button type="submit" name="update" class="btn btn-primary w-100">Simpan Perubahan</button> 
                <a href="admin.php" class="btn btn-secondary w-100">Batal</a> 
            </div> 
        </form> 
    </div> 
</div> 

</body> 
</html>