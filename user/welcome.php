<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Community Connect</title>

<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    min-height:100vh;

    overflow-x:hidden;

    background:
        linear-gradient(135deg, rgba(236,253,245,0.85), rgba(220,252,231,0.75)),
        url(../images/welcome.png);

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    color:#0f172a;

    transition:
        transform 0.8s cubic-bezier(0.22,1,0.36,1),
        opacity 0.8s cubic-bezier(0.22,1,0.36,1),
        filter 0.8s ease;

    will-change: transform, opacity, filter;
}


.page-out{
    transform: translateX(120%);
    opacity:0;
    filter:blur(6px);
}

.page-in{
    animation: pageInRight 0.8s cubic-bezier(0.22,1,0.36,1);
}

@keyframes pageInRight{
    from{
        transform: translateX(120px);
        opacity:0;
        filter:blur(6px);
    }
    to{
        transform: translateX(0);
        opacity:1;
        filter:blur(0);
    }
}

.welcome-card{
    width:70%;
    max-width:780px;

    padding:70px 60px;

    border-radius:32px;

background:rgba(255,255,255,0.18);    
    backdrop-filter:blur(30px) saturate(180%);
    -webkit-backdrop-filter:blur(30px) saturate(180%);

    border:1px solid rgba(34,197,94,0.15);

    box-shadow:
        0 15px 45px rgba(16,185,129,0.12),
        0 0 0 1px rgba(255,255,255,0.25);

    text-align:center;

    animation:floating 6s ease-in-out infinite;

    position:relative;
    overflow:hidden;
}
.welcome-card::before{
    content:"";
    position:absolute;
    top:-40%;
    left:-30%;
    width:160%;
    height:160%;

    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.35),
        transparent
    );

    transform:rotate(25deg);
    opacity:0.6;

    pointer-events:none;
}
@keyframes floating{
    0%{ transform:translateY(0px); }
    50%{ transform:translateY(-10px); }
    100%{ transform:translateY(0px); }
}

.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:10px 18px;

    border-radius:50px;

    background:rgba(34,197,94,0.10);
    border:1px solid rgba(34,197,94,0.25);

    color:#16a34a;

    font-weight:600;
    font-size:0.9rem;
}

.hero-title{
    font-size:52px;
    font-weight:900;
    margin-top:25px;
    line-height:1.1;

    font-family:'Pacifico', cursive;

    background:linear-gradient(90deg,#16a34a,#22c55e,#14b8a6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.green{
    color:#22c55e;
}

.hero-text{
    margin:25px auto 0;
    font-size:17px;
    line-height:1.9;
    color:#475569;
    max-width:620px;
}

.next-btn{
    margin-top:35px;

    border:none;
    padding:14px 38px;

    border-radius:14px;

    background:linear-gradient(135deg,#22c55e,#14b8a6);

    color:white;

    font-weight:700;

    transition:0.3s ease;

    box-shadow:0 10px 30px rgba(34,197,94,0.25);
}

.next-btn:hover{
    transform:translateY(-4px) scale(1.03);
    box-shadow:0 15px 40px rgba(34,197,94,0.35);
}

.small-text{
    margin-top:22px;
    font-size:13px;
    color:#64748b;
}

@media(max-width:992px){
    .welcome-card{
        width:90%;
        padding:50px 30px;
    }

    .hero-title{
        font-size:40px;
    }
}

@media(max-width:576px){
    .hero-title{
        font-size:32px;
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

<div class="welcome-card">

    <span class="hero-badge">
        <i class="bi bi-leaf-fill"></i>
        SDG 11 • Sustainable Cities and Communities
    </span>

    <h1 class="hero-title">
        Welcome to <br>
        <span class="green">Community Connect</span>
    </h1>

    <p class="hero-text">
        A friendly space where you can discover community programs, join volunteer activities,
        and take part in meaningful initiatives that bring people together.
    </p>

    <button class="next-btn" onclick="goTo('intro.php')">
        Next
        <i class="bi bi-arrow-right-circle-fill ms-2"></i>
    </button>

    <div class="small-text">
        Together we build stronger, greener communities 
    </div>

</div>
<script>

window.addEventListener("load", () => {

    document.body.classList.add("page-in");

    setTimeout(() => {
        document.body.classList.remove("page-in");
    }, 800);

});

function goTo(url){

    document.body.classList.add("page-out");

    setTimeout(() => {
        window.location.href = url;
    }, 800);

}

</script>
</body>
</html>