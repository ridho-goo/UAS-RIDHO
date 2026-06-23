<?php
require 'koneksi.php'; // Hubungkan ke database menggunakan PDO

try {
    // 1. Eksekusi query dengan prepared statement sederhana
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Hitung statistik dashboard
    $totalProductTypes = count($products);
    $totalStockSum = array_sum(array_column($products, 'stock'));
    $totalAssetValue = array_reduce($products, function($carry, $item) { 
        return $carry + ($item['price'] * $item['stock']); 
    }, 0);
} catch (PDOException $e) {
    die("Gagal mengambil data: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple ERP - Master Produk</title>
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
<body class="min-h-screen bg-slate-950 text-slate-200 font-sans tracking-normal relative overflow-hidden pb-8 selection:bg-indigo-500/30 selection:text-white">
    <!-- Mesh Gradients (Frosted Aesthetic) -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600/15 rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute top-1/4 right-0 w-[500px] h-[500px] bg-purple-600/10 rounded-full blur-[160px] pointer-events-none"></div>
    
    <!-- Header -->
    <header class="border-b border-white/10 bg-white/5 backdrop-blur-xl relative z-20">
        <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl md:text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    Simple ERP <span class="text-slate-400 font-normal">| Master Produk</span>
                </h1>
            </div>
            
            <div class="flex items-center gap-2">
                <a href="tambah.php" 
                   class="px-3.5 py-1.5 bg-gradient-to-r from-indigo-500 to-cyan-400 hover:opacity-90 text-white rounded-lg transition-all text-xs font-bold flex items-center gap-1.5 shadow-md">
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                    Tambah Produk
                </a>
            </div>
        </div>
    </header>

    <!-- Main Grid Workspace -->
    <main class="max-w-7xl mx-auto px-4 py-6 space-y-6 relative z-10">
        
        <!-- Simple Info Dashboard Row -->
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Card 1 -->
            <div class="bg-white/5 border border-white/10 p-4 rounded-xl backdrop-blur-md flex items-center justify-between">
                <div>
                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Katalog Produk</span>
                    <p class="text-xl font-bold text-white mt-0.5 font-mono"><?= $totalProductTypes ?> Item</p>
                </div>
                <i data-lucide="package" class="h-5 w-5 text-indigo-400"></i>
            </div>

            <!-- Card 2 -->
            <div class="bg-white/5 border border-white/10 p-4 rounded-xl backdrop-blur-md flex items-center justify-between">
                <div>
                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Total Fisik Persediaan</span>
                    <p class="text-xl font-bold text-white mt-0.5 font-mono"><?= $totalStockSum ?> Pcs</p>
                </div>
                <i data-lucide="trending-up" class="h-5 w-5 text-emerald-400"></i>
            </div>

            <!-- Card 3 -->
            <div class="bg-white/5 border border-white/10 p-4 rounded-xl backdrop-blur-md flex items-center justify-between">
                <div>
                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Nilai Inventaris</span>
                    <p class="text-xl font-bold text-white mt-0.5 font-mono">Rp <?= number_format($totalAssetValue, 0, ',', '.') ?></p>
                </div>
                <i data-lucide="coins" class="h-5 w-5 text-amber-400"></i>
            </div>
        </section>

        <!-- Master Content Partition -->
        <div class="space-y-4">
            
            <!-- Catalog Card -->
            <div class="bg-white/5 border border-white/10 rounded-xl shadow-xl overflow-hidden backdrop-blur-md">
                <div class="p-4 border-b border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="text-center sm:text-left">
                        <h3 class="font-bold text-white text-sm">Katalog Master Produk</h3>
                        <p class="text-xs text-slate-400" id="filter-status">Menampilkan semua <?= count($products) ?> produk</p>
                    </div>
                    <div class="relative w-full sm:w-[220px]">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-slate-400"></i>
                        <input
                            type="text"
                            id="search-input"
                            placeholder="Filter nama/SKU..."
                            class="w-full pl-8 pr-4 py-1 border border-white/15 rounded-lg text-xs bg-white/5 text-white placeholder-slate-400 focus:outline-none focus:border-indigo-400 transition-all"
                        />
                    </div>
                </div>

                <!-- Table rendering Area -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-300">
                        <thead class="bg-white/5 text-[10px] text-slate-400 uppercase tracking-wider border-b border-white/10">
                            <tr>
                                <th class="px-4 py-2.5">SKU</th>
                                <th class="px-4 py-2.5">Nama Produk</th>
                                <th class="px-4 py-2.5 text-right">Harga</th>
                                <th class="px-4 py-2.5 text-center w-12">Stok</th>
                                <th class="px-4 py-2.5 text-center w-48 font-semibold">Tindakan Stok (update_stok.php)</th>
                                <th class="px-4 py-2.5 text-center">Opsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5" id="product-table-body">
                            <?php if (empty($products)): ?>
                            <tr id="empty-row">
                                <td colSpan="6" class="px-4 py-8 text-center text-slate-400">
                                    Data produk kosong. Silakan tambah produk baru secara instan!
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($products as $p): ?>
                            <tr class="hover:bg-white/5 transition-colors product-row" data-sku="<?= htmlspecialchars(strtoupper($p['sku'])) ?>" data-name="<?= htmlspecialchars(strtolower($p['product_name'])) ?>">
                                <td class="px-4 py-3 font-mono font-bold text-indigo-300"><?= htmlspecialchars($p['sku']) ?></td>
                                <td class="px-4 py-3 font-semibold text-white leading-tight">
                                    <?= htmlspecialchars($p['product_name']) ?>
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-semibold">
                                    Rp <?= number_format($p['price'], 0, ',', '.') ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-block px-1.5 py-0.5 rounded font-mono font-bold text-[11px] <?= $p['stock'] == 0 ? 'bg-rose-500/20 text-rose-300' : 'bg-emerald-500/10 text-emerald-300' ?>">
                                        <?= $p['stock'] ?>
                                    </span>
                                </td>
                                <!-- Inline adjustment controls -->
                                <td class="px-4 py-2">
                                    <form action="update_stok.php" method="POST" class="flex items-center gap-1.5 justify-center">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <input
                                            type="number"
                                            name="qty"
                                            min="1"
                                            required
                                            placeholder="Qty"
                                            class="w-12 px-1 py-1 text-center border border-white/10 rounded text-xs bg-white/5 text-white"
                                        />
                                        <button
                                            type="submit"
                                            name="action"
                                            value="tambah"
                                            class="px-2 py-1 bg-emerald-500/20 text-emerald-300 border border-emerald-500/20 rounded hover:bg-emerald-500 hover:text-slate-950 transition-all font-bold text-[10px]"
                                        >
                                            + Inbound
                                        </button>
                                        <button
                                            type="submit"
                                            name="action"
                                            value="kurang"
                                            class="px-2 py-1 bg-rose-500/20 text-rose-300 border border-rose-500/20 rounded hover:bg-rose-500 hover:text-white transition-all font-bold text-[10px]"
                                        >
                                            - Outbound
                                        </button>
                                    </form>
                                </td>
                                <!-- Modif logic -->
                                <td class="px-4 py-2 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="edit.php?id=<?= $p['id'] ?>"
                                           class="p-1 border border-white/10 text-slate-300 hover:bg-white/10 rounded flex items-center justify-center"
                                           title="Ubah data">
                                            <i data-lucide="edit" class="h-3 w-3"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $p['id'] ?>" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus produk <?= htmlspecialchars($p['product_name']) ?>?')"
                                           class="p-1 border border-white/10 text-slate-350 hover:bg-rose-950 hover:text-rose-300 rounded flex items-center justify-center"
                                           title="Hapus Permanen">
                                            <i data-lucide="trash-2" class="h-3 w-3"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                            <tr id="no-results-row" class="hidden">
                                <td colSpan="6" class="px-4 py-8 text-center text-slate-400">
                                    Produk tidak ditemukan sesuai filter pencarian.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </main>

    <footer class="max-w-7xl mx-auto px-4 text-center mt-12 py-4 border-t border-white/5 text-[10.5px] text-slate-500">
        <p>Simple ERP: Master Produk & Kontrol Stok • PHP Native Version • UAS Mandiri 2026</p>
    </footer>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        // Inisialisasi ikon
        lucide.createIcons();

        // Fitur Filter/Search Klien
        const searchInput = document.getElementById('search-input');
        const rows = document.querySelectorAll('.product-row');
        const noResultsRow = document.getElementById('no-results-row');
        const filterStatus = document.getElementById('filter-status');

        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase().trim();
            let visibleCount = 0;

            rows.forEach(row => {
                const sku = row.getAttribute('data-sku').toLowerCase();
                const name = row.getAttribute('data-name').toLowerCase();

                if (sku.includes(query) || name.includes(query)) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            });

            if (visibleCount === 0 && rows.length > 0) {
                noResultsRow.classList.remove('hidden');
            } else {
                noResultsRow.classList.add('hidden');
            }

            filterStatus.textContent = query !== '' 
                ? `Menampilkan ${visibleCount} dari ${rows.length} produk sesuai filter`
                : `Menampilkan semua ${rows.length} produk`;
        });
    </script>
</body>
</html>
