<?php
class Association
{
    private int $id_association;
    private string $nom;
    private string $responsable;
    private string $adresse;
    private string $email;
    private string $telephone;

    public function __construct(int $id = 0, string $nom = '', string $responsable = '', string $adresse = '', string $email = '', string $telephone = '')
    {
        $this->id_association = $id;
        $this->nom = $nom;
        $this->responsable = $responsable;
        $this->adresse = $adresse;
        $this->email = $email;
        $this->telephone = $telephone;
    }

    public function getId(): int { return $this->id_association; }
    public function getNom(): string { return $this->nom; }
    public function getResponsable(): string { return $this->responsable; }
    public function getAdresse(): string { return $this->adresse; }
    public function getEmail(): string { return $this->email; }
    public function getTelephone(): string { return $this->telephone; }

    public function setId(int $v): void { $this->id_association = $v; }
    public function setNom(string $v): void { $this->nom = trim($v); }
    public function setResponsable(string $v): void { $this->responsable = trim($v); }
    public function setAdresse(string $v): void { $this->adresse = trim($v); }
    public function setEmail(string $v): void { $this->email = trim($v); }
    public function setTelephone(string $v): void { $this->telephone = trim($v); }

    public function valider(): array
    {
        $e = [];
        if (mb_strlen($this->nom) < 3) $e['nom'] = 'Le nom doit contenir au moins 3 caractères.';
        if (mb_strlen($this->responsable) < 3) $e['responsable'] = 'Le responsable doit contenir au moins 3 caractères.';
        if (mb_strlen($this->adresse) < 5) $e['adresse'] = "L'adresse doit contenir au moins 5 caractères.";
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) $e['email'] = 'Email invalide.';
        if (!preg_match('/^\d{8}$/', $this->telephone)) $e['telephone'] = 'Le téléphone doit contenir 8 chiffres.';
        return $e;
    }
}
