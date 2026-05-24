<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

/* ---------------- ACTION ---------------- */
if (isset($_GET['action']) && isset($_GET['id'])) {

    $id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action === "approve") {
        $status = "approved";
        $message = "Request approved successfully!";
    } elseif ($action === "reject") {
        $status = "rejected";
        $message = "Request rejected successfully!";
    } else {
        exit();
    }

    $stmt = $conn->prepare("UPDATE requests SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: admin_requests.php?msg=" . urlencode($message));
    exit();
}

/* ---------------- SEARCH ---------------- */
$search = "";

if (!empty($_GET['search'])) {
    $search = trim($_GET['search']);
    $like = "%$search%";

    $stmt = $conn->prepare("
        SELECT r.*, u.name
        FROM requests r
        JOIN users u ON r.user_id = u.id
        WHERE (u.name LIKE ? OR r.email LIKE ?)
        AND r.status = 'pending'
        ORDER BY r.id DESC
    ");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    $result = $conn->query("
        SELECT r.*, u.name
        FROM requests r
        JOIN users u ON r.user_id = u.id
        WHERE r.status = 'pending'
        ORDER BY r.id DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Request Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:
        radial-gradient(circle at top left, rgba(34,197,94,0.14), transparent 30%),
        radial-gradient(circle at bottom right, rgba(20,184,166,0.14), transparent 30%),
        #020617;

    color:white;
    font-family:"Segoe UI", sans-serif;

    opacity:0;
    transform:translateY(15px);
    animation:pageIn .7s ease forwards;
}

@keyframes pageIn{
    to{opacity:1; transform:translateY(0);}
}

/* same design unchanged */
.hero-section{
    border-radius:30px;
    padding:50px;
    margin-bottom:35px;
    background:rgba(255,255,255,0.045);
    backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,0.08);
    position:relative;
    overflow:hidden;
}

.hero-section::before{
    content:"";
    position:absolute;
    top:-80px;
    right:-80px;
    width:220px;
    height:220px;
    background:rgba(34,197,94,0.25);
    filter:blur(90px);
}

.search-box{
    border-radius:20px;
    overflow:hidden;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(14px);
    border:1px solid rgba(255,255,255,0.08);
}

.request-card{
    background:rgba(255,255,255,0.045);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(18px);
    border-radius:26px;
    padding:22px;
    transition:0.4s ease;
}

.request-card:hover{
    transform:translateY(-8px) scale(1.02);
    border-color:rgba(34,197,94,0.35);
}

.user-name{
    font-size:1.2rem;
    font-weight:700;
}

.user-email{
    color:#94a3b8;
}

.btn-action{
    flex:1;
    padding:10px;
    border-radius:14px;
    text-align:center;
    font-weight:600;
    text-decoration:none;
    color:white;
    transition:0.3s ease;
}

.btn-approve{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
}

.btn-reject{
    background:linear-gradient(135deg,#ef4444,#f97316);
}

.btn-action:hover{
    transform:translateY(-2px);
}

</style>
</head>

<body>

<?php if (isset($_GET['msg'])) { ?>
<script>
    alert("<?= htmlspecialchars($_GET['msg']) ?>");
</script>
<?php } ?>

<div class="container py-5">

    <div class="hero-section text-center">
        <h1><i class="bi bi-inboxes me-2"></i>Request Management</h1>
        <p>Approve or reject user service applications</p>
    </div>

    <form method="GET" class="mb-4">
        <div class="input-group search-box">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search users..."
                   value="<?= $search ?>">

            <button class="btn btn-success px-4">Search</button>
        </div>
    </form>

    <div class="row g-4">

        <?php while($row = $result->fetch_assoc()) { ?>

        <div class="col-md-6 col-lg-4">

            <div class="request-card">

                <div class="user-name">
                    <?= htmlspecialchars($row['firstName'].' '.$row['lastName']) ?>
                </div>

                <div class="user-email mb-2">
                    <?= htmlspecialchars($row['email']) ?>
                </div>

                <p class="small text-secondary">
                    Pax: <?= $row['pax'] ?>
                </p>

                <p class="small text-secondary">
                    <?= htmlspecialchars($row['phone']) ?>
                </p>

                <div class="d-flex gap-2 mt-2">

                    <a href="?action=approve&id=<?= $row['id'] ?>"
                       onclick="return confirm('Approve this request?')"
                       class="btn-action btn-approve">
                        Approve
                    </a>

                    <a href="?action=reject&id=<?= $row['id'] ?>"
                       onclick="return confirm('Reject this request?')"
                       class="btn-action btn-reject">
                        Reject
                    </a>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>