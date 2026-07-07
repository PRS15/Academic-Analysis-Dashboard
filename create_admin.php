<?php
// ============================================================
//  One-time admin creation script
//  Run:  http://localhost/ajim/create_admin.php
//  DELETE this file immediately after running!
// ============================================================
require_once __DIR__ . '/config/db.php';

// ── New admin credentials ────────────────────────────────────
$name     = 'Admin';
$email    = 'admin2@ajim.com';   // change as needed
$password = 'Admin@5678';        // change as needed
$role     = 'admin';
// ─────────────────────────────────────────────────────────────

$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param('ssss', $name, $email, $hash, $role);

echo "<pre style='font-family:monospace;font-size:15px;padding:20px;'>";

if ($stmt->execute()) {
    echo "✅ New admin created successfully!\n\n";
    echo "  Name    : $name\n";
    echo "  Email   : $email\n";
    echo "  Password: $password\n";
    echo "  Role    : $role\n\n";
    echo "⚠️  DELETE this file now!\n";
    echo "🔗 Login at: <a href='http://localhost/ajim/auth/login.php'>http://localhost/ajim/auth/login.php</a>";
} else {
    echo "❌ Error: " . $stmt->error . "\n";
    if ($conn->errno === 1062) {
        echo "  → That email already exists. Change \$email in this file and try again.\n";
    }
}

echo "</pre>";
$stmt->close();
