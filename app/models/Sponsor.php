<?php
class Sponsor {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getSponsors() {
        $this->db->query('SELECT * FROM sponsors ORDER BY FIELD(tier, "Title", "Gold", "Silver", "Bronze"), created_at DESC');
        return $this->db->resultSet();
    }

    public function getTotalSponsorship() {
        $this->db->query('SELECT SUM(amount) as total FROM sponsors');
        $row = $this->db->single();
        return $row->total ? (float)$row->total : 0.00;
    }

    public function getProviderById($id) {
        $this->db->query('SELECT * FROM sponsors WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addSponsor($data) {
        $this->db->query('INSERT INTO sponsors (name, tier, amount, website_url, logo_url) VALUES(:name, :tier, :amount, :website_url, :logo_url)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':tier', $data['tier']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':website_url', $data['website_url'] ? $data['website_url'] : null);
        $this->db->bind(':logo_url', $data['logo_url'] ? $data['logo_url'] : null);
        return $this->db->execute();
    }

    public function updateSponsor($data) {
        $this->db->query('UPDATE sponsors SET name = :name, tier = :tier, amount = :amount, website_url = :website_url, logo_url = :logo_url WHERE id = :id');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':tier', $data['tier']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':website_url', $data['website_url'] ? $data['website_url'] : null);
        $this->db->bind(':logo_url', $data['logo_url'] ? $data['logo_url'] : null);
        $this->db->bind(':id', $data['id']);
        return $this->db->execute();
    }

    public function deleteSponsor($id) {
        $this->db->query('DELETE FROM sponsors WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
