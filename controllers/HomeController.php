<?php

namespace app\controllers;

use app\core\Controller;
use app\models\produit;

class HomeController extends Controller {
    
    function index()
    {
        $produits= new produit();

        $this->view->render("frontoffice", ["produits"=>$produits->all()]);
    }
    function show(){
        
        $produit = new produit();
        
        

        $this->view->render("product-detail",["prodact"=>$produit->find((int) $_GET["id"])]);

    }
}