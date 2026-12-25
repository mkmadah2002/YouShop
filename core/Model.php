<?php
namespace app\core;
class Model {
    protected string $tableName;
    protected Database $db;
    
     public function __construct()
    {
        $this->db = new Database("mysql:host=localhost;dbname=YouShoup","root",'');
    }
    
    public  function all()
    {     
        return $this->db->all($this->tableName);
    }

    public  function find(int $id)
    {
        return $this->db->find($this->tableName,$id);
    }

    public function create(array $data=[])
    {
        return $this->db->create($this->tableName,$data);

    }

    public function update(int $id, array $data=[])
    {
        return $this->db->update($this->tableName,$id,$data);

    }

    public function destroy(int $id)
    {
        return $this->db->destroy($this->tableName,$id);
    }

     


}