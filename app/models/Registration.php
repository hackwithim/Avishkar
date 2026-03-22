<?php
class Registration {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function registerUserForEvent($userId, $eventId, $paymentId = null, $qrcode = null) {
        $this->db->query('INSERT INTO registrations (user_id, event_id, payment_id, qrcode_hash, status) VALUES(:user_id, :event_id, :payment_id, :qrcode_hash, :status)');
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':event_id', $eventId);
        $this->db->bind(':payment_id', $paymentId);
        $this->db->bind(':qrcode_hash', $qrcode);
        $this->db->bind(':status', $paymentId ? 'confirmed' : 'pending');

        if($this->db->execute()){
            // Update seats
            $this->updateSeats($eventId);
            return true;
        } else {
            return false;
        }
    }

    private function updateSeats($eventId) {
        $this->db->query('UPDATE events SET registered_seats = registered_seats + 1 WHERE id = :id');
        $this->db->bind(':id', $eventId);
        $this->db->execute();
    }

    public function getUserRegistrations($userId) {
        $this->db->query('SELECT registrations.*, events.title, events.event_date, events.category, events.fee FROM registrations JOIN events ON registrations.event_id = events.id WHERE registrations.user_id = :user_id ORDER BY registrations.created_at DESC');
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }

    public function checkUserRegistered($userId, $eventId) {
        $this->db->query('SELECT * FROM registrations WHERE user_id = :user_id AND event_id = :event_id');
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':event_id', $eventId);
        $this->db->single();
        return $this->db->rowCount() > 0;
    }

    public function getAllRegistrations() {
        $this->db->query('SELECT registrations.*, users.name, users.email, events.title FROM registrations JOIN users ON registrations.user_id = users.id JOIN events ON registrations.event_id = events.id ORDER BY registrations.created_at DESC');
        return $this->db->resultSet();
    }

    public function getRecentRegistrations($limit = 5) {
        $this->db->query('SELECT registrations.*, users.name, users.email, events.title FROM registrations JOIN users ON registrations.user_id = users.id JOIN events ON registrations.event_id = events.id ORDER BY registrations.created_at DESC LIMIT :limit');
        $this->db->bind(':limit', $limit);
        return $this->db->resultSet();
    }

    public function getRegistrationById($id) {
        $this->db->query('SELECT registrations.*, users.name, users.email, users.phone, events.title, events.event_date, events.event_time, events.venue, events.category FROM registrations JOIN users ON registrations.user_id = users.id JOIN events ON registrations.event_id = events.id WHERE registrations.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getFilteredRegistrations($eventId = 0, $status = '', $search = '') {
        $sql = 'SELECT registrations.*, users.name, users.email, events.title, events.category 
                FROM registrations 
                JOIN users ON registrations.user_id = users.id 
                JOIN events ON registrations.event_id = events.id 
                WHERE 1=1';
        if($eventId > 0) { $sql .= ' AND registrations.event_id = :event_id'; }
        if(!empty($status)) { $sql .= ' AND registrations.status = :status'; }
        if(!empty($search)) { $sql .= ' AND (users.name LIKE :search OR users.email LIKE :search OR events.title LIKE :search)'; }
        $sql .= ' ORDER BY registrations.created_at DESC';

        $this->db->query($sql);
        if($eventId > 0)    { $this->db->bind(':event_id', $eventId); }
        if(!empty($status)) { $this->db->bind(':status', $status); }
        if(!empty($search)) { $this->db->bind(':search', '%'.$search.'%'); }
        return $this->db->resultSet();
    }

    public function getRegistrationStats() {
        $stats = [
            'total'     => 0,
            'confirmed' => 0,
            'pending'   => 0,
            'cancelled' => 0,
            'revenue'   => 0
        ];

        $this->db->query('SELECT status, COUNT(*) as count FROM registrations GROUP BY status');
        $rows = $this->db->resultSet();
        foreach($rows as $r) {
            if($r->status === 'confirmed') $stats['confirmed'] = $r->count;
            if($r->status === 'pending')   $stats['pending']   = $r->count;
            if($r->status === 'cancelled') $stats['cancelled'] = $r->count;
            $stats['total'] += $r->count;
        }

        // Calculate theoretical revenue
        $this->db->query('SELECT SUM(e.fee) as total FROM registrations r JOIN events e ON r.event_id = e.id WHERE r.status = "confirmed"');
        $revRow = $this->db->single();
        if($revRow) {
            $stats['revenue'] = $revRow->total ?? 0;
        }

        return $stats;
    }

    public function updateRegistrationStatus($id, $status) {
        $this->db->query('UPDATE registrations SET status = :status WHERE id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function deleteRegistration($id) {
        $this->db->query('DELETE FROM registrations WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
