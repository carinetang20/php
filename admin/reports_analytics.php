<?php
session_start();
include "../db.php";
include "admin_sidebar.php";
include "../includes/theme.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$labels = [];
$data = [];
$total = 0;

$query = mysqli_query($conn,"
SELECT
    services.id,
    services.title,
    COUNT(requests.id) AS total_participants
FROM services
LEFT JOIN requests
    ON requests.service_id = services.id
    AND requests.status = 'approved'
GROUP BY services.id
ORDER BY services.title ASC
");

while($row = mysqli_fetch_assoc($query)){
    $labels[] = $row['title'];
    $data[] = (int)$row['total_participants'];
    $total += (int)$row['total_participants'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Analytics Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="../includes/theme.css">

<style>


.header-card{
    padding:28px;
    border-radius:26px;
    margin-bottom:25px;
    position:relative;
    overflow:hidden;
}

.dark-theme .header-card{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.18);
    color:white;
}

.light-theme .header-card{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}


.stat{
    padding:22px;
    border-radius:22px;
    transition:0.3s ease;
}

.dark-theme .stat{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
    color:white;
}

.light-theme .stat{
    background:rgba(255,255,255,0.9);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.stat:hover{
    transform:translateY(-5px);
    border-color:rgba(34,197,94,0.3);
}

.stat-value{
    font-size:30px;
    font-weight:800;
    color:#4ade80;
}


.glass{
    padding:28px;
    border-radius:28px;
    transition:0.3s ease;
}

.dark-theme .glass{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(34,197,94,0.12);
    color:white;
}

.light-theme .glass{
    background:rgba(255,255,255,0.95);
    border:1px solid rgba(15,23,42,0.08);
    color:#0f172a;
}

.glass:hover{
    transform:translateY(-4px);
    border-color:rgba(34,197,94,0.25);
}


.table-dark-custom{
    width:100%;
    border-radius:20px;
    overflow:hidden;
}

.table-dark-custom th,
.table-dark-custom td{
    padding:14px;
}

.dark-theme .table-dark-custom th{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

.dark-theme .table-dark-custom td{
    color:#e2e8f0;
    border-top:1px solid rgba(255,255,255,0.06);
}

.light-theme .table-dark-custom th{
    background:rgba(34,197,94,0.12);
    color:#0f172a;
}

.light-theme .table-dark-custom td{
    color:#0f172a;
    border-top:1px solid rgba(15,23,42,0.08);
}


canvas{
    width:100% !important;
    height:360px !important;
}

</style>
</head>

<body class="<?= htmlspecialchars($theme) ?>-theme">

<div class="container py-4">

    <div class="header-card text-center">
        <h2><i class="bi bi-graph-up-arrow me-2"></i> Analytics Dashboard</h2>
        <p class="mb-0">Approved users will automatically appear in the charts.</p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="stat">
                <div><i class="bi bi-kanban me-2"></i> Total Programs</div>
                <div class="stat-value"><?= count($labels) ?></div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat">
                <div><i class="bi bi-people-fill me-2"></i> Approved Participants</div>
                <div class="stat-value"><?= $total ?></div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="glass">
                <h4><i class="bi bi-bar-chart-fill me-2"></i> Participation Chart</h4>
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass">
                <h4><i class="bi bi-pie-chart-fill me-2"></i> Breakdown</h4>
                <canvas id="pieChart"></canvas>
            </div>
        </div>

    </div>

    <div class="glass mt-4">
        <h4><i class="bi bi-table me-2"></i> Summary Table</h4>

        <table class="table-dark-custom mt-3">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Approved</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $tableQuery = mysqli_query($conn,"
            SELECT
                services.title,
                COUNT(requests.id) AS total_participants
            FROM services
            LEFT JOIN requests
                ON requests.service_id = services.id
                AND requests.status = 'approved'
            GROUP BY services.id
            ORDER BY total_participants DESC
            ");

            while($service = mysqli_fetch_assoc($tableQuery)){
            ?>
                <tr>
                    <td><?= htmlspecialchars($service['title']) ?></td>
                    <td><?= $service['total_participants'] ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<script>
const labels = <?= json_encode($labels) ?>;
const data = <?= json_encode($data) ?>;

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Approved Participants',
            data,
            backgroundColor: '#22c55e',
            borderRadius: 10
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { color: '#94a3b8' } },
            y: { ticks: { color: '#94a3b8' }, beginAtZero: true }
        }
    }
});

new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels,
        datasets: [{
            data,
            backgroundColor: [
                '#22c55e','#14b8a6','#3b82f6',
                '#f59e0b','#ef4444','#8b5cf6'
            ]
        }]
    },
    options: {
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#94a3b8'
                }
            }
        }
    }
});
</script>

<script src="../includes/theme-toggle.js"></script>
<?php include("../includes/footer.html"); ?>

</body>
</html>