<?php
session_start();
include "../db.php";
?>
<!DOCTYPE html>
<html>
    <head>
        <style>
            body{
                background: radial-gradient(circle at top, #1e293b, #0f172a 70%, #020617);
                color:white;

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
            .rating{
                background: rgba(255,255,255,0.06);
                border: 1px solid rgba(255,255,255,0.1);
                backdrop-filter: blur(14px);
                border-radius: 22px;
                color: white;
            }

            .form-range::-webkit-slider-thumb{
                background: #3b82f6;
            }

            .form-range::-moz-range-thumb{
                background: #3b82f6;
            }

            .rating-badge{
                min-width: 70px;
                text-align: center;

                background: rgba(59,130,246,0.18);
                border: 1px solid rgba(59,130,246,0.35);

                color: #60a5fa;

                padding: 8px 14px;
                border-radius: 12px;

                font-weight: 700;

                backdrop-filter: blur(10px);
            }


        </style>

    </head>

    <body>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <a href="services.php" class="btn btn-outline-light ms-5 mt-5">
            <i class="bi bi-arrow-left"> Back</i>
        </a>
        <form method="POST">
            <div class="mt-3">
                <select class="form-select">
                    <option>Suggestion</option>
                    <option>Bug Report</option>
                    <option>Complaint</option>
                    <option>Appreciation</option>
                </select>
            </div>
            <div class="rating p-4">
                <label class="mb-3 fw-bold">Rate our Services</label>
                <div class="d-flex align-items-center gap-3">
                    <input type="range" min="1" max="5" class="form-range" id="ratingRange">
                    <span class="rating-badge" id="ratingValue"></span>
                </div>
            </div>
        </form>
        <script>
            const ratingRange = document.getElementById("ratingRange");
            const ratingValue = document.getElementById("ratingValue");

            ratingRange.addEventListener("input",() =>{
                ratingValue.innerHTML = ratingRange.value + " ★";
            });

        </script>
<?php
include "../includes/footer.html";
?>
</body>
</html>
