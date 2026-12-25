<?php
namespace app\controllers;
use app\core\Controller;
use app\models\categorie;
use app\models\produit;
use app\models\tag;

class AdminController extends Controller{
    public function index(){
    
        $produits = new produit();
        $this->view->render("backoffice", ["produits" =>$produits->all()] ,"backoffice-layout");
    }

    public function addproduits(){
        $cat = new categorie();
        $tags = new tag();

        $this->view->render(view:"form", prams:["categories"=>$cat->all(),"tags"=>$tags->all()], layoutname:"backoffice-layout");

    }
    public function create(){
        var_dump($_POST);
    }


    public function validateform($arr)
    { 
        $erorrs =[];  
        if(trim($arr["name"])==""|| strlen(trim($arr["name"]))<5)
        {
         $erorrs["name"] = "this should be filld and should have more then 5 characters";
        }
        if(trim($arr["prix"])==""|| ((float) strlen(trim($arr["prix"]))) >0  ){
         $erorrs["name"] = "this should be filld and should have more a strictly positf number";
        }
        if(trim($arr[""])==""|| ){

        }

    }
}