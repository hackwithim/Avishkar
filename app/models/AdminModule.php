<?php
class AdminModule {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Get all modules (adds dashboard always)
    public function getAllModules() {
        $this->db->query('SELECT * FROM admin_modules ORDER BY id ASC');
        return $this->db->resultSet();
    }

    // Get modules for a specific admin user
    public function getUserModules($userId) {
        $this->db->query('
            SELECT admin_modules.* 
            FROM admin_modules
            JOIN admin_permissions ON admin_modules.id = admin_permissions.module_id
            WHERE admin_permissions.user_id = :user_id
            ORDER BY admin_modules.id ASC
        ');
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }

    // Check if user has module access
    public function hasAccess($userId, $moduleKey) {
        $this->db->query('
            SELECT 1 FROM admin_permissions
            JOIN admin_modules ON admin_modules.id = admin_permissions.module_id
            WHERE admin_permissions.user_id = :user_id AND admin_modules.module_key = :module_key
        ');
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':module_key', $moduleKey);
        $this->db->single();
        return $this->db->rowCount() > 0;
    }

    // Set permissions for a user (replace all)
    public function setUserPermissions($userId, $moduleIds) {
        $this->db->query('DELETE FROM admin_permissions WHERE user_id = :user_id');
        $this->db->bind(':user_id', $userId);
        $this->db->execute();

        foreach($moduleIds as $moduleId) {
            $this->db->query('INSERT IGNORE INTO admin_permissions (user_id, module_id) VALUES(:user_id, :module_id)');
            $this->db->bind(':user_id',   $userId);
            $this->db->bind(':module_id', $moduleId);
            $this->db->execute();
        }
        return true;
    }

    // Grant ALL modules to a user
    public function grantAllToUser($userId) {
        $allMods = $this->getAllModules();
        $ids = array_map(fn($m) => $m->id, $allMods);
        $this->setUserPermissions($userId, $ids);
    }

    // Grant specific modules by key names
    public function grantModulesByKeys($userId, $keys) {
        $this->db->query('DELETE FROM admin_permissions WHERE user_id = :user_id');
        $this->db->bind(':user_id', $userId);
        $this->db->execute();

        foreach($keys as $key) {
            $this->db->query('INSERT IGNORE INTO admin_permissions (user_id, module_id)
                              SELECT :user_id, id FROM admin_modules WHERE module_key = :key');
            $this->db->bind(':user_id', $userId);
            $this->db->bind(':key',     $key);
            $this->db->execute();
        }
        return true;
    }

    // Get assigned module IDs for a user
    public function getUserModuleIds($userId) {
        $this->db->query('SELECT module_id FROM admin_permissions WHERE user_id = :user_id');
        $this->db->bind(':user_id', $userId);
        $rows = $this->db->resultSet();
        return array_map(fn($r) => $r->module_id, $rows);
    }
}
