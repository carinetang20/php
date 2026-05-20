<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

$search = "";
$likeSearch = "%";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {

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
<?php
if(isset($_SESSION['success'])){
    echo "<script>alert('".$_SESSION['success']."');</script>";
    unset($_SESSION['success']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Services</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    min-height:100vh;

    background:
    radial-gradient(circle at top left, rgba(59,130,246,0.20), transparent 30%),
    radial-gradient(circle at bottom right, rgba(168,85,247,0.18), transparent 30%),
    linear-gradient(135deg,#020617,#0f172a,#111827);

    font-family:'Segoe UI',sans-serif;
    color:white;

    overflow-x:hidden;

    opacity:0;
    transform:translateY(15px);
    animation:pageIn .7s ease forwards;

}

@keyframes pageIn{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.container-fluid{
    padding:35px;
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

    background:rgba(255,255,255,0.07);

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    border-radius:22px;

    overflow:hidden;

    box-shadow:
    0 10px 40px rgba(0,0,0,0.35),
    inset 0 1px 1px rgba(255,255,255,0.06);

}

.search-box input{

    background:transparent !important;
    border:none !important;
    color:white !important;
    padding:16px;

}

.search-box input::placeholder{
    color:#94a3b8;
}

.search-box input:focus{
    box-shadow:none !important;
}

.input-group-text{

    background:transparent !important;
    border:none !important;
    color:#94a3b8 !important;

    padding-left:20px;

}

.btn-glass{

    border:none;

    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.08);

    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);

    color:white;

    border-radius:18px;

    padding:14px 24px;

    transition:.3s ease;

    box-shadow:
    0 8px 24px rgba(0,0,0,0.25),
    inset 0 1px 1px rgba(255,255,255,0.08);

}

.btn-glass:hover{

    transform:translateY(-3px);

    background:rgba(255,255,255,0.15);

    color:white;

}

.btn-primary-glass{

    background:linear-gradient(
    135deg,
    rgba(59,130,246,0.35),
    rgba(168,85,247,0.35)
    );

}

.cards-grid{

    display:grid;

    grid-template-columns:
    repeat(auto-fill,minmax(350px,1fr));

    gap:28px;

}

.service-card{

    position:relative;

    background:rgba(255,255,255,0.06);

    border:1px solid rgba(255,255,255,0.08);

    border-radius:28px;

    padding:26px;

    overflow:hidden;

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    transition:.35s ease;

    box-shadow:
    0 12px 40px rgba(0,0,0,0.35),
    inset 0 1px 1px rgba(255,255,255,0.08);

}

.service-card::before{

    content:"";

    position:absolute;

    width:180px;
    height:180px;

    background:rgba(255,255,255,0.04);

    border-radius:50%;

    top:-70px;
    right:-70px;

}

.service-card:hover{

    transform:
    translateY(-8px)
    scale(1.02);

    border-color:
    rgba(96,165,250,0.25);

    box-shadow:
    0 20px 60px rgba(0,0,0,0.45),
    0 0 25px rgba(96,165,250,0.15);

}

.service-badge{

    display:inline-flex;
    align-items:center;
    gap:8px;

    background:
    rgba(59,130,246,0.16);

    color:#93c5fd;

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

    line-height:1.3;

}

.service-description{

    color:#cbd5e1;

    line-height:1.7;

    min-height:90px;

    margin-bottom:22px;

}

.info-box{

    display:flex;
    align-items:center;
    gap:14px;

    margin-bottom:16px;

}

.info-icon{

    width:46px;
    height:46px;

    border-radius:16px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:rgba(255,255,255,0.08);

    color:#60a5fa;

    font-size:18px;

}

.info-text{

    color:#e2e8f0;
    font-size:15px;

}

.action-buttons{

    display:flex;
    gap:14px;

    margin-top:28px;

}

.btn-action{

    flex:1;

    text-align:center;

    text-decoration:none;

    padding:13px;

    border-radius:16px;

    font-weight:600;

    transition:.25s ease;

}

.btn-edit{

    background:
    rgba(59,130,246,0.16);

    color:#93c5fd;

    border:1px solid rgba(59,130,246,0.25);

}

.btn-edit:hover{

    background:
    rgba(59,130,246,0.28);

    color:white;

}

.btn-delete{

    background:
    rgba(239,68,68,0.14);

    color:#fca5a5;

    border:1px solid rgba(239,68,68,0.20);

}

.btn-delete:hover{

    background:
    rgba(239,68,68,0.24);

    color:white;

}

.fade-out{

    opacity:0;
    transform:translateY(-10px);

    transition:.4s ease;

}

@media(max-width:768px){

    .page-title{
        font-size:26px;
    }

    .cards-grid{
        grid-template-columns:1fr;
    }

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

                <input
                    type="text"
                    class="form-control"
                    name="search"
                    id="searchInput"
                    placeholder="Search services..."
                    value="<?= htmlspecialchars($search) ?>"
                >

                <button
                    type="button"
                    class="btn btn-glass"
                    onclick="clearSearch()"
                >
                    <i class="bi bi-x-lg"></i>
                </button>

                <button class="btn btn-glass btn-primary-glass">
                    Search
                </button>

            </div>

        </form>

        <a href="add_services.php"
           class="btn btn-glass btn-primary-glass">

            <i class="bi bi-plus-circle"></i>
            Add Service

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

                <div class="info-text">
                    <?= htmlspecialchars($row['location']) ?>
                </div>

            </div>

            <div class="info-box">

                <div class="info-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>

                <div class="info-text">
                    <?= htmlspecialchars($row['event_date']) ?>
                </div>

            </div>

            <div class="action-buttons">

                <a href="edit_services.php?id=<?= $row['id'] ?>"
                   class="btn-action btn-edit">
                    <i class="bi bi-pencil-square"></i>
                    Edit
                </a>

                <a href="#"
                   onclick="if(confirm('Delete this service?')) changePage('manage_services.php?delete=<?= $row['id'] ?>')"
                   class="btn-action btn-delete">

                    <i class="bi bi-trash"></i>
                    Delete

                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<script>

function changePage(url){

    document.body.classList.add("fade-out");

    setTimeout(()=>{
        window.location.href = url;
    },400);

}

function clearSearch(){

    document.getElementById("searchInput").value = "";

}

</script>

<?php include "../includes/footer.html"; ?>

</body>
</html>