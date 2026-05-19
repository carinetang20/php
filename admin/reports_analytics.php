<?php
session_start();
include "../db.php";
include "admin_sidebar.php";

$labels = [];
$data = [];

$query = "SELECT title,participants FROM services";
$result = mysqli_query($conn,$query);
if(!$result){
    die(mysqli_error($conn));
}
while($row = mysqli_fetch_assoc($result)){
    $labels[] = $row['title'];
    $data[] = $row['participants'];
}
?>
<!DOCTYPE html>
<html>
    <head>
        <style>
        body{
            background: radial-gradient(circle at top, #1e293b, #0f172a 70%, #020617);
            color:white;
            opacity:0;
            transform: translateY(15px);
            animation: pageIn 0.7s ease forwards;
        }
        body.fade-out{
            opacity: 0;
            transition: opacity 0.5s ease;
            transform: translateY(-20px) scale(1.02);
            filter: blur(8px);
            transition: 0.5s ease;
        }

        @keyframes pageIn{
        to{
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
        }
}
        .container-box{  
            padding: 20px;
            border-radius: 10px;
        }


        </style>
    </head>
    <body>
        <div class="card p-4">
            <div class="container-box mt-4">
                <h3>Program Participation</h3>
                    <canvas id="programChart"></canvas>
            </div>
            <div>
                <h2>Volunteers</h2>
            </div>
            <div>
                <h2>Upcoming Events</h2>
            </div>
        </div>
         <h2>Most Joined program</h2>
        <table>
           
            <th>Program</th>
            <tr>
                <td></td>

            </tr><br>
            <h2>Least active program</h2>
            <th>Program</th>
            <tr>
                <td></td>
            </tr>

        </table>
        <div>
            <h2>Monthly Activity Chart</h2>
            <table>

            </table>
        </div>
        
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded",function(){
        
    const canvas = document.getElementById('programChart');
    
    new Chart(canvas,{
        type:'bar',
        data: {
            labels: <?=  json_encode($labels) ?>,
            datasets:[{
                label:'Participants',
                data:<?= json_encode($data) ?>,
                borderWidth: 1
            }]
        },
        options: {
            responsive:true,
            scales:{
                y:{
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
<script>
    function changePage(url){
        document.body.classList.add("fade-out");

        setTimeout(() => {
            window.location.href = url;
        }, 500);
    }
</script>

</body>
</html>
<?php include("../includes/footer.html")?>