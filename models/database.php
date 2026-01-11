<?php
// File: WEB_UAS/models/database.php
require_once __DIR__ . '/../config/database.php';

class Model {
    protected $db;
    protected $table;
    
    public function __construct() {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }
    
    protected function query($sql) {
        return $this->db->query($sql);
    }
    
    protected function escape($string) {
        return $this->db->real_escape_string($string);
    }
}
?>