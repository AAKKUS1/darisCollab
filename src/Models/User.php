<?php

namespace HotelManagerLyon2026\Models;

class User
{
    private ?int $ID_CLIENT = null;
    private ?string $NOM = null;
    private ?string $PRENOM = null;
    private ?string $PASSWORD = null;
    private ?string $EMAIL = null;
    private ?string $TEL = null;

    // Retourne l'ID du compte
    public function getIdClient(): int
    {
        return $this->ID_CLIENT;
    }

    // Retourne le nom d'utilisateur
    public function getNom(): string
    {
        return $this->NOM;
    }

    // Retourne le prenom d'utilisateur
    public function getPrenom(): string
    {
        return $this->PRENOM;
    }

    // Retourne le mot de passe
    public function getPassword(): string
    {
        return $this->PASSWORD;
    }

    // Retourne l'email
    public function getEmail(): string
    {
        return $this->EMAIL;
    }

    // Retourne num tel
    public function getTel(): string
    {
        return $this->TEL;
    }

    // Définit l'ID du compte
    public function setIdClient(int $id): void
    {
        $this->ID_CLIENT = $id;
    }

    // Définit le nom d'utilisateur
    public function setNom(string $nom): void
    {
        $this->NOM = $nom;
    }

    // Définit le prenom d'utilisateur
    public function setPrenom(string $prenom): void
    {
        $this->NOM = $prenom;
    }

    // Définit le mot de passe
    public function setPassword(string $password): void
    {
        $this->PASSWORD = $password;
    }

    // Définit l'email
    public function setEmail(string $email): void
    {
        $this->EMAIL = $email;
    }

    // Définit num tel
    public function setTel(string $tel): void
    {
        $this->TEL = $tel;
    }
}
