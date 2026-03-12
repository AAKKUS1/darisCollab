<?php

namespace HotelManagerLyon2026\Models;

class User
{
    private ?int $id_chambre = null;
    private ?string $NAME = null;
    private ?string $description = null;
    private ?string $options = null;
    private ?string $prix = null;
    private ?string $occupe = null;
    private ?string $categorie = null;

    // Retourne l'ID du compte
    public function getIdChambre(): int
    {
        return $this->id_chambre;
    }

    // Retourne le nom d'utilisateur
    public function getNom(): string
    {
        return $this->NAME;
    }

    // Retourne le prenom d'utilisateur
    public function getdescription(): string
    {
        return $this->description;
    }

    // Retourne l'email
    public function getoptions(): string
    {
        return $this->options;
    }

    // Retourne num tel
    public function getprix(): string
    {
        return $this->prix;
    }

      public function getOccupation(): string
    {
        return $this->occupe;
    }

    public function getcategorie(): string
    {
        return $this->categorie;
    }




    
    // Définit l'ID du compte
    public function setIdChambre(int $id_chambre): void
    {
        $this->id_chambre = $id_chambre;
    }

    // Définit le nom d'utilisateur
    public function setNom(string $name): void
    {
        $this->NAME = $name;
    }

    // Définit le prenom d'utilisateur
    public function setdescription(string $description): void
    {
        $this->description = $description;
    }


    // Définit l'email
    public function setoptions(string $options): void
    {
        $this->options = $options;
    }

    // Définit num tel
    public function setprix(string $prix): void
    {
        $this->prix = $prix;
    }

   public function setOccupation(int $occupe): void
    {
        $this->occupe = $occupe;
    }

    public function setcategorie(string $categorie): void
    {
        $this->categorie = $categorie;
    }
    
 
}
