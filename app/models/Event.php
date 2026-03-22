<?php
class Event {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getEvents() {
        $this->db->query('SELECT * FROM events ORDER BY event_date ASC');
        return $this->db->resultSet();
    }

    public function getEventById($id) {
        $this->db->query('SELECT * FROM events WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getEventsByCategory($category) {
        $this->db->query('SELECT * FROM events WHERE category = :category ORDER BY event_date ASC');
        $this->db->bind(':category', $category);
        return $this->db->resultSet();
    }

    public function addEvent($data) {
        $this->db->query('INSERT INTO events (title, description, category, event_date, event_time, venue, fee, total_seats, image_url) VALUES(:title, :description, :category, :event_date, :event_time, :venue, :fee, :total_seats, :image_url)');
        
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':event_date', $data['event_date']);
        $this->db->bind(':event_time', $data['event_time']);
        $this->db->bind(':venue', $data['venue']);
        $this->db->bind(':fee', $data['fee']);
        $this->db->bind(':total_seats', $data['total_seats']);
        $this->db->bind(':image_url', $data['image_url']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    public function deleteEvent($id) {
        $this->db->query('DELETE FROM events WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
