<?php
// File: WEB_UAS/controllers/ProductController.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/product.php';

class ProductController {
    private $productModel;
    
    public function __construct() {
        $this->productModel = new Product();
        
        // Cek login
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit();
        }
    }
    
    public function index() {
        // Ambil parameter untuk pagination dan search
        $search = $_GET['search'] ?? '';
        $sort = $_GET['sort'] ?? 'newest';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 3; // 3 ITEM PER HALAMAN
        
        // Validasi parameter
        if ($page < 1) $page = 1;
        if ($per_page < 1 || $per_page > 100) $per_page = 3;
        
        // Hitung offset
        $offset = ($page - 1) * $per_page;
        
        // Dapatkan data produk
        $products = $this->productModel->getProductsWithPagination(
            $search, 
            $sort, 
            $offset, 
            $per_page
        );
        
        // Hitung total produk
        $total_products = $this->productModel->getTotalProducts($search);
        $total_pages = ceil($total_products / $per_page);
        
        // Validasi halaman current
        if ($page > $total_pages && $total_pages > 0) {
            $page = $total_pages;
        }
        
        // Kirim semua data ke view
        $current_page = $page;
        
        require_once __DIR__ . '/../views/products/index.php';
    }
    
    public function show($id) {
        $product = $this->productModel->findById($id);
        
        if (!$product) {
            header('Location: index.php?controller=product&action=index');
            exit();
        }
        
        require_once __DIR__ . '/../views/products/show.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? 0;
            $stock = $_POST['stock'] ?? 0;
            
            $data = [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'user_id' => $_SESSION['user_id']
            ];
            
            if ($this->productModel->create($data)) {
                $_SESSION['success'] = "Produk berhasil ditambahkan!";
                header('Location: index.php?controller=product&action=index');
                exit();
            } else {
                $error = "Gagal menambahkan produk!";
                require_once __DIR__ . '/../views/products/create.php';
            }
        } else {
            require_once __DIR__ . '/../views/products/create.php';
        }
    }
    
    public function edit($id) {
        $product = $this->productModel->findById($id);
        
        if (!$product) {
            header('Location: index.php?controller=product&action=index');
            exit();
        }
        
        // Cek kepemilikan (kecuali admin)
        if ($_SESSION['user_role'] !== 'admin' && $product['user_id'] != $_SESSION['user_id']) {
            header('Location: index.php?controller=product&action=index');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? 0;
            $stock = $_POST['stock'] ?? 0;
            
            $data = [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'stock' => $stock
            ];
            
            if ($this->productModel->update($id, $data)) {
                $_SESSION['success'] = "Produk berhasil diperbarui!";
                header('Location: index.php?controller=product&action=index');
                exit();
            } else {
                $error = "Gagal memperbarui produk!";
                require_once __DIR__ . '/../views/products/edit.php';
            }
        } else {
            require_once __DIR__ . '/../views/products/edit.php';
        }
    }
    
    public function delete($id) {
        $product = $this->productModel->findById($id);
        
        if ($product) {
            // Cek kepemilikan (kecuali admin)
            if ($_SESSION['user_role'] !== 'admin' && $product['user_id'] != $_SESSION['user_id']) {
                header('Location: index.php?controller=product&action=index');
                exit();
            }
            
            if ($this->productModel->delete($id)) {
                $_SESSION['success'] = "Produk berhasil dihapus!";
            }
        }
        
        header('Location: index.php?controller=product&action=index');
        exit();
    }
}
?>