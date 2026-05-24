
<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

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

<style>

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    color:white;

    background:
        radial-gradient(circle at top left, rgba(34,197,94,0.18), transparent 35%),
        radial-gradient(circle at bottom right, rgba(20,184,166,0.16), transparent 35%),
        #020617;

    min-height:100vh;

    opacity:0;
    transform:translateY(10px);
    animation:fadeIn .7s ease forwards;
}

@keyframes fadeIn{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.main-content{
    padding:30px;
}

.header-card{

    margin-bottom:25px;

    padding:28px;

    border-radius:26px;

    background:rgba(255,255,255,0.05);

    backdrop-filter:blur(20px);

    border:1px solid rgba(34,197,94,0.18);

    box-shadow:0 20px 50px rgba(0,0,0,0.35);

    position:relative;
    overflow:hidden;
}

.header-card::before{
    content:"";
    position:absolute;

    width:240px;
    height:240px;

    background:rgba(34,197,94,0.12);

    top:-100px;
    right:-100px;

    border-radius:50%;
    filter:blur(70px);
}

.header-card h2{
    margin:0;
    font-size:32px;
    font-weight:800;
}

.header-card p{
    margin-top:10px;
    margin-bottom:0;
    color:#cbd5e1;
}

.topbar{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
    margin-bottom:25px;
}

.stat{

    flex:1;
    min-width:240px;

    padding:22px;

    border-radius:22px;

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(34,197,94,0.12);

    backdrop-filter:blur(18px);

    box-shadow:0 12px 35px rgba(0,0,0,0.35);

    transition:0.3s ease;
}

.stat:hover{
    transform:translateY(-5px);
    border-color:rgba(34,197,94,0.30);
}

.stat-title{
    color:#cbd5e1;
    font-size:14px;
    margin-bottom:10px;
}

.stat-value{
    font-size:30px;
    font-weight:800;
    color:#4ade80;
}

.grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:24px;
}

.glass{

    background:rgba(255,255,255,0.05);

    backdrop-filter:blur(20px);

    border:1px solid rgba(34,197,94,0.12);

    border-radius:28px;

    box-shadow:0 20px 60px rgba(0,0,0,0.35);

    padding:28px;

    transition:0.3s ease;
}

.glass:hover{
    transform:translateY(-4px);
    border-color:rgba(34,197,94,0.25);
}

h3{
    font-weight:700;
    margin-bottom:20px;
}

canvas{
    width:100% !important;
    height:360px !important;
}

.table-dark-custom{
    width:100%;
    margin-top:25px;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:20px;
}

.table-dark-custom th,
.table-dark-custom td{
    padding:15px;
    text-align:left;
}

.table-dark-custom th{
    background:rgba(34,197,94,0.15);
    color:#4ade80;
}

.table-dark-custom td{
    border-top:1px solid rgba(255,255,255,0.06);
    color:#e2e8f0;
}

.table-dark-custom tr:hover{
    background:rgba(255,255,255,0.03);
}

@media(max-width:991px){

    .grid{
        grid-template-columns:1fr;
    }

}

</style>
</head>

<body>

<div class="main-content">

    <div class="header-card">

        <h2>
            <i class="bi bi-graph-up-arrow me-2"></i>
            Analytics Dashboard
        </h2>

        <p>
            Approved users will automatically appear in the charts.
        </p>

    </div>

    <div class="topbar">

        <div class="stat">

            <div class="stat-title">
                <i class="bi bi-kanban me-2"></i>
                Total Programs
            </div>

            <div class="stat-value">
                <?= count($labels) ?>
            </div>

        </div>

        <div class="stat">

            <div class="stat-title">
                <i class="bi bi-people-fill me-2"></i>
                Approved Participants
            </div>

            <div class="stat-value">
                <?= $total ?>
            </div>

        </div>

    </div>

    <div class="grid">

        <div class="glass">

            <h3>
                <i class="bi bi-bar-chart-fill me-2"></i>
                Approved Participation Per Service
            </h3>

            <canvas id="barChart"></canvas>

        </div>

        <div class="glass">

            <h3>
                <i class="bi bi-pie-chart-fill me-2"></i>
                Participation Breakdown
            </h3>

            <canvas id="pieChart"></canvas>

        </div>

    </div>

    <div class="glass mt-4">

        <h3>
            <i class="bi bi-table me-2"></i>
            Approved Requests Summary
        </h3>

        <table class="table-dark-custom">

            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Approved Users</th>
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

new Chart(document.getElementById('barChart'),{

    type:'bar',

    data:{
        labels:labels,

        datasets:[{
            label:'Approved Participants',
            data:data,

            backgroundColor:[
                '#3b82f6',
                '#ef4444',
                '#f59e0b',
                '#8b5cf6',
                '#14b8a6',
                '#ec4899',
                '#22c55e',
                '#f97316',
                '#06b6d4',
                '#eab308'
            ],

            borderRadius:12
        }]
    },

    options:{

        responsive:true,

        plugins:{
            legend:{
                display:false
            }
        },

        scales:{

            x:{
                ticks:{
                    color:'#e2e8f0'
                },
                grid:{
                    color:'rgba(255,255,255,0.05)'
                }
            },

            y:{
                beginAtZero:true,

                ticks:{
                    color:'#e2e8f0'
                },

                grid:{
                    color:'rgba(255,255,255,0.05)'
                }
            }
        }
    }
});

new Chart(document.getElementById('pieChart'),{

    type:'doughnut',

    data:{

        labels:labels,

        datasets:[{

            data:data,

            backgroundColor:[
                '#3b82f6',
                '#ef4444',
                '#f59e0b',
                '#8b5cf6',
                '#14b8a6',
                '#ec4899',
                '#22c55e',
                '#f97316',
                '#06b6d4',
                '#eab308'
            ],

            borderColor:'rgba(255,255,255,0.08)',

            borderWidth:2,

            hoverOffset:12
        }]
    },

    options:{

        responsive:true,

        plugins:{

            legend:{

                position:'bottom',

                labels:{
                    color:'#e2e8f0',

                    padding:18,

                    boxWidth:14,

                    font:{
                        size:12
                    }
                }
            }
        }
    }
});

</script>

</body>
</html>

<?php include("../includes/footer.html"); ?>
