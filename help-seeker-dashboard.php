<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('help_seeker');

$stmt = $conn->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status IN ('accepted','in_progress','completed') THEN 1 ELSE 0 END) AS processed
     FROM help_requests WHERE user_id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$stats = $stmt->fetch();

$stmt = $conn->prepare(
    "SELECT * FROM help_requests
     WHERE user_id = ?
     ORDER BY created_at DESC
     LIMIT 3"
);
$stmt->execute([$_SESSION['user_id']]);
$recent = $stmt->fetchAll();

function statusBadge4(string $status): string {
    $map = [
        'pending'     => ['Pending',    'status-pending'],
        'accepted'    => ['Accepted',   'status-success'],
        'in_progress' => ['In Progress','status-success'],
        'completed'   => ['Completed',  'status-success'],
        'cancelled'   => ['Cancelled',  'status-danger'],
    ];
    [$label, $class] = $map[$status] ?? [$status, 'status-pending'];
    return "<span class='status $class'>$label</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Help Seeker Dashboard | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-helpseeker.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>My Dashboard</strong></div>
<div>
<span class="status status-success">Help Seeker</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Welcome, <?= e($_SESSION['full_name']) ?>!</h2>
<p>Find available assistance and manage your requests.</p>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= (int)$stats['total'] ?></h3><p>Total Requests</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= (int)$stats['pending'] ?></h3><p>Pending</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= (int)$stats['processed'] ?></h3><p>Accepted / Completed</p></div></div>
</div>

<div class="custom-card mb-4">
<h5>Need Emergency Assistance?</h5>
<p>Submit a request to connect with nearby organizers and NGOs.</p>
<a href="request-help.php" class="btn btn-green">Request Help Now <i class="bi bi-arrow-right"></i></a>
</div>

<div class="table-card">
<h5>Recent Help Requests</h5>

<?php if (empty($recent)): ?>
<div class="text-center py-4">
<p class="text-muted mb-0">You haven't submitted any requests yet.</p>
</div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Title</th><th>Category</th><th>Date</th><th>Location</th><th>Status</th></tr>
</thead>
<tbody>
<?php foreach ($recent as $r): ?>
<tr>
<td><?= e($r['title']) ?></td>
<td><?= e($r['category']) ?></td>
<td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
<td><?= e($r['location']) ?></td>
<td><?= statusBadge4($r['status']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<a href="my-requests.php" class="btn btn-outline-green btn-sm mt-2">View All Requests →</a>
<?php endif; ?>
</div>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>