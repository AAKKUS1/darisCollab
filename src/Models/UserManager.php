<?php

namespace HotelManagerLyon2026\Models;

use Exception;
use HotelManagerLyon2026\Models\User;

class UserManager
{
    private $bdd;

    // Constructeur : initialise la connexion à la base de données
    public function __construct()
    {
        $this->bdd = new \PDO('mysql:host=' . HOST . ';dbname=' . DATABASE . ';charset=utf8;', USER, PASSWORD);
        $this->bdd->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    }

    // Ajoute un nouvel admin si l'email n'existe pas déjà
    public function postAll(string $NOM, string $PASSWORD, string $EMAIL)
    {
        try {
            $insert = $this->bdd->prepare("INSERT INTO admin(nom, password, email) VALUES (?,?,?)");
            $select = $this->bdd->prepare("SELECT * FROM admin WHERE email = :email");
            $select->execute(["email" => $EMAIL]);
            $res = $select->fetch();
            if ($res) {
                echo "l'email éxiste deja.";
            } else {
                $insert->execute([$NOM, $PASSWORD, $EMAIL]);
                return $insert->fetchAll(\PDO::FETCH_CLASS, User::class);
            }
        } catch (Exception $e) {
            die("message: " . $e->getMessage());
        }
    }

    // Ajoute un nouvel client si l'email n'existe pas déjà
    public function createClient(string $NOM, string $PASSWORD, string $EMAIL)
    {
        try {
            $insert = $this->bdd->prepare("INSERT INTO client(nom, password, email) VALUES (?,?,?)");
            $select = $this->bdd->prepare("SELECT * FROM client WHERE email = :email");
            $select->execute(["email" => $EMAIL]);
            $res = $select->fetch();
            if ($res) {
                echo "l'email éxiste deja.";
            } else {
                $insert->execute([$NOM, $PASSWORD, $EMAIL]);
                return $insert->fetchAll(\PDO::FETCH_CLASS, User::class);
            }
        } catch (Exception $e) {
            die("message: " . $e->getMessage());
        }
    }

    // Récupère tous les utilisateurs
    public function getAll(string $NOM, string $PRENOM, string $PASSWORD, string $EMAIL, string $TEL): array
    {
        try {
            $select = $this->bdd->prepare("SELECT * FROM client WHERE nom = :nom AND prenom = :prenom AND password = :mdp AND email = :email AND tel = :tel");
            $select->execute([
                "nom" => $NOM,
                "prenom" => $PRENOM,
                "mdp" => $PASSWORD,
                "email" => $EMAIL,
                "tel" => $TEL
            ]);
            return $select->fetchAll(\PDO::FETCH_CLASS, User::class);
        } catch (Exception $e) {
            die("message: " . $e->getMessage());
        }
    }

    // test unitaire
    public function find2($name, $id)
    {
        $stmt = $this->bdd->prepare("SELECT * FROM client WHERE nom = ? AND id_client = ?");
        $stmt->execute(array(
            $name,
            $id
        ));
        $stmt->setFetchMode(\PDO::FETCH_CLASS, "HotelManagerLyon2026\Models\User");

        return $stmt->fetch()->getIdAccount();
    }
}
