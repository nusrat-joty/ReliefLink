<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('admin');

// Admin sees ALL resources
$stmt = $conn->query(
    "SELECT r.*, u.full_name AS provider_name, u.role AS provider_role
     FROM resources r
     JOIN users u ON r.provider_id = u.id
     ORDER BY r.created_at DESC"
);
$resources = $stmt->fetchAll();

$total = count($resources);
$total_available = 0;
$total_distributed = 0;
foreach ($resources as $r) {
    if ($r['status'] === 'available') $total_available += (float)$r['quantity'];
    if ($r['status'] === 'distributed') $total_distributed += (float)$r['quantity'];
}

function resourceBadgeAdmin(string $status): string {
    $map = [
        'available'    => ['Available',   'status-success'],
        'low_stock'    => ['Low Stock',   'status-pending'],
        'out_of_stock' => ['Out of Stock','status-danger'],
        'distributed'  => ['Distributed', 'status-pending'],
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
<title>Resource Monitoring | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-admin.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Resource Monitoring</strong></div>
<div><span class="status status-success">Administrator</span></div>
</header>

<div class="dashboard-content">
<h2>Platform Resource Inventory</h2>
<p>Monitor relief resources shared by organizers and NGOs.</p>

<div class="row g-3 my-3">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Total Resource Records</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= number_format($total_available, 0) ?></h3><p>Available Quantity</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= number_format($total_distributed, 0) ?></h3><p>Distributed Quantity</p></div></div>
</div>

<div class="table-card">
<h5>Resource Records</h5>

<?php if (empty($resources)): ?>
<div class="text-center py-5">
<i class="bi bi-box-seam display-4 text-muted"></i>
<p class="mt-3 mb-0">No resources in the system yet.</p>
</div>
<?php else: ?>
<table class="table mt-3">
<thead>
<tr><th>Resource</th><th>Provider</th><th>Role</th><th>Category</th><th>Quantity</th><th>Location</th><th>Status</th></tr>
</thead>
<tbody>
<?php foreach ($resources as $r): ?>
<tr>
<td><?= e($r['name']) ?></td>
<td><?= e($r['provider_name']) ?></td>
<td><span class="badge bg-secondary"><?= e(ucfirst($r['provider_role'])) ?></span></td>
<td><?= e($r['category']) ?></td>
<td><?= number_format((float)$r['quantity'], 0) ?> <?= e($r['unit']) ?></td>
<td><?= e($r['location']) ?></td>
<td><?= resourceBadgeAdmin($r['status']) ?></td>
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