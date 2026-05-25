<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Welcome | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}
h1 {
    font-family:'Pacifico', cursive;
}
body{
    min-height:100vh;
    overflow:hidden;
    background:
        linear-gradient(rgba(2,6,23,0.78), rgba(2,6,23,0.82)),
        url(../images/welcome.png);

    background-size:cover;
    background-repeat:no-repeat;
    background-position:center;

    color:white;

    display:flex;
    justify-content:center;
    align-items:center;

    position:relative;
}

.glow1,
.glow2{
    position:absolute;
    border-radius:50%;
    filter:blur(90px);
    z-index:0;
}

.glow1{
    width:320px;
    height:320px;
    background:#22c55e;

    top:-80px;
    left:-60px;

    opacity:0.25;
}

.glow2{
    width:350px;
    height:350px;
    background:#10b981;

    bottom:-100px;
    right:-80px;

    opacity:0.20;
}


.welcome-card{
    width:70%;
    max-width:780px;

    padding:70px 60px;

    border-radius:35px;

    background:rgba(255,255,255,0.06);

    backdrop-filter:blur(20px);

    border:1px solid rgba(255,255,255,0.10);

    box-shadow:
        0 0 40px rgba(34,197,94,0.12),
        0 0 90px rgba(16,185,129,0.06);

    position:relative;
    z-index:2;

    text-align:center;
    animation:floating 4s ease-in-out infinite;
}

@keyframes floating{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-12px);
    }

    100%{
        transform:translateY(0px);
    }
}


.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:10px;

    padding:10px 18px;

    border-radius:50px;

    background:rgba(34,197,94,0.12);

    border:1px solid rgba(34,197,94,0.30);

    color:#86efac;

    font-weight:600;
}


.hero-title{
    font-size:58px;
    font-weight:800;
    line-height:1.1;

    margin-top:28px;
}


.green{
    color:#4ade80;
}


.hero-text{
    margin:30px auto 0;

    font-size:18px;
    line-height:1.9;

    color:#cbd5e1;

    max-width:620px;
}


.next-btn{
    margin-top:40px;

    border:none;

    padding:15px 38px;

    border-radius:16px;

    background:linear-gradient(135deg,#22c55e,#4ade80);

    color:#04130a;

    font-size:17px;
    font-weight:700;

    transition:0.3s ease;

    box-shadow:0 0 25px rgba(34,197,94,0.35);
}

.next-btn:hover{
    transform:translateY(-4px) scale(1.03);

    box-shadow:
        0 0 35px rgba(34,197,94,0.45),
        0 0 80px rgba(34,197,94,0.20);
}


@media(max-width:992px){

    .welcome-card{
        width:90%;
        padding:50px 30px;
    }

    .hero-title{
        font-size:42px;
    }

    .hero-text{
        font-size:17px;
    }
}

@media(max-width:576px){

    body{
        padding:20px;
    }

    .welcome-card{
        padding:40px 25px;
    }

    .hero-title{
        font-size:34px;
    }

    .hero-text{
        font-size:15px;
        line-height:1.8;
    }

    .next-btn{
        width:100%;
    }
}

</style>
</head>

<body>


<div class="glow1"></div>
<div class="glow2"></div>


<div class="welcome-card">

    <span class="hero-badge">
        <i class="bi bi-stars"></i>
        SDG 11: Sustainable Cities and Communities
    </span>

    <h1 class="hero-title">
        Community
        <span class="green">Connect</span>
    </h1>

    <p class="hero-text">
        Community Connect is a platform that helps users participate in
        community programs, volunteer activities, and local services
        easily and efficiently.
    </p>

    <button class="next-btn" onclick="goToLogin()">
        Next
        <i class="bi bi-arrow-right-circle-fill ms-2"></i>
    </button>

</div>

<script>

function goToLogin(){

    window.location.href = "../auth/login.php";

}

</script>

</body>
</html>