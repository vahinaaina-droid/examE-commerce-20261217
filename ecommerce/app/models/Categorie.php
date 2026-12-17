<?php

namespace app\models;

use PDO;

class Categorie
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function liste_categories()
    {
        $sql = "SELECT * FROM categorie";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSingleProduit($id)
    {
        $sql = "SELECT * FROM produit WHERE id= ?";
        $res = $this->db->prepare($sql);
        $res->execute([$id]);

        return $res->fetch(PDO::FETCH_ASSOC);
    }
    
}