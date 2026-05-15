<?php
session_start();
include "../db.php";
include "admin_sidebar.php";


// add program
if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $date = $_POST['date'];

    $sql = "INSERT INTO programs(title, description, location, date)
            VALUES('$title','$description','$location','$date')";

    $conn->query($sql);

    header("Location: community_services.php");
    exit();
}

// delete program
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $conn->query("DELETE FROM programs WHERE id=$id");

    header("Location: community_services.php");
    exit();
}

// get all programs
$result = $conn->query("SELECT * FROM programs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Community Services</title>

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
        }

        .container-box{
            background:#1e293b;
            padding:30px;
            border-radius:15px;
            margin-top:30px;
        }

        .table{
            color:white;
        }

        .table th{
            background:#334155;
        }

        .form-control{
            background:#1e293b;
            color:white;
            border:1px solid #475569;
        }

        .form-control:focus{
            background:#1e293b;
            color:white;
            box-shadow:none;
            border:1px solid #38bdf8;
        }

        textarea{
            resize:none;
        }

        h2{
            margin-bottom:20px;
        }
        .main-content{
            margin-left:260px;
            padding:20px;
        }
        
    </style>

</head>

<body>

<div class="main-content">
<div class="container mt-2">

    <div class="container-box">

        <h2>
            <i class="bi bi-tools"></i>
            Community Services
        </h2>

        <!-- add program form -->
        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Program Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea name="description"
                          class="form-control"
                          rows="4"
                          required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Location</label>

                <input type="text"
                       name="location"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Date</label>

                <input type="date"
                       name="date"
                       class="form-control"
                       required>
            </div>

            <button class="btn btn-info" name="submit">
                <i class="bi bi-plus-circle"></i>
                Add Program
            </button>

        </form>

    </div>

    <!-- programs -->
    <div class="container-box mt-4">

        <h3>
            <i class="bi bi-kanban-fill"></i>
            Program List
        </h3>

        <table class="table table-bordered table-hover mt-3">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th width="150">Action</th>
                </tr>

            </thead>

            <tbody>

            <?php while($row = $result->fetch_assoc()){ ?>

                <tr>

                    <td><?= $row['id'] ?></td>

                    <td><?= $row['title'] ?></td>

                    <td><?= $row['description'] ?></td>

                    <td><?= $row['location'] ?></td>

                    <td><?= $row['date'] ?></td>

                    <td>

                        <a href="edit_program.php?id=<?= $row['id'] ?>"
                           class="btn btn-warning btn-sm">

                           <i class="bi bi-pencil-square"></i>
                        </a>

                        <a href="community_services.php?delete=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this program?')">

                           <i class="bi bi-trash-fill"></i>
                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>
            </div>
            </div>
</div>
<?php include("../includes/footer.html")?>
</body>
</html>