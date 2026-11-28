<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('organizer');

// Load organizer's resources
$stmt = $conn->prepare(
    "SELECT * FROM resources WHERE provider_id = ? ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);
$resources = $stmt->fetchAll();

// Stats
$total = count($resources);
$available = 0;
$low_stock = 0;
foreach ($resources as $r) {
    if ($r['status'] === 'available') $available++;
    if ($r['status'] === 'low_stock') $low_stock++;
}

function resourceBadge(string $status): string {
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
<title>Organizer Resources | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-organizer.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Resource Management</strong></div>
<div>
<span class="status status-success">Organizer</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<div class="section-heading">
<div><h2>My Resources</h2><p>Manage available relief supplies.</p></div>
<button class="btn btn-green" data-bs-toggle="modal" data-bs-target="#addResource">+ Add Resource</button>
</div>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success">✅ Resource added successfully!</div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row g-3 mb-4">
<div class="col-md-4"><div class="stat-card"><h3><?= $total ?></h3><p>Total Resources</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $available ?></h3><p>Available</p></div></div>
<div class="col-md-4"><div class="stat-card"><h3><?= $low_stock ?></h3><p>Low Stock</p></div></div>
</div>

<div class="table-card">
<div class="section-heading">
<h5>Resource Inventory</h5>
</div>

<?php if (empty($resources)): ?>
<div class="text-center py-5">
<i class="bi bi-box-seam display-4 text-muted"></i>
<p class="mt-3 mb-3">You haven't added any resources yet.</p>
<button class="btn btn-green" data-bs-toggle="modal" data-bs-target="#addResource">Add Your First Resource</button>
</div>
<?php else: ?>
<table class="table">
<thead>
<tr><th>Resource</th><th>Category</th><th>Quantity</th><th>Location</th><th>Status</th><th>Added</th></tr>
</thead>
<tbody>
<?php foreach ($resources as $r): ?>
<tr>
<td><?= e($r['name']) ?></td>
<td><?= e($r['category']) ?></td>
<td><?= number_format((float)$r['quantity'], 0) ?> <?= e($r['unit']) ?></td>
<td><?= e($r['location']) ?></td>
<td><?= resourceBadge($r['status']) ?></td>
<td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>
</div>
</main>
</div>

<!-- Add Resource Modal -->
<div class="modal fade" id="addResource">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<form method="POST" action="php/add-resource.php">
<div class="modal-header">
<h5>Add New Resource</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Resource Name</label>
<input type="text" name="name" class="form-control" placeholder="e.g. Rice, Medicine" required maxlength="120">
</div>
<div class="mb-3">
<label class="form-label">Category</label>
<select name="category" class="form-select" required>
<option value="">Select Category</option>
<option>Food</option>
<option>Medicine</option>
<option>Drinking Water</option>
<option>Shelter</option>
<option>Clothing</option>
<option>Other</option>
</select>
</div>
<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Quantity</label>
<input type="number" name="quantity" class="form-control" min="1" step="0.01" required>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Unit</label>
<select name="unit" class="form-select">
<option value="pcs">pcs (pieces)</option>
<option value="kg">kg (kilograms)</option>
<option value="packs">packs</option>
<option value="litres">litres</option>
<option value="sets">sets</option>
<option value="boxes">boxes</option>
</select>
</div>
</div>
<div class="mb-3">
<label class="form-label">Location</label>
<input type="text" name="location" class="form-control" placeholder="e.g. Sylhet" required maxlength="150">
</div>
<div class="mb-3">
<label class="form-label">Description (optional)</label>
<textarea name="description" class="form-control" rows="2" placeholder="Additional details..."></textarea>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" class="btn btn-green">Save Resource</button>
</div>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>