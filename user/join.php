<?php
session_start();
error_reporting(E_ALL);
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
            font-family: Arial;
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

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card p-4">

                <h3 class="text-center mb-4 title">
                    Join Service
                </h3>

                <form method="POST">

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
                                    onclick="decreaseQty()">−</button>

                            <input type="text"
                                   id="pax"
                                   name="pax"
                                   class="form-control"
                                   value="1"
                                   readonly>

                            <button type="button"
                                    class="btn btn-outline-light qty-btn"
                                    onclick="increaseQty()">+</button>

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
                <div class="mb-3">
                    <label>Age</label><br>
                    <input type="number" name="age" min="1">

                </div>
                <div class="mb-3">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Emergency Contact</label>
                    <input type="tel" name="phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Occupation</label>
                    <input type="text" name="occupation" class="form-control" required>
                </div>

                    <input type="hidden" name="service_id" value="<?= $service_id ?>">

                    <!-- Submit -->
                    <button type="submit" class="btn btn-custom w-100">
                        Submit Request
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
function increaseQty(){
    let pax = document.getElementById("pax");
    pax.value = parseInt(pax.value) + 1;
}

function decreaseQty(){
    let pax = document.getElementById("pax");

    if (parseInt(pax.value) > 1){
        pax.value = parseInt(pax.value) - 1;
    }
}
</script>

</body>
</html>