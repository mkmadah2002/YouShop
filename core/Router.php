<?php
namespace app\core;
class Router{
    private array $routs = [];
    private Request $request ;

    public function __construct()
    {
        $this->request = new Request(); 
    }

    public function get( string $path, callable|array $callback )
    {
        $this->routs["GET"][$path] = $callback;
         
    }
    public function post(string $path, callable|array $callback){
        $this->routs["POST"][$path] = $callback;
    }

    public function resolve (){
       
        $url = trim(preg_replace('/\?.*/','',$this->request->getpath()));
        $method = $this->request->getmethod();
        $callback =  $this->routs[$method][$url];
        if(is_array($callback)){
            $class = new $callback[0];
            $callback = $callback[1];
            call_user_func([$class,$callback]);
        }else{
            call_user_func($callback);
        }

    }

}