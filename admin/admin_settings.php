<?php
session_start();
include "../db.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$admin = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT firstName, lastName, email FROM users WHERE role='admin' LIMIT 1"
));

$adminName = $admin['firstName'] . " " . $admin['lastName'] ?? '';
$adminEmail = $admin['email'] ?? '';

function setting($conn, $group, $key) {
    $stmt = $conn->prepare("
        SELECT setting_value 
        FROM system_settings 
        WHERE setting_group=? AND setting_key=?
    ");
    $stmt->bind_param("ss", $group, $key);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    return $res['setting_value'] ?? '';
}

if (isset($_POST['ajax_save'])) {

    $group = $_POST['group'] ?? '';
    $key   = $_POST['key'] ?? '';
    $value = $_POST['value'] ?? '';

    $stmt = $conn->prepare("
        UPDATE system_settings 
        SET setting_value=?
        WHERE setting_group=? AND setting_key=?
    ");

    $stmt->bind_param("sss", $value, $group, $key);
    $stmt->execute();

    echo "ok";
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Settings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../includes/theme.css">

<style>


body{
    transition:0.3s ease;
}


.glass{
    padding:24px;
    border-radius:22px;
    margin-bottom:22px;
    transition:0.3s ease;
}

.dark-theme .glass{
    background:rgba(34,197,94,0.08);
    border:1px solid rgba(34,197,94,0.22);
    color:white;
}

.light-theme .glass{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.glass:hover{
    transform:translateY(-2px);
    border-color:rgba(20,184,166,0.4);
}


.section-title{
    font-size:1.1rem;
    font-weight:700;
    margin-bottom:18px;
    display:flex;
    gap:10px;
    align-items:center;
}

.dark-theme .section-title{
    color:#4ade80;
}

.light-theme .section-title{
    color:#0f172a;
}


.setting-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 0;
    border-bottom:1px solid rgba(255,255,255,0.06);
}

.light-theme .setting-row{
    border-bottom:1px solid rgba(15,23,42,0.08);
}

.setting-row:last-child{
    border-bottom:none;
}


input[type="text"]{
    border-radius:12px;
    padding:8px 10px;
    width:180px;
    text-align:center;
}

.dark-theme input{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(34,197,94,0.22);
    color:white;
}

.light-theme input{
    background:white;
    border:1px solid rgba(15,23,42,0.15);
    color:#0f172a;
}


.form-switch .form-check-input{
    width:3rem;
    height:1.5rem;
}

.form-switch .form-check-input:checked{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
}


.btn-outline-light{
    border-radius:12px;
    border:1px solid rgba(34,197,94,0.28);
    transition:0.25s ease;
}

.dark-theme .btn-outline-light{
    background:rgba(255,255,255,0.05);
    color:white;
}

.light-theme .btn-outline-light{
    background:white;
    color:#0f172a;
}

.btn-outline-light:hover{
    transform:translateY(-2px);
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}


.back-wrapper{
    padding:20px 40px;
}


</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">

<div class="back-wrapper">
    <a href="admin_profile.php" class="back-btn">
        <i class="bi bi-arrow-left"></i>
    </a>
</div>

<div class="container py-4">

    <div class="glass">
        <div class="section-title">
            <i class="bi bi-person-circle"></i> General
        </div>

        <div class="setting-row">
            <span>Name</span>
            <input type="text" value="<?= htmlspecialchars($adminName) ?>" disabled>
        </div>

        <div class="setting-row">
            <span>Email</span>
            <input type="text" value="<?= htmlspecialchars($adminEmail) ?>" disabled>
        </div>
    </div>

    <div class="glass">
        <div class="section-title">
            <i class="bi bi-shield-lock"></i> Security
        </div>

        <div class="setting-row">
            <span>Session Timeout</span>
            <input type="text"
                   id="session_timeout"
                   value="<?= max(1, setting($conn,'security','session_timeout')) ?>"
                   readonly>

            <div class="d-flex gap-2">
                <button class="btn btn-outline-light btn-sm"
                        onclick="changeValue('security','session_timeout',-1)">
                    <i class="bi bi-dash"></i>
                </button>

                <button class="btn btn-outline-light btn-sm"
                        onclick="changeValue('security','session_timeout',1)">
                    <i class="bi bi-plus"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="glass">
        <div class="section-title">
            <i class="bi bi-bell"></i> Notifications
        </div>

        <?php
        $notifs = [
            "notify_new_user" => "New User",
            "notify_new_service" => "New Service",
            "notify_service_join" => "Join Requests"
        ];

        foreach($notifs as $key => $label){
        ?>
        <div class="setting-row">
            <span><?= $label ?></span>

            <div class="form-check form-switch">
                <input class="form-check-input"
                       type="checkbox"
                       <?= setting($conn,'notifications',$key) ? 'checked' : '' ?>
                       onchange="saveSetting('notifications','<?= $key ?>',this.checked ? 1 : 0)">
            </div>
        </div>
        <?php } ?>
    </div>

</div>

<script>

let timer;

function saveSetting(group, key, value){

    clearTimeout(timer);

    timer = setTimeout(() => {

        fetch("admin_settings.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `ajax_save=1&group=${group}&key=${key}&value=${value}`
        });

    }, 300);
}

function changeValue(group, key, delta){

    let input = document.getElementById(key);
    let value = parseInt(input.value || 1);

    value = Math.max(1, value + delta);

    input.value = value;

    saveSetting(group, key, value);
}

</script>

<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>

</body>
</html>