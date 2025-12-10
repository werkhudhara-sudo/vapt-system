<?php
class ProposalModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAllProposals($userId = null, $role = null) {
        try {
            $conn = $this->db->getConnection();
            
            $sql = "SELECT p.*, c.company_name, c.contact_person 
                    FROM proposals p 
                    LEFT JOIN clients c ON p.client_id = c.id 
                    WHERE 1=1";
            
            // Simple implementation - return empty array if table doesn't exist
            $result = $conn->query($sql);
            
            if ($result) {
                return $result->fetch_all(MYSQLI_ASSOC);
            }
        } catch (Exception $e) {
            error_log("ProposalModel getAllProposals error: " . $e->getMessage());
        }
        
        return [];
    }
    
    public function getDashboardStats($userId = null, $role = null) {
        $stats = [
            'total_proposals' => 0,
            'proposals_sent' => 0,
            'proposals_won' => 0,
            'proposals_lost' => 0,
            'total_revenue' => 0,
            'pending_review' => 0,
            'pending_approval' => 0
        ];
        
        try {
            $conn = $this->db->getConnection();
            
            $sql = "SELECT 
                        COUNT(*) as total_proposals,
                        SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as proposals_sent,
                        SUM(CASE WHEN status = 'won' THEN 1 ELSE 0 END) as proposals_won,
                        SUM(CASE WHEN status = 'lost' THEN 1 ELSE 0 END) as proposals_lost,
                        SUM(CASE WHEN status = 'won' THEN total_amount ELSE 0 END) as total_revenue,
                        SUM(CASE WHEN status = 'reviewed' THEN 1 ELSE 0 END) as pending_review,
                        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as pending_approval
                    FROM proposals";
            
            $result = $conn->query($sql);
            if ($result && $row = $result->fetch_assoc()) {
                $stats = array_merge($stats, $row);
            }
        } catch (Exception $e) {
            error_log("ProposalModel getDashboardStats error: " . $e->getMessage());
        }
        
        return $stats;
    }
}
