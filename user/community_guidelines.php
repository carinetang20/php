<?php
include "../includes/header.php";
?>

<style>
.guidelines-container{
    max-width:900px;
    margin:40px auto;
}

.guideline-card{
    border:none;
    border-radius:18px;
    margin-bottom:20px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    transition:0.3s ease;
}

.guideline-card:hover{
    transform:translateY(-3px);
}

.guideline-card .card-body{
    padding:24px;
}

.guideline-title{
    font-weight:600;
    margin-bottom:10px;
}

.guideline-title i{
    margin-right:8px;
}

.page-header{
    text-align:center;
    margin-bottom:35px;
    
}

.page-header h1{
    font-weight:700;
    font-family:'Pacifico', cursive; 
}

.page-header p{
    color:#6c757d;
}
</style>
 <a href="user_dashboard.php" class="back-btn ms-5 mt-5">
            <i class="bi bi-arrow-left"></i>
        </a>
<div class="container guidelines-container">


<div class="page-header">
    <h1>
        <i class="bi bi-journal-text"></i>
        Community Guidelines
    </h1>
    <p>
        Help us maintain a safe, respectful, and supportive community for everyone.
    </p>
</div>

<div class="card guideline-card">
    <div class="card-body">
        <h5 class="guideline-title">
            <i class="bi bi-people"></i>
            1. Be Respectful
        </h5>
        <ul>
            <li>Treat all community members with courtesy and respect.</li>
            <li>Avoid harassment, bullying, discrimination, or offensive language.</li>
            <li>Respect different opinions and backgrounds.</li>
        </ul>
    </div>
</div>

<div class="card guideline-card">
    <div class="card-body">
        <h5 class="guideline-title">
            <i class="bi bi-check-circle"></i>
            2. Provide Accurate Information
        </h5>
        <ul>
            <li>Submit truthful information when creating requests or offering assistance.</li>
            <li>Do not impersonate other individuals or organizations.</li>
            <li>Ensure contact details and service information are accurate.</li>
        </ul>
    </div>
</div>

<div class="card guideline-card">
    <div class="card-body">
        <h5 class="guideline-title">
            <i class="bi bi-shield-check"></i>
            3. Use Services Responsibly
        </h5>
        <ul>
            <li>Create requests only for legitimate community needs.</li>
            <li>Do not submit duplicate, misleading, or fraudulent requests.</li>
            <li>Follow any instructions provided by service organizers.</li>
        </ul>
    </div>
</div>

<div class="card guideline-card">
    <div class="card-body">
        <h5 class="guideline-title">
            <i class="bi bi-lock"></i>
            4. Protect Privacy
        </h5>
        <ul>
            <li>Do not share sensitive personal information publicly.</li>
            <li>Respect the privacy of other users.</li>
            <li>Do not collect or misuse another user's personal data.</li>
        </ul>
    </div>
</div>

<div class="card guideline-card">
    <div class="card-body">
        <h5 class="guideline-title">
            <i class="bi bi-exclamation-triangle"></i>
            5. Appropriate Content
        </h5>
        <ul>
            <li>No offensive or abusive content.</li>
            <li>No false or misleading information.</li>
            <li>No spam or advertisements.</li>
            <li>No illegal or harmful content.</li>
            <li>No copyright-infringing material.</li>
        </ul>
    </div>
</div>

<div class="card guideline-card">
    <div class="card-body">
        <h5 class="guideline-title">
            <i class="bi bi-chat-left-text"></i>
            6. Feedback and Reviews
        </h5>
        <ul>
            <li>Provide honest and constructive feedback.</li>
            <li>Do not submit fake reviews or harmful comments.</li>
            <li>Focus on improving community services.</li>
        </ul>
    </div>
</div>

<div class="card guideline-card">
    <div class="card-body">
        <h5 class="guideline-title">
            <i class="bi bi-heart-pulse"></i>
            7. Safety First
        </h5>
        <ul>
            <li>Prioritize personal safety during community activities.</li>
            <li>Report suspicious or inappropriate behavior.</li>
            <li>Follow local laws and regulations.</li>
        </ul>
    </div>
</div>

<div class="card guideline-card">
    <div class="card-body">
        <h5 class="guideline-title">
            <i class="bi bi-person-gear"></i>
            8. Administrator Rights
        </h5>
        <ul>
            <li>Review reported content.</li>
            <li>Remove inappropriate content.</li>
            <li>Suspend or restrict accounts that violate guidelines.</li>
            <li>Update community guidelines when necessary.</li>
        </ul>
    </div>
</div>

<div class="card guideline-card">
    <div class="card-body">
        <h5 class="guideline-title">
            <i class="bi bi-x-octagon"></i>
            9. Consequences of Violations
        </h5>
        <ul>
            <li>Warning notices.</li>
            <li>Temporary account restrictions.</li>
            <li>Permanent account suspension for serious or repeated violations.</li>
        </ul>
    </div>
</div>

<div class="card guideline-card">
    <div class="card-body">
        <h5 class="guideline-title">
            <i class="bi bi-bullseye"></i>
            10. Our Goal
        </h5>
        <p>
            Community Connect aims to create a safe, helpful, and inclusive
            environment where members can collaborate, share resources,
            and support one another.
        </p>
    </div>
</div>


</div>

<?php
include "../includes/footer.html";
?>
