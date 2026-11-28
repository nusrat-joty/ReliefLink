<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('volunteer');

$uid = (int)$_SESSION['user_id'];

// Load volunteer's NGO
$me = $conn->prepare("SELECT ngo_id FROM users WHERE id = ?");
$me->execute([$uid]);
$meData = $me->fetch();
$my_ngo_id = $meData['ngo_id'] ?? null;

// Load requests accepted by my NGO
if ($my_ngo_id) {
    $stmt = $conn->prepare(
        "SELECT hr.*, 
                u.full_name AS requester_name, 
                a.full_name AS assignee_name
         FROM help_requests hr
         JOIN users u ON hr.user_id = u.id
         LEFT JOIN users a ON hr.assigned_to = a.id
         WHERE hr.assigned_to = ?
         ORDER BY hr.updated_at DESC"
    );
    $stmt->execute([$my_ngo_id]);
    $requests = $stmt->fetchAll();
} else {
    $requests = [];
}

function urgencyVol(string $u): string {
    return $u === 'Critical' ? 'text-danger' : ($u === 'High' ? 'text-warning' : '');
}
function statusVol(string $s): string {
    $map = [
        'pending'     => ['Pending',    'status-pending'],
        'accepted'    => ['Accepted',   'status-success'],
        'in_progress' => ['In Progress','status-success'],
        'completed'   => ['Completed',  'status-success'],
        'cancelled'   => ['Cancelled',  'status-danger'],
    ];
    [$l, $c] = $map[$s] ?? [$s, 'status-pending'];
    return "<span class='status $c'>$l</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Help Requests | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-volunteer.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Help Requests</strong></div>
<div>
<span class="status status-success">Volunteer</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>My NGO's Accepted Requests</h2>
<p>Requests your NGO has accepted. Coordinate with your NGO to help.</p>

<div class="alert alert-info small">
<i class="bi bi-info-circle"></i>
<strong>Note:</strong> Only NGOs and Organizers can accept requests. 
You can see what your NGO is handling.
</div>

<div class="table-card">
<h5>Accepted Requests</h5>

<?php if (empty($requests)): ?>
<div class="text-center py-5">
<i class="bi bi-inbox display-4 text-muted"></i>
<p class="mt-3 mb-0">No accepted requests from your NGO yet.</p>
<?php if (!$my_ngo_id): ?>
<p class="text-muted small mt-2">You are not linked to any NGO.</p>
<?php endif; ?>
</div>
<?php else: ?>
<table class="table">
<thead>
<tr><th>ID</th><th>Requester</th><th>Title</th><th>Category</th><th>Location</th><th>Urgency</th><th>Status</th></tr>
</thead>
<tbody>
<?php foreach ($requests as $r): ?>
<tr>
<td>RL-<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
<td><?= e($r['requester_name']) ?></td>
<td><?= e($r['title']) ?></td>
<td><?= e($r['category']) ?></td>
<td><?= e($r['location']) ?></td>
<td class="<?= urgencyVol($r['urgency']) ?>"><?= e($r['urgency']) ?></td>
<td><?= statusVol($r['status']) ?></td>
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