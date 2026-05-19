<?php
session_start();
include "admin_sidebar.php";
include "../db.php";
?>
<!DOCTYPE html>
<html>
    <head>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style> 
        body{
            background: #0f172a;
            color: white;
            opacity: 0;
            transform: translateY(20px) scale(0.98);
            filter: blur(8px);
            animation: pageIn 0.6s ease forwards;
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

            
        </style>
    </head>
    <body>
        <h2>
            <a href="message
            <i class="bi bi-envelope"></i>

            



         <script>
            function changePage(url){
                document.body.classList.add("fade-out");

                setTimeout(() => {
                    window.location.href = url;
                }, 500);
            }
        </script>
    
            <?php
    include "../includes/footer.html";
    ?>
    </body>
</html>

