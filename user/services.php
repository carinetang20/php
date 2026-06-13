<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../db.php";
include "user_sidebar.php";
include "../includes/theme.php";
include "../includes/header.php";
$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM services WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR description LIKE ?)";
    $likeSearch = "%$search%";
    $params[] = $likeSearch;
    $params[] = $likeSearch;
    $types .= "ss";
}

if (!empty($category)) {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY event_date ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community Services</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); }
    ::-webkit-scrollbar-thumb { background: #22c55e; border-radius: 10px; }

    .main-content {
        margin-left: 260px;
        width: calc(100vw - 260px);
        min-height: 100vh;
        padding: 0;
        box-sizing: border-box;
        overflow-x: hidden;
    }
    .main-content.full { margin-left: 0; width: 100vw; }

    .content-wrapper { padding: 30px; }

    /* ── Themes ── */
    .dark-theme  { background: radial-gradient(circle at top left, #0f172a, #020617); color: white; }
    .light-theme { background: linear-gradient(135deg, #ecfdf5, #f0fdf4); color: #0f172a; }

    /* ── Hero ── */
    .hero-section {
        border-radius: 30px;
        padding: 55px;
        margin-bottom: 40px;
        text-align: center;
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: "";
        position: absolute;
        top: -80px; right: -80px;
        width: 240px; height: 240px;
        background: rgba(34,197,94,0.25);
        filter: blur(100px);
        z-index: 0;
    }
    .hero-section > * { position: relative; z-index: 1; }
    .hero-section h1 { font-weight: 800; font-family: 'Pacifico', cursive; }
    .hero-section p  { opacity: 0.75; }

    .dark-theme  .hero-section { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); }
    .light-theme .hero-section { background: rgba(255,255,255,0.85); border: 1px solid rgba(15,23,42,0.08); box-shadow: 0 20px 50px rgba(15,23,42,0.08); }

    /* ── Search bar ── */
    .search-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
    }

    .search-box {
        position: relative;
        flex: 1;
    }

    /* Search icon on the LEFT */
    .search-box .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #4ade80;
        font-size: 1rem;
        pointer-events: none;
        z-index: 2;
    }

    .search-box input {
        width: 100%;
        padding: 14px 48px 14px 44px; 
        border: none;
        outline: none;
        border-radius: 18px;
        font-size: 0.95rem;
        transition: 0.3s;
    }

    .dark-theme  .search-box input {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.08);
        color: white;
    }
    .light-theme .search-box input {
        background: rgba(255,255,255,0.9);
        border: 1px solid rgba(15,23,42,0.1);
        color: #0f172a;
    }
    .search-box input::placeholder { color: #94a3b8; }
    .search-box input:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 3px rgba(34,197,94,0.15);
    }

    /* Clear × on the RIGHT inside input */
    .clear-search {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        cursor: pointer;
        font-size: 1rem;
        display: none;
        z-index: 2;
        transition: color 0.2s;
        line-height: 1;
    }
    .clear-search:hover { color: #ef4444; }

    /* Category select */
    .category-select {
        padding: 13px 16px;
        border-radius: 18px;
        font-size: 0.9rem;
        outline: none;
        cursor: pointer;
        white-space: nowrap;
        transition: 0.3s;
        min-width: 160px;
    }
    .dark-theme  .category-select {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.08);
        color: white;
    }
    .light-theme .category-select {
        background: rgba(255,255,255,0.9);
        border: 1px solid rgba(15,23,42,0.1);
        color: #0f172a;
    }
    .category-select:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 3px rgba(34,197,94,0.15);
    }
    /* Fix dark dropdown arrow */
    .dark-theme .category-select option { background: #0f172a; color: white; }

    /* Search submit button */
    .search-btn {
        padding: 13px 22px;
        border: none;
        border-radius: 18px;
        background: linear-gradient(135deg, #22c55e, #14b8a6);
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        white-space: nowrap;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .search-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(34,197,94,0.3); }

    /* ── Cards ── */
    .service-card {
        padding: 24px;
        border-radius: 28px;
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        transition: 0.35s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .service-card::before {
        content: "";
        position: absolute;
        inset: -2px;
        background: radial-gradient(circle at top left, rgba(34,197,94,0.18), transparent 60%);
        opacity: 0;
        transition: 0.35s ease;
        z-index: 0;
    }
    .service-card:hover {
        transform: translateY(-10px) scale(1.02);
        border-color: rgba(34,197,94,0.6) !important;
        box-shadow: 0 0 0 1px rgba(34,197,94,0.15), 0 20px 40px rgba(34,197,94,0.18), 0 0 35px rgba(34,197,94,0.25);
    }
    .service-card:hover::before { opacity: 1; }
    .service-card > * { position: relative; z-index: 1; }

    .dark-theme  .service-card { background: rgba(255,255,255,0.045); border: 1px solid rgba(255,255,255,0.08); }
    .light-theme .service-card { background: rgba(255,255,255,0.9);   border: 1px solid rgba(15,23,42,0.08); box-shadow: 0 8px 25px rgba(15,23,42,0.06); }

    .service-image {
        width: 100%;
        height: 160px;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .service-image img { width: 100%; height: 100%; object-fit: cover; transition: 0.4s ease; }
    .service-card:hover .service-image img { transform: scale(1.08); }

    .category-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        margin-bottom: 10px;
        background: rgba(34,197,94,0.15);
        color: #22c55e;
        border: 1px solid rgba(34,197,94,0.25);
    }

    .service-title       { font-size: 1.1rem; font-weight: 700; margin-bottom: 8px; }
    .service-description { font-size: 0.88rem; opacity: 0.8; margin-bottom: 12px; line-height: 1.5; }
    .service-meta        { font-size: 0.85rem; opacity: 0.75; margin-bottom: 6px; display: flex; align-items: center; gap: 6px; }
    .service-meta i      { color: #4ade80; flex-shrink: 0; }

    .btn-join {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 12px;
        border-radius: 16px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: 0.3s;
        margin-top: 16px;
        background: linear-gradient(135deg, #22c55e, #14b8a6);
        color: white;
    }
    .btn-join:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(34,197,94,0.3); color: white; }

    /* ── Empty ── */
    .empty-box {
        padding: 60px;
        border-radius: 28px;
        text-align: center;
        opacity: 0.7;
    }
    .dark-theme  .empty-box { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07); }
    .light-theme .empty-box { background: rgba(255,255,255,0.9);  border: 1px solid rgba(15,23,42,0.07); }

    /* ── Responsive ── */
    @media (max-width: 1024px) { .main-content { margin-left: 0; width: 100vw; } }
    @media (max-width: 640px)  {
        .search-wrapper { flex-wrap: wrap; }
        .category-select, .search-btn { width: 100%; }
        .hero-section { padding: 30px 20px; }
    }
</style>
</head>

<body class="<?= htmlspecialchars(trim(bodyTheme($theme))) ?>">
<div class="main-content">
<div class="content-wrapper">
<div class="container py-5">

    <!-- Hero -->
    <div class="hero-section">
        <h1><i class="bi bi-stars me-2"></i>Community Services</h1>
        <p class="mt-2">Discover and join meaningful community programs</p>
    </div>

    <!-- Search & Filter -->
    <div class="mb-5">
        <form method="GET" id="searchForm">
            <div class="search-wrapper">

                <!-- Search Input -->
                <div class="search-box">
                    <i class="bi bi-search search-icon"></i>
                    <input
                        type="text"
                        name="search"
                        id="searchInput"
                        placeholder="Search services..."
                        value="<?= htmlspecialchars($search) ?>"
                        autocomplete="off">
                    <i class="bi bi-x-circle clear-search" id="clearSearch" title="Clear"></i>
                </div>

                <!-- Category -->
                <select name="category" class="category-select">
                    <option value="">All Categories</option>
                    <option value="Environment" <?= $category == "Environment" ? "selected" : "" ?>>Environment</option>
                    <option value="Charity"     <?= $category == "Charity"     ? "selected" : "" ?>>Charity</option>
                    <option value="Education"   <?= $category == "Education"   ? "selected" : "" ?>>Education</option>
                    <option value="Community"   <?= $category == "Community"   ? "selected" : "" ?>>Community</option>
                </select>

                <!-- Submit -->
                <button type="submit" class="search-btn">
                    <i class="bi bi-search"></i> Search
                </button>

            </div>
        </form>
    </div>

    <!-- Cards -->
    <div class="row g-4">
        <?php if ($result->num_rows > 0): ?>
            <?php foreach ($result as $row): ?>
            <?php
                $stmt2 = $conn->prepare("SELECT COUNT(*) AS approved_count FROM requests WHERE service_id = ? AND status = 'Approved'");
                $stmt2->bind_param("i", $row['id']);
                $stmt2->execute();
                $approved      = $stmt2->get_result()->fetch_assoc();
                $remainingSlots = $row['slots_available'] - $approved['approved_count'];
                $imagePath = !empty($row['image']) ? "../" . $row['image'] : "../uploads/default-service.jpg";
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">

                    <div class="service-image">
                        <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                    </div>

                    <span class="category-badge">
                        <i class="bi bi-tag me-1"></i><?= htmlspecialchars($row['category']) ?>
                    </span>

                    <div class="service-title"><?= htmlspecialchars($row['title']) ?></div>

                    <div class="service-description"><?= htmlspecialchars($row['description']) ?></div>

                    <div class="service-meta"><i class="bi bi-geo-alt"></i><?= htmlspecialchars($row['location']) ?></div>
                    <div class="service-meta"><i class="bi bi-calendar-event"></i><?= htmlspecialchars($row['event_date']) ?></div>
                    <div class="service-meta">
                        <i class="bi bi-clock"></i>
                        <?= date("g:i A", strtotime($row['start_time'])) ?> – <?= date("g:i A", strtotime($row['end_time'])) ?>
                    </div>
                    <div class="service-meta"><i class="bi bi-people"></i><?= $remainingSlots ?> slots available</div>

                    <a href="user_join.php?id=<?= $row['id'] ?>" class="btn-join">
                        <i class="bi bi-check-circle"></i> Join Service
                    </a>

                </div>
            </div>
            <?php endforeach; ?>

        <?php else: ?>
            <div class="col-12">
                <div class="empty-box">
                    <i class="bi bi-inbox fs-1"></i>
                    <h4 class="mt-3">No Services Found</h4>
                    <p>Try different keywords or categories.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>

<script>
const searchInput = document.getElementById("searchInput");
const clearBtn    = document.getElementById("clearSearch");

function toggleClear() {
    clearBtn.style.display = searchInput.value.trim() !== "" ? "block" : "none";
}
toggleClear();
searchInput.addEventListener("input", toggleClear);
clearBtn.addEventListener("click", () => {
    searchInput.value = "";
    toggleClear();
    searchInput.focus();
});

// Auto-submit on category change
document.querySelector(".category-select").addEventListener("change", () => {
    document.getElementById("searchForm").submit();
});
</script>
</body>
</html>