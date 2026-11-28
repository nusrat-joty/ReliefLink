<?php
require_once __DIR__ . '/php/helpers.php'; // ✅ এই লাইনটি যোগ করা হয়েছে

// Public page — no auth guard needed
// Load all available resources
$stmt = $conn->query(
    "SELECT r.*, u.full_name AS provider_name
     FROM resources r
     JOIN users u ON r.provider_id = u.id
     WHERE r.status IN ('available','low_stock')
     ORDER BY
       FIELD(r.status, 'available','low_stock'),
       r.created_at DESC"
);
$resources = $stmt->fetchAll();

function publicBadge(string $status): string {
    if ($status === 'available') return "<span class='status status-success'>Available</span>";
    if ($status === 'low_stock') return "<span class='status status-pending'>Limited</span>";
    return "<span class='status status-pending'>" . ucfirst(str_replace('_', ' ', $status)) . "</span>";
}
function categoryData(string $c): string {
    return strtolower(str_replace(' ', '-', $c));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Available Resources | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar main-navbar">
<div class="container-fluid">
<a href="index.php" class="brand">
    <img src="assets/images/logo.png" alt="ReliefLink" class="brand-img">
</a>
<?php if (!empty($_SESSION['user_id'])): ?>
<a href="<?= e($_SESSION['role']) ?>-dashboard.php" class="btn btn-outline-green">My Dashboard</a>
<?php else: ?>
<a href="login.php" class="btn btn-green">Login</a>
<?php endif; ?>
</div>
</nav>

<section class="section-space">
<h2 class="section-title">Available Resources & Help</h2>
<p class="text-muted-custom">Find relief resources available in your area.</p>

<!-- ✅ Search & Filter ALWAYS visible -->
<div class="row g-3 my-4">
<div class="col-md-8">
<input id="resourceSearch" onkeyup="searchResources()" class="form-control" placeholder="Search food, medicine, water, location...">
</div>
<div class="col-md-4">
<select class="form-select" onchange="filterCategory(this.value)">
<option value="all">All Categories</option>
<option value="food">Food</option>
<option value="medicine">Medicine</option>
<option value="drinking-water">Drinking Water</option>
<option value="shelter">Shelter</option>
<option value="clothing">Clothing</option>
<option value="other">Other</option>
</select>
</div>
</div>

<?php if (empty($resources)): ?>
<div class="custom-card text-center py-5">
<i class="bi bi-box-seam display-4 text-muted"></i>
<p class="mt-3 mb-0">No resources available right now. Please check back soon.</p>
</div>
<?php else: ?>
<div class="row g-3" id="resourceContainer">
<?php foreach ($resources as $r): ?>
<div class="col-md-4 resource-card" data-category="<?= categoryData($r['category']) ?>">
<div class="custom-card">
<div class="d-flex justify-content-between align-items-start mb-2">
<span class="badge bg-light text-dark"><?= e($r['category']) ?></span>
<?= publicBadge($r['status']) ?>
</div>
<h5 class="mt-2"><?= e($r['name']) ?></h5>
<p class="mb-2"><strong>Available:</strong> <?= number_format((float)$r['quantity'], 0) ?> <?= e($r['unit']) ?></p>
<p class="mb-2"><i class="bi bi-geo-alt"></i> <?= e($r['location']) ?></p>
<p class="small text-muted">Provided by: <?= e($r['provider_name']) ?></p>
<?php if (!empty($_SESSION['user_id']) && $_SESSION['role'] === 'help_seeker'): ?>
<a href="request-help.php" class="btn btn-green w-100 mt-2">Request Help</a>
<?php else: ?>
<a href="login.php" class="btn btn-green w-100 mt-2">Request Help</a>
<?php endif; ?>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>

</section>

<footer class="footer-simple">© 2026 ReliefLink. Because Humanity Comes First.</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>