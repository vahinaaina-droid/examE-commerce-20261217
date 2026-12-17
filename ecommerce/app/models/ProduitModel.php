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
        $sql = "SELECT * FROM produit";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSingleProduit($id) {
        $sql = "SELECT * FROM produit WHERE id = $id";
        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }
}