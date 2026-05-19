<?php
session_start();
include "../includes/sidebar.css";
?>
<!DOCTYPE html>
<html>
    <head>
         
        <style>
            body {
            background: #0f172a;
            color: white;
            opacity: 1;
            transition: opacity 0.5s ease;
        }

        body.fade-out{
            opacity:0;
        }
        @keyframes fadeIn {
        to {
            opacity: 1;
        }
}
        </style>
    </head>
    <body>

    </body>
</html>
<script>
function changePage(url){
    document.body.classList.add("fade-out");

    setTimeout(() => {
        window.location.href = url;
    }, 500);
}
</script>
<?php
include("../includes/footer.html");
?>