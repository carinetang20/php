<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

// Get user info
$user = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT name, email FROM users WHERE id='$user_id' LIMIT 1"
));

$userName = $user['name'] ?? '';
$userEmail = $user['email'] ?? '';

// get setting function
function setting($conn, $group, $key, $user_id){
    $stmt = $conn->prepare("
        SELECT setting_value 
        FROM user_settings 
        WHERE user_id=? AND setting_group=? AND setting_key=?
    ");
    $stmt->bind_param("iss", $user_id, $group, $key);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    return $res['setting_value'] ?? '';
}

// AJAX save
if (isset($_POST['ajax_save'])) {

    $group = $_POST['group'] ?? '';
    $key   = $_POST['key'] ?? '';
    $value = $_POST['value'] ?? '';

    $stmt = $conn->prepare("
        INSERT INTO user_settings (user_id, setting_group, setting_key, setting_value)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)
    ");

    $stmt->bind_param("isss", $user_id, $group, $key, $value);
    $stmt->execute();

    echo "ok";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Settings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../includes/theme.css">

<style>


@keyframes fadeIn{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

.glass{
    background: rgba(34,197,94,0.08);
    border:1px solid rgba(34,197,94,0.2);
    border-radius:22px;
    padding:25px;
    margin-bottom:20px;
    backdrop-filter:blur(18px);
    transition:0.3s;
}

.glass:hover{
    transform:translateY(-3px);
    box-shadow:0 0 25px rgba(34,197,94,0.2);
}

.section-title{
    font-weight:700;
    color:#4ade80;
    margin-bottom:15px;
    display:flex;
    align-items:center;
    gap:10px;
}

.setting-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 0;
    border-bottom:1px solid rgba(255,255,255,0.06);
}

.setting-row:last-child{
    border-bottom:none;
}

input[type="text"]{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.2);
    padding:8px 12px;
    border-radius:12px;
    width:200px;
}
.light-theme.input[type="text"]{
    color:black;
}
.dark-theme.input[type="text"]{
    color:white;
}
.form-switch .form-check-input{
    width:3rem;
    height:1.5rem;
    background:rgba(255,255,255,0.15);
}

.form-switch .form-check-input:checked{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
}
.container{
    position:relative;
    z-index:2;
}

</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">
<a href="user_profile.php" class="back-btn ms-5 mt-5">
    <i class="bi bi-arrow-left"></i>
</a>
<div class="container py-5">
<h2 class="mb-4">
    <i class="bi bi-gear-fill text-success"></i>
    User Settings
</h2>

<div class="glass">

    <div class="section-title">
        <i class="bi bi-person-circle"></i>
        Profile
    </div>

    <div class="setting-row">
        <span>Name</span>
        <input type="text" value="<?= $userName ?>" disabled>
    </div>

    <div class="setting-row">
        <span>Email</span>
        <input type="text" value="<?= $userEmail ?>" disabled>
    </div>

</div>

<div class="glass">

    <div class="section-title">
        <i class="bi bi-bell"></i>
        Notifications
    </div>

    <div class="setting-row">
        <span>Service Updates</span>

        <div class="form-check form-switch">
            <input class="form-check-input"
                type="checkbox"
                <?= setting($conn,'notifications','service_updates',$user_id) ? 'checked' : '' ?>
                onchange="saveSetting('notifications','service_updates',this.checked ? 1 : 0)">
        </div>
    </div>

    <div class="setting-row">
        <span>New Events</span>

        <div class="form-check form-switch">
            <input class="form-check-input"
                type="checkbox"
                <?= setting($conn,'notifications','new_events',$user_id) ? 'checked' : '' ?>
                onchange="saveSetting('notifications','new_events',this.checked ? 1 : 0)">
        </div>
    </div>

</div>

<div class="glass">

    <div class="section-title">
        <i class="bi bi-shield-lock"></i>
        Privacy
    </div>

    <div class="setting-row">
        <span>Show Profile Publicly</span>

        <div class="form-check form-switch">
            <input class="form-check-input"
                type="checkbox"
                <?= setting($conn,'privacy','public_profile',$user_id) ? 'checked' : '' ?>
                onchange="saveSetting('privacy','public_profile',this.checked ? 1 : 0)">
        </div>
    </div>

</div>

</div>

<script>
function saveSetting(group,key,value){
    fetch("user_settings.php", {
        method:"POST",
        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:`ajax_save=1&group=${group}&key=${key}&value=${value}`
    })
    .then(res => res.text())
    .then(() => console.log("saved"));
}
</script>
<script src="../includes/theme-toggle.js"></script>
</body>
</html>