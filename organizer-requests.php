<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('organizer');

$uid = (int)$_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT hr.*, 
            u.full_name AS requester_name, 
            a.full_name AS assignee_name
     FROM help_requests hr
     JOIN users u ON hr.user_id = u.id
     LEFT JOIN users a ON hr.assigned_to = a.id
     WHERE hr.status = 'pending'
        OR hr.assigned_to = ?
     ORDER BY
        FIELD(hr.urgency, 'Critical','High','Medium','Low'),
        hr.created_at DESC"
);
$stmt->execute([$uid]);
$requests = $stmt->fetchAll();

$total = count($requests);
$pending = 0;
$processed = 0;
foreach ($requests as $r) {
    if ($r['status'] === 'pending') $pending++;
    else $processed++;
}

function urgencyClassOrg(string $u): string {
    return $u === 'Critical' ? 'text-danger' : ($u === 'High' ? 'text-warning' : '');
}
function statusBadgeOrg2(string $status): string {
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
<title>Organizer Help Requests | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-organizer.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Help Request Management</strong></div>
<div>
<span class="status status-success">Organizer</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Incoming Help Requests</h2>
<p>Accept and manage requests from affected people.</p>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ <?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Total Visible</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $pending ?></h3><p>Pending</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $processed ?></h3><p>Accepted / Handled</p></div></div>
</div>

<div class="table-card">
<h5>Request List</h5>

<?php if (empty($requests)): ?>
<div class="text-center py-5">
<i class="bi bi-inbox display-4 text-muted"></i>
<p class="mt-3 mb-0">No requests available right now.</p>
</div>
<?php else: ?>
<table class="table">
<thead>
<tr><th>ID</th><th>Requester</th><th>Title</th><th>Category</th><th>People</th><th>Location</th><th>Urgency</th><th>Status</th><th>Action</th></tr>
</thead>
<tbody>
<?php foreach ($requests as $r): ?>
<tr>
<td>RL-<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
<td><?= e($r['requester_name']) ?></td>
<td><?= e($r['title']) ?></td>
<td><?= e($r['category']) ?></td>
<td><?= (int)$r['people_affected'] ?></td>
<td><?= e($r['location']) ?></td>
<td class="<?= urgencyClassOrg($r['urgency']) ?>"><?= e($r['urgency']) ?></td>
<td><?= statusBadgeOrg2($r['status']) ?></td>
<td>
<?php if ($r['status'] === 'pending'): ?>
<form method="POST" action="php/accept-request.php" class="d-inline">
<input type="hidden" name="request_id" value="<?= (int)$r['id'] ?>">
<button class="btn btn-sm btn-green" type="submit">Accept</button>
</form>
<?php elseif ($r['assignee_name']): ?>
<span class="text-muted small">Assigned to <?= e($r['assignee_name']) ?></span>
<?php else: ?>
<span class="text-muted small">—</span>
<?php endif; ?>
</td>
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