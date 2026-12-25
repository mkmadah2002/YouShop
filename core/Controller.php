<?php

namespace app\core;

use app\core\View;

class Controller{
    protected view $view;
     function __construct() {
        $this->view = new View();
    }
}