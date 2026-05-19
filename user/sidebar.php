
<button class="toggle-btn"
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
            <a href="settings.php"
            class="nav-link <?php if (basename($_SERVER['PHP_SELF']) == 'settings.php') echo 'active'; ?>">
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
<script>

function toggleSidebar(){
    let sidebar = document.getElementById("sidebar");
    sidebar.classList.toggle("active");
    
}
</script>

