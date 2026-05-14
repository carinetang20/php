<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$root = (strpos($_SERVER['PHP_SELF'], '/user/') !== false ||
         strpos($_SERVER['PHP_SELF'], '/auth/') !== false)
         ? '../'
         : '';
?>
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Sidebar</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background:#0f172a;
            overflow-x:hidden;
        }

        .sidebar{
            width:260px;
            height:100vh;
            position:fixed;
            top:0;
            left:-260px;
            background:#1e293b;
            transition:0.3s ease;
            z-index:1000;
            padding-top:20px;
        }

        .sidebar.active{
            left:0;
            
        }
        .sidebar .nav-link.active{
            background:#0ea5e9;
            color:white;
            border-radius:12px;
        }
        

        .sidebar .navbar-brand{
            color:white;
            font-size:1.4rem;
            font-weight:bold;
            padding-left:20px;
        }

        .sidebar .navbar-brand span{
            color:#38bdf8;
        }

        .sidebar .nav-link{
            color:#cbd5e1;
            margin:8px 15px;
            padding:12px 16px;
            border-radius:12px;
            transition:0.25s;
            font-weight:500;
        }

        .sidebar .nav-link:hover{
            background:#334155;
            color:white;
            transform:translateX(5px);
        }

        .sidebar .nav-link i{
            margin-right:10px;
        }
       
        .toggle-btn{
            position:fixed;
            top:15px;
            left:15px;
            z-index:1100;
        }
    

    </style>
</head>

<body>
<button class="btn btn-info toggle-btn "
        onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
</button>


<div class="sidebar" id="sidebar">
<div class="position-relative mb-4 py-2">

  
<a class="navbar-brand d-block mt-5 pe-4" href="#">
    Community <span>Connect</span>
</a>

</div>
    
    <ul class="nav flex-column">

        <li class="nav-item">
    <a href="dashboard.php"
       class="nav-link <?= ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">
        <i class="bi bi-house-door-fill"></i>
        Dashboard
    </a>
</li>

<li class="nav-item">
    <a href="services.php"
       class="nav-link <?= ($currentPage == 'services.php') ? 'active' : ''; ?>">
        <i class="bi bi-grid-fill"></i>
        Services
    </a>
</li>

<li class="nav-item">
    <a href="my_requests.php"
       class="nav-link <?= ($currentPage == 'my_requests.php') ? 'active' : ''; ?>">
        <i class="bi bi-list-check"></i>
        My Requests
    </a>
</li>

<li class="nav-item">
    <a href="profile.php"
       class="nav-link <?= ($currentPage == 'profile.php') ? 'active' : ''; ?>">
        <i class="bi bi-person-circle"></i>
        Profile
    </a>
</li>

<li class="nav-item">
    <a href="../user/settings.php"
       class="nav-link <?= ($currentPage == 'settings.php') ? 'active' : ''; ?>">
        <i class="bi bi-gear"></i>
        Settings
    </a>
</li>
<li class="nav-item">
    <a href="../auth/login.php"
       class="nav-link text-danger <?= ($currentPage == 'logout.php') ? 'active' : ''; ?>">

       <i class="bi bi-box-arrow-right me-2"></i>
        Logout
    </a>
</li>

    </ul>

</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

function toggleSidebar(){
    let sidebar = document.getElementById("sidebar");
    let menuBtn = document.getElementById("menuBtn");

    sidebar.classList.toggle("active");

    if(sidebar.classList.contains("active")){
        menuBtn.style.display = "none";
    }else{
        menuBtn.style.display = "block";
    }
}

</script>

</body>
</html>