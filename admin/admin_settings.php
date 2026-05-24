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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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

.glass{
    background: rgba(34,197,94,0.08);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(34,197,94,0.22);
    border-radius: 22px;
    padding: 24px;
    margin-bottom: 22px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.35);
    transition: 0.3s ease;
}

.glass:hover{
    border-color: rgba(20,184,166,0.4);
    transform: translateY(-2px);
}

.section-title{
    font-size: 1.15rem;
    font-weight: 700;
    margin-bottom: 18px;
    color: #4ade80;
    display:flex;
    align-items:center;
    gap:10px;
}

.setting-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:16px 0;
    border-bottom:1px solid rgba(255,255,255,0.06);
    gap:15px;
}

.setting-row:last-child{
    border-bottom:none;
}

.setting-row span{
    font-weight:500;
    color: rgba(255,255,255,0.92);
}

input[type="text"],
input[type="number"]{
    background: rgba(255,255,255,0.06);
    color: white;
    border: 1px solid rgba(34,197,94,0.22);
    border-radius: 12px;
    padding: 8px 12px;
    width: 180px;
    transition: 0.25s ease;
}

input[type="text"]:focus,
input[type="number"]:focus{
    outline:none;
    border-color:#22c55e;
    box-shadow: 0 0 0 0.18rem rgba(34,197,94,0.15);
}

.form-switch .form-check-input{
    width: 3.2rem;
    height: 1.6rem;
    cursor: pointer;
    background-color: rgba(255,255,255,0.12);
    border: none;
    box-shadow:none;
}

