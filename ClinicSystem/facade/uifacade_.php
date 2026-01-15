<?php
require_once __DIR__ . '/AIF_acade.php';

class uifacade_ {
    private $logic;

    public function __construct() {
        $this->logic = new AIF_acade();
    }

    public function handleLogin($u, $p) {
        return $this->logic->performLogin($u, $p);
    }

    public function handleRegister($n, $a, $g, $ph) {
        return $this->logic->performRegister($n, $a, $g, $ph);
    }
}
?>