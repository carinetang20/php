
<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "admin_sidebar.php";
include "../includes/theme.php";
include "../includes/header.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);


if (isset($_GET['delete'])) {

    $delete_id = intval($_GET['delete']);

    $delete = $conn->prepare("DELETE FROM services WHERE id=?");
    $delete->bind_param("i", $delete_id);

    if ($delete->execute()) {
        header("Location: manage_services.php?success=deleted");
        exit();
    }
}


$search = "";
$likeSearch = "%";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {

    $search = trim($_GET['search']);
    $likeSearch = "%$search%";

    $stmt = $conn->prepare("
        SELECT *
        FROM services
        WHERE title LIKE ?
        OR description LIKE ?
        OR location LIKE ?
        ORDER BY event_date ASC
    ");

    $stmt->bind_param("sss", $likeSearch, $likeSearch, $likeSearch);
    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $result = $conn->query("
        SELECT *
        FROM services
        ORDER BY event_date ASC
    ");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Services</title>



<style>


.page-wrapper{
    padding:30px;
}



.manage-card{

    margin-top:90px;

    padding:35px;

    border-radius:30px;

    position:relative;
    overflow:hidden;

    margin-bottom:35px;

    backdrop-filter:blur(18px);
}

.dark-theme .manage-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
    color:white;
}

.light-theme .manage-card{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.manage-card::before{
    content:"";
    position:absolute;
    width:240px;
    height:240px;
    border-radius:50%;
    top:-90px;
    right:-90px;
    background:rgba(34,197,94,0.12);
}

.manage-title{
    font-size:2.2rem;
    font-weight:800;
    margin-bottom:10px;
    font-family:'Pacifico', cursive;
}

.manage-subtitle{
    font-size:15px;
    opacity:0.75;
}



.top-section{

    display:flex;
    align-items:center;
    justify-content:space-between;

    gap:20px;

    margin-bottom:35px;
}


.search-form{
    width:100%;
    margin-bottom:30px;
}

.search-box{
    display:flex;
    width:100%;
    border-radius:18px;
    overflow:hidden;
    backdrop-filter:blur(18px);
}

.dark-theme .search-box{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
}

.light-theme .search-box{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
}

.search-box input{
    flex:1;
    padding:14px;
    border:none;
    background:transparent;
    color:inherit;
}

.search-box input:focus{
    outline:none;
}

.search-btn{
    padding:0 18px;
    border:none;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
    font-weight:600;
}

.hero-top{
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.btn-add{
    border:1.5px solid rgba(34,197,94,0.25);
    padding:12px 20px;   
    text-decoration: none;
    border-radius:12px;
    font-weight:600;
    font-size:14px;
    transition:0.3s ease;
    background-color: transparent;
    color:green;
}

.btn-add:hover{
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    border-color: transparent;
    transform: translateY(-2px); 
}


.cards-grid{

    display:grid;

    grid-template-columns:repeat(auto-fill,minmax(320px,1fr));

    gap:24px;
}


.service-card{

    position:relative;

    padding:26px;

    border-radius:28px;

    overflow:hidden;

    transition:0.35s ease;

    backdrop-filter:blur(18px);
}

.dark-theme .service-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
    color:white;
}

.light-theme .service-card{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.service-card::before{
    content:"";
    position:absolute;
    width:180px;
    height:180px;
    border-radius:50%;

    top:-60px;
    right:-60px;

    background:rgba(34,197,94,0.12);
}

.service-card:hover{
    transform:translateY(-8px);
    border-color:rgba(34,197,94,0.4);
}



.service-badge{

    display:inline-flex;
    align-items:center;
    gap:6px;

    padding:7px 14px;

    border-radius:999px;

    font-size:13px;
    font-weight:600;

    margin-bottom:15px;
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
    font-size:24px;
    font-weight:800;
    margin-bottom:14px;
}

.service-description{

    opacity:0.8;

    line-height:1.7;

    min-height:70px;

    margin-bottom:22px;
}


.info-box{

    display:flex;
    align-items:center;

    gap:12px;

    margin-bottom:14px;
}

.info-icon{

    width:42px;
    height:42px;

    border-radius:14px;

    display:flex;
    align-items:center;
    justify-content:center;

    flex-shrink:0;
}

.dark-theme .info-icon{
    background:rgba(34,197,94,0.12);
}

.light-theme .info-icon{
    background:rgba(34,197,94,0.12);
}


.action-buttons{

    display:flex;
    gap:12px;

    margin-top:22px;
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
    border:1px solid rgba(34,197,94,0.25);

    color:inherit;
}

.btn-edit:hover{
    background:rgba(34,197,94,0.28);
    color:inherit;
}

.btn-delete{

    background:rgba(239,68,68,0.15);
    border:1px solid rgba(239,68,68,0.25);

    color:inherit;
}

.btn-delete:hover{
    background:rgba(239,68,68,0.28);
    color:inherit;
}


.empty-box{

    padding:60px 20px;

    text-align:center;

    border-radius:28px;

    backdrop-filter:blur(18px);
}

.dark-theme .empty-box{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
    color:white;
}

.light-theme .empty-box{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}



@media(max-width:768px){

    .page-wrapper{
        padding:18px;
    }

    .manage-title{
        font-size:1.8rem;
    }

    .top-section{
        flex-direction:column;
        align-items:stretch;
    }

    .search-form{
        width:100%;
    }

    .add-btn{
        width:100%;
        text-align:center;
    }
}

</style>

</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">

<div class="page-wrapper">

    <div class="manage-card">

        <div class="hero-top">

            <div>
                <div class="manage-title">Community Services</div>
                <div class="manage-subtitle">
                    Manage, edit, and organize all community services.
                </div>
            </div>

            <a href="add_services.php" class="btn-add">
                <i class="bi bi-plus-circle"></i>
                Add Service
            </a>

        </div>

    </div>
<form method="GET" class="search-form">

        <div class="search-box">

            <span style="padding:14px 12px;">
                <i class="bi bi-search"></i>
            </span>

            <input type="text"
                   name="search"
                   placeholder="Search services..."
                   value="<?= htmlspecialchars($search) ?>">

            <button class="search-btn" type="submit">
                Search
            </button>

        </div>

    </form>


    <?php if($result && $result->num_rows > 0){ ?>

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

                <div>
                    <?= htmlspecialchars($row['location']) ?>
                </div>

            </div>

            <div class="info-box">

                <div class="info-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>

                <div>
                    <?= htmlspecialchars($row['event_date']) ?>
                </div>

            </div>
            <div class="info-box">

                <div class="info-icon">
                    <i class="bi bi-clock"></i>
                </div>

                <div>
                    <?= date("g:i A", strtotime($row['start_time'])) ?>
    to
    <?= date("g:i A", strtotime($row['end_time'])) ?>
                </div>

            </div>
            <div class="info-box">

                <div class="info-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <?= htmlspecialchars($row['slots_available']) ?> slots available
                </div>

            </div>

            <div class="action-buttons">

                <a href="edit_services.php?id=<?= $row['id'] ?>"
                   class="btn-action btn-edit">

                    <i class="bi bi-pencil-square"></i>
                    Edit

                </a>

                <a href="manage_services.php?delete=<?= $row['id'] ?>"
                   class="btn-action btn-delete"
                   onclick="return confirm('Delete this service?')">

                    <i class="bi bi-trash"></i>
                    Delete

                </a>

            </div>

        </div>

        <?php } ?>

    </div>

    <?php } else { ?>

    <div class="empty-box">

        <h3>No Services Found</h3>

        <p class="mt-2 opacity-75">
            Try searching with another keyword or add a new service.
        </p>

    </div>

    <?php } ?>

</div>

<?php include "../includes/footer.html"; ?>

</body>
</html>
