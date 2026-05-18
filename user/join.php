<?php
session_start();
ini_set('display_errors', 1);
include "../db.php";


$user_id = $_SESSION['user_id'];
$service_id = $_GET['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Join Service</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        .qty-btn {
            width: 45px;
            font-size: 18px;
            font-weight: bold;
        }

        .input-group .form-control {
            text-align: center;
        }

        .title {
            font-weight: bold;
        }
        .radio{
            color:white;
        }
    </style>
</head>

<body>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<a href="services.php" class="btn btn-outline-light ms-5 mt-5">
    <i class="bi bi-arrow-left"> Back</i>
</a>
<form method="POST" onsubmit="return submitForm()">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card p-4">

                <h3 class="text-center mb-4 title">
                    Join Service
                </h3>
               

                    <!-- First Name -->
                    <div class="mb-3">
                        <label>First Name</label>
                        <input type="text" name="firstName" class="form-control" required>
                    </div>

                    <!-- Last Name -->
                    <div class="mb-3">
                        <label>Last Name</label>
                        <input type="text" name="lastName" class="form-control" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" class="form-control" required>
                    </div>

                    <!-- Pax -->
                    <div class="mb-4">
                        <label>Number of Participants</label>

                        <div class="input-group">

                            <button type="button"
                                    class="btn btn-outline-light qty-btn"
                                    onclick="decreasePax()">−</button>

                            <input type="text"
                                   id="pax"
                                   name="pax"
                                   class="form-control"
                                   value="1"
                                   >

                            <button type="button"
                                    class="btn btn-outline-light qty-btn"
                                    onclick="increasePax()">+</button>

                        </div>  
                    </div>
                    <div class="mb-3">

                <label class="form-label d-block">Gender</label>

                <div class="form-check form-check-inline">
                    <input class="form-check-input"
                        type="radio"
                        name="gender"
                        value="Male"
                        required>

                    <label class="form-check-label">Male</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input"
                        type="radio"
                        name="gender"
                        value="Female">

                    <label class="form-check-label">Female</label>
                </div>

                </div>
                <div class="mb-4">
                        <label>Age</label>

                        <div class="input-group">

                            <button type="button"
                                    class="btn btn-outline-light qty-btn"
                                    onclick="decreaseAge()">−</button>

                            <input type="text"
                                   id="age"
                                   name="age"
                                   class="form-control"
                                   value="18"
                                   >

                            <button type="button"
                                    class="btn btn-outline-light qty-btn"
                                    onclick="increaseAge()">+</button>

                        </div>  
                        <small id="ageMsg" style="color:red;"></small>
                    </div>
                <div class="mb-3">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Emergency Contact</label>
                    <input type="tel" name="emergency_contact" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Occupation</label>
                    <input type="text" name="occupation" class="form-control" required>
                </div>

                    <input type="hidden" name="service_id" value="<?= $service_id ?>">


                    <button type="submit" class="btn btn-custom w-100">
                        Submit Request
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
function increasePax(){
    let pax = document.getElementById("pax");
    pax.value = (parseInt(pax.value) || 1) + 1;
    
}

function decreasePax(){
    let pax = document.getElementById("pax");
    let current = parseInt(pax.value) || 1;
    
    if (current > 1){
        pax.value = current - 1;
    }
}
function increaseAge(){
    let age = document.getElementById("age");
    age.value = (parseInt(age.value) || 18) + 1; 
}
function decreaseAge(){
    let age = document.getElementById("age");
    let current = parseInt(age.value) || 18;

    if (current > 18){
        age.value = current - 1;
    }
}
</script>
<script>
    document.getElementById("age").addEventListener("input",function (){
        let value = parseInt(this.value);
        let ageMsg = document.getElementById("ageMsg");

        if (isNaN(value) || value < 18){
            ageMsg.textContent = "Age must be at least 18.";
        }else {
            ageMsg.textContent = "";
        }
    });
</script>
<script>
    function submitForm(){
        alert("Request submitted successfully !");
        return true;
    }
</script>
<script>
function changePage(url){
    document.body.classList.add("fade-out");

    setTimeout(() => {
        window.location.href = url;
    }, 500);
}
</script>

<?php include("../includes/footer.html");?>

</body>
</html>