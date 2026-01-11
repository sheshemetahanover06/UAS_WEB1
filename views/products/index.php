<?php 
// views/products/index.php
require_once __DIR__ . '/../layouts/main.php';

// Parameter dari URL
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 3;

// Data dari controller
$products = $products ?? [];
$total_products = $total_products ?? 0;
$total_pages = $total_pages ?? 1;

// Validasi halaman
if ($current_page < 1) $current_page = 1;
if ($current_page > $total_pages && $total_pages > 0) $current_page = $total_pages;

// Hitung nomor urut
$start_number = (($current_page - 1) * $per_page) + 1;
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-box-seam"></i> Daftar Produk</h1>
        <a href="index.php?controller=product&action=create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>
    </div>
    
    <!-- Search & Filter Box -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3 align-items-end">
                <input type="hidden" name="controller" value="product">
                <input type="hidden" name="action" value="index">
                <input type="hidden" name="page" value="1">
                
                <div class="col-md-5">
                    <label class="form-label fw-bold">Cari Produk</label>
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           placeholder="Masukkan nama, harga, atau stok..."
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label fw-bold">Urutkan</label>
                    <select class="form-select" name="sort">
                        <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Terbaru</option>
                        <option value="oldest" <?php echo $sort == 'oldest' ? 'selected' : ''; ?>>Terlama</option>
                        <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Nama A → Z</option>
                        <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>Nama Z → A</option>
                        <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Harga: Rendah → Tinggi</option>
                        <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Harga: Tinggi → Rendah</option>
                        <option value="stock_low" <?php echo $sort == 'stock_low' ? 'selected' : ''; ?>>Stok: Sedikit → Banyak</option>
                        <option value="stock_high" <?php echo $sort == 'stock_high' ? 'selected' : ''; ?>>Stok: Banyak → Sedikit</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label fw-bold">Per Halaman</label>
                    <select class="form-select" name="per_page">
                        <option value="2" <?php echo $per_page == 2 ? 'selected' : ''; ?>>2 item</option>
                        <option value="3" <?php echo $per_page == 3 ? 'selected' : ''; ?>>3 item</option>
                        <option value="5" <?php echo $per_page == 5 ? 'selected' : ''; ?>>5 item</option>
                        <option value="10" <?php echo $per_page == 10 ? 'selected' : ''; ?>>10 item</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 mb-1">
                        <i class="bi bi-search"></i> Terapkan
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="index.php?controller=product&action=index" class="btn btn-secondary w-100">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Info Summary -->
    <div class="alert alert-info mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-info-circle me-2"></i>
                <strong>Total:</strong> <?php echo $total_products; ?> produk ditemukan
                <?php if (!empty($search)): ?>
                    untuk pencarian "<strong><?php echo htmlspecialchars($search); ?></strong>"
                <?php endif; ?>
            </div>
            <div>
                <strong>Halaman:</strong> <?php echo $current_page; ?> / <?php echo $total_pages; ?>
            </div>
        </div>
    </div>
    
    <!-- Product Table -->
    <div class="card">
        <div class="card-body">
            <?php if (empty($products)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <p class="mt-3 fs-5">
                        <?php if (!empty($search)): ?>
                            Tidak ada produk yang sesuai dengan pencarian "<strong><?php echo htmlspecialchars($search); ?></strong>"
                        <?php else: ?>
                            Belum ada produk
                        <?php endif; ?>
                    </p>
                    <a href="index.php?controller=product&action=create" class="btn btn-primary btn-lg">
                        <i class="bi bi-plus-circle"></i> Tambah Produk Pertama
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="60">No</th>
                                <th>Nama Produk</th>
                                <th width="150">Harga</th>
                                <th width="100">Stok</th>
                                <th width="150" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $start_number++; ?></td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        if ($product['stock'] > 10) echo 'success';
                                        elseif ($product['stock'] > 0) echo 'warning';
                                        else echo 'danger';
                                    ?>">
                                        <?php echo $product['stock']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="index.php?controller=product&action=show&id=<?php echo $product['id']; ?>" 
                                           class="btn btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="index.php?controller=product&action=edit&id=<?php echo $product['id']; ?>" 
                                           class="btn btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="index.php?controller=product&action=delete&id=<?php echo $product['id']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Hapus produk ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- SIMPLE PAGINATION - HANYA ANGKA DAN TOMBOL -->
                <?php if ($total_pages > 1): ?>
                <div class="mt-4">
                    <!-- Navigation Buttons -->
                    <div class="d-flex justify-content-center align-items-center gap-2">
                        <!-- Previous Button -->
                        <?php if ($current_page > 1): ?>
                            <a href="index.php?controller=product&action=index&page=<?php echo $current_page - 1; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>&per_page=<?php echo $per_page; ?>" 
                               class="btn btn-outline-primary btn-sm">
                                ←
                            </a>
                        <?php endif; ?>
                        
                        <!-- Page Numbers -->
                        <div class="d-flex gap-1">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <?php if ($i == $current_page): ?>
                                    <span class="btn btn-primary btn-sm px-3"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="index.php?controller=product&action=index&page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>&per_page=<?php echo $per_page; ?>" 
                                       class="btn btn-outline-primary btn-sm px-3">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        
                        <!-- Next Button -->
                        <?php if ($current_page < $total_pages): ?>
                            <a href="index.php?controller=product&action=index&page=<?php echo $current_page + 1; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>&per_page=<?php echo $per_page; ?>" 
                               class="btn btn-outline-primary btn-sm">
                                →
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                <!-- END PAGINATION -->
                
                <!-- Action Buttons -->
                <div class="mt-4 text-center">
                    <a href="index.php?controller=product&action=create" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Produk Baru
                    </a>
                    <a href="../dashboard/" class="btn btn-secondary ms-2">
                        <i class="bi bi-house-door"></i> Kembali ke Dashboard
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Confirm delete
function confirmDelete() {
    return confirm('Apakah Anda yakin ingin menghapus produk ini?');
}

// Highlight search term
document.addEventListener('DOMContentLoaded', function() {
    const