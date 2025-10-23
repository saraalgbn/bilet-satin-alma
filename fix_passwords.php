<?php
/**
 * Fix Password Hashes for Demo Users
 * Run this script once to set correct password hashes
 */

require_once __DIR__ . '/src/config/config.php';
require_once __DIR__ . '/src/classes/Database.php';

echo "Fixing password hashes for demo users...\n\n";

$db = Database::getInstance()->getConnection();

// Generate proper bcrypt hashes
$adminHash = password_hash('admin123', PASSWORD_BCRYPT);
$companyAdminHash = password_hash('company123', PASSWORD_BCRYPT);
$userHash = password_hash('user123', PASSWORD_BCRYPT);

echo "Generated hashes:\n";
echo "Admin hash length: " . strlen($adminHash) . "\n";
echo "Company admin hash length: " . strlen($companyAdminHash) . "\n";
echo "User hash length: " . strlen($userHash) . "\n\n";

// Update admin user
$stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE username = ?");
$result1 = $stmt->execute([$adminHash, 'admin']);
echo "Admin password updated: " . ($result1 ? "✅ SUCCESS" : "❌ FAILED") . "\n";

// Update company admin
$result2 = $stmt->execute([$companyAdminHash, 'metro_admin']);
echo "Company admin password updated: " . ($result2 ? "✅ SUCCESS" : "❌ FAILED") . "\n";

// Update test user
$result3 = $stmt->execute([$userHash, 'testuser']);
echo "Test user password updated: " . ($result3 ? "✅ SUCCESS" : "❌ FAILED") . "\n\n";

// Verify the updates
echo "Verifying password hashes...\n";
$stmt = $db->prepare("SELECT username, LENGTH(password_hash) as hash_length FROM users WHERE username IN (?, ?, ?)");
$stmt->execute(['admin', 'metro_admin', 'testuser']);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    $status = $user['hash_length'] == 60 ? "✅" : "❌";
    echo "{$status} {$user['username']}: {$user['hash_length']} characters\n";
}

echo "\n✅ Password hashes fixed!\n";
echo "\nYou can now login with:\n";
echo "  Admin: admin / admin123\n";
echo "  Company Admin: metro_admin / company123\n";
echo "  User: testuser / user123\n";
?>
