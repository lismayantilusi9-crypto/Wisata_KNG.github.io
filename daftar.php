<?php
// Memanggil koneksi database
include "koneksi.php"; 

$pesan = ""; 
$status = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $username = mysqli_real_escape_string($conn, $_POST['username']); 
    $password = $_POST['password']; 

    // 1. Periksa apakah username sudah terdaftar di tabel 'users'
    $query_cek = "SELECT * FROM users WHERE username='$username'"; 
    $cek_user = mysqli_query($conn, $query_cek); 
    
    if (!$cek_user) { 
        $pesan = "Error database: " . mysqli_error($conn); 
        $status = "gagal"; 
    } else { 
        if (mysqli_num_rows($cek_user) > 0) { 
            $pesan = "Username sudah digunakan, silakan pilih nama lain!"; 
            $status = "gagal"; 
        } else { 
            // 2. DISINI PERUBAHANNYA: Menambahkan kolom 'role' dengan isi 'pengunjung' secara otomatis
            $query_insert = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'pengunjung')"; 
            $insert = mysqli_query($conn, $query_insert); 

            if ($insert) { 
                $pesan = "Pendaftaran Berhasil! Silakan login."; 
                $status = "sukses"; 
            } else { 
                $pesan = "Gagal mendaftar: " . mysqli_error($conn); 
                $status = "gagal"; 
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Daftar Akun Portal Wisata</title> 
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    
    <style> 
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Montserrat', sans-serif; } 
        body { background-color: #f3f4f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 40px 20px; position: relative; } 
        
        .card { 
            background-color: #ffffff; 
            width: 100%; 
            max-width: 380px; 
            padding: 30px 25px; 
            border-radius: 10px; 
            box-shadow: 0 4px 25px rgba(0,0,0,0.04); 
            text-align: center; 
            position: relative;
            z-index: 2;
            margin-top: 70px;
        } 
        
        .top-logo-container {
            position: absolute;
            top: -65px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 120px;
            z-index: 3;
        } 
        .top-logo-container img { width: 100%; height: 100%; object-fit: contain; } 

        .title { color: #1e4620; font-size: 1.1rem; font-weight: 700; margin-top: 55px; margin-bottom: 20px; letter-spacing: 0.5px; } 
        
        .alert { padding: 10px; border-radius: 6px; font-size: 0.8rem; margin-bottom: 15px; font-weight: 500; text-align: center; } 
        .alert-gagal { background-color: #ffebee; color: #c62828; border: 1px solid #ffcdd2; } 
        .alert-sukses { background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; } 
        
        .form-group { margin-bottom: 15px; position: relative; } 
        .wrapper { position: relative; display: flex; align-items: center; } 
        .wrapper i { position: absolute; left: 14px; color: #2e6930; font-size: 1rem; } 
        
        .wrapper input {
            width: 100%;
            padding: 11px 15px 11px 40px;
            border: 1.5px solid #2e6930;
            border-radius: 6px;
            font-size: 0.88rem;
            color: #333;
            outline: none;
            background-color: #fafafa;
            transition: all 0.3s ease;
        } 
        .wrapper input:focus { background-color: #ffffff; box-shadow: 0 0 0 3px rgba(46, 105, 48, 0.15); } 
        
        .btn-daftar {
            width: 100%;
            padding: 11px;
            background-color: #1b5e20;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
        } 
        .btn-daftar:hover { background-color: #123c15; } 
        
        .link-back { display: inline-block; margin: 10px 0 15px 0; color: #2e6930; text-decoration: none; font-size: 0.85rem; font-weight: 600; } 
        .link-back:hover { text-decoration: underline; } 

        .bottom-logo-container { margin-top: 25px; margin-bottom: 10px; display: flex; justify-content: center; } 
        .bottom-logo-container img { max-width: 130px; height: auto; object-fit: contain; opacity: 0.85; } 
    </style>
</head> 
<body> 

    <div class="card"> 
        <div class="top-logo-container"> 
            <img src="gambar/logo luar.png" alt="Logo Pesona Wisata Kuningan"> 
        </div> 

        <h2 class="title">BUAT AKUN BARU</h2> 

        <?php if (!empty($pesan)): ?>
            <div class="alert alert-<?php echo $status == 'sukses' ? 'sukses' : 'gagal'; ?>"> 
                <?php echo $pesan; ?>
            </div> 
        <?php endif; ?>

        <form action="" method="POST"> 
            <div class="form-group"> 
                <div class="wrapper"> 
                    <i class="fa-regular fa-user"></i> 
                    <input type="text" name="username" placeholder="Buat Username Baru" required> 
                </div> 
            </div> 

            <div class="form-group"> 
                <div class="wrapper"> 
                    <i class="fa-solid fa-key"></i> 
                    <input type="password" name="password" placeholder="Buat Password Baru" required> 
                </div> 
            </div> 

            <button type="submit" class="btn-daftar">Daftar Akun</button> 
        </form> 

        <div class="bottom-logo-container"> 
            <img src="gambar/logo bawah.png" alt="Teks Pesona Wisata Kuningan"> 
        </div> 

        <a href="login.php" class="link-back"><i class="fa-solid fa-arrow-left"></i> Kembali ke Halaman Login</a> 
    </div> 

</body> 
</html>