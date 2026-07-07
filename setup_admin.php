<?php
// Run once: http://localhost/ajim/setup_admin.php
// Delete this file after running!
require_once __DIR__ . '/config/db.php';

$hash = password_hash('Admin@1234', PASSWORD_BCRYPT, ['cost' => 12]);
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = 'admin@ajim.com'");
$stmt->bind_param('s', $hash);
$stmt->execute();

echo "<pre>";
if ($stmt->affected_rows > 0) {
    echo "✅ Admin password set successfully!\n";
    echo "Email:    admin\@ajim.com\n";
    echo "Password: Admin\@1234\n\n";
    echo "⚠️  DELETE this file now and go to: http://localhost/ajim/auth/login.php";
} else {
    echo "❌ No rows updated. Admin user may not exist.\n";
    echo "Hash generated: $hash\n";
    echo "\nTry running in MySQL:\n";
    echo "INSERT INTO users (name, email, password, role) VALUES ('Administrator', 'admin\@ajim.com', '$hash', 'admin');";
}
echo "</pre>";
$stmt->close();
