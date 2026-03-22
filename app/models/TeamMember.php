<?php
class TeamMember {
    private $db;

    public function __construct() { $this->db = new Database; }

    // ── Roles ─────────────────────────────────────────────────────────
    public function getAllRoles() {
        $this->db->query('SELECT * FROM team_roles ORDER BY tier ASC, role_name ASC');
        return $this->db->resultSet();
    }

    // Roles that a given tier can assign (tiers >= $myTier)
    public function getRolesAboveTier($myTier) {
        if($myTier == 1) { // Super Admin can see EVERYTHING below them
            $this->db->query('SELECT * FROM team_roles WHERE tier > 1 AND tier <= 5 ORDER BY tier ASC, role_name ASC');
        } else {
            // Tiers >= myTier (can assign people to their own tier level or below)
            $this->db->query('SELECT * FROM team_roles WHERE tier >= :tier ORDER BY tier ASC, role_name ASC');
            $this->db->bind(':tier', $myTier);
        }
        return $this->db->resultSet();
    }

    public function getRoleByKey($key) {
        $this->db->query('SELECT * FROM team_roles WHERE role_key = :key');
        $this->db->bind(':key', $key);
        return $this->db->single();
    }

    public function getRoleById($id) {
        $this->db->query('SELECT * FROM team_roles WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // ── Members ───────────────────────────────────────────────────────
    public function getAllMembers() {
        $this->db->query('
            SELECT tm.*, tr.role_name, tr.tier, tr.color, tr.icon,
                   d.name AS dept_name,
                   parent.name AS reports_to_name,
                   tr.role_key
            FROM team_members tm
            JOIN team_roles tr ON tm.role_id = tr.id
            LEFT JOIN departments d ON tm.department_id = d.id
            LEFT JOIN team_members parent ON tm.reports_to = parent.id
            ORDER BY tr.tier ASC, tm.name ASC
        ');
        return $this->db->resultSet();
    }

    public function getMembersByTier($tier) {
        $this->db->query('
            SELECT tm.*, tr.role_name, tr.tier, tr.color, tr.icon, tr.role_key, d.name AS dept_name
            FROM team_members tm
            JOIN team_roles tr ON tm.role_id = tr.id
            LEFT JOIN departments d ON tm.department_id = d.id
            WHERE tr.tier = :tier AND tm.is_active = 1
            ORDER BY tm.name ASC
        ');
        $this->db->bind(':tier', $tier);
        return $this->db->resultSet();
    }

    public function getMembersByDept($deptId) {
        $this->db->query('
            SELECT tm.*, tr.role_name, tr.tier, tr.color, tr.icon, tr.role_key
            FROM team_members tm
            JOIN team_roles tr ON tm.role_id = tr.id
            WHERE tm.department_id = :dept_id AND tm.is_active = 1
            ORDER BY tr.tier ASC, tm.name ASC
        ');
        $this->db->bind(':dept_id', $deptId);
        return $this->db->resultSet();
    }

    public function getMemberById($id) {
        $this->db->query('
            SELECT tm.*, tr.role_name, tr.tier, tr.color, tr.icon, tr.role_key,
                   d.name AS dept_name, parent.name AS reports_to_name
            FROM team_members tm
            JOIN team_roles tr ON tm.role_id = tr.id
            LEFT JOIN departments d ON tm.department_id = d.id
            LEFT JOIN team_members parent ON tm.reports_to = parent.id
            WHERE tm.id = :id
        ');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addMember($data) {
        $this->db->query('INSERT INTO team_members (user_id, role_id, department_id, reports_to, name, email, phone, joined_at)
                          VALUES(:user_id, :role_id, :dept_id, :reports_to, :name, :email, :phone, :joined_at)');
        $this->db->bind(':user_id',    $data['user_id'] ?: null);
        $this->db->bind(':role_id',    $data['role_id']);
        $this->db->bind(':dept_id',    $data['department_id'] ?: null);
        $this->db->bind(':reports_to', $data['reports_to'] ?: null);
        $this->db->bind(':name',       $data['name']);
        $this->db->bind(':email',      $data['email']);
        $this->db->bind(':phone',      $data['phone']);
        $this->db->bind(':joined_at',  $data['joined_at'] ?: null);
        return $this->db->execute();
    }

    public function updateMember($data) {
        $this->db->query('UPDATE team_members SET role_id=:role_id, department_id=:dept_id, reports_to=:reports_to,
                          name=:name, email=:email, phone=:phone, is_active=:is_active WHERE id=:id');
        $this->db->bind(':role_id',    $data['role_id']);
        $this->db->bind(':dept_id',    $data['department_id'] ?: null);
        $this->db->bind(':reports_to', $data['reports_to'] ?: null);
        $this->db->bind(':name',       $data['name']);
        $this->db->bind(':email',      $data['email']);
        $this->db->bind(':phone',      $data['phone']);
        $this->db->bind(':is_active',  $data['is_active']);
        $this->db->bind(':id',         $data['id']);
        return $this->db->execute();
    }

    public function deleteMember($id) {
        $this->db->query('DELETE FROM team_members WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function countByTier() {
        $this->db->query('SELECT tr.tier, COUNT(tm.id) AS cnt FROM team_members tm
                          JOIN team_roles tr ON tm.role_id = tr.id
                          WHERE tm.is_active = 1 GROUP BY tr.tier');
        $rows = $this->db->resultSet();
        $map = [];
        foreach($rows as $r) { $map[$r->tier] = $r->cnt; }
        return $map;
    }

    public function getLastInsertId() {
        return $this->db->lastInsertId();
    }
}
