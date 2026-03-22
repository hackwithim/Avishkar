<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $password = password_hash('password123', PASSWORD_DEFAULT);

    $testAdmins = [
        ['name' => 'Steve (Tier 2)', 'email' => 'tier2@aavishkar.com', 'role' => 'admin', 'tr_id' => 2], // Role ID 2 = Event Faculty Coord
        ['name' => 'Tara (Tier 3)',  'email' => 'tier3@aavishkar.com', 'role' => 'admin', 'tr_id' => 5], // Role ID 5 = Team Lead
        ['name' => 'Dave (Tier 4)',  'email' => 'tier4@aavishkar.com', 'role' => 'admin', 'tr_id' => 6], // Role ID 6 = Dept Coord
        ['name' => 'Vera (Tier 5)',  'email' => 'tier5@aavishkar.com', 'role' => 'admin', 'tr_id' => 8]  // Role ID 8 = Volunteer
    ];

    echo "<h3>Creating Test Admins</h3>";
    echo "<ul>";
    foreach($testAdmins as $ta) {
        // 1. Check if user exists, if not create user
        $stmt = $dbh->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $ta['email']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if(!$user) {
            $ins = $dbh->prepare("INSERT INTO users (name, email, password, role, is_active) VALUES (:n, :e, :p, :r, 1)");
            $ins->execute([
                ':n' => $ta['name'],
                ':e' => $ta['email'],
                ':p' => $password,
                ':r' => $ta['role']
            ]);
            $userId = $dbh->lastInsertId();
            
            // 2. Add to team_members to assign the tier role
            $insTm = $dbh->prepare("INSERT INTO team_members (user_id, role_id, name, email, is_active) VALUES (:uid, :rid, :n, :e, 1)");
            $insTm->execute([
                ':uid' => $userId,
                ':rid' => $ta['tr_id'],
                ':n' => $ta['name'],
                ':e' => $ta['email']
            ]);
            
            // 3. Give them team_management and tasks access so they can use the dashboards
            $dbh->exec("INSERT INTO admin_permissions (user_id, module_id) VALUES ($userId, 1), ($userId, 8), ($userId, 9) ON DUPLICATE KEY UPDATE user_id=user_id");
            
            echo "<li>Created: <b>{$ta['email']}</b> (Password: password123)</li>";
        } else {
            // Update password
            $dbh->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$password, $user['id']]);
            echo "<li>Updated: <b>{$ta['email']}</b> (Password: password123)</li>";
        }
    }
    echo "</ul>";
    echo "<p>Done! You can delete this file now.</p>";
} catch(PDOException $e) {
    echo "DB Error: " . $e->getMessage();
}
?>
