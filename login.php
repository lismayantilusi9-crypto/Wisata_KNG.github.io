<?php
// Memulai session untuk menyimpan status login user
session_start(); 

// Memanggil file koneksi database
include "koneksi.php";  

$error_message = ""; 

// Memproses data ketika tombol login ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $username = mysqli_real_escape_string($conn, $_POST['username']); 
    $password = $_POST['password']; 

    // Query memeriksa kecocokan di tabel 'users'
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'"; 
    $result = mysqli_query($conn, $query); 

    if ($result && mysqli_num_rows($result) === 1) { 
        $row = mysqli_fetch_assoc($result); 
        
        // Menyimpan session login
        $_SESSION['login'] = true; 
        $_SESSION['username'] = $row['username']; 
        $_SESSION['role'] = $row['role']; // Menggunakan 'role' sesuai kolom database

        // LOGIKA PEMBAGIAN HALAMAN
        if ($_SESSION['role'] === 'admin') {
            header("Location: admin.php"); 
            exit();
        } else {
            header("Location: index.php"); 
            exit();
        }
    } else { 
        $error_message = "Username atau Password Anda salah!"; 
    }
}
?>
<!DOCTYPE html>
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Login ke Portal Wisata Kuningan</title> 
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    
    <style> 
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Montserrat', sans-serif; } 
        body { background-color: #f3f4f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 40px 20px; position: relative; } 

        .login-card {
            background-color: #ffffff;
            width: 100%;
            max-width: 380px;
            padding: 30px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.04);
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

        .login-title {
            color: #1e4620;
            font-size: 1.1rem;
            font-weight: 700;
            margin-top: 55px;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        } 

        .alert-danger {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            margin-bottom: 15px;
            font-weight: 500;
            border: 1px solid #ffcdd2;
        } 

        .form-group { margin-bottom: 15px; position: relative; } 
        .input-wrapper { position: relative; display: flex; align-items: center; } 
        .input-wrapper i { position: absolute; left: 14px; color: #2e6930; font-size: 1rem; } 

        .input-wrapper input {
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
        .input-wrapper input:focus { background-color: #ffffff; box-shadow: 0 0 0 3px rgba(46, 105, 48, 0.15); } 

        .register-link { display: inline-block; margin: 10px 0 15px 0; color: #2e6930; text-decoration: none; font-size: 0.85rem; font-weight: 600; } 
        .register-link:hover { text-decoration: underline; } 

        .btn-masuk {
            width: 100%;
            padding: 11px;
            background-color: #1b5e20;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            transition: background-color 0.2s;
            text-transform: uppercase;
            letter-spacing: 1px;
        } 
        .btn-masuk:hover { background-color: #123c15; } 

        .bottom-logo-container { margin-top: 25px; margin-bottom: 10px; display: flex; justify-content: center; } 
        .bottom-logo-container img { max-width: 130px; height: auto; object-fit: contain; opacity: 0.85; } 

        .footer-text { font-size: 0.7rem; color: #888; margin-top: 5px; } 
    </style>
</head> 
<body> 
    <div class="login-card"> 
        <div class="top-logo-container"> 
            <img src="gambar/logo luar.png" alt="Logo Pesona Wisata Kuningan"> 
        </div> 

        <h2 class="login-title">LOGIN KE PORTAL WISATA</h2> 

        <?php if (!empty($error_message)): ?> 
            <div class="alert-danger"><?php echo $error_message; ?></div> 
        <?php endif; ?> 

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST"> 
            <div class="form-group"> 
                <div class="input-wrapper"> 
                    <i class="fa-regular fa-user"></i> 
                    <input type="text" id="username" name="username" placeholder="Username" required> 
                </div> 
            </div> 

            <div class="form-group"> 
                <div class="input-wrapper"> 
                    <i class="fa-solid fa-key"></i> 
                    <input type="password" id="password" name="password" placeholder="Password" required> 
                </div> 
            </div> 

            <a href="daftar.php" class="register-link">Daftar Sekarang</a> 

            <button type="submit" class="btn-masuk"> 
                Masuk <i class="fa-solid fa-mountain"></i> 
            </button> 
        </form> 

        <div class="bottom-logo-container"> 
            <img src="gambar/logo bawah.png" alt="Teks Pesona Wisata Kuningan"> 
        </div> 

        <div class="footer-text"> 
            &copy; 2026 Pariwisata Kuningan 
        </div> 
    </div> 
</body> 
</html>