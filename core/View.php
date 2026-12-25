<?php 
namespace app\core;
class View {

    public function render(string $view, array $prams = [] ,string $layoutname="main")
    {
        $layout = $this->layoutRender($layoutname);
        $view = $this->renderview($view, $prams);
        echo str_replace("{{contant}}",$view,$layout);
    }

    protected function layoutRender(string $layout){
        ob_start();
        require_once __DIR__."/../views/layout/$layout.php";
        return ob_get_clean();
    }

    protected function renderview(string $view, array $prams){
        foreach ($prams as $key => $value) {
            $$key = $value;
        }
    ob_start();
        require_once __DIR__."/../views/$view.php";
        return ob_get_clean();
    }
}