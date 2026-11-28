<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Reports | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-admin.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>System Reports & Analytics</strong></div>
<div><span class="status status-success">Administrator</span></div>
</header>

<div class="dashboard-content">
<h2>Platform Performance</h2>
<p>Monitor overall ReliefLink activities and impact.</p>

<div class="row g-3 my-3">
<div class="col-md-3"><div class="stat-card"><h3>5,230</h3><p>Total Users</p></div></div>
<div class="col-md-3"><div class="stat-card"><h3>120</h3><p>NGOs</p></div></div>
<div class="col-md-3"><div class="stat-card"><h3>842</h3><p>Help Requests</p></div></div>
<div class="col-md-3"><div class="stat-card"><h3>৳25M</h3><p>Funds Collected</p></div></div>
</div>

<div class="custom-card">
<h5>Generate System Report</h5>
<div class="row g-3 mt-2">
<div class="col-md-4">
<label class="form-label">Report Category</label>
<select class="form-select">
<option>Overall System</option>
<option>User Report</option>
<option>NGO Report</option>
<option>Fundraising Report</option>
<option>Resource Report</option>
<option>Volunteer Report</option>
<option>Help Request Report</option>
</select>
</div>
<div class="col-md-3">
<label class="form-label">Start Date</label>
<input type="date" class="form-control">
</div>
<div class="col-md-3">
<label class="form-label">End Date</label>
<input type="date" class="form-control">
</div>
<div class="col-md-2 d-flex align-items-end">
<button class="btn btn-green w-100">Generate</button>
</div>
</div>
</div>

<div class="table-card mt-4">
<h5>Recent System Reports</h5>
<table class="table mt-3">
<thead>
<tr><th>Report Name</th><th>Category</th><th>Date</th><th>Action</th></tr>
</thead>
<tbody>
<tr>
<td>Monthly Platform Summary</td>
<td>Overall System</td>
<td>15 Nov 2026</td>
<td><button class="btn btn-sm btn-outline-success">View</button></td>
</tr>
<tr>
<td>NGO Activity Summary</td>
<td>NGO</td>
<td>12 Nov 2026</td>
<td><button class="btn btn-sm btn-outline-success">View</button></td>
</tr>
<tr>
<td>Volunteer Participation</td>
<td>Volunteer</td>
<td>10 Nov 2026</td>
<td><button class="btn btn-sm btn-outline-success">View</button></td>
</tr>
</tbody>
</table>
</div>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>