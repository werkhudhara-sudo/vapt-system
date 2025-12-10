<?php
class ProposalController {
    public function index() {
        $auth = new Auth();
        $user = $auth->getCurrentUser();
        
        $model = new ProposalModel();
        $proposals = $model->getAllProposals($user['id'], $user['role']);
        
        // Prepare view data
        $current_page = 'proposals';
        $page_title = 'Proposals';
        $action_button = '<a href="/proposals/create" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Create Proposal</a>';
        
        $breadcrumbs = [
            ['text' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
            ['text' => 'Proposals', 'url' => '/proposals', 'active' => true]
        ];
        
        ob_start();
        include '../app/views/proposals/index.php';
        $content = ob_get_clean();
        
        include '../app/views/layout/base.php';
    }
    
    public function create() {
        $current_page = 'proposals';
        $page_title = 'Create Proposal';
        
        $breadcrumbs = [
            ['text' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
            ['text' => 'Proposals', 'url' => '/proposals', 'active' => false],
            ['text' => 'Create', 'url' => '/proposals/create', 'active' => true]
        ];
        
        ob_start();
        include '../app/views/proposals/create.php';
        $content = ob_get_clean();
        
        include '../app/views/layout/base.php';
    }
    
    public function view($id) {
        $model = new ProposalModel();
        $proposal = $model->getProposalById($id);
        
        if (!$proposal) {
            Helper::showError('Proposal not found', 404);
            return;
        }
        
        $current_page = 'proposals';
        $page_title = 'View Proposal: ' . $proposal['proposal_number'];
        
        $breadcrumbs = [
            ['text' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
            ['text' => 'Proposals', 'url' => '/proposals', 'active' => false],
            ['text' => 'View', 'url' => '/proposals/view/' . $id, 'active' => true]
        ];
        
        ob_start();
        include '../app/views/proposals/view.php';
        $content = ob_get_clean();
        
        include '../app/views/layout/base.php';
    }
}
