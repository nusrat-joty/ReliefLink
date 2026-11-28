<?php
require_once __DIR__ . '/php/helpers.php';

// ============================================
// Real-time Platform Stats
// ============================================

$people_helped = (int)$conn->query(
    "SELECT COALESCE(SUM(people_affected), 0) FROM help_requests WHERE status = 'completed'"
)->fetchColumn();

$resources_shared = (int)$conn->query(
    "SELECT COUNT(*) FROM resources WHERE status IN ('available','low_stock')"
)->fetchColumn();

$funds_collected = (float)$conn->query(
    "SELECT COALESCE(SUM(collected_amount), 0) FROM campaigns"
)->fetchColumn();

$total_volunteers = (int)$conn->query(
    "SELECT COUNT(*) FROM users WHERE role = 'volunteer' AND status = 'active'"
)->fetchColumn();

$total_ngos = (int)$conn->query(
    "SELECT COUNT(*) FROM users WHERE role = 'ngo' AND status = 'active'"
)->fetchColumn();

$total_requests = (int)$conn->query(
    "SELECT COUNT(*) FROM help_requests"
)->fetchColumn();


$featured = $conn->query(
    "SELECT c.*, u.full_name AS ngo_name FROM campaigns c
     JOIN users u ON c.ngo_id = u.id
     WHERE c.status = 'active' 
       AND (c.end_date IS NULL OR c.end_date >= CURDATE())
     ORDER BY c.created_at DESC LIMIT 1"
)->fetch();

$active_campaigns = (int)$conn->query(
    "SELECT COUNT(*) FROM campaigns WHERE status='active' AND (end_date IS NULL OR end_date >= CURDATE())"
)->fetchColumn();

$active_campaigns = (int)$conn->query(
    "SELECT COUNT(*) FROM campaigns WHERE status='active'"
)->fetchColumn();

// Dashboard link based on role
$dashboard_links = [
    'help_seeker' => 'help-seeker-dashboard.php',
    'ngo'         => 'ngo-dashboard.php',
    'organizer'   => 'organizer-dashboard.php',
    'volunteer'   => 'volunteer-dashboard.php',
    'admin'       => 'admin-dashboard.php',
];
$my_dashboard = $dashboard_links[$_SESSION['role'] ?? ''] ?? 'index.php';

