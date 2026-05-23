<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$admin = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT name, email FROM users WHERE role='admin' LIMIT 1"
));

$adminName = $admin['name'] ?? '';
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
    $key = $_POST['key'] ?? '';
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
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Settings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background: radial-gradient(circle at top left, #0f172a, #020617);
    color: white;
    font-family: 'Segoe UI', sans-serif;
    opacity:0;
    transform: translateY(15px);
    animation: pageIn 0.7s ease forwards;
}

@keyframes pageIn{
    to{
        opacity:1;
        transform: translateY(0);
    }
}

.glass {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 18px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
}

.section-title{
    font-size: 1.1rem;
    font-weight: 700;
    color:#38bdf8;
    margin-bottom: 15px;
}

.setting-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 0;
    border-bottom:1px solid rgba(255,255,255,0.06);
}

input[type="text"],
input[type="number"]{
    background:#0f172a;
    color:white;
    border:1px solid #334155;
    border-radius:10px;
    padding:6px 10px;
    width:180px;
}


.form-switch .form-check-input {
    width: 3.2rem;
    height: 1.6rem;
    cursor: pointer;
    background-color: #334155;
    border: none;
}

.form-switch .form-check-input:checked {
    background-color: #38bdf8;
}

.icon{
    color:#38bdf8;
    margin-right:10px;
}
</style>
</head>

<body>

<div class="container py-5">

<h2 class="mb-4">
    <i class="bi bi-gear"></i>
    System Settings</h2>


<div class="glass">
    <div class="section-title">General</div>

    <div class="setting-row">
        Name
        <input type="text" value="<?= $adminName ?>" disabled>
    </div>

    <div class="setting-row">
        Email
        <input type="text" value="<?= $adminEmail ?>" disabled> 
    </div>
</div>


<div class="glass">
    <div class="section-title">Security</div>

    <div class="setting-row">
        Session Timeout (mins)
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-light"
            onClick="changeValue('security','session_timeout',-1)">
            <i class="bi bi-dash"></i>
            </button>
        <input type="text" id="session_timeout"
            value="<?= max(1, setting($conn,'security','session_timeout')) ?>"
            class="text-center" style="width:80px" readonly>
            <button type="button" class="btn btn-sm btn-outline-light" onclick="changeValue('security','session_timeout',1)">
        <i class="bi bi-plus"></i>
    </button>
    </div>
</div>

    <div class="setting-row">
        Max Login Attempts

         <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-light"
            onClick="changeValue('security','max_login',-1)">
            <i class="bi bi-dash"></i>
            </button>
        <input type="text" id="max_login"
            value="<?= max(1, setting($conn,'security','max_login')) ?>"
            class="text-center" style="width:80px" readonly>
            <button type="button" class="btn btn-sm btn-outline-light" onclick="changeValue('security','max_login',1)">
        <i class="bi bi-plus"></i>
    </button>
    </div>
    </div>
</div>


<div class="glass">
    <div class="section-title">Notifications</div>

    <div class="setting-row">
        <span><i class="bi bi-person-plus icon"></i> New User</span>

        <div class="form-check form-switch">
            <input class="form-check-input"
                type="checkbox"
                <?= setting($conn,'notifications','notify_new_user') ? 'checked' : '' ?>
                onchange="saveSetting('notifications','notify_new_user',this.checked ? 1 : 0)">
        </div>
    </div>

    <div class="setting-row">
        <span><i class="bi bi-calendar-event icon"></i> New Service</span>

        <div class="form-check form-switch">
            <input class="form-check-input"
                type="checkbox"
                <?= setting($conn,'notifications','notify_new_service') ? 'checked' : '' ?>
                onchange="saveSetting('notifications','notify_new_service',this.checked ? 1 : 0)">
        </div>
    </div>

    <div class="setting-row">
        <span><i class="bi bi-people icon"></i> Join Requests</span>

        <div class="form-check form-switch">
            <input class="form-check-input"
                type="checkbox"
                <?= setting($conn,'notifications','notify_service_join') ? 'checked' : '' ?>
                onchange="saveSetting('notifications','notify_service_join',this.checked ? 1 : 0)">
        </div>
    </div>
</div>


<div class="glass">
    <div class="section-title">Services</div>

    <div class="setting-row">
        Maximum Participants
         <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-light"
            onClick="changeValue('security','max_participants',-1)">
            <i class="bi bi-dash"></i>
            </button>
        <input type="text" id="max_participants"
            value="<?= max(1, setting($conn,'security','max_participants')) ?>"
            class="text-center" style="width:80px" readonly>
            <button type="button" class="btn btn-sm btn-outline-light" onclick="changeValue('security','max_participants',1)">
        <i class="bi bi-plus"></i>
    </button>
    </div>
    </div>
</div>

</div>

<script>
let timer;

function saveSetting(group, key, value){

    clearTimeout(timer);

    timer = setTimeout(() => {

        fetch("admin_settings.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `ajax_save=1&group=${group}&key=${key}&value=${value}`
        })
        .then(res => res.text())
        .then(data => {
            console.log("Saved:", group, key);
        });

    }, 300);
}
</script>
<script>
    function changeValue(group,key,delta){
        let input = document.getElementById(key);
        let value = parseInt(input.value || 0);

        value += delta;

        if (value < 1) value = 1;
        input.value = value;
        saveSetting(group,key,value);
    }
</script>
<?php
include "../includes/footer.html";
?>

</body>
</html>