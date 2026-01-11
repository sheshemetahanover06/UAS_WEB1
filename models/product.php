<?php
require_once __DIR__ . '/database.php';

class Product extends Model {
    protected $table = 'barang';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Method untuk mengambil semua produk
    public function getAll() {
        $sql = "SELECT 
                    id_barang as id,
                    nama_barang as name,
                    stok as stock,
                    harga as price,
                    '' as description,
                    1 as user_id
                FROM {$this->table} 
                ORDER BY id_barang DESC";
        
        $result = $this->query($sql);
        
        if ($result === false) {
            return [];
        }
        
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return $products;
    }
    
    // Method untuk mengambil produk dengan pagination, search, dan sorting
    public function getProductsWithPagination($search = '', $sort = 'newest', $offset = 0, $limit = 3) {
        // Build query
        $sql = "SELECT 
                    id_barang as id,
                    nama_barang as name,
                    stok as stock,
                    harga as price,
                    '' as description,
                    1 as user_id
                FROM {$this->table}";
        
        // Search condition
        if (!empty($search)) {
            $safe_search = $this->escape($search);
            $sql .= " WHERE nama_barang LIKE '%{$safe_search}%' 
                      OR harga LIKE '%{$safe_search}%' 
                      OR stok LIKE '%{$safe_search}%'";
        }
        
        // Sorting
        switch ($sort) {
            case 'oldest':
                $sql .= " ORDER BY id_barang ASC";
                break;
            case 'name_asc':
                $sql .= " ORDER BY nama_barang ASC";
                break;
            case 'name_desc':
                $sql .= " ORDER BY nama_barang DESC";
                break;
            case 'price_low':
                $sql .= " ORDER BY harga ASC";
                break;
            case 'price_high':
                $sql .= " ORDER BY harga DESC";
                break;
            case 'stock_low':
                $sql .= " ORDER BY stok ASC";
                break;
            case 'stock_high':
                $sql .= " ORDER BY stok DESC";
                break;
            default: // newest
                $sql .= " ORDER BY id_barang DESC";
                break;
        }
        
        // Pagination
        $safe_offset = (int)$offset;
        $safe_limit = (int)$limit;
        $sql .= " LIMIT {$safe_limit} OFFSET {$safe_offset}";
        
        $result = $this->query($sql);
        
        if ($result === false) {
            return [];
        }
        
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return $products;
    }
    
    // Method untuk menghitung total produk dengan search
    public function getTotalProducts($search = '') {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        
        if (!empty($search)) {
            $safe_search = $this->escape($search);
            $sql .= " WHERE nama_barang LIKE '%{$safe_search}%' 
                      OR harga LIKE '%{$safe_search}%' 
                      OR stok LIKE '%{$safe_search}%'";
        }
        
        $result = $this->query($sql);
        
        if ($result === false) {
            return 0;
        }
        
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }
    
    public function findById($id) {
        $id = $this->escape($id);
        $sql = "SELECT 
                    id_barang as id,
                    nama_barang as name,
                    stok as stock,
                    harga as price,
                    '' as description,
                    1 as user_id
                FROM {$this->table} 
                WHERE id_barang = '$id'";
        
        $result = $this->query($sql);
        
        if ($result === false) {
            return null;
        }
        
        return $result->fetch_assoc();
    }
    
    public function create($data) {
        $name = $this->escape($data['name']);
        $price = $this->escape($data['price']);
        $stock = $this->escape($data['stock']);
        
        $sql = "INSERT INTO {$this->table} 
                (nama_barang, harga, stok) 
                VALUES 
                ('$name', '$price', '$stock')";
        
        $result = $this->query($sql);
        
        if ($result === false) {
            return false;
        }
        
        return $this->db->insert_id;
    }
    
    public function update($id, $data) {
        $id = $this->escape($id);
        $name = $this->escape($data['name']);
        $price = $this->escape($data['price']);
        $stock = $this->escape($data['stock']);
        
        $sql = "UPDATE {$this->table} SET 
                nama_barang = '$name',
                harga = '$price',
                stok = '$stock'
                WHERE id_barang = '$id'";
        
        $result = $this->query($sql);
        
        if ($result === false) {
            return false;
        }
        
        return $this->db->affected_rows > 0;
    }
    
    public function delete($id) {
        $id = $this->escape($id);
        $sql = "DELETE FROM {$this->table} WHERE id_barang = '$id'";
        
        $result = $this->query($sql);
        
        if ($result === false) {
            return false;
        }
        
        return $this->db->affected_rows > 0;
    }
    
    public function count() {
        return $this->getTotalProducts('');
    }
    
    public function getRecent($limit = 5) {
        $limit = $this->escape($limit);
        $sql = "SELECT 
                    id_barang as id,
                    nama_barang as name,
                    stok as stock,
                    harga as price,
                    '' as description,
                    1 as user_id
                FROM {$this->table} 
                ORDER BY id_barang DESC 
                LIMIT $limit";
        
        $result = $this->query($sql);
        
        if ($result === false) {
            return [];
        }
        
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        return $products;
    }
}
?>