function formatShort(float $a): string {
    if ($a >= 1000000) return number_format($a / 1000000, 1) . 'M';
    return number_format($a, 0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ReliefLink | Home</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Inline Public Navbar (no navbar.js needed) -->
<nav class="navbar navbar-expand-lg main-navbar sticky-top">
<div class="container-fluid">
<a href="index.php" class="brand">
    <img src="assets/images/logo.png" alt="ReliefLink" class="brand-img">
</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav mx-auto">
<li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="resources.php">Resources</a></li>
<li class="nav-item"><a class="nav-link" href="request-help.php">Get Help</a></li>
<li class="nav-item"><a class="nav-link" href="campaigns.php">Campaigns</a></li>
<li class="nav-item"><a class="nav-link" href="transparency.php">Transparency</a></li>
<li class="nav-item"><a class="nav-link" href="#about">About</a></li>
</ul>
<?php if (!empty($_SESSION['user_id'])): ?>
<a href="<?= e($my_dashboard) ?>" class="btn btn-green">My Dashboard</a>
<?php else: ?>
<a href="login.php" class="btn btn-outline-green me-2">Login</a>
<a href="register.php" class="btn btn-green">Register</a>
<?php endif; ?>
</div>
</div>
</nav>

<!-- Hero Section for Gradient Background -->
<section class="hero">
<div class="hero-content">
<p class="text-warning fw-bold" style="letter-spacing: 1px;">TOGETHER FOR A SAFER TOMORROW</p>
<h1 class="text-white">RELIEF<span class="text-warning">LINK</span></h1>
<h3 class="text-white fw-normal mt-3" style="opacity: 0.9;">Connecting Donors, NGOs, Volunteers, and People in Need</h3>
<p class="text-white mt-3" style="opacity: 0.8; font-size: 1.1rem;">
Together, we can bring hope and support to those affected by disasters. Find available resources, support relief campaigns, or become a volunteer.
</p>
<div class="mt-4">
    <a href="register.php" class="btn btn-green me-2 shadow-sm">Get Involved <i class="bi bi-arrow-right"></i></a>
    <a href="resources.php" class="btn btn-outline-light" style="border-radius: 50px; padding: 12px 30px; font-weight: 600;">Explore Resources</a>
</div>
</div>
</section>

<section class="section-space">
<div class="row g-3 text-center">
<div class="col-6 col-lg-3"><div class="stat-card">
<div class="icon-box mx-auto"><i class="bi bi-people"></i></div>
<h3><?= $people_helped ?></h3>
<p>People Helped</p></div></div>
<div class="col-6 col-lg-3"><div class="stat-card">
<div class="icon-box mx-auto"><i class="bi bi-box-seam"></i></div>
<h3><?= $resources_shared ?></h3>
<p>Resource Items</p></div></div>
<div class="col-6 col-lg-3"><div class="stat-card">
<div class="icon-box mx-auto"><i class="bi bi-heart"></i></div>
<h3><span style="font-size: 1.2rem; color: #64748b;">৳</span> <?= formatShort($funds_collected) ?></h3>
<p>Funds Collected</p></div></div>
<div class="col-6 col-lg-3"><div class="stat-card">
<div class="icon-box mx-auto"><i class="bi bi-person-hearts"></i></div>
<h3><?= $total_volunteers ?></h3>
<p>Volunteers</p></div></div>
</div>
</section>

<section class="section-space pt-0">
<div class="section-heading">
<h2 class="section-title">How Can We Help?</h2>
<a href="resources.php" class="text-success fw-bold">Explore All <i class="bi bi-arrow-right"></i></a>
</div>
<div class="row g-4">
<div class="col-md-4">
    <a href="request-help.php" class="text-decoration-none text-dark">
        <div class="custom-card h-100 d-flex flex-column">
            <div class="icon-box"><i class="bi bi-life-preserver"></i></div>
            <h5 class="fw-bold">Request Help</h5>
            <p class="text-muted small">Get the support you need during a disaster.</p>
            <span class="text-success mt-auto fw-bold small">Get Help <i class="bi bi-arrow-right"></i></span>
        </div>
    </a>
</div>
<div class="col-md-4">
    <a href="campaigns.php" class="text-decoration-none text-dark">
        <div class="custom-card h-100 d-flex flex-column">
            <div class="icon-box"><i class="bi bi-heart-fill"></i></div>
            <h5 class="fw-bold">Support Campaigns</h5>
            <p class="text-muted small">Contribute to verified NGO fundraising campaigns.</p>
            <span class="text-success mt-auto fw-bold small">Donate Now <i class="bi bi-arrow-right"></i></span>
        </div>
    </a>
</div>
<div class="col-md-4">
    <a href="register.php" class="text-decoration-none text-dark">
        <div class="custom-card h-100 d-flex flex-column">
            <div class="icon-box"><i class="bi bi-people-fill"></i></div>
            <h5 class="fw-bold">Become a Volunteer</h5>
            <p class="text-muted small">Join relief activities and help communities.</p>
            <span class="text-success mt-auto fw-bold small">Join Us <i class="bi bi-arrow-right"></i></span>
        </div>
    </a>
</div>
</div>
</section>

<!-- Cards Section -->
<section class="section-space pt-0">
<div class="row g-4">
    <!-- Disaster Alert Card -->
    <div class="col-lg-6">
        <div class="custom-card border-danger h-100 d-flex flex-column">
            <h4 class="text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Disaster Alert</h4>
            <!-- এখানে my-3 সরিয়ে দেওয়া হয়েছে -->
            <img src="assets/images/flood.jpg" class="campaign-img" alt="Flood affected area">
            <h5 class="mt-2">Severe Flooding in Northern Bangladesh</h5>
            <p>Many areas are affected. Help is urgently needed.</p>
            <a href="resources.php" class="btn btn-danger mt-auto" style="width: fit-content;">View Available Help</a>
        </div>
    </div>

    <!-- Featured Campaign Card -->
    <div class="col-lg-6">
        <?php if ($featured):
            $pct = $featured['target_amount'] > 0 ? round(($featured['collected_amount'] / $featured['target_amount']) * 100) : 0;
            $pct = min($pct, 100);
        ?>
        <div class="custom-card h-100 d-flex flex-column">
            <h4 class="text-success">Support Our Relief Campaign</h4>
            <!-- এখানে my-3 সরিয়ে দেওয়া হয়েছে -->
            <img src="assets/images/donation.jpg" class="campaign-img" alt="Relief donation">
            <h5 class="mt-2"><?= e($featured['title']) ?></h5>
            <p class="small text-muted">By <?= e($featured['ngo_name']) ?></p>
            <p>৳ <?= number_format((float)$featured['collected_amount']) ?> raised of ৳ <?= number_format((float)$featured['target_amount']) ?></p>
            <div class="progress mb-3">
                <div class="progress-bar" style="width:<?= $pct ?>%"></div>
            </div>
            <a href="campaigns.php" class="btn btn-green mt-auto" style="width: fit-content;">View All Campaigns (<?= $active_campaigns ?>)</a>
        </div>
        <?php else: ?>
        <div class="custom-card text-center py-5 h-100 d-flex flex-column justify-content-center">
            <i class="bi bi-megaphone display-4 text-muted"></i>
            <p class="mt-3 mb-0">No active campaigns right now.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
</section>

<section class="section-space text-center" id="about">
<h2 class="section-title">Together, We Can Rebuild Lives.</h2>
<p class="mt-3">ReliefLink connects people who need help with people and organizations ready to provide it.</p>
<div class="row justify-content-center g-3 mt-3">
<div class="col-4"><strong><?= $total_ngos ?></strong><br><small class="text-muted">NGOs</small></div>
<div class="col-4"><strong><?= $total_volunteers ?></strong><br><small class="text-muted">Volunteers</small></div>
<div class="col-4"><strong><?= $total_requests ?></strong><br><small class="text-muted">Help Requests</small></div>
</div>
<a href="register.php" class="btn btn-green mt-4">Join ReliefLink</a>
</section>

<footer class="main-footer py-4">
<div class="container-fluid">
<div class="row align-items-center">
<div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
<h4 class="mb-1 text-white">RELIEF<span class="text-warning">LINK</span></h4>
<p class="mb-0 small text-light">Connecting Donors, NGOs, Volunteers, and People in Need.</p>
</div>
<div class="col-md-3 text-center text-md-start mb-3 mb-md-0">
<h6 class="text-white">Quick Links</h6>
<p class="mb-1 small"><a href="resources.php" class="text-light text-decoration-none">Resources</a></p>
<p class="mb-0 small"><a href="register.php" class="text-light text-decoration-none">Join Us</a></p>
</div>
<div class="col-md-3 text-center text-md-end">
<h6 class="text-white">Contact</h6>
<p class="mb-0 small text-light">contact@relieflink.com</p>
</div>
</div>
<hr class="border-light opacity-25">
<p class="text-center mb-0 small text-light">© 2026 ReliefLink. Because Humanity Comes First.</p>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>