<?php
$host = 'localhost';
$dbname = 'uas_erp';
$user = 'erp_user';
$pass = 'erp_password';

try {
    // Membuat instansiasi PDO dengan konfigurasi error handler interseptor
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    // Setel error handling agar melempar exception demi keamanan siber
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>
