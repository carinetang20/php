<?php
session_start();
include "../db.php";
include "config.php";

$id = isset($_POST['id']) ? $_POST['id'] : $_GET['id'];

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $desc = $_POST['description'];
    $location = $_POST['location'];
    $date = $_POST['date'];

    $conn->query("UPDATE services SET title='$title',description='$desc',location='$location',event_date='$date' WHERE id='$id'");

    $_SESSION['success'] = "Service updated successfully !";
    header("Location: manage_services.php");
    exit();
}
$result = $conn->query("SELECT title,description,location, event_date FROM services WHERE id='$id'");
$row = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html>
   
    <head>
        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
          body{
            background: radial-gradient(circle at top left, #0b1220, #020617 70%);
            color: white;
            font-family: 'Segoe UI', sans-serif;

            opacity:0;
            transform: translateY(15px);
            animation: pageIn 0.7s ease forwards;

            overflow-x:hidden;
            position:relative;
        }

body::before,
body::after{
    content:"";
    position:fixed;
    width:400px;
    height:400px;
    border-radius:50%;
    filter: blur(120px);
    z-index:0;
    opacity:0.35;
}

body::before{
    top:-120px;
    left:-120px;
    background: radial-gradient(circle, #38bdf8, transparent 60%);
}

body::after{
    bottom:-140px;
    right:-140px;
    background: radial-gradient(circle, #a855f7, transparent 60%);
}

@keyframes pageIn{
    to{
        opacity:1;
        transform: translateY(0);
    }
}

.container, form{
    position:relative;
    z-index:2;
}

.card {
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 22px;

    box-shadow:
        0 20px 60px rgba(0,0,0,0.45),
        inset 0 1px 0 rgba(255,255,255,0.06);

    transition: 0.3s ease;
    overflow:hidden;
    position:relative;
}

.card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:2px;
    background: linear-gradient(90deg, transparent, #38bdf8, #a855f7, transparent);
}

.card:hover{
    transform: translateY(-4px);
    box-shadow: 0 30px 80px rgba(0,0,0,0.55);
}

h3, label {
    margin-bottom: 6px;
    font-weight: 600;
    color: #e2e8f0;
    letter-spacing: 0.3px;
}

.title{
    font-weight: 700;
    background: linear-gradient(90deg,#38bdf8,#a855f7);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.form-control {
    background: rgba(15,23,42,0.6);
    border: 1px solid rgba(255,255,255,0.08);
    color: white;
    border-radius: 14px;
    padding: 12px 14px;
    transition: 0.25s ease;
}

.form-control::placeholder{
    color: rgba(226,232,240,0.4);
}

.form-control:focus {
    background: rgba(15,23,42,0.85);
    color: white;

    box-shadow:
        0 0 0 3px rgba(56,189,248,0.18),
        0 0 25px rgba(168,85,247,0.15);

    border-color: #38bdf8;
    transform: translateY(-1px);
}

.btn-custom {
    background: linear-gradient(135deg,#38bdf8,#7c3aed);
    border: none;
    font-weight: 700;
    letter-spacing: 0.3px;

    border-radius: 14px;
    padding: 12px;

    box-shadow: 0 12px 30px rgba(56,189,248,0.25);

    transition: 0.3s ease;
}

.btn-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 18px 45px rgba(56,189,248,0.35);
    filter: brightness(1.1);
}

.btn-custom:active{
    transform: scale(0.98);
}

.btn-outline-light{
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.12);
    backdrop-filter: blur(12px);
    border-radius: 12px;
    transition:0.25s ease;
}

.btn-outline-light:hover{
    background: white;
    transform: translateY(-2px);
}

textarea.form-control{
    resize:none;
}

::-webkit-scrollbar{
    width:8px;
}

::-webkit-scrollbar-thumb{
    background:#334155;
    border-radius:10px;
}

</style>
</head>
<body>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <a href="#" onclick="changePage('manage_services.php')" class="btn btn-outline-light ms-5 mt-5">
    <i class="bi bi-arrow-left"></i> Back
    </a>
<form method="POST" onSubmit="return submitForm(event)">
    <input type="hidden" name="id" value="<?= $id ?>">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card p-4">

                <h3 class="text-center mb-4 title">
                    Edit Service
                </h3>
                
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="<?= $row['title'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" required><?= $row['description'] ?></textarea>
                </div>
                <div class="mb-3">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" value="<?= $row['location'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" value="<?= $row['event_date'] ?>" required>
                </div>
                
                <button type="submit" name="submit" class="btn btn-custom w-100">
                        Commit Changes
                </button>
</div>
</div>
</div>
</div>
</form>

<script>
function changePage(url){
    document.body.classList.add("fade-out");

    setTimeout(() => {
        window.location.href = url;
    }, 500);
}

</script>

<?php
include "../includes/footer.html";
?>
</body>
</html>
