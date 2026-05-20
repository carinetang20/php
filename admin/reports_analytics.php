<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

$labels = [];
$data = [];

$result = mysqli_query($conn,"SELECT title, participants FROM services");

$total = 0;

while($row = mysqli_fetch_assoc($result)){
    $labels[] = $row['title'];
    $data[] = (int)$row['participants'];
    $total += (int)$row['participants'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    color:white;

    background:
        radial-gradient(circle at top left, rgba(56,189,248,0.18), transparent 40%),
        radial-gradient(circle at bottom right, rgba(168,85,247,0.18), transparent 40%),
        linear-gradient(135deg,#020617,#0f172a,#111827);

    min-height:100vh;
}


body{
    opacity:0;
    transform:translateY(10px);
    animation:fadeIn .6s ease forwards;
}

@keyframes fadeIn{
    to{opacity:1;transform:translateY(0);}
}


.glass{
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(25px);
    -webkit-backdrop-filter: blur(25px);

    border:1px solid rgba(255,255,255,0.08);
    border-radius:24px;

    box-shadow:0 25px 80px rgba(0,0,0,0.55);

    padding:24px;
}


.grid{
    display:grid;
    grid-template-columns: 2fr 1fr;
    gap:22px;
    padding:30px;
}


h3{
    font-weight:700;
    margin-bottom:18px;
    letter-spacing:0.3px;
}


canvas{
    width:100% !important;
    height:360px !important;
}


.topbar{
    padding:20px 30px 0;
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.stat{
    padding:14px 18px;
    border-radius:16px;
    background: rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
    font-weight:600;
    font-size:14px;
}

.stat span{
    color:#38bdf8;
    font-weight:700;
}
</style>
</head>

<body>


<div class="topbar">
    <div class="stat">Programs: <span><?= count($labels) ?></span></div>
    <div class="stat">Total Participants: <span><?= $total ?></span></div>
</div>


<div class="grid">


    <div class="glass">
        <h3>Program Participation</h3>
        <canvas id="barChart"></canvas>
    </div>

    <div class="glass">
        <h3>Participation Breakdown</h3>
        <canvas id="pieChart"></canvas>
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
            label:'Participants',
            data:data,
            backgroundColor:'rgba(56,189,248,0.6)',
            borderRadius:10
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{display:false}
        },
        scales:{
            y:{beginAtZero:true}
        }
    }
});


new Chart(document.getElementById('pieChart'),{
    type:'pie',
    data:{
        labels:labels,
        datasets:[{
            data:data,
            backgroundColor:[
                '#38bdf8',
                '#a855f7',
                '#22c55e',
                '#f59e0b',
                '#ef4444',
                '#06b6d4',
                '#f97316',
                '#84cc16'
            ],
            borderColor:'rgba(255,255,255,0.1)',
            borderWidth:2,
            hoverOffset:10
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{
                position:'bottom',
                labels:{
                    color:'#e2e8f0',
                    padding:16,
                    boxWidth:14,
                    font:{
                        size:12
                    }
                }
            },
            tooltip:{
                enabled:true
            }
        }
    }
});
</script>

</body>
</html>

<?php include("../includes/footer.html"); ?>