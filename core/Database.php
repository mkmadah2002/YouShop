<?php
namespace app\core;

use PDO;

class Database {

    public PDO $pdo;

    public function __construct(string $dsn, string $userName, string $password)
    {
        $this->pdo = new PDO($dsn,$userName,$password);
    }

    public function all(string $tableName)
    {
        $stm =  $this->pdo->query("SELECT * from $tableName");
        return $stm->fetchAll(PDO::FETCH_ASSOC);
 
    }

    public function find(string $tableName, int $id)
    {
       $stm = $this->pdo->query("SELECT * from $tableName where id = $id");

       return $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function create( string $tableName,array $data=[])
    {
        $coloms = implode(',',array_keys($data));
        $value = "'".implode("','",array_values($data))."'";
        $sql = "INSERT INTO $tableName ($coloms) VALUE ($value) ";
        $this->pdo->query($sql);
    }

    public function query(string $sql)
    {
          $stm = $this->pdo->query($sql);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(string $tableName, int $id, array $data=[])
    {
        $coloms = [];
        
        foreach ($data as $key => $value) {
            $coloms[] = " $key = '$value' ";
        }

        $concatcol =  implode(",",$coloms);

        $sql= "UPDATE $tableName set $concatcol WHERE id = $id ";
        
        return $this->pdo->query($sql);
    }

    public function destroy( string $tableName ,int $id)
    {
        $this->pdo->query("DELETE * from $tableName where id = $id");
    }


}
