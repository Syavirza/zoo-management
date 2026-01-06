<?php
class Controller {
    
    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }
    
    public function view($view, $data = []) {
        // Extract data menjadi variabel
        extract($data);
        
        // Include template
        require_once '../app/views/templates/header.php';
        require_once '../app/views/' . $view . '.php';
        require_once '../app/views/templates/footer.php';
    }
}
?>