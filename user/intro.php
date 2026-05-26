<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Community Connect</title>

<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    overflow:hidden;

    font-family:'Poppins', sans-serif;

    background:
        linear-gradient(135deg, rgba(236,253,245,0.65), rgba(220,252,231,0.55)),
        url(../images/intro.png);

    background-size:cover;
    background-repeat:no-repeat;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    color:#0f172a;

    position:relative;

    transition:
        transform 0.75s cubic-bezier(0.22, 1, 0.36, 1),
        opacity 0.75s ease;

    will-change:transform, opacity;
}

body::before{
    content:"";
    position:absolute;
    inset:0;

    background:
        radial-gradient(circle at top left,
        rgba(34,197,94,0.10),
        transparent 40%),

        radial-gradient(circle at bottom right,
        rgba(20,184,166,0.10),
        transparent 45%);

    z-index:0;
}

.slide-out-right{
    transform:translate3d(100%,0,0);
    opacity:0;
}

.glow1,
.glow2{
    position:absolute;
    border-radius:50%;
    filter:blur(120px);
    z-index:0;
}

.glow1{
    width:320px;
    height:320px;

    background:#34d399;

    top:-120px;
    left:-90px;

    opacity:0.25;
}

.glow2{
    width:360px;
    height:360px;

    background:#14b8a6;

    bottom:-140px;
    right:-110px;

    opacity:0.22;
}

.welcome-card{
    width:70%;
    max-width:780px;

    padding:80px 70px;

    border-radius:40px;

    background:rgba(255,255,255,0.55);

    backdrop-filter:blur(28px) saturate(180%);
    -webkit-backdrop-filter:blur(28px) saturate(180%);

    border:1px solid rgba(34,197,94,0.15);

    box-shadow:
        0 20px 60px rgba(16,185,129,0.12),
        0 0 0 1px rgba(255,255,255,0.25);

    position:relative;
    z-index:2;

    text-align:center;

    animation:floating 6s ease-in-out infinite;
}

@keyframes floating{
    0%{ transform:translateY(0px); }
    50%{ transform:translateY(-10px); }
    100%{ transform:translateY(0px); }
}

.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:10px;

    padding:10px 18px;

    border-radius:50px;

    background:rgba(34,197,94,0.12);
    border:1px solid rgba(34,197,94,0.25);

    color:#16a34a;

    font-weight:600;
    font-size:0.9rem;
}

.hero-title{
    font-size:58px;
    font-weight:800;
    line-height:1.15;

    margin-top:28px;

    font-family:'Pacifico', cursive;

    background:linear-gradient(90deg,#16a34a,#22c55e,#14b8a6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.green{
    color:#22c55e;
}

.hero-text{
    margin:28px auto 0;

    font-size:17px;
    line-height:1.9;

    color:#475569;

    max-width:620px;

    font-weight:400;
}

.next-btn{
    margin-top:40px;

    border:none;

    padding:15px 42px;

    border-radius:18px;

    background:linear-gradient(135deg,#22c55e,#14b8a6);

    color:white;

    font-size:16px;
    font-weight:700;

    transition:0.35s ease;

    box-shadow:
        0 10px 30px rgba(34,197,94,0.25);
}

.next-btn:hover{
    transform:translateY(-4px) scale(1.03);

    box-shadow:
        0 15px 45px rgba(34,197,94,0.35);
}

.small-text{
    margin-top:22px;

    font-size:13px;

    color:#64748b;

    letter-spacing:0.4px;
}

@media(max-width:992px){
    .welcome-card{
        width:90%;
        padding:50px 30px;
    }

    .hero-title{
        font-size:42px;
    }
}

@media(max-width:576px){
    body{
        padding:20px;
    }

    .hero-title{
        font-size:34px;
    }

    .hero-text{
        font-size:15px;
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
        <i class="bi bi-leaf-fill"></i>
        SDG 11 • Sustainable Cities and Communities
    </span>

    <h1 class="hero-title">
        Community Connect
    </h1>

    <p class="hero-text">
        Fun Fact: Studies show that communities with active volunteer participation often experience stronger social connections and support systems.
    </p>

    <button class="next-btn" onclick="goNext()">
        Get Started
        <i class="bi bi-arrow-right-circle-fill ms-2"></i>
    </button>

    <div class="small-text">
        Together we grow stronger 
    </div>

</div>

<script>

function goNext(){

    document.body.classList.add("slide-out-right");

    setTimeout(() => {
        window.location.href = "../auth/register.php";
    }, 750);
}

</script>

</body>
</html>