<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create folders table
    $dbh->exec("CREATE TABLE IF NOT EXISTS admin_folders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        parent_id INT NULL,
        created_by INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (parent_id) REFERENCES admin_folders(id) ON DELETE CASCADE,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");
    
    // Check if folder_id exists in admin_documents, if not add it
    $result = $dbh->query("SHOW COLUMNS FROM admin_documents LIKE 'folder_id'");
    if($result->rowCount() == 0) {
        $dbh->exec("ALTER TABLE admin_documents ADD COLUMN folder_id INT NULL AFTER id;");
        $dbh->exec("ALTER TABLE admin_documents ADD FOREIGN KEY (folder_id) REFERENCES admin_folders(id) ON DELETE CASCADE;");
    }

    // Check if is_pinned exists
    $result = $dbh->query("SHOW COLUMNS FROM admin_documents LIKE 'is_pinned'");
    if($result->rowCount() == 0) {
        $dbh->exec("ALTER TABLE admin_documents ADD COLUMN is_pinned TINYINT(1) DEFAULT 0 AFTER password;");
    }

    // Check if tag exists
    $result = $dbh->query("SHOW COLUMNS FROM admin_documents LIKE 'tag'");
    if($result->rowCount() == 0) {
        $dbh->exec("ALTER TABLE admin_documents ADD COLUMN tag VARCHAR(50) NULL AFTER is_pinned;");
    }

    echo "Folders schema added successfully.";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
