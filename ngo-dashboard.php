<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('ngo');

$uid = $_SESSION['user_id'];

// Campaigns
$campaigns_active = (int)$conn->query(
    "SELECT COUNT(*) FROM campaigns WHERE ngo_id=$uid AND status='active'"
)->fetchColumn();

// Funds
$funds = $conn->prepare(
    "SELECT COALESCE(SUM(CASE WHEN type='added' THEN amount ELSE 0 END),0) AS total_added,
            COALESCE(SUM(CASE WHEN type='used' THEN amount ELSE 0 END),0) AS total_used
     FROM fund_transactions WHERE user_id = ?"
);
$funds->execute([$uid]);
$frow = $funds->fetch();
$available_funds = (float)$frow['total_added'] - (float)$frow['total_used'];

// Resources
$resources_count = (int)$conn->query(
    "SELECT COUNT(*) FROM resources WHERE provider_id=$uid"
)->fetchColumn();

// Volunteers (approved under this NGO)
$volunteers_count = (int)$conn->query(
    "SELECT COUNT(*) FROM users
     WHERE role='volunteer' AND ngo_id=$uid AND ngo_approved=1 AND status='active'"
)->fetchColumn();

// Pending volunteer approvals
$pending_volunteers = (int)$conn->query(
    "SELECT COUNT(*) FROM users
     WHERE role='volunteer' AND ngo_id=$uid AND ngo_approved=0 AND status='active'"
)->fetchColumn();

// Recent notifications
$acts = $conn->prepare(
    "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 3"
);
$acts->execute([$uid]);
$recentNotifications = $acts->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>NGO Dashboard | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-ngo.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>NGO Management Dashboard</strong></div>
<div>
<span class="status status-success">Verified NGO</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Welcome, <?= e($_SESSION['full_name']) ?></h2>
<p class="text-muted-custom">Manage your fundraising and relief operations.</p>

<!-- Stats Cards -->
<div class="row g-3 my-3">

<!-- Campaigns -->
<div class="col-6 col-lg-3">
<div class="stat-card">
<h3><?= $campaigns_active ?></h3>
<p>Active Campaigns</p>
</div>
</div>

<!-- Funds -->
<div class="col-6 col-lg-3">
<div class="stat-card">
<h3>৳ <?= number_format($available_funds, 0) ?></h3>
<p>Available Funds</p>
</div>
</div>

<!-- Resources -->
<div class="col-6 col-lg-3">
<div class="stat-card">
<h3><?= $resources_count ?></h3>
<p>Resources</p>
</div>
</div>

<!-- Volunteers (with pending badge) -->
<div class="col-6 col-lg-3">
<div class="stat-card">
<h3><?= $volunteers_count ?></h3>
<p>
Volunteers
<?php if ($pending_volunteers > 0): ?>
<br>
<a href="ngo-volunteers.php" class="text-warning small fw-bold">
<i class="bi bi-exclamation-circle"></i> <?= $pending_volunteers ?> pending approval
</a>
<?php endif; ?>
</p>
</div>
</div>

</div>

<!-- Main Content -->
<div class="row g-4">
<div class="col-lg-7">
<div class="custom-card">
<div class="section-heading">
<h5>Campaigns</h5>
<a href="ngo-campaigns.php" class="btn btn-green btn-sm">+ Create Campaign</a>
</div>
<p class="text-muted">You have <strong><?= $campaigns_active ?></strong> active campaign(s).</p>
<a href="ngo-campaigns.php" class="btn btn-outline-green">Manage Campaigns</a>
</div>
</div>
<div class="col-lg-5">
<div class="custom-card">
<h5>Recent Activities</h5>
<?php if (empty($recentNotifications)): ?>
<p class="text-muted mb-0">No recent activity yet.</p>
<?php else: ?>
<?php foreach ($recentNotifications as $n): ?>
<div class="border-bottom py-3">
<i class="bi bi-bell-fill text-success"></i> <strong><?= e($n['title']) ?></strong>
<small class="d-block text-muted mt-1"><?= e($n['message']) ?></small>
<small class="text-muted"><?= date('d M Y', strtotime($n['created_at'])) ?></small>
</div>
<?php endforeach; ?>
<?php endif; ?>
</div>
</div>
</div>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>