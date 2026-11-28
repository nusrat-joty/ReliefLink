<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('volunteer');

// Available activities count
$avail = $conn->prepare(
    "SELECT COUNT(*) FROM activities
     WHERE status = 'upcoming' AND activity_date >= CURDATE()"
);
$avail->execute();
$available_count = (int)$avail->fetchColumn();

// My stats
$myStats = $conn->prepare(
    "SELECT
       COUNT(*) AS total_joined,
       COALESCE(SUM(hours_contributed), 0) AS total_hours,
       SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) AS completed
     FROM volunteer_assignments WHERE volunteer_id = ?"
);
$myStats->execute([$_SESSION['user_id']]);
$stats = $myStats->fetch();

// Recent 2 available activities
$recent = $conn->prepare(
    "SELECT a.*, u.full_name AS creator_name
     FROM activities a
     JOIN users u ON a.created_by = u.id
     WHERE a.status = 'upcoming' AND a.activity_date >= CURDATE()
       AND NOT EXISTS (
         SELECT 1 FROM volunteer_assignments va
         WHERE va.activity_id = a.id AND va.volunteer_id = ?
       )
     ORDER BY a.activity_date ASC
     LIMIT 2"
);
$recent->execute([$_SESSION['user_id']]);
$recentActs = $recent->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Volunteer Dashboard | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-volunteer.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Volunteer Dashboard</strong></div>
<div>
<span class="status status-success">Volunteer</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Welcome, <?= e($_SESSION['full_name']) ?>!</h2>
<p class="text-muted-custom">Make a difference through your participation.</p>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $available_count ?></h3><p>Available Activities</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= (int)$stats['total_joined'] ?></h3><p>Joined Activities</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= number_format((float)$stats['total_hours'], 0) ?>+</h3><p>Total Hours</p></div></div>
</div>

<div class="section-heading">
<h4>Available Help Activities</h4>
<a href="volunteer-activities.php" class="text-success">View All</a>
</div>

<?php if (empty($recentActs)): ?>
<div class="custom-card text-center py-4">
<p class="text-muted mb-0">You've joined all available activities. Check back soon!</p>
</div>
<?php else: ?>
<div class="row g-3">
<?php foreach ($recentActs as $a): ?>
<div class="col-md-6">
<div class="custom-card">
<h5 class="mt-1"><?= e($a['title']) ?></h5>
<p class="mb-1"><i class="bi bi-geo-alt"></i> <?= e($a['location']) ?></p>
<p class="mb-1"><i class="bi bi-calendar"></i> <?= date('d M Y', strtotime($a['activity_date'])) ?></p>
<p class="mb-2"><strong>Organization:</strong> <?= e($a['creator_name']) ?></p>
<span class="status status-success">Open for Volunteers</span>
<a href="volunteer-activities.php" class="btn btn-green w-100 mt-3">View Activity</a>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>