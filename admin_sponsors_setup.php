<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create sponsors table if it doesn't exist
    $dbh->exec("CREATE TABLE IF NOT EXISTS sponsors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        tier ENUM('Title', 'Gold', 'Silver', 'Bronze') DEFAULT 'Silver',
        amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        logo_url VARCHAR(255) NULL,
        website_url VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");
    
    // Make sure amount column exists if the table already existed
    $result = $dbh->query("SHOW COLUMNS FROM sponsors LIKE 'amount'");
    if($result->rowCount() == 0) {
        $dbh->exec("ALTER TABLE sponsors ADD COLUMN amount DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER tier;");
    }

    // Add module to admin_modules
    $stmt = $dbh->prepare("INSERT IGNORE INTO admin_modules (module_key, module_name, icon, route) VALUES ('sponsors', 'Sponsors', 'fas fa-handshake', '/admin/sponsors')");
    $stmt->execute();
    
    echo "Sponsors schema added successfully.";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
