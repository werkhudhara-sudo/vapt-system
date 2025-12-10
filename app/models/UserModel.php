<?php
class UserModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAllUsers($role = null) {
        $sql = "SELECT u.*, COUNT(p.id) as proposal_count 
                FROM users u 
                LEFT JOIN proposals p ON u.id = p.created_by 
                WHERE u.is_active = 1";
        
        if ($role) {
            $sql .= " AND u.role = ?";
        }
        
        $sql .= " GROUP BY u.id ORDER BY u.created_at DESC";
        
        $stmt = $role ? $this->db->query($sql, [$role]) : $this->db->query($sql);
        
        if ($stmt) {
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        
        return [];
    }
    
    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = ? AND is_active = 1";
        $stmt = $this->db->query($sql, [$id]);
        
        if ($stmt) {
            return $stmt->get_result()->fetch_assoc();
        }
        
        return null;
    }
    
    public function createUser($data) {
        $sql = "INSERT INTO users (username, email, password_hash, full_name, role, phone) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
        
        return $this->db->query($sql, [
            $data['username'],
            $data['email'],
            $passwordHash,
            $data['full_name'],
            $data['role'],
            $data['phone'] ?? null
        ]);
    }
    
    public function updateUser($id, $data) {
        $sql = "UPDATE users SET email = ?, full_name = ?, phone = ?";
        $params = [$data['email'], $data['full_name'], $data['phone'] ?? null];
        
        if (!empty($data['password'])) {
            $sql .= ", password_hash = ?";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        if (isset($data['profile_picture'])) {
            $sql .= ", profile_picture = ?";
            $params[] = $data['profile_picture'];
        }
        
        if (isset($data['role']) && isset($data['can_change_role'])) {
            $sql .= ", role = ?";
            $params[] = $data['role'];
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        return $this->db->query($sql, $params);
    }
    
    public function deleteUser($id) {
        $sql = "UPDATE users SET is_active = 0 WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
    
    public function getSalesPerformance($userId, $startDate = null, $endDate = null) {
        $sql = "SELECT 
                    COUNT(*) as total_proposals,
                    SUM(CASE WHEN status = 'won' THEN 1 ELSE 0 END) as won_proposals,
                    SUM(CASE WHEN status = 'lost' THEN 1 ELSE 0 END) as lost_proposals,
                    SUM(CASE WHEN status = 'won' THEN total_amount ELSE 0 END) as total_revenue
                FROM proposals 
                WHERE created_by = ?";
        
        $params = [$userId];
        
        if ($startDate && $endDate) {
            $sql .= " AND created_at BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }
        
        $stmt = $this->db->query($sql, $params);
        
        if ($stmt) {
            return $stmt->get_result()->fetch_assoc();
        }
        
        return ['total_proposals' => 0, 'won_proposals' => 0, 'lost_proposals' => 0, 'total_revenue' => 0];
    }
    
    public function getTeamPerformance($managerId) {
        // Get team members under this manager
        $sql = "SELECT id, full_name, role FROM users 
                WHERE (role = 'sales_rep' OR role = 'sales_lead') 
                AND is_active = 1";
        
        $stmt = $this->db->query($sql);
        $teamMembers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        
        $teamPerformance = [];
        
        foreach ($teamMembers as $member) {
            $performance = $this->getSalesPerformance($member['id']);
            $teamPerformance[] = array_merge($member, $performance);
        }
        
        return $teamPerformance;
    }
}
