<?php
session_start();
include "../db.php";

$result = mysqli_query($conn,
"SELECT * FROM notifications ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    
    <title>Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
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
.bg-glow{
    position: fixed;
    inset: -120px;
    overflow: hidden;
    pointer-events: none;
    z-index: -1;

    background:
        radial-gradient(circle at 15% 20%, rgba(59,130,246,0.30), transparent 35%),
        radial-gradient(circle at 80% 30%, rgba(168,85,247,0.25), transparent 35%),
        radial-gradient(circle at 50% 80%, rgba(34,197,94,0.22), transparent 35%);

    filter: blur(100px);
    opacity: 0.9;

    animation: floatGlow 10s ease-in-out infinite alternate;
}

@keyframes floatGlow{
    from{
        transform: translateY(0px);
    }
    to{
        transform: translateY(-20px);
    }
}

@keyframes pageFade{
    from{
        opacity:0;
        transform:translateY(12px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
h2{
    color:white;
}
</style>


<body>

<div class="bg-glow">
    <a href="admin_dashboard.php" class="btn btn-outline-light ms-5 mt-5">
        ← Back
    </a>
    

<h2>Notifications</h2>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<div class="card bg-secondary text-white mb-3 p-3">
    <h5><?= $row['title'] ?></h5>
    <p><?= $row['message'] ?></p>
    <small><?= $row['created_at'] ?></small>
</div>

<?php endwhile; ?>

</div>
<?php 
include "../includes/footer.html";
?>
</body>
</html>