<?php
require_once __DIR__ . '/database.php';

class User extends Model {
    protected $table = 'users';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function getAll() {
        $sql = "SELECT id, username, role, created_at FROM {$this->table} ORDER BY created_at DESC";
        $result = $this->query($sql);
        
        if ($result === false) {
            error_log("User getAll error: " . $this->db->error);
            return [];
        }
        
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        
        return $users;
    }
    
    public function findById($id) {
        $id = $this->escape($id);
        $sql = "SELECT * FROM {$this->table} WHERE id = '$id'";
        $result = $this->query($sql);
        
        if ($result === false) {
            error_log("User findById error: " . $this->db->error);
            return null;
        }
        
        return $result->fetch_assoc();
    }
    
    public function findByEmail($username) { // Parameter tetap email tapi isinya username
        $username = $this->escape($username);
        $sql = "SELECT * FROM {$this->table} WHERE username = '$username'";
        $result = $this->query($sql);
        
        if ($result === false) {
            error_log("User findByEmail error: " . $this->db->error . " | SQL: " . $sql);
            return null;
        }
        
        return $result->fetch_assoc();
    }
    
    public function create($data) {
        $username = $this->escape($data['username']);
        $password = $this->escape($data['password']);
        $role = $this->escape($data['role'] ?? 'user');
        
        $sql = "INSERT INTO {$this->table} (username, password, role, created_at) 
                VALUES ('$username', '$password', '$role', NOW())";
        
        $result = $this->query($sql);
        
        if ($result === false) {
            error_log("User create error: " . $this->db->error);
        }
        
        return $result;
    }
    
    public function update($id, $data) {
        $id = $this->escape($id);
        $username = $this->escape($data['username']);
        $role = $this->escape($data['role']);
        
        $sql = "UPDATE {$this->table} SET 
                username = '$username',
                role = '$role',
                updated_at = NOW()";
        
        if (isset($data['password'])) {
            $password = $this->escape($data['password']);
            $sql .= ", password = '$password'";
        }
        
        $sql .= " WHERE id = '$id'";
        
        $result = $this->query($sql);
        
        if ($result === false) {
            error_log("User update error: " . $this->db->error);
        }
        
        return $result;
    }
    
    public function delete($id) {
        $id = $this->escape($id);
        $sql = "DELETE FROM {$this->table} WHERE id = '$id'";
        
        $result = $this->query($sql);
        
        if ($result === false) {
            error_log("User delete error: " . $this->db->error);
        }
        
        return $result;
    }
    
    public function count() {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $result = $this->query($sql);
        
        if ($result === false) {
            error_log("User count error: " . $this->db->error);
            return 0;
        }
        
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
}
?>