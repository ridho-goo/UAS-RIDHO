<?php
require 'koneksi.php';

// Mengambil parameter 'id' tipe data GET
$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // AMAN: Melindungi proses penghapusan dari serangan SQL injection
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        die("Gagal menghapus produk: " . $e->getMessage());
    }
}

// Setelah selesai diproses, alihkan kembali browser pengguna ke katalog utama
header("Location: index.php");
exit;
