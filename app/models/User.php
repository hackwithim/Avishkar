<?php
class User {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Register user
    public function register($data) {
        $this->db->query('INSERT INTO users (name, email, phone, password, auth_provider, profile_pic) VALUES(:name, :email, :phone, :password, :auth_provider, :profile_pic)');
        // Bind values
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':auth_provider', isset($data['auth_provider']) ? $data['auth_provider'] : 'manual');
        $this->db->bind(':profile_pic', isset($data['profile_pic']) ? $data['profile_pic'] : null);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Login user
    public function login($email, $password) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if ($row) {
            $hashed_password = $row->password;
            if(password_verify($password, $hashed_password)){
                return $row;
            } else {
                return false;
            }
        }
        return false;
    }

    // Find user by email
    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        // Check row
        if($this->db->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    // Get user by email to retrieve row data
    public function getUserByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        return $row;
    }

    // Update user profile
    public function updateProfile($data) {
        $this->db->query('UPDATE users SET name = :name, phone = :phone WHERE id = :id');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':id', $data['id']);

        if($this->db->execute()){
            // Update session variables
            $_SESSION['user_name'] = $data['name'];
            return true;
        } else {
            return false;
        }
    }

    // Update user profile picture
    public function updateProfilePic($userId, $filePath) {
        $this->db->query('UPDATE users SET profile_pic = :profile_pic WHERE id = :id');
        $this->db->bind(':profile_pic', $filePath);
        $this->db->bind(':id', $userId);

        return $this->db->execute();
    }

    // Get all users (EXCLUDES admins)
    public function getUsers() {
        $this->db->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    // Get all admins (non-super)
    public function getAdmins() {
        $this->db->query("SELECT * FROM users WHERE role IN ('admin') ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    // Get admins with team tier strictly ABOVE $myTier (manageable by caller)
    public function getAdminsAboveTier($myTier) {
        if($myTier == 1) {
            // Super admin sees all non-super admins
            return $this->getAdmins();
        }
        // Join to team_members to filter by tier
        $this->db->query("
            SELECT u.*, COALESCE(tr.tier, 5) AS team_tier, tr.role_name, tr.color
            FROM users u
            LEFT JOIN team_members tm ON tm.user_id = u.id AND tm.is_active = 1
            LEFT JOIN team_roles tr   ON tm.role_id  = tr.id
            WHERE u.role = 'admin'
            AND COALESCE(tr.tier, 5) >= :myTier
            ORDER BY COALESCE(tr.tier, 5) ASC, u.name ASC
        ");
        $this->db->bind(':myTier', $myTier);
        return $this->db->resultSet();
    }

    // Get the team tier for a given user (used for permission checks)
    public function getUserTier($userId) {
        $this->db->query("
            SELECT COALESCE(tr.tier, 5) AS tier
            FROM users u
            LEFT JOIN team_members tm ON tm.user_id = u.id AND tm.is_active = 1
            LEFT JOIN team_roles tr   ON tm.role_id  = tr.id
            WHERE u.id = :id
            LIMIT 1
        ");
        $this->db->bind(':id', $userId);
        $row = $this->db->single();
        return $row ? (int)$row->tier : 5;
    }

    // Set a user's role
    public function setRole($userId, $role) {
        $this->db->query('UPDATE users SET role = :role WHERE id = :id');
        $this->db->bind(':role', $role);
        $this->db->bind(':id', $userId);
        return $this->db->execute();
    }

    // Delete user
    public function deleteUser($id) {
        $this->db->query('DELETE FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Toggle user active status (requires is_active column - skip if not present)
    public function toggleUserStatus($id) {
        $this->db->query('UPDATE users SET is_active = NOT is_active WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
