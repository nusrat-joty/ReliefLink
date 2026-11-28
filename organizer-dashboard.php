<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('organizer');

$uid = $_SESSION['user_id'];

// Real stats
$resources_count = (int)$conn->query(
    "SELECT COUNT(*) FROM resources WHERE provider_id=$uid"
)->fetchColumn();

$funds = $conn->prepare(
    "SELECT COALESCE(SUM(CASE WHEN type='added' THEN amount ELSE 0 END),0)
          - COALESCE(SUM(CASE WHEN type='used' THEN amount ELSE 0 END),0) AS available
     FROM fund_transactions WHERE user_id = ?"
);
$funds->execute([$uid]);
$available_funds = (float)$funds->fetchColumn();

$requests_assigned = (int)$conn->query(
    "SELECT COUNT(*) FROM help_requests
     WHERE assigned_to=$uid AND status IN ('accepted','in_progress','completed')"
)->fetchColumn();

$requests_pending = (int)$conn->query(
    "SELECT COUNT(*) FROM help_requests WHERE status='pending'"
)->fetchColumn();

// Recent requests (pending or assigned to me)
$recent = $conn->query(
    "SELECT hr.*, u.full_name AS requester_name
     FROM help_requests hr
     JOIN users u ON hr.user_id = u.id
     WHERE hr.status='pending' OR hr.assigned_to=$uid
     ORDER BY hr.created_at DESC LIMIT 5"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Organizer Dashboard | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-organizer.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Organizer Dashboard</strong></div>
<div>
<span class="status status-success">Organizer</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Welcome Back, <?= e($_SESSION['full_name']) ?>!</h2>
<p class="text-muted-custom">Here's an overview of your relief activities.</p>

<div class="row g-3 my-3">
<div class="col-6 col-lg-3">
<div class="stat-card">
<div class="icon-box"><i class="bi bi-box-seam"></i></div>
<h3><?= $resources_count ?></h3>
<p>Resources</p>
</div>
</div>
<div class="col-6 col-lg-3">
<div class="stat-card">
<div class="icon-box"><i class="bi bi-wallet2"></i></div>
<h3>৳ <?= number_format($available_funds, 0) ?></h3>
<p>Available Funds</p>
</div>
</div>
<div class="col-6 col-lg-3">
<div class="stat-card">
<div class="icon-box"><i class="bi bi-inbox"></i></div>
<h3><?= $requests_assigned ?></h3>
<p>Requests Handled</p>
</div>
</div>
<div class="col-6 col-lg-3">
<div class="stat-card">
<div class="icon-box"><i class="bi bi-hourglass-split"></i></div>
<h3><?= $requests_pending ?></h3>
<p>Pending (Platform)</p>
</div>
</div>
</div>

<div class="row g-4">
<div class="col-lg-8">
<div class="table-card">
<div class="section-heading">
<h5>Recent Help Requests</h5>
<a href="organizer-requests.php" class="text-success">View All</a>
</div>
<?php if (empty($recent)): ?>
<div class="text-center py-4">
<p class="text-muted mb-0">No requests yet.</p>
</div>
<?php else: ?>
<table class="table">
<thead>
<tr><th>Requester</th><th>Title</th><th>Location</th><th>Status</th></tr>
</thead>
<tbody>
<?php foreach ($recent as $r): ?>
<tr>
<td><?= e($r['requester_name']) ?></td>
<td><?= e($r['title']) ?></td>
<td><?= e($r['location']) ?></td>
<td>
<?php if ($r['status'] === 'pending'): ?>
<span class="status status-pending">Pending</span>
<?php elseif ($r['status'] === 'accepted'): ?>
<span class="status status-success">Accepted</span>
<?php elseif ($r['status'] === 'in_progress'): ?>
<span class="status status-success">In Progress</span>
<?php elseif ($r['status'] === 'completed'): ?>
<span class="status status-success">Completed</span>
<?php else: ?>
<span class="status status-danger"><?= ucfirst($r['status']) ?></span>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>
</div>
<div class="col-lg-4">
<div class="custom-card">
<h5>Quick Actions</h5>
<a href="organizer-resources.php" class="btn btn-green w-100 my-2">
<i class="bi bi-plus-circle"></i> Add Resource
</a>
<a href="organizer-funds.php" class="btn btn-outline-green w-100 my-2">Update Funds</a>
<a href="organizer-requests.php" class="btn btn-outline-green w-100 my-2">Manage Requests</a>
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