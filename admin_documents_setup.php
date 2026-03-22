<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create admin_documents table
    $dbh->exec("CREATE TABLE IF NOT EXISTS admin_documents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        url VARCHAR(1000) NOT NULL,
        password VARCHAR(255) NULL,
        uploaded_by INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");
    
    // Add module to admin_modules
    $stmt = $dbh->prepare("INSERT IGNORE INTO admin_modules (module_key, module_name, icon, route) VALUES ('documents', 'Documents', 'fas fa-folder-open', '/admin/documents')");
    $stmt->execute();
    
    echo "Documents schema applied successfully.";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
