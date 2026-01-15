<?php
require_once __DIR__ . '/../database/DbConnection.php';

class DbF_acade {
    private $db;
    public function __construct() {
        $connObj = new DbConnection();
        $this->db = $connObj->getConnection();
    }
    public function getConn() { return $this->db; }
}
?>