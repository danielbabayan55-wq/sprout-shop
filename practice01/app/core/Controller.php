<?php



class Controller
{
    public function view($viewName, $data = [])
    {
        extract($data);

        
        ob_start();
        require_once "app/views/" . $viewName . ".php";
        $content = ob_get_clean();

        require_once "app/views/layouts/header.php";
        echo $content;
        require_once "app/views/layouts/footer.php";

    }
}