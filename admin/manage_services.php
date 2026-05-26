<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "admin_sidebar.php";
include "../includes/theme.php";
$search = "";
$likeSearch = "%";

if(isset($_GET['search']) && !empty(trim($_GET['search']))){

    $search = trim($_GET['search']);
    $likeSearch = "%$search%";

    $stmt = $conn->prepare("
        SELECT * FROM services
        WHERE title LIKE ? OR description LIKE ?
        ORDER BY event_date ASC
    ");

    $stmt->bind_param("ss", $likeSearch, $likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    $result = $conn->query("
        SELECT * FROM services
        ORDER BY event_date ASC
    ");
}
$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Services</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/theme.css">
<style>


body{
    min-height:100vh;
    overflow-x:hidden;
    overflow-y:auto;

    background:
        linear-gradient(rgba(16,185,129,0.20), rgba(2,6,23,0.45)),
        url(../images/welcome.png);

    background-size:cover;
    background-repeat:no-repeat;
    background-position:center;

    color:white;

    position:relative;

    animation:pageIn 0.8s ease;

    
}
@keyframes pageIn{
    to{
        opacity:1;
        transform: translateY(0);
    }
}


.top-section{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:35px;
}


.search-box{

    flex:1;
    min-width:320px;

    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);

    backdrop-filter:blur(18px);
    border-radius:22px;

    overflow:hidden;

    box-shadow:0 10px 30px rgba(0,0,0,0.35);
}

.search-box input{
    background:transparent !important;
    border:none !important;
    color:white !important;
}

.search-box input::placeholder{
    color:#94a3b8;
}

.input-group-text{
    background:transparent !important;
    color:#4ade80 !important;
    border:none !important;
}

.btn-glass{

    border:none;
    background:rgba(255,255,255,0.06);

    border:1px solid rgba(34,197,94,0.15);

    backdrop-filter:blur(14px);

    color:white;

    border-radius:18px;

    padding:14px 24px;

    transition:0.3s ease;
}

.btn-glass:hover{
    transform:translateY(-3px);
    background:rgba(34,197,94,0.12);
}


.btn-primary-glass{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    border:none;
}


.cards-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(350px,1fr));
    gap:28px;
}


.service-card{

    position:relative;

    background:rgba(255,255,255,0.045);
    border:1px solid rgba(34,197,94,0.10);

    border-radius:28px;
    padding:26px;

    overflow:hidden;

    backdrop-filter:blur(18px);

    transition:0.35s ease;

    box-shadow:0 12px 40px rgba(0,0,0,0.35);
}

.service-card::before{
    content:"";
    position:absolute;
    width:180px;
    height:180px;
    background:rgba(34,197,94,0.10);
    border-radius:50%;
    top:-70px;
    right:-70px;
}

.service-card:hover{
    transform:translateY(-8px) scale(1.02);
    border-color:rgba(34,197,94,0.35);
    box-shadow:0 20px 60px rgba(0,0,0,0.45), 0 0 25px rgba(34,197,94,0.10);
}

.service-badge{

    display:inline-flex;
    align-items:center;
    gap:8px;

    background:rgba(34,197,94,0.15);
    color:#86efac;

    padding:8px 16px;
    border-radius:50px;

    font-size:13px;
    font-weight:600;

    margin-bottom:18px;
}

.service-title{
    font-size:26px;
    font-weight:700;
    margin-bottom:16px;
}

.service-description{
    color:white;
    min-height:90px;
    margin-bottom:22px;
}


.info-icon{
    width:46px;
    height:46px;

    border-radius:16px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:rgba(34,197,94,0.10);

    color:white;
}


.btn-edit{
    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);
    color:white;
}

.btn-edit:hover{
    background:rgba(34,197,94,0.25);
    color:white;
}

.btn-delete{
    background:rgba(239,68,68,0.12);
    border:1px solid rgba(239,68,68,0.25);
    color:white;
}

.btn-delete:hover{
    background:rgba(239,68,68,0.25);
    color:white;
}

.btn-action{
    flex:1;
    text-align:center;
    padding:13px;
    border-radius:16px;
    text-decoration:none;
    font-weight:600;
    transition:0.25s ease;
}

.fade-out{
    opacity:0;
    transform:translateY(-10px);
    transition:0.4s ease;
}

</style>

</head>

<body>

<div class="container-fluid">

    <div class="top-section">

        <form method="GET" class="flex-grow-1">

            <div class="input-group search-box">

                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>

                <input type="text"
                       class="form-control"
                       name="search"
                       placeholder="Search services..."
                       value="<?= htmlspecialchars($search) ?>">

                <button class="btn btn-glass btn-primary-glass">
                    Search
                </button>

            </div>

        </form>

        <a href="add_services.php" class="btn btn-glass btn-primary-glass">
            <i class="bi bi-plus-circle"></i> Add Service
        </a>

    </div>

    <div class="cards-grid">

        <?php while($row = $result->fetch_assoc()){ ?>

        <div class="service-card">

            <div class="service-badge">
                <i class="bi bi-stars"></i>
                Service #<?= $row['id'] ?>
            </div>

            <div class="service-title">
                <?= htmlspecialchars($row['title']) ?>
            </div>

            <div class="service-description">
                <?= htmlspecialchars($row['description']) ?>
            </div>

            <div class="info-box d-flex mb-3">
                <div class="info-icon me-3">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <?= htmlspecialchars($row['location']) ?>
            </div>

            <div class="info-box d-flex mb-3">
                <div class="info-icon me-3">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <?= htmlspecialchars($row['event_date']) ?>
            </div>

            <div class="action-buttons d-flex gap-2">

                <a href="edit_services.php?id=<?= $row['id'] ?>"
                   class="btn-action btn-edit">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>

                <a href="manage_services.php?delete=<?= $row['id'] ?>"
                   onclick="return confirm('Delete this service?')"
                   class="btn-action btn-delete">
                    <i class="bi bi-trash"></i> Delete
                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>