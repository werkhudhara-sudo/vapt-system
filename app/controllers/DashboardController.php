<?php
class DashboardController {
    public function index() {
        $auth = new Auth();
        $user = $auth->getCurrentUser();
        
        // Simple dashboard data
        $stats = $this->getSimpleStats($user['id'], $user['role']);
        
        // Prepare view data
        $current_page = 'dashboard';
        $page_title = 'Dashboard';
        
        $breadcrumbs = [
            ['text' => 'Dashboard', 'url' => '/dashboard', 'active' => true]
        ];
        
        ob_start();
        include '../app/views/dashboard/simple.php';
        $content = ob_get_clean();
        
        include '../app/views/layout/base.php';
    }
    
    private function getSimpleStats($userId, $role) {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stats = [
            'total_proposals' => 0,
            'proposals_sent' => 0,
            'proposals_won' => 0,
            'proposals_lost' => 0,
            'total_revenue' => 0
        ];
        
        try {
            // Simple query that won't fail
            $sql = "SELECT 
                        COUNT(*) as total_proposals,
                        SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as proposals_sent,
                        SUM(CASE WHEN status = 'won' THEN 1 ELSE 0 END) as proposals_won,
                        SUM(CASE WHEN status = 'lost' THEN 1 ELSE 0 END) as proposals_lost,
                        SUM(CASE WHEN status = 'won' THEN total_amount ELSE 0 END) as total_revenue
                    FROM proposals";
            
            $result = $conn->query($sql);
            if ($result && $row = $result->fetch_assoc()) {
                $stats = array_merge($stats, $row);
            }
        } catch (Exception $e) {
            error_log("Dashboard stats error: " . $e->getMessage());
        }
        
        return $stats;
    }
}
