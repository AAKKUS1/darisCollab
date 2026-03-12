<?php

namespace HotelManagerLyon2026\Controllers;

use HotelManagerLyon2026\Models\UserManager;
use HotelManagerLyon2026\Models\User;

class UserController
{
    private UserManager $UserManager;

    // Constructeur : initialise le gestionnaire d'utilisateurs
    public function __construct()
    {
        $this->UserManager = new UserManager;
    }

    public function index()
    {
        require VIEWS . "clients.php";
    }

    // Affiche la page de connexion
    public function login()
    {
        require VIEWS . "login.php";
    }


    // Connecte un utilisateur si les informations sont correctes
    public function loginAccount()
    {
        $user = $this->UserManager->getAll(
            $_POST["email"],
            $_POST["name"],
            $_POST["password"],
            $_POST["password"],
            $_POST["password"]
        );

        if (!empty($user)) {
            $_SESSION['user'] = true;
            $_SESSION['user_data'] = [
                'id' => $user[0]->getIdAccount(),
                'name' => $user[0]->getUsername()
            ];
            var_dump($_SESSION['user']);

            header("Location: /");
            exit;
        } else {
            header("Location: /login");
            exit;
        }
    }


    // Affiche la page d'inscription
    public function register()
    {
        require VIEWS . "register.php";
    }


    // Crée un nouveau compte utilisateur
    public function createAccount()
    {
        header('Content-Type: application/json');

        // Vérifier que la requête est bien en POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                "status" => "error",
                "message" => "Méthode non autorisée"
            ]);
            exit;
        }

        $conditions = isset($_POST["conditions"]) ? 1 : 0;

        if ($_POST["mdp"] !== $_POST["mdpConf"]) {
            echo json_encode([
                "status" => "error",
                "message" => "Les mots de passe ne correspondent pas."
            ]);
            exit;
        }

        $hashedPassword = password_hash($_POST["mdp"], PASSWORD_DEFAULT);

        $this->UserManager->postAll(
            $hashedPassword,
            $_POST["email"],
            $_POST["nom"]
        );

        echo json_encode([
            "status" => "success",
            "message" => "Compte créé avec succès",
            "redirect" => "/login"
        ]);

        exit;
    }


    // Déconnecte l'utilisateur et détruit la session
    public function deco()
    {
        session_unset();
        session_destroy();
        header("Location: /login");
        exit;
    }
}
