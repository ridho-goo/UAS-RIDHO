<?php
require 'koneksi.php';

$error = '';

// Memproses input hanya ketika metode request berupa POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sku = trim($_POST['sku']);
    $product_name = trim($_POST['product_name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // Validasi data di level server (Backend Validation)
    if (empty($sku) || empty($product_name) || $price < 0 || $stock < 0) {
        $error = "Input data tidak valid!";
    } else {
        try {
            // AMAN: Menggunakan Prepared Statement PDO untuk menghindari SQL Injection
            $sql = "INSERT INTO products (sku, product_name, price, stock) 
                    VALUES (:sku, :product_name, :price, :stock)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':sku' => strtoupper($sku),
                ':product_name' => $product_name,
                ':price' => $price,
                ':stock' => $stock
            ]);

            // Redirect kembali ke halaman utama jika sukses
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            // Cek jika error dikarenakan SKU yang duplikat (Unique Constraint)
            if ($e->getCode() == 23000) {
                $error = "Error: Kode SKU '" . htmlspecialchars($sku) . "' sudah terdaftar.";
            } else {
                $error = "Gagal menyimpan produk: " . $e->getMessage();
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
    <title>Tambah Produk - Simple ERP</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        indigo: {
                            350: '#a5b4fc',
                            650: '#4f46e5',
                        },
                        purple: {
                            650: '#7c3aed',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-200 font-sans tracking-normal relative overflow-hidden pb-8 selection:bg-indigo-500/30 selection:text-white flex flex-col justify-between">
    <!-- Mesh Gradients (Frosted Aesthetic) -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600/15 rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute top-1/4 right-0 w-[500px] h-[500px] bg-purple-600/10 rounded-full blur-[160px] pointer-events-none"></div>
    
    <!-- Header -->
    <header class="border-b border-white/10 bg-white/5 backdrop-blur-xl relative z-20">
        <div class="max-w-7xl mx-auto px-4 py-6 flex items-center justify-between">
            <h1 class="text-xl font-bold tracking-tight text-white flex items-center gap-2">
                Simple ERP <span class="text-slate-400 font-normal">| Master Produk</span>
            </h1>
            <a href="index.php" class="px-3 py-1.5 border border-white/10 bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white rounded-lg transition-all text-xs font-semibold flex items-center gap-1">
                <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                Kembali ke Katalog
            </a>
        </div>
    </header>

    <!-- Main Container -->
    <main class="max-w-3xl mx-auto w-full px-4 py-12 relative z-10 flex-grow flex items-center justify-center">
        <div class="bg-indigo-950/40 border border-indigo-500/20 rounded-2xl p-6 backdrop-blur-md overflow-hidden shadow-2xl w-full">
            <div class="flex items-center justify-between pb-3 border-b border-white/5 mb-6">
                <h3 class="font-bold text-xs text-indigo-350 tracking-wider uppercase flex items-center gap-2">
                    <i data-lucide="plus-circle" class="h-4 w-4"></i>
                    SIMULATOR TAMBAH BARANG (tambah.php)
                </h3>
            </div>

            <?php if (!empty($error)): ?>
            <div class="mb-4 p-3 bg-rose-500/10 border border-rose-500/20 text-rose-300 rounded-lg text-xs flex items-center gap-2">
                <i data-lucide="alert-circle" class="h-4 w-4 shrink-0"></i>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-slate-400 block font-semibold">SKU Code *</label>
                        <input
                            type="text"
                            name="sku"
                            required
                            placeholder="e.g. PRD-109"
                            class="w-full px-3 py-2 bg-black/40 border border-white/10 rounded-lg text-white font-mono focus:outline-none focus:border-indigo-400"
                        />
                    </div>
                    <div class="space-y-1">
                        <label class="text-slate-400 block font-semibold">Stok Awal *</label>
                        <input
                            type="number"
                            name="stock"
                            required
                            min="0"
                            placeholder="0"
                            class="w-full px-3 py-2 bg-black/40 border border-white/10 rounded-lg text-white font-mono focus:outline-none focus:border-indigo-400"
                        />
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-slate-400 block font-semibold">Nama Produk *</label>
                    <input
                        type="text"
                        name="product_name"
                        required
                        placeholder="Nama barang..."
                        class="w-full px-3 py-2 bg-black/40 border border-white/10 rounded-lg text-white focus:outline-none focus:border-indigo-400"
                    />
                </div>

                <div class="space-y-1">
                    <label class="text-slate-400 block font-semibold">Harga Unit (Rp) *</label>
                    <input
                        type="number"
                        name="price"
                        required
                        min="0"
                        placeholder="Harga..."
                        class="w-full px-3 py-2 bg-black/40 border border-white/10 rounded-lg text-white font-mono focus:outline-none focus:border-indigo-400"
                    />
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
                    <a href="index.php" class="px-4 py-2 border border-white/10 text-slate-300 rounded-lg hover:bg-white/5 transition-all flex items-center justify-center font-bold">
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="px-5 py-2 bg-indigo-500 hover:bg-indigo-600 rounded-lg text-white font-bold transition-all shadow-md shadow-indigo-500/10 flex items-center justify-center"
                    >
                        Kirim POST (Simpan)
                    </button>
                </div>
            </form>
        </div>
    </main>

    <footer class="text-center py-4 border-t border-white/5 text-[10.5px] text-slate-500">
        <p>Simple ERP: Master Produk & Kontrol Stok • PHP Native Version • UAS Mandiri 2026</p>
    </footer>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
