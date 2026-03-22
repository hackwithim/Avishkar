<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Update role ENUM to include super_admin
    $dbh->exec("ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin', 'super_admin') DEFAULT 'user'");
    echo "✔ Updated users.role ENUM<br>";

    // 2. Set the existing admin as super_admin
    $dbh->exec("UPDATE users SET role = 'super_admin' WHERE email = 'admin@aavishkar.com'");
    echo "✔ Promoted admin@aavishkar.com to super_admin<br>";

    // 3. Create admin_modules table
    $dbh->exec("CREATE TABLE IF NOT EXISTS `admin_modules` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `module_key` VARCHAR(50) NOT NULL UNIQUE,
        `module_name` VARCHAR(100) NOT NULL,
        `icon` VARCHAR(50) DEFAULT 'fas fa-circle',
        `route` VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB;");
    echo "✔ Created admin_modules table<br>";

    // 4. Seed modules
    $modules = [
        ['dashboard',     'Dashboard',      'fas fa-home',         '/admin/index'],
        ['users',         'Users',          'fas fa-users',        '/admin/users'],
        ['events',        'Events',         'fas fa-calendar-alt', '/admin/events'],
        ['registrations', 'Registrations',  'fas fa-ticket-alt',   '/admin/registrations'],
        ['payments',      'Payments',       'fas fa-rupee-sign',   '/admin/payments'],
        ['contacts',      'Contact Msgs',   'fas fa-envelope',     '/admin/contacts'],
        ['manage_admins', 'Manage Admins',  'fas fa-user-shield',  '/admin/manage_admins'],
    ];
    $stmt = $dbh->prepare("INSERT IGNORE INTO admin_modules (module_key, module_name, icon, route) VALUES (?,?,?,?)");
    foreach($modules as $m) { $stmt->execute($m); }
    echo "✔ Seeded admin_modules<br>";

    // 5. Create admin_permissions table
    $dbh->exec("CREATE TABLE IF NOT EXISTS `admin_permissions` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `module_id` INT NOT NULL,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`module_id`) REFERENCES `admin_modules`(`id`) ON DELETE CASCADE,
        UNIQUE KEY `user_module_unique` (`user_id`, `module_id`)
    ) ENGINE=InnoDB;");
    echo "✔ Created admin_permissions table<br>";

    echo "<br><strong style='color:green'>All migrations completed successfully!</strong>";
} catch(PDOException $e) {
    echo "<strong style='color:red'>Error: " . $e->getMessage() . "</strong>";
}
?>
