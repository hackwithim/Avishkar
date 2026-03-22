<?php
class Task {
    private $db;

    public function __construct() { $this->db = new Database; }

    // ── Tasks ─────────────────────────────────────────────────────────
    public function getAllTasks() {
        $this->db->query('
            SELECT t.*, tm.name AS assignee_name, tr.role_name, tr.color, tr.tier,
                   u.name AS assigned_by_name
            FROM tasks t
            JOIN team_members tm ON t.assigned_to = tm.id
            JOIN team_roles tr ON tm.role_id = tr.id
            JOIN users u ON t.assigned_by = u.id
            ORDER BY FIELD(t.priority,"urgent","high","medium","low"), t.due_date ASC
        ');
        return $this->db->resultSet();
    }

    public function getFilteredTasks($status = '', $priority = '', $assigneeId = 0) {
        $sql = '
            SELECT t.*, tm.name AS assignee_name, tr.role_name, tr.color,
                   u.name AS assigned_by_name
            FROM tasks t
            JOIN team_members tm ON t.assigned_to = tm.id
            JOIN team_roles tr ON tm.role_id = tr.id
            JOIN users u ON t.assigned_by = u.id
            WHERE 1=1
        ';
        if($status)     { $sql .= ' AND t.status = :status'; }
        if($priority)   { $sql .= ' AND t.priority = :priority'; }
        if($assigneeId) { $sql .= ' AND t.assigned_to = :assignee_id'; }
        $sql .= ' ORDER BY FIELD(t.priority,"urgent","high","medium","low"), t.due_date ASC';

        $this->db->query($sql);
        if($status)     { $this->db->bind(':status', $status); }
        if($priority)   { $this->db->bind(':priority', $priority); }
        if($assigneeId) { $this->db->bind(':assignee_id', $assigneeId); }
        return $this->db->resultSet();
    }

    public function getTaskById($id) {
        $this->db->query('
            SELECT t.*, tm.name AS assignee_name, tr.role_name, tr.color, tr.icon,
                   d.name AS dept_name, u.name AS assigned_by_name
            FROM tasks t
            JOIN team_members tm ON t.assigned_to = tm.id
            JOIN team_roles tr ON tm.role_id = tr.id
            LEFT JOIN departments d ON tm.department_id = d.id
            JOIN users u ON t.assigned_by = u.id
            WHERE t.id = :id
        ');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addTask($data) {
        $this->db->query('INSERT INTO tasks (title, description, assigned_to, assigned_by, priority, status, due_date)
                          VALUES(:title, :desc, :assigned_to, :assigned_by, :priority, :status, :due_date)');
        $this->db->bind(':title',       $data['title']);
        $this->db->bind(':desc',        $data['description']);
        $this->db->bind(':assigned_to', $data['assigned_to']);
        $this->db->bind(':assigned_by', $data['assigned_by']);
        $this->db->bind(':priority',    $data['priority']);
        $this->db->bind(':status',      $data['status'] ?? 'pending');
        $this->db->bind(':due_date',    $data['due_date'] ?: null);
        return $this->db->execute();
    }

    public function updateStatus($taskId, $status) {
        $this->db->query('UPDATE tasks SET status = :status WHERE id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id',     $taskId);
        return $this->db->execute();
    }

    public function deleteTask($id) {
        $this->db->query('DELETE FROM tasks WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function countByStatus() {
        $this->db->query('SELECT status, COUNT(*) AS cnt FROM tasks GROUP BY status');
        $rows = $this->db->resultSet();
        $map = ['pending'=>0,'in_progress'=>0,'completed'=>0,'cancelled'=>0];
        foreach($rows as $r) { $map[$r->status] = $r->cnt; }
        return $map;
    }

    // ── Followups ─────────────────────────────────────────────────────
    public function getFollowups($taskId) {
        $this->db->query('
            SELECT tf.*, u.name AS updater_name
            FROM task_followups tf
            JOIN users u ON tf.updated_by = u.id
            WHERE tf.task_id = :task_id
            ORDER BY tf.created_at DESC
        ');
        $this->db->bind(':task_id', $taskId);
        return $this->db->resultSet();
    }

    public function addFollowup($taskId, $userId, $note, $statusChange = null) {
        $this->db->query('INSERT INTO task_followups (task_id, updated_by, note, status_change)
                          VALUES(:task_id, :updated_by, :note, :status_change)');
        $this->db->bind(':task_id',      $taskId);
        $this->db->bind(':updated_by',   $userId);
        $this->db->bind(':note',         $note);
        $this->db->bind(':status_change',$statusChange);
        return $this->db->execute();
    }
}
