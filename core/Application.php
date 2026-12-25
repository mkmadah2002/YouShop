<?php

namespace app\core;

class Application {
    public Router $router;
    public Request $request;
    public Session $session;
    public static Application $app;
    public function __construct()
    {
        $this->router = new Router();
        $this->request = new Request();
        $this->session = new Session();
        self::$app= $this;
    }

    public function run()
    {
        $this->router->resolve();
    }


}