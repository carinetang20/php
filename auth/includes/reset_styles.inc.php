<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
        linear-gradient(135deg, rgba(236,253,245,0.70), rgba(220,252,231,0.60)),
        url(../images/welcome.png);
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    overflow:hidden;
    position:relative;
    padding:20px;
    font-family:'Plus Jakarta Sans', sans-serif;
}

.glow1,
.glow2{
    position:absolute;
    border-radius:50%;
    filter:blur(120px);
    z-index:0;
}

.glow1{
    width:360px;
    height:360px;
    background:#34d399;
    top:-120px;
    left:-100px;
    opacity:0.35;
}

.glow2{
    width:420px;
    height:420px;
    background:#10b981;
    bottom:-140px;
    right:-120px;
    opacity:0.28;
}

.reset-card{
    width:90%;
    max-width:430px;
    padding:38px;
    border-radius:40px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(28px);
    -webkit-backdrop-filter:blur(28px);
    border:1px solid rgba(255,255,255,0.22);
    position:relative;
    overflow:hidden;
    z-index:2;
    box-shadow:
        0 0 25px rgba(52,211,153,0.25),
        0 0 70px rgba(16,185,129,0.18),
        inset 0 0 25px rgba(255,255,255,0.08);
    animation:float 6s ease-in-out infinite;
}

.reset-card::before{
    content:"";
    position:absolute;
    top:-120%;
    left:-120%;
    width:250%;
    height:250%;
    background:linear-gradient(120deg, transparent, rgba(255,255,255,0.18), transparent);
    transform:rotate(25deg);
    animation:shine 7s linear infinite;
}

.reset-card::after{
    content:"";
    position:absolute;
    inset:0;
    border-radius:40px;
    box-shadow:
        inset 0 0 40px rgba(34,197,94,0.12),
        inset 0 0 80px rgba(20,184,166,0.08);
    pointer-events:none;
}

@keyframes shine{
    100%{ top:120%; left:120%; }
}

@keyframes float{
    0%,100%{ transform:translateY(0); }
    50%{ transform:translateY(-10px); }
}

.reset-card h3{
    font-family:'Outfit', sans-serif;
    color:#0f172a;
    text-shadow:0 0 10px rgba(52,211,153,0.35);
}

.reset-card .subtitle{
    color:#64748b;
    font-size:0.95rem;
}

.reset-card .form-label{
    color:#334155;
    font-weight:600;
}

.reset-card .form-control{
    height:55px;
    border-radius:16px;
    background:rgba(255,255,255,0.55);
    border:1px solid #22c55e;
    color:#0f172a;
    transition:0.3s ease;
}

.reset-card .form-control::placeholder{
    color:#94a3b8;
}

.reset-card .form-control:focus{
    border-color:#34d399;
    box-shadow:
        0 0 0 4px rgba(52,211,153,0.18),
        0 0 20px rgba(34,197,94,0.25);
    transform:translateY(-2px);
    background:rgba(255,255,255,0.75);
}

.reset-card .input-icon{
    color:#22c55e;
    font-size:18px;
}

.reset-card .btn-primary,
.reset-card .btn-success{
    height:55px;
    border-radius:16px;
    border:none;
    background:linear-gradient(135deg,#34d399,#22c55e);
    font-weight:700;
    color:white;
    box-shadow:0 0 25px rgba(34,197,94,0.35);
    transition:0.3s ease;
}

.reset-card .btn-primary:hover,
.reset-card .btn-success:hover{
    transform:translateY(-3px);
    box-shadow:0 0 45px rgba(34,197,94,0.5);
    color:white;
}

.reset-card .alert{
    border:none;
    border-radius:14px;
    backdrop-filter:blur(10px);
}

.reset-card .alert-success{
    background:rgba(34,197,94,0.15);
    color:#166534;
}

.reset-card .alert-danger{
    background:rgba(239,68,68,0.15);
    color:#991b1b;
}

.reset-card a{
    color:#16a34a;
    text-decoration:none;
    font-weight:600;
}

.reset-card a:hover{
    text-decoration:underline;
}

.back-btn{
    width:50px;
    height:50px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:16px;
    text-decoration:none;
    font-size:1.2rem;
    transition:0.3s ease;
    position:fixed;
    top:24px;
    left:24px;
    z-index:10;
    background:rgba(255,255,255,0.35);
    border:1px solid rgba(34,197,94,0.25);
    color:#166534;
}

.back-btn:hover{
    background:linear-gradient(135deg,#22c55e,#14b8a6);
    color:white;
}

.code-input{
    letter-spacing:0.35em;
    text-align:center;
    font-size:1.35rem;
    font-weight:700;
}
</style>
