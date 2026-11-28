<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('admin');

$stmt = $conn->query(
    "SELECT u.id, u.full_name, u.email, u.phone, u.status, u.created_at,
            vp.skills, vp.total_hours,
            (SELECT COUNT(*) FROM volunteer_assignments va WHERE va.volunteer_id = u.id) AS activities_joined
     FROM users u
     LEFT JOIN volunteer_profiles vp ON vp.user_id = u.id
     WHERE u.role = 'volunteer'
     ORDER BY u.created_at DESC"
);
$volunteers = $stmt->fetchAll();

$total = count($volunteers);
$with_activity = 0;
foreach ($volunteers as $v) {
    if ((int)$v['activities_joined'] > 0) $with_activity++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Volunteer Monitoring | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-admin.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Volunteer Monitoring</strong></div>
<div><span class="status status-success">Administrator</span></div>
</header>

<div class="dashboard-content">
<h2>Platform Volunteers</h2>
<p>Monitor volunteer registrations and participation.</p>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Total Volunteers</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $with_activity ?></h3><p>Joined Activities</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $total - $with_activity ?></h3><p>Not Yet Active</p></div></div>
</div>

<div class="table-card">
<h5>Volunteer Directory</h5>

<?php if (empty($volunteers)): ?>
<div class="text-center py-4"><p class="text-muted mb-0">No volunteers registered yet.</p></div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Name</th><th>Contact</th><th>Skills</th><th>Activities</th><th>Hours</th><th>Status</th></tr>
</thead>
<tbody>
<?php foreach ($volunteers as $v): ?>
<tr>
<td><strong><?= e($v['full_name']) ?></strong></td>
<td>
<small class="d-block"><?= e($v['email']) ?></small>
<?php if ($v['phone']): ?><small class="text-muted"><?= e($v['phone']) ?></small><?php endif; ?>
</td>
<td><?= $v['skills'] ? e($v['skills']) : '<span class="text-muted">—</span>' ?></td>
<td><?= (int)$v['activities_joined'] ?></td>
<td><?= number_format((float)($v['total_hours'] ?? 0), 0) ?>h</td>
<td>
<?php if ($v['status'] === 'active'): ?>
<span class="status status-success">Active</span>
<?php elseif ($v['status'] === 'blocked'): ?>
<span class="status status-danger">Blocked</span>
<?php else: ?>
<span class="status status-pending">Pending</span>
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