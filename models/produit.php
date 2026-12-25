<?php

namespace app\models;
use app\core\Model;


class produit extends Model {
    protected string $tableName = "produits" ;
    public function all(){
        return $this->db->query
        ("SELECT produits.*, categories.titre ,concat(tags.titre) as tags FROM produits INNER JOIN categories on produits.categorie_id = categories.id left join appartient on produits.id = appartient.produit_id left join tags on tags.id = appartient.tag_id order by produits.id;");
    }
    public function find(int $id)
    {
        return $this->db->query
        ("SELECT produits.*, categories.titre ,concat(tags.titre) as tags FROM produits INNER JOIN categories on produits.categorie_id = categories.id left join appartient on produits.id = appartient.produit_id left join tags on tags.id = appartient.tag_id where produits.id = $id order by produits.id  ; ");
    
    }
}