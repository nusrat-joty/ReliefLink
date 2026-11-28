<?php
// ============================================
// 🔒 CLI-ONLY SCRIPT — Browser এ চালানো যাবে না
// ============================================

// Browser থেকে চালানোর চেষ্টা করলে block
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    die('404 not found');
}

// ============================================
// এখানে নিজের তথ্য দিন (শুধু এই ৩ লাইন বদলাবেন)
// ============================================
$admin_name     = "System Administrator";
$admin_email    = "admin@relieflink.com";
$admin_password = "12345678";   // ← নিজের password লিখুন
// ============================================

require_once __DIR__ . '/php/db.php';

$hash = password_hash($admin_password, PASSWORD_DEFAULT);

try {
    $del = $conn->prepare("DELETE FROM users WHERE email = ?");
    $del->execute([$admin_email]);

    $stmt = $conn->prepare(
        "INSERT INTO users (full_name, email, password, role, status)
         VALUES (?, ?, ?, 'admin', 'active')"
    );
    $stmt->execute([$admin_name, $admin_email, $hash]);

    echo "\n";
    echo "===========================================\n";
    echo "✅ ADMIN CREATED SUCCESSFULLY\n";
    echo "===========================================\n";
    echo "Name:     $admin_name\n";
    echo "Email:    $admin_email\n";
    echo "Password: $admin_password\n";
    echo "===========================================\n\n";
    echo "এখন login.php এ গিয়ে login করুন।\n\n";

} catch (PDOException $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n\n";
}