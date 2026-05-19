<?php
$conn = new mysqli("localhost","root","","communityconnect");

$token = $_POST['token'];
$newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

//Check token
$stmt = $conn->prepare("SELECT email FROM password_resets WHERE token=? AND expires_at > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()){
    $email = $row['email'];

    //update password
    $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=? ");
    $stmt->bind_param("ss",$newPassword,$email);
    $stmt->execute();

    //delete token
    $conn->query("DELETE FROM password_resets WHERE email='$email'");

    echo "Password updated!";
}else {
    echo "Invalid or expired token.";
}
?>
<?php
include ("../includes/footer.html");
?>