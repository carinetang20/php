<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/header.php";
$id = isset($_POST['id']) ? (int) $_POST['id'] : (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: manage_services.php');
    exit();
}

if (isset($_POST['submit'])) {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $date = $_POST['date'] ?? '';
    $starttime = $_POST['start_time'] ?? '';
    $endtime = $_POST['end_time'] ?? '';
    $slots = (int) ($_POST['slots_available'] ?? 0);
    $category = trim($_POST['category'] ?? '');

    $stmt = $conn->prepare(
        'UPDATE services SET title=?, description=?, location=?, event_date=?, start_time=?, end_time=?, slots_available=?, category=? WHERE id=?'
    );
    $stmt->bind_param('ssssssisi', $title, $desc, $location, $date, $starttime, $endtime, $slots, $category, $id);
    $stmt->execute();

    $_SESSION['success'] = 'Service updated successfully!';
    header('Location: manage_services.php');
    exit();
}

$stmt = $conn->prepare(
    'SELECT title, description, location, event_date, start_time, end_time, slots_available, category FROM services WHERE id=?'
);
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header('Location: manage_services.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Service</title>

<style>
    h3{
        font-family:'Outfit', sans-serif;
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
.form-card{
    max-width:none;
    margin:0;
    padding:35px;
    border-radius:24px;

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    transition:0.3s ease;
    position:relative;
    overflow:hidden;
}

.form-card::before{
    content:"";
    position:absolute;
    top:-80px;
    right:-80px;
    width:220px;
    height:220px;
    border-radius:50%;
    filter:blur(60px);
    opacity:0.35;
}

.title{
    font-weight:800;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

label{
    font-weight:600;
    margin-bottom:8px;
}

.form-control{
    border-radius:14px;
    padding:12px;
    transition:0.25s ease;
}

textarea.form-control{
    resize:none;
}


.btn-custom{
    width:100%;
    padding:12px;
    border-radius:14px;
    font-weight:700;
    border:none;
    transition:0.3s ease;
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

.btn-custom:hover{
    transform:translateY(-3px);
    filter:brightness(1.1);
}


.dark-theme{
    background:
        radial-gradient(circle at top left, rgba(34,197,94,0.15), transparent 35%),
        radial-gradient(circle at bottom right, rgba(20,184,166,0.15), transparent 35%),
        #020617;
    color:white;
}

.dark-theme .form-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    box-shadow:0 25px 60px rgba(0,0,0,0.45);
}

.dark-theme .form-card::before{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
}

.dark-theme label{
    color:#e2e8f0;
}

.dark-theme .form-control{
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.12);
    color:white;
}

.dark-theme .form-control:focus{
    border-color:#22c55e;
    box-shadow:0 0 0 3px rgba(34,197,94,0.2);
}


.light-theme{
    background:
        linear-gradient(135deg,#ecfdf5,#f0fdf4);
    color:#0f172a;
}

.light-theme .form-card{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
    box-shadow:0 20px 50px rgba(15,23,42,0.08);
}

.light-theme .form-card::before{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
}

.light-theme label{
    color:black;
}

.light-theme .form-control{
    background:white;
    border:1px solid #dbe4ea;
    color:#0f172a;
}

.light-theme .form-control:focus{
    border-color:#22c55e;
    box-shadow:0 0 0 3px rgba(34,197,94,0.15);
}

</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?>">
<?php include 'admin_sidebar.php'; ?>
<div class="main-content">
<div class="page-wrap">

    <div class="page-header">
        <div>
            <h1>Edit Service</h1>
            <p>Update this community service listing.</p>
        </div>
    </div>

    <div class="form-card">

        <form method="POST">
            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control"
                       value="<?= htmlspecialchars($row['title']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" required><?= htmlspecialchars($row['description']) ?></textarea>
            </div>

            <div class="mb-3">
                <label>Location</label>
                <input type="text" name="location" class="form-control"
                       value="<?= htmlspecialchars($row['location']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control"
                       value="<?= $row['event_date'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Start Time</label>
                <input type="time" name="start_time" class="form-control"
                       value="<?= htmlspecialchars(substr($row['start_time'], 0, 5)) ?>" required>
            </div>
            <div class="mb-3">
                <label>End Time</label>
                <input type="time" name="end_time" class="form-control"
                       value="<?= htmlspecialchars(substr($row['end_time'], 0, 5)) ?>" required>
            </div>
            <div class="mb-3">
                <label>Available Slots</label>
                <input type="number" name="slots_available" min="1" class="form-control"
                       value="<?= (int) $row['slots_available'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Category</label>
                <input type="text" name="category" class="form-control"
                       value="<?= htmlspecialchars($row['category']) ?>" required>
            </div>
            

            <button type="submit" name="submit" class="btn-custom">
                Commit Changes
            </button>

        </form>

    </div>

</div>
</div>

</body>
</html>