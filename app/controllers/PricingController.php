<?php
class PricingController {
    public function index() {
        $auth = new Auth();
        
        // Check if user has permission
        if (!$auth->hasRole('admin') && !$auth->hasRole('sales_manager')) {
            Helper::showError('Access denied', 403);
            return;
        }
        
        $current_page = 'pricing';
        $page_title = 'Pricing Configuration';
        
        $breadcrumbs = [
            ['text' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
            ['text' => 'Pricing Configuration', 'url' => '/pricing', 'active' => true]
        ];
        
        ob_start();
        include '../app/views/pricing/index.php';
        $content = ob_get_clean();
        
        include '../app/views/layout/base.php';
    }
}
