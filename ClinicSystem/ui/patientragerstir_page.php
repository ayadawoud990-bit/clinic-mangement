<?php
require_once '../facade/uifacade_.php';
if($_POST) {
    $facade = new uifacade_();
    if($facade->handleRegister($_POST['n'], $_POST['a'], $_POST['g'], $_POST['ph'])) {
        echo "تم تسجيل المريض بنجاح";
    }
}
?>
<form method="post">
    Name: <input type="text" name="n"><br>
    Age: <input type="number" name="a"><br>
    Gender: <input type="text" name="g"><br>
    Phone: <input type="text" name="ph"><br>
    <button type="submit">Register Patient</button>
</form>