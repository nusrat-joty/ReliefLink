<?php
require_once __DIR__ . '/php/helpers.php';

// ============================================
// 1. NGO Funds Query
// ============================================
$fundStmt = $conn->query(
    "SELECT u.id, u.full_name,
       COALESCE(SUM(CASE WHEN ft.type='added' THEN ft.amount ELSE 0 END),0) AS total_added,
       COALESCE(SUM(CASE WHEN ft.type='used' THEN ft.amount ELSE 0 END),0) AS total_used
     FROM users u
     LEFT JOIN fund_transactions ft ON ft.user_id = u.id
     WHERE u.role = 'ngo' AND u.status = 'active'
     GROUP BY u.id, u.full_name
     ORDER BY total_added DESC"
);
$ngoFunds = $fundStmt->fetchAll();

// ============================================
// 2. NGO Resources Query
// ============================================
$resStmt = $conn->query(
    "SELECT u.full_name AS ngo_name, r.name AS resource_name, r.category, r.quantity, r.unit, r.status
     FROM resources r
     JOIN users u ON r.provider_id = u.id
     WHERE u.role = 'ngo' AND u.status = 'active'
     ORDER BY u.full_name ASC, r.quantity DESC"
);
$ngoResources = $resStmt->fetchAll();

// ============================================
// 3. Recent Donations Query
// ============================================
$donStmt = $conn->query(
    "SELECT d.donor_name, d.amount, d.created_at, c.title AS campaign_title, u.full_name AS ngo_name
     FROM donations d
     JOIN campaigns c ON d.campaign_id = c.id
     JOIN users u ON c.ngo_id = u.id
     ORDER BY d.created_at DESC LIMIT 50"
);
$donations = $donStmt->fetchAll();

// Platform Totals
$platform_funds = array_sum(array_column($ngoFunds, 'total_added'));
$total_donations = count($donations);
$total_resources = count($ngoResources);


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Transparency Dashboard | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg main-navbar sticky-top">
<div class="container-fluid">
<a href="index.php" class="brand">
    <img src="assets/images/logo.png" alt="ReliefLink" class="brand-img">
</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav mx-auto">
<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="resources.php">Resources</a></li>
<li class="nav-item"><a class="nav-link" href="request-help.php">Get Help</a></li>
<li class="nav-item"><a class="nav-link" href="campaigns.php">Campaigns</a></li>
<li class="nav-item"><a class="nav-link active" href="transparency.php">Transparency</a></li>
</ul>
<?php if (!empty($_SESSION['user_id'])): ?>
<a href="<?= $dashboard_links[$_SESSION['role']] ?? 'index.php' ?>" class="btn btn-green">My Dashboard</a>
<?php else: ?>
<a href="login.php" class="btn btn-outline-green me-2">Login</a>
<a href="register.php" class="btn btn-green">Register</a>
<?php endif; ?>
</div>
</div>
</nav>

<section class="section-space">
<div class="text-center mb-5">
    <h2 class="section-title">Transparency & Trust</h2>
    <p class="text-muted-custom">See exactly where funds and resources are going. Because trust is built on transparency.</p>
</div>

<!-- Top Stats -->
<div class="row g-3 mb-5">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="icon-box mx-auto"><i class="bi bi-wallet2"></i></div>
            <h3><?= formatBDT($platform_funds) ?></h3>
            <p class="text-muted fw-bold">Total Platform Funds</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="icon-box mx-auto"><i class="bi bi-heart"></i></div>
            <h3><?= $total_donations ?>+</h3>
            <p class="text-muted fw-bold">Total Donations Received</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="icon-box mx-auto"><i class="bi bi-box-seam"></i></div>
            <h3><?= $total_resources ?></h3>
            <p class="text-muted fw-bold">Total Resources Listed</p>
        </div>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-pills nav-fill mb-4 custom-tabs" id="pills-tab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active fw-bold" id="pills-funds-tab" data-bs-toggle="pill" data-bs-target="#pills-funds" type="button" role="tab"><i class="bi bi-cash-stack"></i> NGO Funds</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-bold" id="pills-resources-tab" data-bs-toggle="pill" data-bs-target="#pills-resources" type="button" role="tab"><i class="bi bi-box-seam"></i> NGO Resources</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-bold" id="pills-donations-tab" data-bs-toggle="pill" data-bs-target="#pills-donations" type="button" role="tab"><i class="bi bi-people"></i> Recent Donations</button>
  </li>
</ul>

