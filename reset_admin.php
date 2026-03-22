<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $password = password_hash('admin@123', PASSWORD_DEFAULT);
    $email = 'admin@aavishkar.com';
    
    $stmt = $dbh->prepare("UPDATE users SET password = :password WHERE email = :email");
    $stmt->bindParam(':password', $password);
    $stmt->bindParam(':email', $email);
    
    if($stmt->execute() && $stmt->rowCount() > 0) {
        echo "Password for admin@aavishkar.com successfully reset to: admin@123\n";
    } else {
        // If the user doesn't exist, let's create them!
        $name = 'Super Admin';
        $role = 'super_admin';
        $stmt2 = $dbh->prepare("INSERT INTO users (name, email, password, role, is_active) VALUES (:name, :email, :password, :role, 1)");
        $stmt2->bindParam(':name', $name);
        $stmt2->bindParam(':email', $email);
        $stmt2->bindParam(':password', $password);
        $stmt2->bindParam(':role', $role);
        if($stmt2->execute()) {
             echo "Super Admin account was missing and has been freshly created with password: admin@123\n";
        } else {
             echo "Failed to create or update the super admin account.\n";
        }
    }
} catch(PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
?>
