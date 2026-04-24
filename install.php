<?php
require_once 'includes/config.php';

echo "<style>
    body { background: #1c1c1c; color: #fff; font-family: sans-serif; padding: 40px; }
    .box { background: #2d2d2d; padding: 20px; border-radius: 8px; border: 1px solid #444; max-width: 600px; margin: 0 auto; }
    h2 { color: #ff6f00; }
    .success { color: #4caf50; font-weight: bold; }
    .error { color: #f44336; font-weight: bold; }
    pre { background: #000; padding: 10px; overflow: auto; max-height: 200px; font-size: 12px; }
</style>";

echo "<div class='box'><h2>Gig-Fair Database Installer</h2>";

try {
    $db = getDB();
    echo "<p class='success'>✅ Connected to database: " . DB_NAME . "</p>";

    $sqlFile = 'database.sql';
    if (!file_exists($sqlFile)) {
        die("<p class='error'>❌ SQL file not found: $sqlFile</p>");
    }

    $sqlContent = file_get_contents($sqlFile);
    // Remove comments
    $sqlContent = preg_replace('/--.*?\n/', '', $sqlContent);
    $sqlContent = preg_replace('/\/\*.*?\*\//s', '', $sqlContent);
    
    $queries = explode(';', $sqlContent);
    $count = 0;
    
    foreach ($queries as $q) {
        $q = trim($q);
        if (empty($q)) continue;
        try {
            $db->exec($q);
            $count++;
        } catch (PDOException $e) {
            echo "<p class='error'>⚠️ Error in query #$count: " . $e->getMessage() . "</p>";
            echo "<pre>" . htmlspecialchars($q) . "</pre>";
        }
    }

    echo "<p class='success'>✅ Finished! Executed $count queries successfully.</p>";
    echo "<p>You can now go to <a href='index.php' style='color:#ff6f00'>Home Page</a></p>";

} catch (Exception $e) {
    echo "<p class='error'>❌ Database Error: " . $e->getMessage() . "</p>";
    echo "<p>Please ensure you have created a database named <b>" . DB_NAME . "</b> in phpMyAdmin first.</p>";
}

echo "</div>";
