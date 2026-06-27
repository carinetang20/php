<?php
session_start();

include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

if (isset($_POST['submit'])) {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $date = $_POST['date'] ?? '';
    $starttime = $_POST['start_time'] ?? '';
    $endtime = $_POST['end_time'] ?? '';
    $slots = (int) ($_POST['slots_available'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $image = 'uploads/default.jpg';

    $stmt = $conn->prepare(
        'INSERT INTO services (title, description, location, event_date, start_time, end_time, slots_available, category, image, participants)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)'
    );
    $stmt->bind_param('ssssssiss', $title, $desc, $location, $date, $starttime, $endtime, $slots, $category, $image);

    if ($stmt->execute()) {
        $_SESSION['success'] = 'Service added successfully!';
        header('Location: manage_services.php');
        exit();
    }

    die('Insert failed: ' . htmlspecialchars($stmt->error));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Service</title>

<style>

.service-card{
    width:100%;
    max-width:none;

    border-radius:28px;
    padding:40px;

    backdrop-filter:blur(22px);
    -webkit-backdrop-filter:blur(22px);

    position:relative;
    overflow:hidden;

    box-shadow:
        0 20px 50px rgba(0,0,0,0.35);
}

.dark-theme .service-card{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(34,197,94,0.18);
}

.light-theme .service-card{
    background:rgba(255,255,255,0.92);
    border:1px solid rgba(15,23,42,0.08);
}

.service-card::before{
    content:"";
    position:absolute;
    width:240px;
    height:240px;
    background:rgba(34,197,94,0.18);
    border-radius:50%;
    top:-90px;
    right:-90px;
    filter:blur(70px);
}

.service-card::after{
    content:"";
    position:absolute;
    width:220px;
    height:220px;
    background:rgba(20,184,166,0.15);
    border-radius:50%;
    bottom:-90px;
    left:-90px;
    filter:blur(70px);
}

.content{
    position:relative;
    z-index:2;
}

.title{
    font-size:2rem;
    font-weight:800;
    margin-bottom:6px;
    font-family:'Outfit', sans-serif;
}

.subtitle{
    opacity:0.7;
    margin-bottom:30px;
}

.form-label{
    font-weight:600;
    margin-bottom:10px;
}

.dark-theme .form-label{
    color:#e2e8f0;
}

.light-theme .form-label{
    color:#0f172a;
}

.form-control{
    border-radius:16px;
    padding:14px;

    background:rgba(255,255,255,0.06) !important;
    border:1px solid rgba(34,197,94,0.5) !important;

    color:white !important;
}

.light-theme .form-control{
    background:white !important;
    color:#0f172a !important;
}

.form-control:focus{
    box-shadow:0 0 0 0.2rem rgba(34,197,94,0.25);
    border-color:#22c55e !important;
}

textarea{
    resize:none;
}

.submit-btn{
    width:100%;
    margin-top:25px;
    padding:14px;

    border:none;
    border-radius:16px;

    font-weight:700;
    color:white;

    background:linear-gradient(135deg,#22c55e,#14b8a6,#10b981);

    transition:0.3s;
    box-shadow:0 10px 25px rgba(34,197,94,0.25);
}

.submit-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 35px rgba(34,197,94,0.35);
}

</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">
<?php include 'admin_sidebar.php'; ?>
<div class="main-content">
<div class="page-wrap">

    <div class="page-header">
        <div>
            <h1>Add Service</h1>
            <p>Create a new community program or service</p>
        </div>
    </div>

    <div class="service-card">

        <div class="content">

            <form method="POST">

                <div class="mb-4">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4" class="form-control" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Slots Available</label>
                    <input type="number" name="slots_available" min="1" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control" required>
                        <option value="">Select Category</option>
                        <option>Cleaning</option>
                        <option>Education</option>
                        <option>Health</option>
                        <option>Workshop</option>
                        <option>Donation</option>
                    </select>
                </div>

                <button type="submit" name="submit" class="submit-btn">
                    <i class="bi bi-plus-circle me-2"></i>
                    Add Service
                </button>

            </form>

        </div>
    </div>

</div>
</div>

</body>
</html>