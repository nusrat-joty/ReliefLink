<?php
require_once __DIR__ . '/php/helpers.php';

// ✅ মেয়াদোত্তীর্ণ ক্যাম্পেইন বাদ দেওয়া হয়েছে
$stmt = $conn->query(
    "SELECT c.*, u.full_name AS ngo_name
     FROM campaigns c
     JOIN users u ON c.ngo_id = u.id
     WHERE c.status = 'active' 
       AND (c.end_date IS NULL OR c.end_date >= CURDATE())
     ORDER BY c.created_at DESC"
);
$campaigns = $stmt->fetchAll();

function fmtBDT(float $a): string { return '৳ ' . number_format($a, 0); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Campaigns | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar main-navbar sticky-top">
<div class="container-fluid">
<a class="brand" href="index.php">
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
<h2 class="section-title">Support Relief Campaigns</h2>
<p class="text-muted-custom">Contribute to verified NGO fundraising campaigns.</p>

<?php if (!empty($_GET['success'])): ?>
<div class="alert alert-success mt-3 shadow-sm">✅ Thank you for your donation! The NGO has been notified.</div>
<?php endif; ?>
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger mt-3 shadow-sm"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<?php if (empty($campaigns)): ?>
<div class="custom-card text-center py-5 mt-4">
<i class="bi bi-megaphone display-4 text-muted"></i>
<p class="mt-3 mb-0">No active campaigns right now. Check back soon.</p>
</div>
<?php else: ?>
<div class="row g-4 mt-2">
<?php foreach ($campaigns as $c):
    $pct = $c['target_amount'] > 0 ? round(((float)$c['collected_amount'] / (float)$c['target_amount']) * 100) : 0;
    $pct = min($pct, 100);
?>
<div class="col-md-6 col-lg-4">
<div class="custom-card h-100 d-flex flex-column">
<div class="d-flex justify-content-between align-items-start mb-2">
<h5 class="mb-0"><?= e($c['title']) ?></h5>
<span class="status status-success">Active</span>
</div>
<p class="small text-muted mb-2"><i class="bi bi-building"></i> <?= e($c['ngo_name']) ?></p>
<?php if ($c['location']): ?>
<p class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> <?= e($c['location']) ?></p>
<?php endif; ?>
<p class="mb-2"><?= e($c['description']) ?></p>

<p class="mb-1 mt-auto"><strong>Target:</strong> <?= fmtBDT((float)$c['target_amount']) ?></p>
<p class="mb-1"><strong>Collected:</strong> <?= fmtBDT((float)$c['collected_amount']) ?> (<?= $pct ?>%)</p>

<div class="progress mt-2 mb-3" style="height: 10px;">
<div class="progress-bar" style="width: <?= $pct ?>%"></div>
</div>

<!-- ✅ সবার জন্য Donate Now বাটন -->
<button class="btn btn-green w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#donateModal<?= $c['id'] ?>">
<i class="bi bi-heart"></i> Donate Now
</button>
</div>
</div>

<!-- ✅ ডোনেশন মোডাল (লগইন ছাড়াও কাজ করবে) -->
<div class="modal fade" id="donateModal<?= $c['id'] ?>">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<form method="POST" action="php/donate.php">
<input type="hidden" name="campaign_id" value="<?= (int)$c['id'] ?>">
<div class="modal-header bg-light">
<h5 class="modal-title">Donate to: <?= e($c['title']) ?></h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Your Name</label>
<input type="text" name="donor_name" class="form-control" value="<?= !empty($_SESSION['full_name']) ? e($_SESSION['full_name']) : '' ?>" placeholder="Enter your name" required>
</div>
<div class="mb-3">
<label class="form-label">Donation Amount (BDT)</label>
<input type="number" name="amount" class="form-control" min="10" step="1" placeholder="e.g. 500" required>
<small class="text-muted">Minimum ৳10</small>
</div>
<div class="mb-3">
<label class="form-label">Message (optional)</label>
<textarea name="message" class="form-control" rows="2" placeholder="A short message..."></textarea>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" class="btn btn-green">Confirm Donation</button>
</div>
</form>
</div>
</div>
</div>

<?php endforeach; ?>
</div>
<?php endif; ?>
</section>

<footer class="footer-simple">
© 2026 ReliefLink. Because Humanity Comes First.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>