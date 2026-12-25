<?php
namespace app\core; 
class Session{
    public function __construct()
    {
        session_start();
    }
    public function setSession(string $name, mixed $value){
        $_SESSION[$name] = $value;
    }
    public function getSession(string $name){
        if(isset($_SESSION[$name])){
            return $_SESSION[$name] ;
        }
        
    }
}