<?php
session_start();
include "../db.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    die("Not logged in");
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

if (isset($_POST['submit'])) {

    $type = $_POST['type'] ?? '';
    $message = trim($_POST['feedback'] ?? '');
    $rating = floatval($_POST['rating'] ?? 3);
    $rating = max(1,min(5,$rating));


    $stmt = $conn->prepare("
        INSERT INTO feedback (user_id, type, message, rating)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("issd", $user_id, $type, $message, $rating);

    if ($stmt->execute()) {
        echo "<script>
            alert('Thank you for your feedback!');
            window.location.href='user_dashboard.php';
        </script>";
        exit();
    } else {
        die("Insert failed: " . $stmt->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Feedback</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../includes/theme.css">
<style>


*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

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

.feedback-card{
    width:100%;
    max-width:700px;

    background:rgba(255,255,255,0.06);
    border:1px solid rgba(34,197,94,0.18);

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    border-radius:28px;
    padding:40px;

    box-shadow:
        0 20px 50px rgba(0,0,0,0.4),
        0 0 0 1px rgba(34,197,94,0.08);

    position:relative;
    overflow:hidden;
}


.feedback-card::before{
    content:"";
    position:absolute;
    width:220px;
    height:220px;
    background:rgba(34,197,94,0.18);
    border-radius:50%;
    top:-80px;
    right:-80px;
    filter:blur(60px);
}

.feedback-card::after{
    content:"";
    position:absolute;
    width:180px;
    height:180px;
    background:rgba(20,184,166,0.15);
    border-radius:50%;
    bottom:-70px;
    left:-70px;
    filter:blur(60px);
}

.content{
    position:relative;
    z-index:2;
}


.title{
    font-size:2rem;
    font-weight:700;
}

.subtitle{
    color:#94a3b8;
    margin-top:8px;
    margin-bottom:35px;
}


.form-label{
    margin-bottom:10px;
    font-weight:600; 
}
.dark-theme .form-label{
    color:#e2e8f0;
}

.light-theme .form-label{
    color:#0f172a;
}

.form-select,
.form-control{
    background:rgba(255,255,255,0.06) !important;
    border:1px solid rgba(34,197,94,0.6) !important;
    color:white !important;
    border-radius:16px;
    padding:14px;
}

.form-select:focus,
.form-control:focus{
    box-shadow:0 0 0 0.2rem rgba(34,197,94,0.25);
    border-color:#22c55e !important;
}
.form-control::placeholder{
    color:gray;
}
textarea{
    resize:none;
}


.form-range::-webkit-slider-thumb{
    background:#22c55e;
    box-shadow:0 0 10px rgba(34,197,94,0.6);
}

.form-range::-moz-range-thumb{
    background:#22c55e;
}


.submit-btn{
    margin-top:30px;
    width:100%;
    border:none;
    padding:14px;
    border-radius:16px;
    font-weight:600;

    background:linear-gradient(135deg,#22c55e,#14b8a6,#10b981);
    color:white;

    transition:0.3s;
    box-shadow:0 10px 25px rgba(34,197,94,0.25);
}

.submit-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 35px rgba(34,197,94,0.35);
}


.rating-labels{
    display:flex;
    justify-content:space-between;
}
.container{
    position:relative;
    z-index:2;
}

</style>
</head>

<body class="<?= $theme ?>-theme">
<a href="user_dashboard.php" class="back-btn mt-5 ms-5">
    <i class="bi bi-arrow-left"></i>
</a>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="feedback-card">
<div class="content">

<h1 class="title">Feedback Center</h1>

<p class="subtitle">
We value your experience. Help us improve our services.
</p>

<form method="POST">

    <div class="mb-4">
        <label class="form-label">Feedback Type</label>
        <select class="form-select" name="type" required>
            <option>Suggestion</option>
            <option>Bug Report</option>
            <option>Complaint</option>
            <option>Appreciation</option>
        </select>
    </div>

    <div class="mb-4">
        <label class="form-label">Your Feedback</label>
        <textarea class="form-control" rows="5"
        name="feedback" placeholder="Share your thoughts..." required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Rate Our Services</label>

        <input type="range"
               class="form-range"
               name="rating"
               min="1"
               max="5"
               step="0.1"
               value="3"
               id="ratingRange">
        <div class="d-flex justify-content-between mt-2">
    <small>Very Poor</small>
    <span id="ratingValue" class="text-success fw-bold">3.0</span>
    <small>Excellent</small>
</div>
    </div>

    <button type="submit" name="submit" class="submit-btn">
        <i class="bi bi-send-fill me-2"></i>
        Submit Feedback
    </button>

</form>

</div>
</div>
</div>

<script>
    const ratingRange = document.getElementById("ratingRange");
    const ratingValue = document.getElementById("ratingValue");

    function updateRating(){
        ratingValue.textContent = parseFloat(ratingRange.value).toFixed(1);
    }
    ratingRange.addEventListener("input",updateRating);
    updateRating();
</script>
<script src="../includes/theme-toggle.js"></script>
<?php include "../includes/footer.html"; ?>

</body>
</html>