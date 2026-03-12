<?php

namespace HotelManagerLyon2026\Controllers;

use HotelManagerLyon2026\Models\ChambreManager;
use HotelManagerLyon2026\Models\Chambre;

class ChambreController
{
    private ChambreManager $ChambreManager;

    public function __construct()
    {
        $this->ChambreManager = new ChambreManager();
    }

    public function indexCaller()
    {
        require VIEWS . "chambre.php";
    }

    public function createChambreCaller()
    {
        require VIEWS . "createChambre.php";
    }

    public function createChambre()
    {
        $chambre = $this->ChambreManager->postAllChambre(
            $_POST["name"],
            $_POST["description"],
            $_POST["options"],
            $_POST["prix"],
            $_POST["categorie"]
        );
    }


    public function updateChambre(int $id)
    {
        $chambre = $this->ChambreManager->postAllChambre(
            $_POST["name"],
            $_POST["description"],
            $_POST["options"],
            $_POST["prix"],
            $_POST["categorie"]
        );
    }

    public function getChambre()
    {
        $travel = $this->ChambreManager->getAllChambre();
        require VIEWS . "chambre.php";
    }

    public function deleteChambre(int $id)
    {
        $chambre = $this->ChambreManager->deleteChambre($id);
    }


     
 



}