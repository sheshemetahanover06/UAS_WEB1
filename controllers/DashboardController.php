<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/user.php';
require_once __DIR__ . '/../models/product.php';

class DashboardController {
    private $userModel;
    private $productModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->productModel = new Product();
        
        $this->checkAuth();
    }
    
    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit();
        }
    }
    
    public function index() {
        $data = [
            'total_users' => $this->userModel->count(),
            'total_products' => $this->productModel->count(),
            'recent_products' => $this->productModel->getRecent(5)
        ];
        
        require_once __DIR__ . '/../views/dashboard/index.php';
    }
    
    public function admin() {
        if ($_SESSION['user_role'] !== 'admin') {
            header('Location: index.php?action=dashboard');
            exit();
        }
        
        $users = $this->userModel->getAll();
        $products = $this->productModel->getAll();
        
        require_once __DIR__ . '/../views/dashboard/admin.php';
    }
}
?>