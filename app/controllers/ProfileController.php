<?php
class ProfileController {
    public function index() {
        $auth = new Auth();
        $user = $auth->getCurrentUser();
        
        $current_page = 'profile';
        $page_title = 'My Profile';
        
        $breadcrumbs = [
            ['text' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
            ['text' => 'Profile', 'url' => '/profile', 'active' => true]
        ];
        
        ob_start();
        include '../app/views/profile/index.php';
        $content = ob_get_clean();
        
        include '../app/views/layout/base.php';
    }
}
