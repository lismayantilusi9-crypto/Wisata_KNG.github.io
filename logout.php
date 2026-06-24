<?php
session_start(); // Memulai atau mengaktifkan kembali session yang sedang berjalan di server.

session_unset(); // Mengosongkan semua data dan variabel yang tersimpan di dalam session login user.

session_destroy(); // Menghancurkan dan menghapus total file session fisik dari memori server.

// --- PROSES PENGHAPUSAN COOKIE (FITUR REMEMBER ME) ---
// Cara PHP menghapus cookie adalah dengan menyetel ulang waktunya mundur ke masa lalu (time() - 3600).
// Karena status waktunya sudah kedaluwarsa/basi, otomatis browser akan langsung menghapusnya.

setcookie('login_id', '', time() - 3600); // Menghapus cookie 'login_id' dari browser pengguna.
setcookie('key', '', time() - 3600); // Menghapus cookie 'key' dari browser pengguna.

// --- PENGALIHAN HALAMAN ---
header("Location: login.php"); // Mengarahkan otomatis layar browser kembali ke halaman utama log masuk (login.php).

exit; // Menghentikan seluruh proses script program PHP pada halaman logout ini seketika.
?>