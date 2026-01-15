<?php
require_once __DIR__ . '/../database/DbConnection.php';

class patient {

    public function setPatientId__name__age__gender__phoneNumber($name, $age, $gender, $phone) {
        $dbConnection = new DbConnection(); 
        $db = $dbConnection->getConnection();
        
        $sql = "INSERT INTO patients (name, age, gender, phone) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$name, $age, $gender, $phone]);
    }
}