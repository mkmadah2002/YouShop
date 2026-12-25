<?php

namespace app\core;

class Request{
    public function getpath()
    {
        return $_SERVER["REQUEST_URI"];
    }
    public function getmethod(){
        return $_SERVER["REQUEST_METHOD"];
    }
    public function getBody(){
        if($this->getmethod()=="GET"){
            return $_GET;
        }
        if($this->getmethod()=="GET"){
            return $_POST;
        }
    }
}