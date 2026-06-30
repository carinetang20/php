<?php
session_start();

include "../db.php";
include "../includes/auth.php";
requireLogin();

include "../includes/theme.php";
include "../includes/service_helpers.php";
include "../includes/admin_notifications_helper.php";
require_once "../includes/request_notifications.php";
include "../includes/form_validation.php";
include "../includes/profile_helpers.php";
$user_id = $_SESSION['user_id'];

$theme = getTheme($conn, $user_id);

if (!isset($_GET['id'])) {
    die("Invalid service ID.");
}

$service_id = (int) $_GET['id'];

$serviceStmt = $conn->prepare('SELECT id, title, slots_available FROM services WHERE id = ? LIMIT 1');
$serviceStmt->bind_param('i', $service_id);
$serviceStmt->execute();
$service = $serviceStmt->get_result()->fetch_assoc();

if (!$service) {
    die('Service not found.');
}

$slotInfo = serviceSlotInfo($conn, $service);
$errorMessage = '';
$form = [
    'firstName' => '',
    'lastName' => '',
    'email' => '',
    'phone' => '',
    'pax' => '1',
    'gender' => '',
    'age' => '',
    'address' => '',
    'emergency_contact' => '',
    'occupation' => '',
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $profile = loadUserProfileFields($conn, $user_id);

    $form['firstName']  = trim((string) ($profile['firstName'] ?? ''));
    $form['lastName']   = trim((string) ($profile['lastName'] ?? ''));
    $form['email']      = trim((string) ($profile['email'] ?? ''));
    $form['phone']      = trim((string) ($profile['phone'] ?? ''));
    $form['gender']     = trim((string) ($profile['gender'] ?? ''));
    $form['address']    = trim((string) ($profile['address'] ?? ''));
    $form['occupation'] = trim((string) ($profile['occupation'] ?? ''));

    $dob = trim((string) ($profile['dateOfBirth'] ?? ''));
    if ($dob !== '' && $dob !== '0000-00-00') {
        try {
            $birthDate = new DateTime($dob);
            $today     = new DateTime('today');
            $form['age'] = (string) max(0, $birthDate->diff($today)->y);
        } catch (Exception $e) {
            $form['age'] = '';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validated = fv_collect([
        'firstName' => fv_personName($_POST['firstName'] ?? ''),
        'lastName' => fv_personName($_POST['lastName'] ?? ''),
        'email' => fv_email($_POST['email'] ?? ''),
        'phone' => fv_phone($_POST['phone'] ?? ''),
        'pax' => fv_int((string) ($_POST['pax'] ?? ''), 1, (int) $slotInfo['remaining_slots'], 'Enter a valid number of participants.'),
        'gender' => fv_gender($_POST['gender'] ?? ''),
        'age' => fv_int((string) ($_POST['age'] ?? ''), 18, 120, 'Enter a valid age.'),
        'address' => fv_text($_POST['address'] ?? '', 5, 255),
        'emergency_contact' => fv_text($_POST['emergency_contact'] ?? '', 2, 100),
        'occupation' => fv_text($_POST['occupation'] ?? '', 2, 100),
    ]);

    $form = $validated['values'];

    if (!$validated['ok']) {
        $errorMessage = fv_firstError($validated['errors']);
    } else {
        $firstName = $validated['values']['firstName'];
        $lastName = $validated['values']['lastName'];
        $email = $validated['values']['email'];
        $phone = $validated['values']['phone'];
        $pax = (int) $validated['values']['pax'];
        $gender = $validated['values']['gender'];
        $age = (int) $validated['values']['age'];
        $address = $validated['values']['address'];
        $emergency = $validated['values']['emergency_contact'];
        $occupation = $validated['values']['occupation'];

        $slotInfo = serviceSlotInfo($conn, $service);
        if ($slotInfo['remaining_slots'] < $pax) {
            $errorMessage = 'Not enough slots available for this service.';
        }
    }

    if ($errorMessage === '') {
    $dupStmt = $conn->prepare("
        SELECT id FROM requests
        WHERE user_id = ? AND service_id = ? AND status IN ('pending', 'approved')
        LIMIT 1
    ");
    $dupStmt->bind_param('ii', $user_id, $service_id);
    $dupStmt->execute();
    if ($dupStmt->get_result()->fetch_assoc()) {
        $errorMessage = 'You already have an active request for this service.';
    } else {
    $stmt = $conn->prepare("
        INSERT INTO requests
        (
            user_id,
            service_id,
            firstName,
            lastName,
            email,
            phone,
            pax,
            gender,
            age,
            address,
            emergency_contact,
            occupation,
            status,
            service_title
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?
        )
    ");

    $serviceTitle = $service['title'];
    $stmt->bind_param(
        'iissssisissss',
        $user_id,
        $service_id,
        $firstName,
        $lastName,
        $email,
        $phone,
        $pax,
        $gender,
        $age,
        $address,
        $emergency,
        $occupation,
        $serviceTitle
    );

    if ($stmt->execute()) {
        $requestId = (int) $conn->insert_id;

        syncUserProfileFields($conn, $user_id, [
            'phone'      => $phone,
            'address'    => $address,
            'occupation' => $occupation,
        ]);

        if (systemNotificationEnabled($conn, 'notify_service_join')) {
            createAdminNotification(
                $conn,
                'New Service Request',
                $firstName . ' ' . $lastName . ' applied to join "' . $serviceTitle . '" (' . $pax . ' participant(s)).',
                'info'
            );
        }

        notifyRequestSubmitted($conn, $user_id, $requestId, $service_id, $serviceTitle);

        header('Location: user_requests.php?submitted=1');
        exit();
    }

    $errorMessage = 'Could not submit your request. Please try again.';
    }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Join Service</title>

<?php include "../includes/header.php"; ?>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}




.page-wrapper{
    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:40px 20px;

    position:relative;
    z-index:2;
}


.join-card{

    width:100%;
    max-width:760px;

    border-radius:30px;

    padding:40px;

    position:relative;
    overflow:hidden;

    backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);

    transition:0.3s ease;

    animation:fadeIn 0.7s ease;
}

.dark-theme .join-card{

    background:rgba(255,255,255,0.06);

    border:1px solid rgba(34,197,94,0.18);

    box-shadow:
        0 20px 50px rgba(0,0,0,0.45),
        0 0 0 1px rgba(34,197,94,0.08);
}

.light-theme .join-card{

    background:rgba(255,255,255,0.55);

    border:1px solid rgba(15,23,42,0.08);

    box-shadow:
        0 20px 40px rgba(15,23,42,0.08),
        0 0 0 1px rgba(255,255,255,0.4);
}


.join-card::before{
    content:"";

    position:absolute;

    width:220px;
    height:220px;

    border-radius:50%;

    top:-80px;
    right:-80px;

    filter:blur(60px);
}

.join-card::after{
    content:"";

    position:absolute;

    width:180px;
    height:180px;

    border-radius:50%;

    bottom:-70px;
    left:-70px;

    filter:blur(60px);
}

.dark-theme .join-card::before{
    background:rgba(34,197,94,0.20);
}

.dark-theme .join-card::after{
    background:rgba(20,184,166,0.18);
}

.light-theme .join-card::before{
    background:rgba(34,197,94,0.14);
}

.light-theme .join-card::after{
    background:rgba(20,184,166,0.12);
}

.content{
    position:relative;
    z-index:2;
}


@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(20px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}



.title{
    font-size:2rem;
    font-weight:700;
    font-family:'Outfit', sans-serif; 
}

.dark-theme .title{
    color:white;
}

.light-theme .title{
    color:#0f172a;
}

.subtitle{
    margin-top:8px;
    margin-bottom:35px;
}

.dark-theme .subtitle{
    color:#94a3b8;
}

.light-theme .subtitle{
    color:#475569;
}


.form-label{
    margin-bottom:10px;
    font-weight:600;
}

.dark-theme .form-label{
    color:#e2e8f0;
}

.light-theme .form-label{
    color:#0f172a;
}


.form-control{

    border-radius:16px;

    padding:14px;

    transition:0.25s ease;
}

.dark-theme .form-control{

    background:rgba(255,255,255,0.06) !important;

    border:1px solid rgba(34,197,94,0.18) !important;

    color:white !important;
}

.light-theme .form-control{

    background:rgba(255,255,255,0.7) !important;

    border:1px solid rgba(15,23,42,0.08) !important;

    color:#0f172a !important;
}

.form-control:focus{

    border-color:#22c55e !important;

    box-shadow:
        0 0 0 0.2rem rgba(34,197,94,0.15);
}

.dark-theme .form-control::placeholder{
    color:#94a3b8;
}

.light-theme .form-control::placeholder{
    color:#64748b;
}


.gender-wrapper{
    display:flex;
    gap:15px;
    margin-top:10px;
}

.gender-box{

    flex:1;

    border-radius:16px;

    padding:14px;

    display:flex;
    align-items:center;
    gap:10px;

    transition:0.25s ease;
}

.dark-theme .gender-box{

    background:rgba(255,255,255,0.05);

    border:1px solid rgba(34,197,94,0.12);

    color:white;
}

.light-theme .gender-box{

    background:rgba(255,255,255,0.6);

    border:1px solid rgba(15,23,42,0.08);

    color:#0f172a;
}

.gender-box:hover{

    border-color:#22c55e;

    transform:translateY(-2px);
}

input[type="radio"]{
    accent-color:#22c55e;
    transform:scale(1.1);
}


.submit-btn{

    width:100%;

    margin-top:30px;

    border:none;

    padding:14px;

    border-radius:16px;

    font-weight:600;

    background:linear-gradient(
        135deg,
        #22c55e,
        #14b8a6,
        #10b981
    );

    color:white;

    transition:0.3s ease;

    box-shadow:
        0 10px 25px rgba(34,197,94,0.25);
}

.submit-btn:hover{

    transform:translateY(-3px);

    box-shadow:
        0 15px 35px rgba(34,197,94,0.35);
}

.form-alert{
    padding:12px 14px;
    border-radius:14px;
    margin-bottom:20px;
    font-size:0.9rem;
    font-weight:600;
    background:rgba(239,68,68,0.12);
    border:1px solid rgba(239,68,68,0.25);
    color:#ef4444;
}


@media(max-width:768px){

    .join-card{
        padding:28px;
    }

    .gender-wrapper{
        flex-direction:column;
    }
}

</style>

</head>

<body class="<?= $theme ?>-theme">

<a href="services.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="page-wrapper">

<div class="join-card">

<div class="content">

<h1 class="title">
    Join Service
</h1>

<p class="subtitle">
    Fill in your information to participate in <?= htmlspecialchars($service['title']) ?>.
    <?php if ($slotInfo['is_full']): ?>
        This service is currently full.
    <?php else: ?>
        <?= (int) $slotInfo['remaining_slots'] ?> slot(s) remaining.
    <?php endif; ?>
</p>

<form method="POST"
      data-cc-validate
      data-cc-confirm="Your application will be sent for administrator review. Please make sure all details are correct before continuing."
      data-cc-confirm-title="Submit application?"
      data-cc-confirm-variant="primary"
      data-cc-confirm-btn="Submit"
      data-cc-cancel-btn="Cancel"
      novalidate>

<input type="hidden" name="service_id" value="<?= $service_id ?>">

<?php if ($errorMessage !== ''): ?>
    <div class="form-alert" role="alert"><?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>

<div class="row">

<div class="col-md-6 mb-4 cc-field-wrap">

<label class="form-label" for="firstName">First Name</label>

<input type="text"
       id="firstName"
       name="firstName"
       class="form-control"
       placeholder="Enter first name"
       value="<?= htmlspecialchars($form['firstName']) ?>"
       data-validate="person-name"
       data-min="2"
       data-max="50"
       required>

</div>

<div class="col-md-6 mb-4 cc-field-wrap">

<label class="form-label" for="lastName">Last Name</label>

<input type="text"
       id="lastName"
       name="lastName"
       class="form-control"
       placeholder="Enter last name"
       value="<?= htmlspecialchars($form['lastName']) ?>"
       data-validate="person-name"
       data-min="2"
       data-max="50"
       required>

</div>

</div>

<div class="mb-4 cc-field-wrap">

<label class="form-label" for="email">Email Address</label>

<input type="email"
       id="email"
       name="email"
       class="form-control"
       placeholder="Enter email address"
       value="<?= htmlspecialchars($form['email']) ?>"
       data-validate="email"
       required>

</div>

<div class="row">

<div class="col-md-6 mb-4 cc-field-wrap">

<label class="form-label" for="phone">Phone Number</label>

<input type="tel"
       id="phone"
       name="phone"
       class="form-control"
       placeholder="Enter phone number"
       value="<?= htmlspecialchars($form['phone']) ?>"
       data-validate="phone"
       required>

</div>

<div class="col-md-6 mb-4 cc-field-wrap">

<label class="form-label" for="pax">Number of Participants</label>

<input type="number"
       id="pax"
       name="pax"
       class="form-control"
       min="1"
       max="<?= max(1, (int) $slotInfo['remaining_slots']) ?>"
       value="<?= htmlspecialchars($form['pax']) ?>"
       data-validate="integer"
       data-min="1"
       data-max="<?= max(1, (int) $slotInfo['remaining_slots']) ?>"
       data-error-message="Enter a valid number of participants."
       required>

</div>

</div>

<div class="mb-4">

<label class="form-label">Gender</label>

<div class="gender-wrapper">

<label class="gender-box">

<input type="radio"
       name="gender"
       value="Male"
       <?= $form['gender'] === 'Male' ? 'checked' : '' ?>
       required>

Male

</label>

<label class="gender-box">

<input type="radio"
       name="gender"
       value="Female"
       <?= $form['gender'] === 'Female' ? 'checked' : '' ?>>

Female

</label>

</div>

</div>

<div class="row">

<div class="col-md-6 mb-4 cc-field-wrap">

<label class="form-label" for="age">Age</label>

<input type="number"
       id="age"
       name="age"
       class="form-control"
       min="18"
       max="120"
       placeholder="18+"
       value="<?= htmlspecialchars($form['age']) ?>"
       data-validate="integer"
       data-min="18"
       data-max="120"
       data-error-message="Enter a valid age."
       required>

</div>

<div class="col-md-6 mb-4 cc-field-wrap">

<label class="form-label" for="occupation">Occupation</label>

<input type="text"
       id="occupation"
       name="occupation"
       class="form-control"
       placeholder="Enter occupation"
       value="<?= htmlspecialchars($form['occupation']) ?>"
       data-validate="text"
       data-min="2"
       data-max="100"
       required>

</div>

</div>

<div class="mb-4 cc-field-wrap">

<label class="form-label" for="address">Address</label>

<input type="text"
       id="address"
       name="address"
       class="form-control"
       placeholder="Enter address"
       value="<?= htmlspecialchars($form['address']) ?>"
       data-validate="text"
       data-min="5"
       data-max="255"
       required>

</div>

<div class="mb-4 cc-field-wrap">

<label class="form-label" for="emergency_contact">Emergency Contact</label>

<input type="text"
       id="emergency_contact"
       name="emergency_contact"
       class="form-control"
       placeholder="Enter emergency contact"
       value="<?= htmlspecialchars($form['emergency_contact']) ?>"
       data-validate="text"
       data-min="2"
       data-max="100"
       required>

</div>

<button type="submit" class="submit-btn" <?= $slotInfo['is_full'] ? 'disabled' : '' ?>>

<i class="bi bi-send me-2"></i>

Submit Request

</button>

</form>

</div>
</div>
</div>

</body>
</html>