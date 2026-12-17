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

    public function modifierTaux($idC, $tauxMin, $tauxMax)
    {
        $sql = "";
        // return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

}