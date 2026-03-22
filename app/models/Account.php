<?php
class Account {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // ── Departments ──────────────────────────────────────────────────────

    public function getAllDepartments() {
        $this->db->query('SELECT * FROM departments ORDER BY id ASC');
        return $this->db->resultSet();
    }

    // Get departments assigned to a specific admin user
    public function getDepartmentsForUser($userId) {
        $this->db->query('
            SELECT departments.* FROM departments
            JOIN admin_departments ON departments.id = admin_departments.department_id
            WHERE admin_departments.user_id = :user_id
            ORDER BY departments.id ASC
        ');
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }

    public function getDepartmentById($id) {
        $this->db->query('SELECT * FROM departments WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addDepartment($name, $description) {
        $this->db->query('INSERT INTO departments (name, description) VALUES(:name, :description)');
        $this->db->bind(':name', $name);
        $this->db->bind(':description', $description);
        return $this->db->execute();
    }

    public function deleteDepartment($id) {
        $this->db->query('DELETE FROM departments WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Assign departments to an admin
    public function setAdminDepartments($userId, $departmentIds) {
        $this->db->query('DELETE FROM admin_departments WHERE user_id = :user_id');
        $this->db->bind(':user_id', $userId);
        $this->db->execute();

        foreach($departmentIds as $deptId) {
            $this->db->query('INSERT IGNORE INTO admin_departments (user_id, department_id) VALUES(:user_id, :dept_id)');
            $this->db->bind(':user_id', $userId);
            $this->db->bind(':dept_id', $deptId);
            $this->db->execute();
        }
        return true;
    }

    public function getAdminDepartmentIds($userId) {
        $this->db->query('SELECT department_id FROM admin_departments WHERE user_id = :user_id');
        $this->db->bind(':user_id', $userId);
        $rows = $this->db->resultSet();
        return array_map(fn($r) => $r->department_id, $rows);
    }

    // ── Entries ──────────────────────────────────────────────────────────

    public function addEntry($data) {
        $this->db->query('INSERT INTO account_entries (department_id, added_by, type, amount, description, receipt_path, entry_date)
                          VALUES(:dept_id, :added_by, :type, :amount, :description, :receipt_path, :entry_date)');
        $this->db->bind(':dept_id',      $data['department_id']);
        $this->db->bind(':added_by',     $data['added_by']);
        $this->db->bind(':type',         $data['type']);
        $this->db->bind(':amount',       $data['amount']);
        $this->db->bind(':description',  $data['description']);
        $this->db->bind(':receipt_path', $data['receipt_path']);
        $this->db->bind(':entry_date',   $data['entry_date']);
        return $this->db->execute();
    }

    public function getEntriesForDepartment($deptId) {
        $this->db->query('
            SELECT account_entries.*, users.name AS added_by_name
            FROM account_entries
            JOIN users ON account_entries.added_by = users.id
            WHERE account_entries.department_id = :dept_id
            ORDER BY account_entries.entry_date DESC, account_entries.created_at DESC
        ');
        $this->db->bind(':dept_id', $deptId);
        return $this->db->resultSet();
    }

    public function getAllEntries() {
        $this->db->query('
            SELECT account_entries.*, departments.name AS dept_name, users.name AS added_by_name
            FROM account_entries
            JOIN departments ON account_entries.department_id = departments.id
            JOIN users ON account_entries.added_by = users.id
            ORDER BY account_entries.entry_date DESC, account_entries.created_at DESC
        ');
        return $this->db->resultSet();
    }

    public function getSummaryForDepartment($deptId) {
        $this->db->query('SELECT 
            SUM(CASE WHEN type="credit" THEN amount ELSE 0 END) AS total_credit,
            SUM(CASE WHEN type="debit"  THEN amount ELSE 0 END) AS total_debit
            FROM account_entries WHERE department_id = :dept_id');
        $this->db->bind(':dept_id', $deptId);
        return $this->db->single();
    }
}
