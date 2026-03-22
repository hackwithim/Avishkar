<?php
require_once 'app/config/config.php';
try {
    $dbh = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $mods = [
        ['team_management', 'Team Management', 'fas fa-sitemap',      '/admin/team_management'],
        ['tasks',           'Tasks',           'fas fa-tasks',        '/admin/tasks'],
    ];
    $st = $dbh->prepare("INSERT IGNORE INTO admin_modules (module_key, module_name, icon, route) VALUES(?,?,?,?)");
    foreach($mods as $m) { $st->execute($m); }
    echo "Done - modules registered.<br>";
    
    // List current modules
    $rows = $dbh->query("SELECT * FROM admin_modules ORDER BY id")->fetchAll(PDO::FETCH_OBJ);
    foreach($rows as $r) { echo "✔ " . $r->module_key . "<br>"; }
} catch(PDOException $e) { echo "Error: " . $e->getMessage(); }
?>
