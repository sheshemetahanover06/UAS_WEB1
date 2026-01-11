<?php 
// views/products/show.php
require_once __DIR__ . '/../layouts/main.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4><i class="bi bi-info-circle"></i> Detail Produk</h4>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Nama Produk</dt>
                        <dd class="col-sm-9"><?php echo htmlspecialchars($product['name']); ?></dd>
                        
                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9"><?php echo nl2br(htmlspecialchars($product['description'] ?? '')); ?></dd>
                        
                        <dt class="col-sm-3">Harga</dt>
                        <dd class="col-sm-9">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></dd>
                        
                        <dt class="col-sm-3">Stok</dt>
                        <dd class="col-sm-9"><?php echo $product['stock']; ?> pcs</dd>
                        
                        
                    
                    <div class="mt-4">
                        <a href="index.php?controller=product&action=index" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <?php if ($_SESSION['user_role'] === 'admin' || $product['user_id'] == $_SESSION['user_id']): ?>
                            <a href="index.php?controller=product&action=edit&id=<?php echo $product['id']; ?>" class="btn btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>