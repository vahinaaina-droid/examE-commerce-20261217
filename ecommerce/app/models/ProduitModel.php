<?php

namespace app\models;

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

    public function getSingleProduit($id)
    {
        $sql = "SELECT * FROM produit WHERE id= ?";
        $res = $this->db->prepare($sql);
        $res->execute([$id]);

        return $res->fetch(PDO::FETCH_ASSOC);
    }

    public function getProduitsCategorie($id_categorie)
    {
        $sql = "SELECT * FROM produit WHERE id_categorie= ?";
        $res = $this->db->prepare($sql);
        $res->execute([$id_categorie]);

        return $res->fetchAll(PDO::FETCH_ASSOC);
    }
}