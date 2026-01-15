<?php
require_once __DIR__ . '/../facade/uifacade_.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_btn'])) {
    
    if (isset($_POST['u_name']) && isset($_POST['p_pass'])) {
        
        $username = $_POST['u_name'];
        $password = $_POST['p_pass'];

        $facade = new uifacade_();
        
        if ($facade->handleLogin($username, $password)) {
            $msg = "<p style='color:green; font-weight:bold;'>تم تسجيل الدخول بنجاح! أهلاً بك.</p>";
        } else {
            $msg = "<p style='color:red; font-weight:bold;'>اسم المستخدم أو كلمة المرور غير صحيحة!</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - نظام العيادة</title>
</head>
<body style="font-family: Arial, sans-serif; text-align: center; background-color: #f4f4f4; padding-top: 50px;">

    <div style="background: white; width: 300px; margin: 0 auto; padding: 20px; border-radius: 10px; shadow: 0px 0px 10px #ccc;">
        <h2>تسجيل الدخول</h2>
        
        <?php echo $msg; ?>

        <form method="POST" action="LoginPage.php">
            <label>اسم المستخدم:</label><br>
            <input type="text" name="u_name" required style="width: 90%; padding: 8px; margin: 10px 0;"><br>
            
            <label>كلمة المرور:</label><br>
            <input type="password" name="p_pass" required style="width: 90%; padding: 8px; margin: 10px 0;"><br>
            
            <button type="submit" name="login_btn" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;">
                دخول
            </button>
        </form>
    </div>

</body>
</html>