<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $qty = (int)$_POST['qty'];
    $action = $_POST['action']; // Berupa 'tambah' atau 'kurang'

    if (empty($id) || $qty <= 0) {
        die("Kuantitas atau ID barang tidak boleh kosong / bernilai negatif!");
    }

    try {
        // Memilih kueri logika matematika berdasarkan aksi penyesuaian stok
        if ($action == 'tambah') {
            $sql = "UPDATE products SET stock = stock + :jumlah WHERE id = :id";
        } elseif ($action == 'kurang') {
            // Opsional: Cek ketersediaan kecukupan stok sebelum query pengurangan
            $checkStmt = $pdo->prepare("SELECT stock FROM products WHERE id = :id");
            $checkStmt->execute([':id' => $id]);
            $currentStock = (int)$checkStmt->fetchColumn();

            if ($currentStock - $qty < 0) {
                die("Operasi dibatalkan! Kuantitas penarikan melebihi persediaan fisik saat ini.");
            }

            $sql = "UPDATE products SET stock = stock - :jumlah WHERE id = :id";
        } else {
            die("Operasi ilegal!");
        }

        // Eksekusi prepared statement dengan aman
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':jumlah' => $qty,
            ':id' => $id
        ]);

        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        die("Pembaruan stok gagal: " . $e->getMessage());
    }
}
?>
