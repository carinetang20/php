<?php
session_start();
include "../db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Feedback</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            min-height:100vh;

            background:
            radial-gradient(circle at top left, rgba(59,130,246,0.18), transparent 30%),
            radial-gradient(circle at bottom right, rgba(168,85,247,0.18), transparent 30%),
            linear-gradient(135deg, #020617, #0f172a, #111827);

            color:white;
            overflow-x:hidden;

            opacity:0;
            transform:translateY(15px);
            animation:pageIn 0.7s ease forwards;

            font-family: "Segoe UI", sans-serif;
        }

        @keyframes pageIn{
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        .page-wrapper{
            min-height:100vh;

            display:flex;
            justify-content:center;
            align-items:center;

            padding:40px 20px;
        }

        .feedback-card{
            width:100%;
            max-width:700px;

            background:rgba(255,255,255,0.06);

            border:1px solid rgba(255,255,255,0.1);

            backdrop-filter:blur(18px);
            -webkit-backdrop-filter:blur(18px);

            border-radius:28px;

            padding:40px;

            box-shadow:
            0 10px 40px rgba(0,0,0,0.35),
            inset 0 1px 0 rgba(255,255,255,0.06);

            position:relative;
            overflow:hidden;
        }

        .feedback-card::before{
            content:"";

            position:absolute;
            width:220px;
            height:220px;

            background:rgba(59,130,246,0.18);

            border-radius:50%;

            top:-80px;
            right:-80px;

            filter:blur(60px);
        }

        .feedback-card::after{
            content:"";

            position:absolute;
            width:180px;
            height:180px;

            background:rgba(168,85,247,0.15);

            border-radius:50%;

            bottom:-70px;
            left:-70px;

            filter:blur(60px);
        }

        .content{
            position:relative;
            z-index:2;
        }

        .back-btn{
            border-radius:14px;
            padding:10px 18px;

            backdrop-filter:blur(10px);

            border:1px solid rgba(255,255,255,0.12);

            transition:0.25s;
        }

        .back-btn:hover{
            transform:translateY(-2px);
        }

        .title{
            font-size:2rem;
            font-weight:700;
        }

        .subtitle{
            color:#94a3b8;
            margin-top:8px;
            margin-bottom:35px;
        }

        .form-label{
            margin-bottom:10px;
            font-weight:600;
            color:#e2e8f0;
        }

        .form-select,
        .form-control{
            background:rgba(255,255,255,0.06) !important;
            border:1px solid rgba(255,255,255,0.1) !important;
            color:white !important;
            border-radius:16px;
            padding:14px;
        }

        .form-select:focus,
        .form-control:focus{
            box-shadow:none;

            border-color:#3b82f6 !important;
        }

        textarea{
            resize:none;
        }
        .form-control::placeholder{
            color:gray;  
        }
        .rating-labels{
            display:flex;
            justify-content: space-between;
        }

        .rating-box{
            margin-top:25px;

            background:rgba(255,255,255,0.05);

            border:1px solid rgba(255,255,255,0.08);

            border-radius:20px;

            padding:25px;
        }

        .form-range::-webkit-slider-thumb{
            background:#3b82f6;
        }

        .form-range::-moz-range-thumb{
            background:#3b82f6;
        }

        .rating-badge{
            min-width:75px;
            text-align:center;

            background:rgba(59,130,246,0.16);

            border:1px solid rgba(59,130,246,0.3);

            color:#60a5fa;

            padding:10px 15px;

            border-radius:14px;

            font-weight:700;

            backdrop-filter:blur(10px);
        }

        .submit-btn{
            margin-top:30px;

            width:100%;

            border:none;

            padding:14px;

            border-radius:16px;

            font-weight:600;

                background:linear-gradient(135deg,#22c55e,#14b8a6);


            color:white;

            transition:0.3s;
        }

        .submit-btn:hover{
            transform:translateY(-2px);

            box-shadow:0 10px 25px rgba(59,130,246,0.35);
        }

    </style>
</head>

<body>
<a href="dashboard.php" class="btn btn-outline-light back-btn mt-5 ms-5">
    <i class="bi bi-arrow-left"></i> Back
</a>

<div class="page-wrapper">

    <div class="feedback-card">

        <div class="content">
            <h1 class="title">Feedback Center</h1>

            <p class="subtitle">
                We value your experience. Help us improve our services.
            </p>

            <form method="POST">
                <div class="mb-4">

                    <label class="form-label">
                        Feedback Type
                    </label>

                    <select class="form-select" name="type">

                        <option>Suggestion</option>
                        <option>Bug Report</option>
                        <option>Complaint</option>
                        <option>Appreciation</option>

                    </select>

                </div>
                <div class="mb-4">

                    <label class="form-label">
                        Your Feedback
                    </label>

                    <textarea
                    class="form-control"
                    rows="5"
                    placeholder="Share your thoughts here..."
                    name="feedback"></textarea>

                </div>

                <div class="mb-3">
                    <label class="form-label">Rate Our Services</label>

    <input type="range"
           class="form-range"
           id="ratingRange"
           name="rating"
    >
    <div class="rating-labels">
        <label>Very Poor</label>
        <label>Excellent</label>
    </div>
</div>
 <button type="submit" class="submit-btn">
                    <i class="bi bi-send-fill me-2"></i>
                    Submit Feedback
</button>
    </form>
    </div>
    </div>

</div>

<script>

const ratingRange = document.getElementById("ratingRange");

function updateRating() {
    let value = parseInt(ratingRange.value);
}

ratingRange.addEventListener("input", updateRating);

updateRating();

</script>

<?php
include "../includes/footer.html";
?>

</body>
</html>