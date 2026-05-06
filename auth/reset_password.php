<?php
$token = $_GET['token'];
?>
<form method="POST" action="forgot_password.php">
    <input type="email" name="email" required placeholder="Enter your email">
    <button type="submit">Reset Password</button>
</form>
<?php
include ("footer.html");
?>