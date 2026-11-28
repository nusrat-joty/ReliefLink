<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('help_seeker');

// Load user's requests
$stmt = $conn->prepare(
    "SELECT hr.*, a.full_name AS assignee_name
     FROM help_requests hr
     LEFT JOIN users a ON hr.assigned_to = a.id
     WHERE hr.user_id = ?
     ORDER BY hr.created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll();

// Stats
$total     = count($requests);
$pending   = 0;
$processed = 0;
foreach ($requests as $r) {
    if ($r['status'] === 'pending') $pending++;
    elseif (in_array($r['status'], ['accepted','in_progress','completed'])) $processed++;
}

function statusBadge(string $status): string {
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
<title>My Requests | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-helpseeker.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>My Help Requests</strong></div>
<div>
<span class="status status-success">Help Seeker</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<div class="section-heading">
<div><h2>Request History</h2><p>Track the status of your submitted requests.</p></div>
<a href="request-help.php" class="btn btn-green">+ New Request</a>
</div>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ Your request has been submitted successfully!</div>
<?php endif; ?>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Total Requests</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $pending ?></h3><p>Pending</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $processed ?></h3><p>Accepted / Completed</p></div></div>
</div>

<div class="table-card">
<h5>My Requests</h5>

<?php if (empty($requests)): ?>
<div class="text-center py-5">
<i class="bi bi-inbox display-4 text-muted"></i>
<p class="mt-3 mb-3">You haven't submitted any requests yet.</p>
<a href="request-help.php" class="btn btn-green">Submit Your First Request</a>
</div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>ID</th><th>Title</th><th>Category</th><th>Date</th><th>Location</th><th>Status</th><th>Assigned To</th></tr>
</thead>
<tbody>
<?php foreach ($requests as $r): ?>
<tr>
<td>RL-<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
<td><?= e($r['title']) ?></td>
<td><?= e($r['category']) ?></td>
<td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
<td><?= e($r['location']) ?></td>
<td><?= statusBadge($r['status']) ?></td>
<td><?= $r['assignee_name'] ? e($r['assignee_name']) : '<span class="text-muted">—</span>' ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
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