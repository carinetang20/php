<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "admin_sidebar.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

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

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateY(25px);
    }

    to{
        opacity:1;
        transform:translateY(0);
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
    min-width:300px;

    border-radius:22px;
    overflow:hidden;

    backdrop-filter:blur(18px);
}

.dark-theme .search-box{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
}

.light-theme .search-box{
    background:rgba(255,255,255,0.85);
    border:1px solid rgba(15,23,42,0.08);
}

.search-box input{
    background:transparent !important;
    border:none !important;
    color:inherit !important;
}

.search-box input::placeholder{
    opacity:0.6;
}

.input-group-text{
    background:transparent !important;
    border:none !important;
}


.btn-glass{
    border-radius:18px;
    padding:14px 22px;
    font-weight:600;
    text-decoration:none;
    transition:0.3s ease;

    border:none;
    color:white;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
}

.btn-glass:hover{
    transform:translateY(-3px);
}


.cards-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
    gap:24px;
}


.service-card{
    position:relative;
    border-radius:28px;
    padding:24px;

    backdrop-filter:blur(18px);

    transition:0.35s ease;
    overflow:hidden;
}

.dark-theme .service-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
    color:white;
}

.light-theme .service-card{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.service-card::before{
    content:"";
    position:absolute;
    width:180px;
    height:180px;
    background:rgba(34,197,94,0.12);
    border-radius:50%;
    top:-60px;
    right:-60px;
}

.service-card:hover{
    transform:translateY(-8px);
    border-color:rgba(34,197,94,0.4);
}


.service-badge{
    display:inline-flex;
    gap:6px;
    padding:6px 12px;
    border-radius:999px;
    font-size:13px;
    margin-bottom:12px;
}

.dark-theme .service-badge{
    background:rgba(34,197,94,0.15);
    color:#86efac;
}

.light-theme .service-badge{
    background:rgba(34,197,94,0.12);
    color:#166534;
}

.service-title{
    font-size:22px;
    font-weight:700;
    margin-bottom:12px;
}

.service-description{
    opacity:0.8;
    margin-bottom:18px;
    min-height:70px;
}


.info-box{
    display:flex;
    align-items:center;
    margin-bottom:10px;
}

.info-icon{
    width:42px;
    height:42px;
    border-radius:14px;

    display:flex;
    align-items:center;
    justify-content:center;

    margin-right:10px;
}

.dark-theme .info-icon{
    background:rgba(34,197,94,0.12);
    color:#fff;
}

.light-theme .info-icon{
    background:rgba(34,197,94,0.15);
    color:#0f172a;
}


.btn-action{
    flex:1;
    text-align:center;
    padding:12px;
    border-radius:14px;
    text-decoration:none;
    font-weight:600;
    transition:0.25s ease;
}

.btn-edit{
    background:rgba(34,197,94,0.15);
    border:1px solid rgba(34,197,94,0.3);
    color:inherit;
}

.btn-edit:hover{
    background:rgba(34,197,94,0.3);
}

.btn-delete{
    background:rgba(239,68,68,0.15);
    border:1px solid rgba(239,68,68,0.3);
    color:inherit;
}

.btn-delete:hover{
    background:rgba(239,68,68,0.3);
}

</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">

<div class="container-fluid py-4">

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

                <button class="btn btn-glass">
                    Search
                </button>

            </div>

        </form>

        <a href="add_services.php" class="btn btn-glass">
            <i class="bi bi-plus-circle me-1"></i> Add Service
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

            <div class="info-box">
                <div class="info-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <?= htmlspecialchars($row['location']) ?>
            </div>

            <div class="info-box">
                <div class="info-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <?= htmlspecialchars($row['event_date']) ?>
            </div>

            <div class="d-flex gap-2 mt-3">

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
<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html";?>

</body>
</html>