<?php
session_start();

include '../db.php';
include '../includes/auth.php';
requireAdmin();

include '../includes/theme.php';
include '../includes/admin_service_categories.php';
include '../includes/admin_calendar.php';
include '../includes/service_helpers.php';
include '../includes/form_validation.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
$errorMessage = '';

$categories = adminServiceCategories($conn);
$categoryValues = adminServiceCategoryValues($conn);

if (isset($_POST['submit'])) {
    $validated = fv_serviceForm($_POST, $categoryValues);

    if (!$validated['ok']) {
        $errorMessage = fv_firstError($validated['errors']);
    } else {
        $title = $validated['values']['title'];
        $desc = $validated['values']['description'];
        $location = $validated['values']['location'];
        $date = $validated['values']['date'];
        $starttime = $validated['values']['start_time'];
        $endtime = $validated['values']['end_time'];
        $slots = (int) $validated['values']['slots_available'];
        $category = $validated['values']['category'];
        $imageUpload = uploadServiceImage($_FILES['service_image'] ?? []);
        if (!$imageUpload['ok']) {
            $errorMessage = $imageUpload['error'];
        } else {
        $image = $imageUpload['path'] !== '' ? $imageUpload['path'] : 'uploads/default.jpg';
        $stmt = $conn->prepare(
            'INSERT INTO services (title, description, location, event_date, start_time, end_time, slots_available, category, image, participants)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)'
        );
        $stmt->bind_param('ssssssiss', $title, $desc, $location, $date, $starttime, $endtime, $slots, $category, $image);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Service added successfully!';
            header('Location: manage_services.php');
            exit();
        }

        if ($image !== 'uploads/default.jpg') {
            deleteServiceImageFile($image);
        }

        $errorMessage = 'Could not add service. Please try again.';
        }
    }
}

$form = [
    'title'           => $_POST['title'] ?? '',
    'description'     => $_POST['description'] ?? '',
    'location'        => $_POST['location'] ?? '',
    'date'            => $_POST['date'] ?? '',
    'start_time'      => $_POST['start_time'] ?? '',
    'end_time'        => $_POST['end_time'] ?? '',
    'slots_available' => $_POST['slots_available'] ?? '',
    'category'        => $_POST['category'] ?? '',
];

$calYear  = (int) ($_GET['year'] ?? date('Y'));
$calMonth = (int) ($_GET['month'] ?? date('n'));
$cal = adminCalendarBuildContext($conn, $calYear, $calMonth);
$calBasePage = 'add_services.php';
$calEmbedded = true;
$calFillDate = true;
$calShowManageLink = false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Service | Community Connect</title>
<link rel="stylesheet" href="../includes/admin_service_form.css">
<link rel="stylesheet" href="../includes/admin_calendar.css">
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> no-sidebar admin-form-page">