.form-switch .form-check-input:checked{
    background: linear-gradient(135deg,#22c55e,#14b8a6);
}

.form-switch .form-check-input:focus{
    box-shadow:none;
}

.icon{
    color:#4ade80;
    margin-right:10px;
    font-size:1.05rem;
}

.btn-outline-light{
    border: 1px solid rgba(34,197,94,0.28);
    background: rgba(255,255,255,0.05);
    color:white;
    border-radius:12px;
    transition:0.25s ease;
}

.btn-outline-light:hover{
    background: linear-gradient(135deg,#22c55e,#14b8a6);
    border-color: transparent;
    color:white;
    transform: translateY(-2px);
}

h2{
    font-weight:700;
    margin-bottom: 28px;
}

h2 i{
    color:#4ade80;
    margin-right:10px;
}

.container{
    max-width: 1100px;
}

.text-center{
    font-weight:600;
}



.header-box{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:28px;
    gap:15px;
}

::-webkit-scrollbar{
    width:10px;
}

::-webkit-scrollbar-thumb{
    background: linear-gradient(135deg,#22c55e,#14b8a6);
    border-radius:10px;
}

::-webkit-scrollbar-track{
    background:#020617;
}

@media(max-width:768px){

    .setting-row{
        flex-direction:column;
        align-items:flex-start;
    }

    input[type="text"],
    input[type="number"]{
        width:100%;
    }

}
.back-wrapper{
    padding:30px 40px 0;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:10px 18px;

    border-radius:14px;

    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.12);

    color:white;
    text-decoration:none;

    backdrop-filter:blur(12px);

    transition:0.3s ease;
    margin-top:50px;
}

.back-btn:hover{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;

    transform:translateY(-2px);

    box-shadow:0 10px 25px rgba(34,197,94,0.35);
}

</style>
</head>

<body>
    <div class="back-wrapper">
    <a href="admin_profile.php" class="back-btn">
        <i class="bi bi-arrow-left"></i>
        Back
    </a>
</div>
    

<div class="container py-5">

    <div class="header-box">

        <h2>
            <i class="bi bi-gear-fill"></i>
            System Settings
        </h2>

        

    </div>

    <div class="glass">

        <div class="section-title">
            <i class="bi bi-person-circle"></i>
            General
        </div>

        <div class="setting-row">
            <span>Name</span>
            <input type="text" value="<?= $adminName ?>" disabled>
        </div>

        <div class="setting-row">
            <span>Email</span>
            <input type="text" value="<?= $adminEmail ?>" disabled> 
        </div>

    </div>


    <div class="glass">

        <div class="section-title">
            <i class="bi bi-shield-lock"></i>
            Security
        </div>

        <div class="setting-row">

            <span>Session Timeout (mins)</span>

            <div class="d-flex align-items-center gap-2">

                <button type="button"
                    class="btn btn-sm btn-outline-light"
                    onclick="changeValue('security','session_timeout',-1)">
                    <i class="bi bi-dash"></i>
                </button>

                <input type="text"
                    id="session_timeout"
                    value="<?= max(1, setting($conn,'security','session_timeout')) ?>"
                    class="text-center"
                    style="width:80px"
                    readonly>

                <button type="button"
                    class="btn btn-sm btn-outline-light"
                    onclick="changeValue('security','session_timeout',1)">
                    <i class="bi bi-plus"></i>
                </button>

            </div>

        </div>


        <div class="setting-row">

            <span>Max Login Attempts</span>

            <div class="d-flex align-items-center gap-2">

                <button type="button"
                    class="btn btn-sm btn-outline-light"
                    onclick="changeValue('security','max_login',-1)">
                    <i class="bi bi-dash"></i>
                </button>

                <input type="text"
                    id="max_login"
                    value="<?= max(1, setting($conn,'security','max_login')) ?>"
                    class="text-center"
                    style="width:80px"
                    readonly>

                <button type="button"
                    class="btn btn-sm btn-outline-light"
                    onclick="changeValue('security','max_login',1)">
                    <i class="bi bi-plus"></i>
                </button>

            </div>

        </div>

    </div>


    <div class="glass">

        <div class="section-title">
            <i class="bi bi-bell"></i>
            Notifications
        </div>

        <div class="setting-row">

            <span>
                <i class="bi bi-person-plus icon"></i>
                New User
            </span>

            <div class="form-check form-switch">
                <input class="form-check-input"
                    type="checkbox"
                    <?= setting($conn,'notifications','notify_new_user') ? 'checked' : '' ?>
                    onchange="saveSetting('notifications','notify_new_user',this.checked ? 1 : 0)">
            </div>

        </div>

        <div class="setting-row">

            <span>
                <i class="bi bi-calendar-event icon"></i>
                New Service
            </span>

            <div class="form-check form-switch">
                <input class="form-check-input"
                    type="checkbox"
                    <?= setting($conn,'notifications','notify_new_service') ? 'checked' : '' ?>
                    onchange="saveSetting('notifications','notify_new_service',this.checked ? 1 : 0)">
            </div>

        </div>

        <div class="setting-row">

            <span>
                <i class="bi bi-people icon"></i>
                Join Requests
            </span>

            <div class="form-check form-switch">
                <input class="form-check-input"
                    type="checkbox"
                    <?= setting($conn,'notifications','notify_service_join') ? 'checked' : '' ?>
                    onchange="saveSetting('notifications','notify_service_join',this.checked ? 1 : 0)">
            </div>

        </div>

    </div>


    <div class="glass">

        <div class="section-title">
            <i class="bi bi-people-fill"></i>
            Services
        </div>

        <div class="setting-row">

            <span>Maximum Participants</span>

            <div class="d-flex align-items-center gap-2">

                <button type="button"
                    class="btn btn-sm btn-outline-light"
                    onclick="changeValue('security','max_participants',-1)">
                    <i class="bi bi-dash"></i>
                </button>

                <input type="text"
                    id="max_participants"
                    value="<?= max(1, setting($conn,'security','max_participants')) ?>"
                    class="text-center"
                    style="width:80px"
                    readonly>

                <button type="button"
                    class="btn btn-sm btn-outline-light"
                    onclick="changeValue('security','max_participants',1)">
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

function changeValue(group,key,delta){

    let input = document.getElementById(key);
    let value = parseInt(input.value || 0);

    value += delta;

    if (value < 1) value = 1;

    input.value = value;

    saveSetting(group,key,value);
}

</script>

<?php include "../includes/footer.html"; ?>

</body>
</html>