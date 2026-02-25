<?php
require_once __DIR__ . '/../core/Database.php';

class UserSubscription {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    // Create a new subscription (default status = Pending)
    public function create($data) {
        $status = $data['status'] ?? 'Pending'; // default to Pending
        $stmt = $this->conn->prepare("
            INSERT INTO user_subscriptions 
            (user_id, plan_id, start_date, expiry_date, status)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "iisss",
            $data['user_id'],
            $data['plan_id'],
            $data['start_date'],
            $data['expiry_date'],
            $status
        );
        $stmt->execute();
        return $this->conn->insert_id; // return new subscription id
    }

    // Cancel subscription (user or admin)
    public function cancel($subId, $userId = null) {
        if ($userId) {
            $stmt = $this->conn->prepare("UPDATE user_subscriptions SET status='Cancelled' WHERE id=? AND user_id=?");
            $stmt->bind_param("ii", $subId, $userId);
        } else {
            $stmt = $this->conn->prepare("UPDATE user_subscriptions SET status='Cancelled' WHERE id=?");
            $stmt->bind_param("i", $subId);
        }
        return $stmt->execute();
    }

    // Update subscription status manually
    public function updateStatus($subId, $status) {
        $stmt = $this->conn->prepare("UPDATE user_subscriptions SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $subId);
        return $stmt->execute();
    }

    // Expire subscriptions automatically if past expiry date
    public function expireSubscriptions() {
        $today = date("Y-m-d");
        $stmt = $this->conn->prepare("
            UPDATE user_subscriptions 
            SET status='Expired' 
            WHERE status='Done' AND expiry_date < ?
        ");
        $stmt->bind_param("s", $today);
        $stmt->execute();
    }

    // Check if user has active (paid) subscription for a plan
    public function hasActiveSubscription($userId, $planId) {
        $today = date("Y-m-d");
        $stmt = $this->conn->prepare("
            SELECT * FROM user_subscriptions 
            WHERE user_id=? AND plan_id=? AND status='Done' AND expiry_date >= ?
        ");
        $stmt->bind_param("iis", $userId, $planId, $today);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // Get all subscriptions for a user
    public function getByUserId($userId) {
        $today = date("Y-m-d");
        $stmt = $this->conn->prepare("
            SELECT us.*, p.name as plan_name, p.price, p.duration
            FROM user_subscriptions us
            JOIN plans p ON us.plan_id = p.id
            WHERE us.user_id=?
            ORDER BY us.expiry_date DESC
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        $subs = [];
        while ($row = $result->fetch_assoc()) {
            // Expire subscriptions automatically
            if ($row['status'] === 'Done' && $row['expiry_date'] < $today) {
                $this->updateStatus($row['id'], 'Expired');
                $row['status'] = 'Expired';
            }
            $subs[] = $row;
        }
        return $subs;
    }

    // Get single subscription by ID (for user)
    public function getById($subId, $userId) {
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

    /**
     * Helper method: Fetch all active plans along with user's subscription (if any)
     * This replaces fetching in the view
     */
    public function getPlansWithSubscriptions($userId) {
        require_once __DIR__ . '/Plan.php';
        $planModel = new Plan();
        $plans = $planModel->getAllActivePlans();

        $userSubs = $this->getByUserId($userId);

        $subscriptions = [];
        foreach ($userSubs as $sub) {
            $subscriptions[$sub['plan_id']] = $sub;
        }

        return ['plans' => $plans, 'subscriptions' => $subscriptions];
    }
}
?>