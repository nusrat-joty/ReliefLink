<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('ngo');

$uid = $_SESSION['user_id'];

// Get volunteers linked to this NGO
$stmt = $conn->prepare(
    "SELECT u.id, u.full_name, u.email, u.phone, u.ngo_approved, u.status,
            u.created_at,
            vp.skills, vp.total_hours,
            (SELECT COUNT(*) FROM volunteer_assignments va WHERE va.volunteer_id = u.id) AS activities_joined,
            (SELECT COUNT(*) FROM help_requests hr WHERE hr.assigned_to = u.id AND hr.status IN ('accepted','in_progress','completed')) AS requests_handled
     FROM users u
     LEFT JOIN volunteer_profiles vp ON vp.user_id = u.id
     WHERE u.role = 'volunteer' AND u.ngo_id = ?
     ORDER BY u.ngo_approved ASC, u.created_at DESC"
);
$stmt->execute([$uid]);
$volunteers = $stmt->fetchAll();

$total = count($volunteers);
$pending = 0;
$approved = 0;
foreach ($volunteers as $v) {
    if ((int)$v['ngo_approved'] === 0) $pending++;
    else $approved++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>NGO Volunteers | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-ngo.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Volunteer Management</strong></div>
<div>
<span class="status status-success">Verified NGO</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Our Volunteers</h2>
<p>Approve volunteers who registered under your NGO.</p>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ Action completed successfully!</div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Total Volunteers</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $pending ?></h3><p>Pending Approval</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $approved ?></h3><p>Approved</p></div></div>
</div>

<div class="table-card">
<h5>Volunteer Directory</h5>

<?php if (empty($volunteers)): ?>
<div class="text-center py-5">
<i class="bi bi-people display-4 text-muted"></i>
<p class="mt-3 mb-0">No volunteers registered under your NGO yet.</p>
<p class="text-muted small">Volunteers can select your NGO when registering.</p>
</div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Name</th><th>Contact</th><th>Skills</th><th>Requests Handled</th><th>Hours</th><th>Status</th><th>Action</th></tr>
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
<td><?= (int)$v['requests_handled'] ?></td>
<td><?= number_format((float)($v['total_hours'] ?? 0), 0) ?>h</td>
<td>
<?php if ((int)$v['ngo_approved'] === 1): ?>
<span class="status status-success">Approved</span>
<?php else: ?>
<span class="status status-pending">Pending</span>
<?php endif; ?>
</td>
<td>
<?php if ((int)$v['ngo_approved'] === 0): ?>
<form method="POST" action="php/approve-volunteer.php" class="d-inline">
<input type="hidden" name="volunteer_id" value="<?= (int)$v['id'] ?>">
<input type="hidden" name="action" value="approve">
<button class="btn btn-sm btn-green" type="submit">Approve</button>
</form>
<form method="POST" action="php/approve-volunteer.php" class="d-inline ms-1">
<input type="hidden" name="volunteer_id" value="<?= (int)$v['id'] ?>">
<input type="hidden" name="action" value="reject">
<button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Remove this volunteer from your NGO?')">Reject</button>
</form>
<?php else: ?>
<form method="POST" action="php/approve-volunteer.php" class="d-inline">
<input type="hidden" name="volunteer_id" value="<?= (int)$v['id'] ?>">
<input type="hidden" name="action" value="reject">
<button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Remove this volunteer?')">Remove</button>
</form>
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