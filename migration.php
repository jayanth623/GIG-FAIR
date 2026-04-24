<?php
require_once 'includes/config.php';
$db = getDB();

header('Content-Type: text/plain');

try {
    // Add company_name and address to users table
    $db->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS company_name VARCHAR(160) DEFAULT NULL AFTER name;");
    $db->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS address TEXT DEFAULT NULL AFTER city;");
    
    // Ensure monthly_rate exists in worker_profiles (from past request)
    $db->exec("ALTER TABLE worker_profiles ADD COLUMN IF NOT EXISTS monthly_rate DECIMAL(10,2) DEFAULT NULL AFTER daily_rate;");
    
    echo "✅ Migration successful:\n";
    echo "- Added company_name and address columns to 'users' table.\n";
    echo "- Verified monthly_rate in 'worker_profiles'.\n";
    echo "\nYou can now use these fields in your Profile Settings!";
} catch (Exception $e) {
    echo "❌ Migration failed: " . $e->getMessage();
}
