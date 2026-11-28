<?php
require_once __DIR__ . '/php/auth_guard.php';
require_role('help_seeker');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Request Help | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">

<?php require __DIR__ . '/partials/sidebar-helpseeker.php'; ?>

<main class="dashboard-main">
<header class="topbar">
<div><button class="btn btn-outline-success mobile-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button> <strong>Request for Help</strong></div>
<div>
<span class="status status-success">Help Seeker</span>
<span class="ms-3 fw-bold"><?= e($_SESSION['full_name']) ?></span>
</div>
</header>

<div class="dashboard-content">
<h2>Request for Help</h2>
<p class="text-muted-custom">Please provide your information and describe the assistance you need.</p>

<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="custom-card mt-4">
<form action="php/submit-request.php" method="POST" class="needs-validation" novalidate>

<div class="mb-3">
<label class="form-label">Request Title</label>
<input type="text" name="title" class="form-control" placeholder="Example: Emergency Food Assistance" required maxlength="150">
<div class="invalid-feedback">Please enter a title.</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Help Category</label>
<select class="form-select" name="category" required>
<option value="">Select Category</option>
<option>Food</option>
<option>Medicine</option>
<option>Drinking Water</option>
<option>Shelter</option>
<option>Clothing</option>
<option>Emergency Support</option>
<option>Other</option>
</select>
<div class="invalid-feedback">Please select a category.</div>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Number of People</label>
<input type="number" name="people" min="1" class="form-control" required>
<div class="invalid-feedback">Enter number of people (min 1).</div>
</div>
</div>

<div class="mb-3">
<label class="form-label">Your Location</label>
<input type="text" name="location" class="form-control" placeholder="District, Upazila, Village" required maxlength="150">
<div class="invalid-feedback">Location required.</div>
</div>

<div class="mb-3">
<label class="form-label">Contact Number</label>
<input type="tel" name="phone" class="form-control" placeholder="017XXXXXXXX" required pattern="[0-9+\-\s()]{7,20}">
<div class="invalid-feedback">Enter a valid phone number.</div>
</div>

<div class="mb-3">
<label class="form-label">Describe Your Situation</label>
<textarea name="description" rows="5" class="form-control" placeholder="Explain what type of help you need..." required minlength="10"></textarea>
<div class="invalid-feedback">Please describe your situation (min 10 characters).</div>
</div>

<div class="mb-3">
<label class="form-label">Urgency Level</label>
<select class="form-select" name="urgency" required>
<option value="">Select urgency</option>
<option>Critical</option>
<option>High</option>
<option>Medium</option>
<option>Low</option>
</select>
<div class="invalid-feedback">Please select urgency.</div>
</div>

<button type="submit" class="btn btn-green w-100">Submit Help Request</button>
</form>
</div>
</div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>