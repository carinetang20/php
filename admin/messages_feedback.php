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
                background:#0f172a;
                color:white;
                overflow-x:hidden;
                animation:pageFade 0.7s ease;
                min-height:100vh;
            }
            .bg-glow{
                position: fixed;
                inset: -120px;
                overflow: hidden;
                pointer-events: none;
                z-index: -1;

                background:
                    radial-gradient(circle at 15% 20%, rgba(59,130,246,0.30), transparent 35%),
                    radial-gradient(circle at 80% 30%, rgba(168,85,247,0.25), transparent 35%),
                    radial-gradient(circle at 50% 80%, rgba(34,197,94,0.22), transparent 35%);

                filter: blur(100px);
                opacity: 0.9;

                animation: floatGlow 10s ease-in-out infinite alternate;
            }

            @keyframes floatGlow{
                from{
                    transform: translateY(0px);
                }
                to{
                    transform: translateY(-20px);
                }
            }

            @keyframes pageFade{
                from{
                    opacity:0;
                    transform:translateY(12px);
                }
                to{
                    opacity:1;
                    transform:translateY(0);
                }
            }

            
        </style>
    </head>
    <body>
        <div class="bg-glow">
            <a href="message">
            <i class="bi bi-envelope"></i>
        </a>

         <script>
            function changePage(url){
                document.body.classList.add("fade-out");

                setTimeout(() => {
                    window.location.href = url;
                }, 500);
            }
        </script>
        </div>
     <?php
    include "../includes/footer.html";
    ?>
           
    </body>
</html>

