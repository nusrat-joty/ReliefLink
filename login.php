<?php
$error      = !empty($_GET['error'])   ? htmlspecialchars($_GET['error'])   : '';
$message    = !empty($_GET['message']) ? htmlspecialchars($_GET['message']) : '';
$registered = !empty($_GET['registered']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login | ReliefLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
<div class="form-container">

<div class="text-center mb-4">
<a href="index.php" class="brand">
    <img src="assets/images/logo.png" alt="ReliefLink" class="brand-img">
</a>
<h2 class="mt-4">Welcome Back!</h2>
<p class="text-muted-custom">Login to continue to ReliefLink</p>
</div>

<?php if ($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if ($registered): ?>
<div class="alert alert-success">Registration successful! Please login.</div>
<?php endif; ?>

<?php if ($message): ?>
<div class="alert alert-info"><?= $message ?></div>
<?php endif; ?>

<form class="needs-validation" action="php/login.php" method="POST" novalidate>

<div class="mb-3">
<label class="form-label">Email Address</label>
<input type="email" class="form-control" name="email" placeholder="Enter your email" required>
<div class="invalid-feedback">Enter a valid email.</div>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" class="form-control" name="password" placeholder="Enter password" required>
<div class="invalid-feedback">Password is required.</div>
</div>

<button type="submit" class="btn btn-green w-100">Login</button>

</form>

<p class="text-center mt-4">
Don't have an account?
<a href="register.php" class="text-success fw-bold">Register here</a>
</p>

<a href="index.html" class="d-block text-center text-muted mt-3">Back to Home</a>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/navbar.js"></script>
</body>
</html>