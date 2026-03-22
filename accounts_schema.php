<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Departments table
    $dbh->exec("CREATE TABLE IF NOT EXISTS `departments` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `description` VARCHAR(255),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");
    echo "✔ Created departments table<br>";

    // 2. Seed centralised + sample departments
    $deps = [
        ['Centralised Avishkar Account', 'Main centralised account managed by Super Admin'],
        ['CS Department',               'Computer Science department account'],
        ['IT Department',               'Information Technology department account'],
        ['Mechanical Department',       'Mechanical Engineering department account'],
        ['Electronics Department',      'Electronics & Telecommunication department account'],
    ];
    $st = $dbh->prepare("INSERT IGNORE INTO departments (name, description) VALUES(?,?)");
    foreach($deps as $d) { $st->execute($d); }
    echo "✔ Seeded departments<br>";

    // 3. Link admin users to a department
    $dbh->exec("CREATE TABLE IF NOT EXISTS `admin_departments` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `department_id` INT NOT NULL,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE,
        UNIQUE KEY `user_dept_unique` (`user_id`, `department_id`)
    ) ENGINE=InnoDB;");
    echo "✔ Created admin_departments table<br>";

    // 4. Account entries table
    $dbh->exec("CREATE TABLE IF NOT EXISTS `account_entries` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `department_id` INT NOT NULL,
        `added_by` INT NOT NULL,
        `type` ENUM('credit','debit') NOT NULL,
        `amount` DECIMAL(10,2) NOT NULL,
        `description` VARCHAR(300) NOT NULL,
        `receipt_path` VARCHAR(255),
        `entry_date` DATE NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`added_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB;");
    echo "✔ Created account_entries table<br>";

    // 5. Register the accounts module
    $dbh->exec("INSERT IGNORE INTO admin_modules (module_key, module_name, icon, route)
                VALUES ('accounts', 'Accounts', 'fas fa-rupee-sign', '/admin/accounts')");
    echo "✔ Registered accounts module<br>";

    echo "<br><strong style='color:green'>Accounts schema ready!</strong>";
} catch(PDOException $e) {
    echo "<strong style='color:red'>Error: " . $e->getMessage() . "</strong>";
}
?>
