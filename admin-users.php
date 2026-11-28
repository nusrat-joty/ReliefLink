<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('admin');

$search = trim($_GET['q'] ?? '');
$sql = "SELECT id, full_name, email, role, status, created_at FROM users";
$params = [];
if ($search !== '') {
    $sql .= " WHERE full_name LIKE ? OR email LIKE ?";
    $params = ["%$search%", "%$search%"];
}
$sql .= " ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

$total = (int)$conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$active = (int)$conn->query("SELECT COUNT(*) FROM users WHERE status='active'")->fetchColumn();
$blocked = (int)$conn->query("SELECT COUNT(*) FROM users WHERE status='blocked'")->fetchColumn();

function roleNameA(string $r): string {
    return ['admin'=>'Admin','ngo'=>'NGO','organizer'=>'Organizer',
            'volunteer'=>'Volunteer','help_seeker'=>'Help Seeker'][$r] ?? ucfirst($r);
}
function userStatusA(string $s): string {
    $m = ['active'=>['Active','status-success'],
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
<title>User Management | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-admin.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>User Management</strong></div>
<div><span class="status status-success">Administrator</span></div>
</header>

<div class="dashboard-content">
<h2>Platform Users</h2>
<p>Manage registered users and account status.</p>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ <?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Total Users</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $active ?></h3><p>Active Accounts</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $blocked ?></h3><p>Suspended Accounts</p></div></div>
</div>

<div class="table-card">
<div class="section-heading">
<h5>Registered Users</h5>
<form method="GET" action="admin-users.php" class="d-flex gap-2" style="max-width:350px">
<input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Search user...">
<button class="btn btn-green">Search</button>
</form>
</div>

<?php if (empty($users)): ?>
<div class="text-center py-4"><p class="text-muted mb-0">No users found.</p></div>
<?php else: ?>
<table class="table">
<thead>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Status</th><th>Action</th></tr>
</thead>
<tbody>
<?php foreach ($users as $u): ?>
<tr>
<td>#<?= $u['id'] ?></td>
<td><?= e($u['full_name']) ?></td>
<td><?= e($u['email']) ?></td>
<td><?= roleNameA($u['role']) ?></td>
<td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
<td><?= userStatusA($u['status']) ?></td>
<td>
<?php if ($u['id'] === (int)$_SESSION['user_id']): ?>
<span class="text-muted small">You</span>
<?php elseif ($u['status'] === 'active'): ?>
<form method="POST" action="php/admin-user-actions.php" class="d-inline">
<input type="hidden" name="user_id" value="<?= $u['id'] ?>">
<input type="hidden" name="action" value="suspend">
<input type="hidden" name="return" value="admin-users.php">
<button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Suspend this user?')">Suspend</button>
</form>
<?php elseif ($u['status'] === 'blocked'): ?>
<form method="POST" action="php/admin-user-actions.php" class="d-inline">
<input type="hidden" name="user_id" value="<?= $u['id'] ?>">
<input type="hidden" name="action" value="activate">
<input type="hidden" name="return" value="admin-users.php">
<button class="btn btn-sm btn-outline-success" type="submit">Activate</button>
</form>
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