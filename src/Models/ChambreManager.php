<?php

namespace HotelManagerLyon2026\Models;

use Exception;
use HotelManagerLyon2026\Models\Chambre;

class ChambreManager
{
    private $bdd;

    // Connexion BDD
     public function __construct()
    {
        $this->bdd = new \PDO('mysql:host=' . HOST . ';dbname=' . DATABASE . ';charset=utf8;', USER, PASSWORD);
        $this->bdd->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    }


    // CREATE : ajouter une chambre
    public function postAllChambre(string $name, string $description, string $options, float $prix, int $occupe, string $categorie)
    {
        try {

            $insert = $this->bdd->prepare(
                "INSERT INTO chambre(name, description, options, prix, occupe, categorie)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            $insert->execute([
                $name,
                $description,
                $options,
                $prix,
                $occupe,
                $categorie
            ]);

            return true;

        } catch (Exception $e) {
            die("message: " . $e->getMessage());
        }
    }

    // GET : récupérer toutes les chambres
    public function getAllChambre(): array
    {
        try {

            $select = $this->bdd->prepare("SELECT * FROM chambre");
            $select->execute();

            return $select->fetchAll(\PDO::FETCH_CLASS, Chambre::class);

        } catch (Exception $e) {
            die("message: " . $e->getMessage());
        }
    }

    // GET : récupérer une chambre par id
    public function getByIdChambre(int $id)
    {
        try {

            $select = $this->bdd->prepare("SELECT * FROM chambre WHERE id_chambre = ?");
            $select->execute([$id]);

            $select->setFetchMode(\PDO::FETCH_CLASS, Chambre::class);

            return $select->fetch();

        } catch (Exception $e) {
            die("message: " . $e->getMessage());
        }
    }

    // DELETE : supprimer une chambre
    public function deleteChambre(int $id)
    {
        try {

            $delete = $this->bdd->prepare("DELETE FROM chambre WHERE id_chambre = ?");
            $delete->execute([$id]);

            return true;

        } catch (Exception $e) {
            die("message: " . $e->getMessage());
        }
    }

   
}