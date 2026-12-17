<?php

namespace App\Models;

use PDO;

class ProduitModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getProduits()
    {
        $sql = "SELECT * FROM PRODUITS";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProduit($id)
    {
        $sql = "SELECT * FROM PRODUITS WHERE id= ?";
        $res = db->execute($id);
        return $this->db->query($res)->fetchAll(PDO::FETCH_ASSOC);
    }
}