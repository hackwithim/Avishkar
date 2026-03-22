<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Arrays of required columns and their definitions
    $tables = [
        'team_roles' => [
            "CREATE TABLE IF NOT EXISTS `team_roles` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `role_key` VARCHAR(60) NOT NULL UNIQUE,
              `role_name` VARCHAR(100) NOT NULL,
              `tier` TINYINT NOT NULL COMMENT '1=Super Admin ... 5=Volunteer',
              `color` VARCHAR(20) DEFAULT '#6c757d',
              `icon` VARCHAR(60) DEFAULT 'fas fa-user'
            ) ENGINE=InnoDB;",
            []
        ],
        'team_members' => [
            "CREATE TABLE IF NOT EXISTS `team_members` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `name` VARCHAR(100) NOT NULL,
              `email` VARCHAR(150),
              `phone` VARCHAR(20),
              `photo` VARCHAR(255),
              `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB;",
            [
                'user_id' => "INT DEFAULT NULL",
                'role_id' => "INT NOT NULL DEFAULT 1",
                'department_id' => "INT DEFAULT NULL",
                'reports_to' => "INT DEFAULT NULL",
                'is_active' => "TINYINT DEFAULT 1",
                'joined_at' => "DATE DEFAULT NULL"
            ]
        ],
        'tasks' => [
            "CREATE TABLE IF NOT EXISTS `tasks` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `title` VARCHAR(200) NOT NULL,
              `description` TEXT,
              `priority` ENUM('low','medium','high','urgent') DEFAULT 'medium',
              `status` ENUM('pending','in_progress','completed','cancelled') DEFAULT 'pending',
              `due_date` DATE,
              `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB;",
            [
                'assigned_to' => "INT NOT NULL DEFAULT 1",
                'assigned_by' => "INT NOT NULL DEFAULT 1"
            ]
        ],
        'task_followups' => [
            "CREATE TABLE IF NOT EXISTS `task_followups` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `task_id` INT NOT NULL,
              `updated_by` INT NOT NULL,
              `note` TEXT,
              `status_change` VARCHAR(50),
              `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB;",
            []
        ]
    ];

    echo "<h3>System Database Sync</h3><ul>";

    foreach($tables as $tableName => $data) {
        // 1. Ensure table exists
        $dbh->exec($data[0]);
        echo "<li>Ensured table `$tableName` exists.</li>";
        
        // 2. Ensure columns exist
        foreach($data[1] as $col => $def) {
            $stmt = $dbh->query("SHOW COLUMNS FROM `$tableName` LIKE '$col'");
            if($stmt->rowCount() == 0) {
                // Determine whether to add AFTER a specific column (not strictly needed, but safe)
                $dbh->exec("ALTER TABLE `$tableName` ADD COLUMN `$col` $def");
                echo "<li><span style='color:green;'>Added missing column `$col` to `$tableName`</span></li>";
            }
        }
    }
    
    // Ensure roles are seeded simply so the foreign key or role_id logic doesn't crash if it's completely empty
    $rolesStmt = $dbh->query("SELECT count(*) FROM team_roles");
    if($rolesStmt->fetchColumn() == 0) {
         $dbh->exec("INSERT IGNORE INTO `team_roles` (`id`, `role_key`, `role_name`, `tier`, `color`, `icon`) VALUES
          (1, 'super_admin', 'Super Admin', 1, '#ffc107', 'fas fa-shield-alt'),
          (2, 'event_faculty_coord', 'Event Faculty Coordinator', 2, '#0dcaf0', 'fas fa-chalkboard-teacher'),
          (3, 'event_student_coord', 'Event Student Coordinator', 2, '#0d6efd', 'fas fa-user-graduate'),
          (4, 'event_student_colead', 'Event Student Co-Lead', 2, '#6f42c1', 'fas fa-users-cog'),
          (5, 'team_lead', 'Team Lead', 3, '#20c997', 'fas fa-sitemap'),
          (6, 'dept_faculty_coord', 'Department Faculty Coordinator', 4, '#fd7e14', 'fas fa-university'),
          (7, 'dept_student_coord', 'Department Student Coordinator', 4, '#e83e8c', 'fas fa-user-tie'),
          (8, 'volunteer', 'Volunteer', 5, '#adb5bd', 'fas fa-hand-holding-heart');");
          echo "<li><span style='color:green;'>Seeded missing team_roles!</span></li>";
    }

    echo "</ul><br><b style='color:green'>Database Sync Complete! You can now safely run create_test_admins.php</b>";

} catch(PDOException $e) {
    echo "<b>Database Error:</b> " . $e->getMessage();
}
?>
