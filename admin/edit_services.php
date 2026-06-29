<?php
session_start();

include '../db.php';
include '../includes/auth.php';
requireAdmin();

include '../includes/theme.php';
include '../includes/admin_service_categories.php';
include '../includes/form_validation.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: manage_services.php');
    exit();
}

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
        $stmt = $conn->prepare(
            'UPDATE services SET title=?, description=?, location=?, event_date=?, start_time=?, end_time=?, slots_available=?, category=? WHERE id=?'
        );
        $stmt->bind_param('ssssssisi', $title, $desc, $location, $date, $starttime, $endtime, $slots, $category, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = 'Service updated successfully!';
            header('Location: manage_services.php');
            exit();
        }

        $errorMessage = 'Could not update service. Please try again.';
    }
}

$stmt = $conn->prepare(
    'SELECT title, description, location, event_date, start_time, end_time, slots_available, category FROM services WHERE id=?'
);
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header('Location: manage_services.php');
    exit();
}

$form = [
    'title'           => $_POST['title'] ?? $row['title'],
    'description'     => $_POST['description'] ?? $row['description'],
    'location'        => $_POST['location'] ?? $row['location'],
    'date'            => $_POST['date'] ?? $row['event_date'],
    'start_time'      => $_POST['start_time'] ?? substr($row['start_time'], 0, 5),
    'end_time'        => $_POST['end_time'] ?? substr($row['end_time'], 0, 5),
    'slots_available' => $_POST['slots_available'] ?? $row['slots_available'],
    'category'        => $_POST['category'] ?? $row['category'],
];

include '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Service | Community Connect</title>
<link rel="stylesheet" href="../includes/admin_service_form.css">
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> no-sidebar admin-form-page">

<a href="manage_services.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="settings-page">

    <section class="settings-hero">
        <span class="hero-badge"><i class="bi bi-pencil-square"></i> Edit Programme</span>
        <h1>Edit Service</h1>
        <p>Update this community service listing so members see accurate details.</p>
    </section>

    <div class="settings-stack">

        <form method="POST" data-cc-validate novalidate>
            <input type="hidden" name="id" value="<?= $id ?>">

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
                           value="<?= (int) $form['slots_available'] ?>"
                           data-validate="integer"
                           data-min="1"
                           data-max="9999"
                           required>
                </div>
            </div>

            <button type="submit" name="submit" class="btn-save">
                <i class="bi bi-check-lg"></i> Save Changes
            </button>

        </form>

    </div>

</div>

<script src="../includes/admin_service_form.js"></script>
</body>
</html>
