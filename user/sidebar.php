<!DOCTYPE html>
<html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
body{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    overflow-x:hidden;
    position:relative;
    z-index:0;
}

    .sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    
    transform: translateX(-100%);
    transition: transform 0.35s cubic-bezier(.4,2,.3,1);

    background: rgba(30, 41, 59, 0.65);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    box-shadow: 10px 0 40px rgba(0,0,0,0.5);
    z-index: -1;
    padding-top: 20px;
    pointer-events: none;
    visibility: hidden;
    opacity:0;
}
.container{
    position:relative;
    z-index:1;
}

.sidebar.active {
    transform: translateX(0);
    pointer-events: auto;
    visibility:visible;
    opacity:1;
    z-index:9999;
}
        .sidebar::after{
            content:"";
            position:absolute;
            top:0;
            right:0;
            width:1px;
            height:100%;
            background: linear-gradient(to bottom, transparent, rgba(56,189,248,0.3), transparent);
        }
        .sidebar .nav-link.active{
                background:linear-gradient(135deg,#22c55e,#14b8a6);

            color: white;
             box-shadow: 0 8px 25px rgba(34,197,94,0.25);
        }
        


        .sidebar .navbar-brand{
            color:white;
            font-size:1.4rem;
            font-weight:bold;
            padding-left:20px;
        }

        .sidebar .navbar-brand span{
             color: transparent;
       background:linear-gradient(135deg,#22c55e,#14b8a6);

    -webkit-background-clip: text;
    background-clip: text;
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
            position: fixed;
            top: 18px;
            left: 18px;
            z-index: 2000;

            width: 46px;
            height: 46px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 14px;

            background: rgba(255, 255, 255, 0.06); 
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            border: 1px solid rgba(255, 255, 255, 0.12);

            color: #e2e8f0;
            font-size: 1.3rem;

            box-shadow: 0 6px 18px rgba(0,0,0,0.25);

            cursor: pointer;
            transition: all 0.25s ease;
        }
        
        .toggle-btn:hover{
             background: rgba(255, 255, 255, 0.10);
            border-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-1px);

        }
        
        .toggle-btn:active{
            transform:scale(0.95);
        }
        .overlay{
    position:fixed;
    inset:0;

    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(2px);

    opacity:0;
    visibility:hidden;

    transition:0.3s ease;

    z-index:999;
}

.overlay.active{
    opacity:1;
    visibility:visible;
}
</style>
</head>
<body>
<button class="toggle-btn"
        onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
</button>
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>


<div class="sidebar" id="sidebar">
<div class="position-relative mb-4 py-2">

  
<a class="navbar-brand d-block mt-5 pe-4" href="#">
    Community <span>Connect</span>
</a>

</div>
    
    <ul class="nav flex-column">

        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'dashboard.php') echo 'active';?>">
            <i class="bi bi-house-door-fill"></i>
            Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="services.php"
            class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'services.php') echo 'active'; ?>">
                <i class="bi bi-grid-fill"></i>
                Services
            </a>
        </li>

        <li class="nav-item">
            <a href="my_requests.php"
            class="nav-link <?php if (basename($_SERVER['PHP_SELF']) == 'my_requests.php') echo 'active'; ?>">
                <i class="bi bi-list-check"></i>
                My Requests
            </a>
        </li>


        <li class="nav-item">
            <a href="profile.php"
            class="nav-link <?php if (basename($_SERVER['PHP_SELF']) == 'profile.php') echo 'active'; ?>">
                <i class="bi bi-person"></i>
                Profile
            </a>
        </li>
        <li class="nav-item">
            <a href="../auth/logout.php"
            class="nav-link text-danger">
            <i class="bi bi-box-arrow-right me-2"></i>
            Logout
            </a>
        </li>
        

    </ul>

</div>
<script>

function toggleSidebar(){
    let sidebar = document.getElementById("sidebar");
    let overlay = document.getElementById("overlay");
    sidebar.classList.toggle("active");
    overlay.classList.toggle("active");
    
}
</script>
</body>
</html>

