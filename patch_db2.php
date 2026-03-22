<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Running Patch 2: Adding 'user_id' to team_members...<br>";
    $stmt = $dbh->query("SHOW COLUMNS FROM `team_members` LIKE 'user_id'");
    if($stmt->rowCount() == 0) {
        $dbh->exec("ALTER TABLE `team_members` ADD COLUMN `user_id` INT DEFAULT NULL");
        
        // Let's also set it as a foreign key securely
        try {
            $dbh->exec("ALTER TABLE `team_members` ADD CONSTRAINT `tm_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL");
            echo "Added 'user_id' column and foreign key constraint successfully!<br>";
        } catch(PDOException $e) {
            echo "Added 'user_id' column but couldn't add foreign key constraint (might violate existing data, but the column itself is fine).<br>";
        }
    } else {
        echo "'user_id' already exists in team_members.<br>";
    }

    echo "Running Patch 3: Ensuring 'admin_permissions' table is up to date...<br>";
    $stmt = $dbh->query("SHOW TABLES LIKE 'admin_permissions'");
    if($stmt->rowCount() > 0) {
        $stmt2 = $dbh->query("SHOW COLUMNS FROM `admin_permissions` LIKE 'user_id'");
        if($stmt2->rowCount() == 0) {
            // Their table might have admin_id instead 
            $dbh->exec("ALTER TABLE `admin_permissions` CHANGE `admin_id` `user_id` INT NOT NULL");
            echo "Renamed 'admin_id' to 'user_id' in admin_permissions.<br>";
        } else {
            echo "'admin_permissions' has 'user_id' column. Looking good.<br>";
        }
    }
    
    echo "<br><b style='color:green;'>Patches applied. You can now re-run create_test_admins.php!</b>";
} catch(PDOException $e) {
    echo "<b style='color:red;'>Database Error: " . $e->getMessage() . "</b>";
}
?>