<a href="manage_services.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="settings-page add-service-page">

    <section class="settings-hero">
        <span class="hero-badge"><i class="bi bi-plus-circle"></i> New Programme</span>
        <h1>Add Service</h1>
        <p>Publish a new community service so members can discover and apply to volunteer. Use the schedule calendar to check existing dates before picking yours.</p>
    </section>

    <div class="add-service-layout">

    <div class="settings-stack">

        <form method="POST" enctype="multipart/form-data" data-cc-validate novalidate>

            <div class="panel">
                <div class="panel-head">
                    <i class="bi bi-info-circle"></i>
                    <h2>Service Details</h2>
                </div>

                <?php if ($errorMessage !== ''): ?>
                    <div class="alert-error"><?= htmlspecialchars($errorMessage) ?></div>
                <?php endif; ?>

                <div class="form-group cc-field-wrap">
                    <label for="title">Title <span class="req">*</span></label>
                    <input type="text"
                           id="title"
                           name="title"
                           class="form-control-custom"
                           value="<?= htmlspecialchars($form['title']) ?>"
                           placeholder="e.g. Community Cleanup Drive"
                           data-validate="text"
                           data-min="3"
                           data-max="120"
                           required>
                </div>

                <div class="form-group cc-field-wrap">
                    <label for="description">Description <span class="req">*</span></label>
                    <textarea id="description"
                              name="description"
                              class="form-control-custom"
                              placeholder="Describe what volunteers will do and who it helps..."
                              data-validate="textarea"
                              data-min="10"
                              data-max="5000"
                              required><?= htmlspecialchars($form['description']) ?></textarea>
                </div>

                <div class="form-group cc-field-wrap">
                    <label for="location">Location <span class="req">*</span></label>
                    <input type="text"
                           id="location"
                           name="location"
                           class="form-control-custom"
                           value="<?= htmlspecialchars($form['location']) ?>"
                           placeholder="Venue or area"
                           data-validate="text"
                           data-min="3"
                           data-max="150"
                           required>
                </div>

                <div class="form-group">
                    <label>Category <span class="req">*</span></label>
                    <input type="hidden" name="category" id="categoryInput" value="<?= htmlspecialchars($form['category']) ?>">
                    <div class="category-chips" role="group" aria-label="Select category">
                        <?php foreach ($categories as $cat): ?>
                            <button type="button"
                                    class="category-chip <?= $form['category'] === $cat['value'] ? 'active' : '' ?>"
                                    data-category="<?= htmlspecialchars($cat['value']) ?>">
                                <i class="bi <?= htmlspecialchars($cat['icon']) ?>"></i>
                                <?= htmlspecialchars($cat['value']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <p class="category-error" id="categoryError">Please select a category.</p>
                    <p class="form-hint">Tap a category to classify this service.</p>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <i class="bi bi-image"></i>
                    <h2>Service Image</h2>
                </div>

                <div class="service-image-upload">
                    <div class="service-image-preview" id="serviceImagePreview">
                        <img src="../uploads/default.jpg" alt="Service preview" id="serviceImagePreviewImg">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label for="service_image">Upload Image</label>
                        <input type="file"
                               id="service_image"
                               name="service_image"
                               class="form-control-custom"
                               accept="image/jpeg,image/png,image/gif,image/webp">
                        <p class="form-hint">JPG, PNG, GIF, or WEBP · Max 5MB. Leave empty to use the default image.</p>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <i class="bi bi-calendar-event"></i>
                    <h2>Schedule</h2>
                </div>

                <div class="form-group cc-field-wrap">
                    <label for="date">Event Date <span class="req">*</span></label>
                    <input type="date"
                           id="date"
                           name="date"
                           class="form-control-custom"
                           value="<?= htmlspecialchars($form['date']) ?>"
                           data-validate="date"
                           required>
                </div>

                <div class="form-row">
                    <div class="form-group cc-field-wrap">
                        <label for="start_time">Start Time <span class="req">*</span></label>
                        <input type="time"
                               id="start_time"
                               name="start_time"
                               class="form-control-custom"
                               value="<?= htmlspecialchars($form['start_time']) ?>"
                               data-validate="time"
                               required>
                    </div>
                    <div class="form-group cc-field-wrap">
                        <label for="end_time">End Time <span class="req">*</span></label>
                        <input type="time"
                               id="end_time"
                               name="end_time"
                               class="form-control-custom"
                               value="<?= htmlspecialchars($form['end_time']) ?>"
                               data-validate="time"
                               required>
                    </div>
                </div>
                <p class="form-hint">End time must be after the start time.</p>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <i class="bi bi-people"></i>
                    <h2>Capacity</h2>
                </div>

                <div class="form-group cc-field-wrap" style="margin-bottom:0;">
                    <label for="slots_available">Slots Available <span class="req">*</span></label>
                    <input type="number"
                           id="slots_available"
                           name="slots_available"
                           class="form-control-custom"
                           min="1"
                           max="9999"
                           value="<?= htmlspecialchars($form['slots_available']) ?>"
                           placeholder="Maximum number of participants"
                           data-validate="integer"
                           data-min="1"
                           data-max="9999"
                           required>
                    <p class="form-hint">How many volunteers can join this service.</p>
                </div>
            </div>

            <button type="submit" name="submit" class="btn-save">
                <i class="bi bi-check-lg"></i> Publish Service
            </button>

        </form>

    </div>

    <aside class="calendar-sidebar">
        <div class="calendar-sidebar-intro">
            <h2><i class="bi bi-calendar3"></i> Schedule Calendar</h2>
            <p>See what's already booked. Click a date to fill the event date field.</p>
        </div>
        <?php include '../includes/admin_calendar_widget.php'; ?>
    </aside>

    </div>

</div>

<script src="../includes/admin_service_form.js"></script>
<script src="../includes/admin_calendar.js"></script>
</body>
</html>
