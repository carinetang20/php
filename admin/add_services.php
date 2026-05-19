<?php
include "config.php";

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $desc = $_POST['description'];
    $location = $_POST['location'];
    $date = $_POST['date'];

    $conn->query("INSERT INTO programs(title,description,location,date)
                  VALUES('$title','$desc','$location','$date')");

    header("Location: manage_services.php");
    exit();
}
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
    background: radial-gradient(circle at top left, #0f172a, #020617);
    color: white;
    font-family: 'Segoe UI', sans-serif;
    opacity:0;
    transform: translateY(15px);
    animation: pageIn 0.7s ease forwards;
}
@keyframes pageIn{
    to{
        opacity:1;
        transform: translateY(0);
    }
}

        body.fade-out{
            opacity:0;
        }
        @keyframes fadeIn {
        to {
            opacity: 1;
        }
}

        .card {
            background: #1e293b;
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }

        h3,label {
            margin-bottom: 6px;
            font-weight: 500;
            color: #cbd5e1;
        }

        .form-control {
            background: #0f172a;
            border: 1px solid #334155;
            color: white;
        }

        .form-control:focus {
            background: #0f172a;
            color: white;
            box-shadow: 0 0 0 2px #38bdf8;
            border-color: #38bdf8;
        }

        .btn-custom {
            background: #38bdf8;
            border: none;
            font-weight: 600;
        }

        .btn-custom:hover {
            background: #0ea5e9;
        }

        .input-group .form-control {
            text-align: center;
        }

        .title {
            font-weight: bold;
        }
        

        </style>
</head>
<body>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <a href="#" onclick="changePage('manage_services.php')" class="btn btn-outline-light ms-5 mt-5">
    <i class="bi bi-arrow-left"></i> Back
</a>
<form method="POST" onSubmit="return submitForm(event)">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card p-4">

                <h3 class="text-center mb-4 title">
                    Add Service
                </h3>
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-custom w-100" onClick="onClick()">
                        Add Service
                </button>

<script>
    function onClick(){
        alert("Request submitted successfully !");
    }
</script>
<script>
function changePage(url){
    document.body.classList.add("fade-out");

    setTimeout(() => {
        window.location.href = url;
    }, 500);
}
function submitForm(event){
    event.preventDefault(); 

    document.body.classList.add("fade-out");

    setTimeout(() => {
        event.target.submit(); 
    }, 500);

    return false;
}
</script>
<?php
include "../includes/footer.html";
?>
</body>
</html>
