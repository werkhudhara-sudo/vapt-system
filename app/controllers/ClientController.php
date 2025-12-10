<?php
class ClientController {
    public function index() {
        $auth = new Auth();
        $user = $auth->getCurrentUser();
        
        $current_page = 'clients';
        $page_title = 'Clients';
        $action_button = '<a href="/clients/create" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Client</a>';
        
        $breadcrumbs = [
            ['text' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
            ['text' => 'Clients', 'url' => '/clients', 'active' => true]
        ];
        
        ob_start();
        include '../app/views/clients/index.php';
        $content = ob_get_clean();
        
        include '../app/views/layout/base.php';
    }
}
