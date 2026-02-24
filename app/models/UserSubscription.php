<?php
require_once __DIR__ . '/../core/Database.php';

class UserSubscription {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    public function create($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO user_subscriptions 
            (user_id, plan_id, start_date, expiry_date) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiss", $data['user_id'], $data['plan_id'], $data['start_date'], $data['expiry_date']);
        return $stmt->execute();
    }

    public function hasActiveSubscription($userId, $planId) {
        $today = date("Y-m-d");
        $stmt = $this->conn->prepare("
            SELECT * FROM user_subscriptions 
            WHERE user_id=? AND plan_id=? AND status='Active' AND expiry_date >= ?
        ");
        $stmt->bind_param("iis", $userId, $planId, $today);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function getByUserId($userId) {
        $today = date("Y-m-d");
        $stmt = $this->conn->prepare("
            SELECT us.*, p.name as plan_name, p.price, p.duration, us.status, us.expiry_date
            FROM user_subscriptions us
            JOIN plans p ON us.plan_id = p.id
            WHERE us.user_id=?
            ORDER BY us.expiry_date DESC
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $subs = [];
        while($row = $result->fetch_assoc()){
            if($row['status'] === 'Active' && $row['expiry_date'] < $today){
                $this->updateStatus($row['id'], 'Expired');
                $row['status'] = 'Expired';
            }
            $subs[] = $row;
        }
        return $subs;
    }

    // ✅ New method
    public function getById($subId, $userId){
        $stmt = $this->conn->prepare("
            SELECT us.*, p.name as plan_name, p.price, p.duration
            FROM user_subscriptions us
            JOIN plans p ON us.plan_id = p.id
            WHERE us.id=? AND us.user_id=?
        ");
        $stmt->bind_param("ii", $subId, $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function cancel($subId, $userId) {
        $stmt = $this->conn->prepare("UPDATE user_subscriptions SET status='Cancelled' WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $subId, $userId);
        return $stmt->execute();
    }

    private function updateStatus($subId, $status) {
        $stmt = $this->conn->prepare("UPDATE user_subscriptions SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $subId);
        $stmt->execute();
    }
}
?>