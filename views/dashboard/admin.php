<?php 
// views/dashboard/admin.php
require_once __DIR__ . '/../layouts/main.php';
?>

<div class="container-fluid">
    <h1 class="h3 mb-4">Admin Dashboard</h1>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Manajemen User</h5>
                </div>
                <div class="card-body">
                    <p>Total Users: <?php echo count($users ?? []); ?></p>
                    <a href="index.php?controller=user&action=index" class="btn btn-primary">Kelola User</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Manajemen Produk</h5>
                </div>
                <div class="card-body">
                    <p>Total Products: <?php echo count($products ?? []); ?></p>
                    <a href="index.php?controller=product&action=index" class="btn btn-success">Kelola Produk</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>