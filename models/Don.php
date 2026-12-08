<?php
class Don
{
    private int $id_don;
    private string $description;
    private string $date_don;
    private int $quantite;
    private int $id_restaurant;
    private int $id_association;

    public function __construct(int $id = 0, string $description = '', string $date_don = '', int $quantite = 0, int $id_restaurant = 0, int $id_association = 0)
    {
        $this->id_don = $id;
        $this->description = $description;
        $this->date_don = $date_don;
        $this->quantite = $quantite;
        $this->id_restaurant = $id_restaurant;
        $this->id_association = $id_association;
    }

    public function getId(): int { return $this->id_don; }
    public function getDescription(): string { return $this->description; }
    public function getDateDon(): string { return $this->date_don; }
    public function getQuantite(): int { return $this->quantite; }
    public function getIdRestaurant(): int { return $this->id_restaurant; }
    public function getIdAssociation(): int { return $this->id_association; }

    public function setId(int $v): void { $this->id_don = $v; }
    public function setDescription(string $v): void { $this->description = trim($v); }
    public function setDateDon(string $v): void { $this->date_don = trim($v); }
    public function setQuantite(int $v): void { $this->quantite = $v; }
    public function setIdRestaurant(int $v): void { $this->id_restaurant = $v; }
    public function setIdAssociation(int $v): void { $this->id_association = $v; }

    public function valider(): array
    {
        $e = [];
        if (mb_strlen($this->description) < 5) $e['description'] = 'La description doit contenir au moins 5 caractères.';
        $d = DateTime::createFromFormat('Y-m-d', $this->date_don);
        if (!$d || $d->format('Y-m-d') !== $this->date_don) $e['date_don'] = 'Date invalide.';
        if ($this->quantite <= 0) $e['quantite'] = 'La quantité doit être positive.';
        if ($this->id_restaurant <= 0) $e['id_restaurant'] = 'Choisissez un restaurant.';
        if ($this->id_association <= 0) $e['id_association'] = 'Choisissez une association.';
        return $e;
    }
}
