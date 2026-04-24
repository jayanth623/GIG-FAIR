<?php
require_once 'includes/config.php';
header('Content-Type: text/plain');

try {
    $db = getDB();
    echo "✅ Database connection successful!\n";
    
    $tables = ['users', 'worker_profiles', 'jobs', 'job_categories', 'applications', 'reviews', 'messages', 'notifications'];
    foreach ($tables as $table) {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        if ($stmt->fetch()) {
            echo "✅ Table '$table' exists.\n";
        } else {
            echo "❌ Table '$table' IS MISSING!\n";
        }
    }
    
    $catCount = $db->query("SELECT COUNT(*) FROM job_categories")->fetchColumn();
    echo "📊 Categories in DB: $catCount\n";
    if ($catCount == 0) echo "⚠️ No categories found. Did you seed the database?\n";

} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "\nTIP:\n1. Open XAMPP Control Panel and start MySQL.\n2. Open http://localhost/phpmyadmin\n3. Create a database named 'gig_fair'\n4. Import the 'database.sql' file from your project folder.";
}
