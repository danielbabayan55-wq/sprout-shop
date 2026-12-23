<?php

class CategoryModel extends Database
{
     private \PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM categories");
        $stmt->execute();
         $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }
    
}