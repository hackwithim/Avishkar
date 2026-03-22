<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Add is_active column if it does not exist
    echo "Running patch for team_members table...\n";
    $stmt = $dbh->query("SHOW COLUMNS FROM `team_members` LIKE 'is_active'");
    if($stmt->rowCount() == 0) {
        $dbh->exec("ALTER TABLE `team_members` ADD COLUMN `is_active` TINYINT DEFAULT 1");
        echo "Successfully added 'is_active' column to 'team_members'!\n";
    } else {
        echo "'is_active' column already exists in 'team_members'.\n";
    }

    echo "Running patch for users table...\n";
    $stmt2 = $dbh->query("SHOW COLUMNS FROM `users` LIKE 'is_active'");
    if($stmt2->rowCount() == 0) {
        $dbh->exec("ALTER TABLE `users` ADD COLUMN `is_active` TINYINT DEFAULT 1");
        echo "Successfully added 'is_active' column to 'users'!\n";
    } else {
        echo "'is_active' column already exists in 'users'.\n";
    }
} catch(PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
?>
