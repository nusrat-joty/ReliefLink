<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('admin');

$stmt = $conn->query(
    "SELECT hr.*, u.full_name AS requester_name, a.full_name AS assignee_name
     FROM help_requests hr
     JOIN users u ON hr.user_id = u.id
     LEFT JOIN users a ON hr.assigned_to = a.id
     ORDER BY
        FIELD(hr.urgency, 'Critical','High','Medium','Low'),
        hr.created_at DESC"
);
$requests = $stmt->fetchAll();

$total = count($requests);
$pending = 0;
$processed = 0;
foreach ($requests as $r) {
    if ($r['status'] === 'pending') $pending++;
    else $processed++;
}

function urgencyClass(string $u): string {
    return $u === 'Critical' ? 'text-danger' : ($u === 'High' ? 'text-warning' : '');
}
function statusBadge3(string $status): string {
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
<title>Request Monitoring | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-admin.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Help Request Monitoring</strong></div>
<div><span class="status status-success">Administrator</span></div>
</header>

<div class="dashboard-content">
<h2>All Help Requests</h2>
<p>Monitor relief assistance requests submitted by users.</p>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Total Requests</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $pending ?></h3><p>Pending</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $processed ?></h3><p>Processed</p></div></div>
</div>

<div class="table-card">
<h5>Request Monitoring List</h5>

<?php if (empty($requests)): ?>
<div class="text-center py-5">
<i class="bi bi-inbox display-4 text-muted"></i>
<p class="mt-3 mb-0">No requests in the system yet.</p>
</div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>ID</th><th>Requester</th><th>Title</th><th>Category</th><th>Location</th><th>Assigned To</th><th>Urgency</th><th>Status</th></tr>
</thead>
<tbody>
<?php foreach ($requests as $r): ?>
<tr>
<td>RL-<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
<td><?= e($r['requester_name']) ?></td>
<td><?= e($r['title']) ?></td>
<td><?= e($r['category']) ?></td>
<td><?= e($r['location']) ?></td>
<td><?= $r['assignee_name'] ? e($r['assignee_name']) : '<span class="text-muted">Unassigned</span>' ?></td>
<td class="<?= urgencyClass($r['urgency']) ?>"><?= e($r['urgency']) ?></td>
<td><?= statusBadge3($r['status']) ?></td>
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