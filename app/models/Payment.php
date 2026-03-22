<?php
class Payment {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function createPayment($userId, $amount, $transactionId, $gateway, $status) {
        $this->db->query('INSERT INTO payments (user_id, amount, transaction_id, gateway, status) VALUES(:user_id, :amount, :transaction_id, :gateway, :status)');
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':amount', $amount);
        $this->db->bind(':transaction_id', $transactionId);
        $this->db->bind(':gateway', $gateway);
        $this->db->bind(':status', $status);

        if($this->db->execute()){
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }

    public function getPayments() {
        $this->db->query('SELECT payments.*, users.name, users.email FROM payments JOIN users ON payments.user_id = users.id ORDER BY payments.created_at DESC');
        return $this->db->resultSet();
    }
}
