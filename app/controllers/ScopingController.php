<?php
class ScopingController {
    public function index() {
        $current_page = 'calculator';
        $page_title = 'Scoping Calculator';
        
        $breadcrumbs = [
            ['text' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
            ['text' => 'Scoping Calculator', 'url' => '/scoping-calculator', 'active' => true]
        ];
        
        ob_start();
        include '../app/views/scoping/index.php';
        $content = ob_get_clean();
        
        include '../app/views/layout/base.php';
    }
}
