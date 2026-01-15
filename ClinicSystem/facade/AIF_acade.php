<?php
require_once __DIR__ . '/../app_logic/user.php';
require_once __DIR__ . '/../app_logic/patient.php';

class AIF_acade {
    private $userObj;
    private $patientObj;

    public function __construct() {
        $this->userObj = new user();
        $this->patientObj = new patient();
    }

    public function performLogin($u, $p) {
        return $this->userObj->login($u, $p);
    }

    public function performRegister($n, $a, $g, $ph) {
        return $this->patientObj->setPatientId__name__age__gender__phoneNumber($n, $a, $g, $ph);
    }
}
?>