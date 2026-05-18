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
            background:#0f172a;
            overflow-x:hidden;
        }
        .main-content{
            margin-left: 0;
            transition: 0.3s ease;
            padding: 20px;
        }

        .main-content.shift{
            margin-left: 260px;
        }

        .sidebar{
            width:260px;
            height:100vh;
            position:fixed;
            top:0;
            left:-260px;
            background:#1e293b;
            transition:0.3s ease;
            z-index:1200;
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
    <div class="sidebar" id="sidebar">
        <button class="btn btn-info toggle-btn"
            onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>

            <div class="position-relative mb-4 py-2">

            <a class="navbar-brand d-block mt-5 pe-4" href="#">
                Community <span>Connect</span>
            </a>
        </div>
        <ul class="nav flex-column">

        <li class="nav-item">
            <a href="admin_dashboard.php"
            class="nav-link <?php if (basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php') echo 'active';?>">
            <i class="bi bi-house-door"></i>
            Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="manage_services.php"
            class="nav-link <?php if (basename($_SERVER['PHP_SELF']) == 'manage_services.php') echo 'active';?>">
            <i class="bi bi-tools"></i>
            Manage Services
            </a>
        </li>
        <li class="nav-item">
            <a href="volunteers.php"
            class="nav-link <?php if (basename($_SERVER['PHP_SELF']) == 'volunteers.php') echo 'active';?>">
            <i class="bi bi-people"></i>
            Volunteers
            </a>
        </li>
        <li class="nav-item">
            <a href="events.php"
            class="nav-link <?php if (basename($_SERVER['PHP_SELF']) == 'events.php') echo 'active';?>">
            <i class="bi bi-calendar-event"></i>
            Events
            </a>
        </li>
        <li class="nav-item">
            <a href="reports_analytics.php"
            class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'reports_analytics.php') echo 'active';?>">
                <i class="bi bi-bar-chart"></i>
                Reports and Analytics
            </a>
        </li>
        <li class="nav-item">
            <a href="messages_feedback.php"
            class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'messages_feedback.php') echo 'active';?>">
            <i class="bi bi-chat-left-text"></i>
            Messages / Feedback
            </a>
        </li>
        <li class="nav-item">
            <a href="admin_settings.php"
                class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'admin_settings.php') echo 'active';?>">
                <i class="bi bi-gear"></i>
                Settings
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar(){
        let sidebar = document.getElementById("sidebar");

        sidebar.classList.toggle('active');
        
        
    }
</script>

</body>
</html>

  