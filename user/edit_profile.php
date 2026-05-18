<?php

?>
<!DOCTYPE html>
<html>
    <head>
         <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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