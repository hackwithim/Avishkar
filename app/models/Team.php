<?php
class Team {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getTeamMembers() {
        $this->db->query('SELECT * FROM team_members ORDER BY FIELD(role, "Faculty Coordinator", "Team Lead", "Co-Lead", "Member"), display_order ASC');
        return $this->db->resultSet();
    }
}
