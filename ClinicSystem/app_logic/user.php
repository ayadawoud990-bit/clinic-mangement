<?php
// أضيفي هذا السطر في أول الملف تماماً
require_once __DIR__ . '/../database/DbConnection.php';

class user {
    public function login($username, $password) {
        $dbConnection = new DbConnection();
        $db = $dbConnection->getConnection();
        
        $query = "SELECT * FROM users WHERE username = ? AND password = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$username, $password]);
        return $stmt->rowCount() > 0;
    }
}