<div class="tab-content" id="pills-tabContent">
  
  <!-- 1. NGO Funds Tab -->
  <div class="tab-pane fade show active" id="pills-funds" role="tabpanel">
      <div class="table-card">
          <h5 class="mb-4 text-success fw-bold"><i class="bi bi-building"></i> NGO Financial Breakdown</h5>
          <table class="table table-hover">
              <thead>
                  <tr>
                      <th>NGO Name</th>
                      <th>Total Collected (Added)</th>
                      <th>Total Spent (Used)</th>
                      <th>Available Balance</th>
                  </tr>
              </thead>
              <tbody>
                  <?php if (empty($ngoFunds)): ?>
                      <tr><td colspan="4" class="text-center text-muted py-4">No NGO fund data available.</td></tr>
                  <?php else: ?>
                      <?php foreach ($ngoFunds as $fund): 
                          $balance = $fund['total_added'] - $fund['total_used'];
                      ?>
                      <tr>
                          <td class="fw-bold"><?= e($fund['full_name']) ?></td>
                          <td class="text-success"><?= formatBDT($fund['total_added']) ?></td>
                          <td class="text-danger"><?= formatBDT($fund['total_used']) ?></td>
                          <td class="fw-bold fs-6"><?= formatBDT($balance) ?></td>
                      </tr>
                      <?php endforeach; ?>
                  <?php endif; ?>
              </tbody>
          </table>
      </div>
  </div>

  <!-- 2. NGO Resources Tab -->
  <div class="tab-pane fade" id="pills-resources" role="tabpanel">
      <div class="table-card">
          <h5 class="mb-4 text-success fw-bold"><i class="bi bi-box-seam"></i> Available Relief Resources by NGOs</h5>
          <table class="table table-hover">
              <thead>
                  <tr>
                      <th>NGO Name</th>
                      <th>Resource Name</th>
                      <th>Category</th>
                      <th>Quantity</th>
                      <th>Status</th>
                  </tr>
              </thead>
              <tbody>
                  <?php if (empty($ngoResources)): ?>
                      <tr><td colspan="5" class="text-center text-muted py-4">No resources listed yet.</td></tr>
                  <?php else: ?>
                      <?php foreach ($ngoResources as $res): ?>
                      <tr>
                          <td class="fw-bold"><?= e($res['ngo_name']) ?></td>
                          <td><?= e($res['resource_name']) ?></td>
                          <td><span class="badge bg-light text-dark border"><?= e($res['category']) ?></span></td>
                          <td class="fw-bold"><?= number_format((float)$res['quantity'], 0) ?> <?= e($res['unit']) ?></td>
                          <td>
                              <?php if ($res['status'] === 'available'): ?>
                                  <span class="status status-success">Available</span>
                              <?php elseif ($res['status'] === 'low_stock'): ?>
                                  <span class="status status-pending">Low Stock</span>
                              <?php else: ?>
                                  <span class="status status-danger"><?= ucfirst($res['status']) ?></span>
                              <?php endif; ?>
                          </td>
                      </tr>
                      <?php endforeach; ?>
                  <?php endif; ?>
              </tbody>
          </table>
      </div>
  </div>

  <!-- 3. Recent Donations Tab -->
  <div class="tab-pane fade" id="pills-donations" role="tabpanel">
      <div class="table-card">
          <h5 class="mb-4 text-success fw-bold"><i class="bi bi-people"></i> Recent Donations</h5>
          <table class="table table-hover">
              <thead>
                  <tr>
                      <th>Donor Name</th>
                      <th>NGO</th>
                      <th>Campaign</th>
                      <th>Amount</th>
                      <th>Date</th>
                  </tr>
              </thead>
              <tbody>
                  <?php if (empty($donations)): ?>
                      <tr><td colspan="5" class="text-center text-muted py-4">No donations received yet. Be the first!</td></tr>
                  <?php else: ?>
                      <?php foreach ($donations as $don): ?>
                      <tr>
                          <td class="fw-bold"><i class="bi bi-person-circle text-muted me-1"></i> <?= e($don['donor_name']) ?></td>
                          <td><?= e($don['ngo_name']) ?></td>
                          <td class="small text-muted"><?= e($don['campaign_title']) ?></td>
                          <td class="text-success fw-bold"><?= formatBDT($don['amount']) ?></td>
                          <td><?= date('d M Y', strtotime($don['created_at'])) ?></td>
                      </tr>
                      <?php endforeach; ?>
                  <?php endif; ?>
              </tbody>
          </table>
      </div>
  </div>

</div>
</section>

<!-- Footer -->
<footer class="footer-simple">
© 2026 ReliefLink. Because Humanity Comes First.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>