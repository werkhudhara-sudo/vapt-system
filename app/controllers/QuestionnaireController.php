<?php
class QuestionnaireController {
    public function index() {
        $current_page = 'questionnaire';
        $page_title = 'Questionnaire Submissions';
        
        $breadcrumbs = [
            ['text' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
            ['text' => 'Questionnaire', 'url' => '/questionnaire', 'active' => true]
        ];
        
        ob_start();
        include '../app/views/questionnaire/index.php';
        $content = ob_get_clean();
        
        include '../app/views/layout/base.php';
    }
}
