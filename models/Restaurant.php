<?php
class Restaurant
{
    private int $id_restaurant;
    private string $nom;
    private string $adresse;
    private string $telephone;
    private string $type;
    private string $statut;

    public function __construct(int $id = 0, string $nom = '', string $adresse = '', string $telephone = '', string $type = '', string $statut = 'actif')
    {
        $this->id_restaurant = $id;
        $this->nom = $nom;
        $this->adresse = $adresse;
        $this->telephone = $telephone;
        $this->type = $type;
        $this->statut = $statut;
    }

    public function getId(): int { return $this->id_restaurant; }
    public function getNom(): string { return $this->nom; }
    public function getAdresse(): string { return $this->adresse; }
    public function getTelephone(): string { return $this->telephone; }
    public function getType(): string { return $this->type; }
    public function getStatut(): string { return $this->statut; }

    public function setId(int $v): void { $this->id_restaurant = $v; }
    public function setNom(string $v): void { $this->nom = trim($v); }
    public function setAdresse(string $v): void { $this->adresse = trim($v); }
    public function setTelephone(string $v): void { $this->telephone = trim($v); }
    public function setType(string $v): void { $this->type = trim($v); }
    public function setStatut(string $v): void { $this->statut = trim($v); }

    /** Contrôle côté serveur (en plus du contrôle JavaScript) */
    public function valider(): array
    {
        $e = [];
        if (mb_strlen($this->nom) < 3) $e['nom'] = 'Le nom doit contenir au moins 3 caractères.';
        if (mb_strlen($this->adresse) < 5) $e['adresse'] = "L'adresse doit contenir au moins 5 caractères.";
        if (!preg_match('/^\d{8}$/', $this->telephone)) $e['telephone'] = 'Le téléphone doit contenir 8 chiffres.';
        if ($this->type === '') $e['type'] = 'Choisissez un type.';
        if (!in_array($this->statut, ['actif', 'inactif'], true)) $e['statut'] = 'Statut invalide.';
        return $e;
    }
}
