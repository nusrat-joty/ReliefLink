<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('admin');

$stmt = $conn->query(
    "SELECT id, full_name, email, phone, status, created_at FROM users
     WHERE role = 'ngo'
     ORDER BY FIELD(status, 'pending', 'active', 'blocked'), created_at DESC"
);
$ngos = $stmt->fetchAll();

$total = count($ngos);
$verified = 0;
$pending = 0;
foreach ($ngos as $n) {
    if ($n['status'] === 'active') $verified++;
    if ($n['status'] === 'pending') $pending++;
}
function ngoBadgeA(string $s): string {
    $m = ['active'=>['Verified','status-success'],
          'pending'=>['Pending','status-pending'],
          'blocked'=>['Blocked','status-danger']];
    [$l,$c] = $m[$s] ?? [$s,'status-pending'];
    return "<span class='status $c'>$l</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>NGO Verification | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-admin.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>NGO Verification</strong></div>
<div><span class="status status-success">Administrator</span></div>
</header>

<div class="dashboard-content">
<h2>Registered NGOs</h2>
<p>Verify NGO accounts and manage access.</p>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ <?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Registered NGOs</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $verified ?></h3><p>Verified NGOs</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $pending ?></h3><p>Pending Verification</p></div></div>
</div>

<div class="table-card">
<h5>NGO Applications</h5>

<?php if (empty($ngos)): ?>
<div class="text-center py-4"><p class="text-muted mb-0">No NGOs registered yet.</p></div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Organization</th><th>Email</th><th>Phone</th><th>Joined</th><th>Verification</th><th>Action</th></tr>
</thead>
<tbody>
<?php foreach ($ngos as $n): ?>
<tr>
<td><strong><?= e($n['full_name']) ?></strong></td>
<td><?= e($n['email']) ?></td>
<td><?= e($n['phone'] ?: '—') ?></td>
<td><?= date('d M Y', strtotime($n['created_at'])) ?></td>
<td><?= ngoBadgeA($n['status']) ?></td>
<td>
<?php if ($n['status'] === 'pending'): ?>
<form method="POST" action="php/admin-user-actions.php" class="d-inline">
<input type="hidden" name="user_id" value="<?= $n['id'] ?>">
<input type="hidden" name="action" value="approve">
<input type="hidden" name="return" value="admin-ngos.php">
<button class="btn btn-sm btn-green" type="submit">Approve</button>
</form>
<form method="POST" action="php/admin-user-actions.php" class="d-inline ms-1">
<input type="hidden" name="user_id" value="<?= $n['id'] ?>">
<input type="hidden" name="action" value="suspend">
<input type="hidden" name="return" value="admin-ngos.php">
<button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Block this NGO?')">Reject</button>
</form>
<?php elseif ($n['status'] === 'active'): ?>
<form method="POST" action="php/admin-user-actions.php" class="d-inline">
<input type="hidden" name="user_id" value="<?= $n['id'] ?>">
<input type="hidden" name="action" value="suspend">
<input type="hidden" name="return" value="admin-ngos.php">
<button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Suspend this NGO?')">Suspend</button>
</form>
<?php else: ?>
<form method="POST" action="php/admin-user-actions.php" class="d-inline">
<input type="hidden" name="user_id" value="<?= $n['id'] ?>">
<input type="hidden" name="action" value="activate">
<input type="hidden" name="return" value="admin-ngos.php">
<button class="btn btn-sm btn-outline-success" type="submit">Reactivate</button>
</form>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>

<div class="custom-card mt-4">
<h5>NGO Verification Rules</h5>
<p class="mb-0">Only verified and active NGO accounts can create campaigns and manage fundraising. Approved NGOs can access their full dashboard.</p>
</div>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>