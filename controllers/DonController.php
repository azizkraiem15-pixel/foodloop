<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Don.php';

class DonController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    /** Liste avec jointures (retourne des tableaux : don + noms restaurant/association) */
    public function lister(): array
    {
        $sql = 'SELECT d.*, r.nom AS restaurant, a.nom AS association
                FROM don d
                JOIN restaurant r ON d.id_restaurant = r.id_restaurant
                JOIN association a ON d.id_association = a.id_association
                ORDER BY d.date_don DESC, d.id_don DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function trouver(int $id): ?Don
    {
        $st = $this->db->prepare('SELECT * FROM don WHERE id_don = :id');
        $st->execute([':id' => $id]);
        $r = $st->fetch();
        return $r ? new Don((int) $r['id_don'], $r['description'], $r['date_don'], (int) $r['quantite'], (int) $r['id_restaurant'], (int) $r['id_association']) : null;
    }

    public function ajouter(Don $d): void
    {
        $st = $this->db->prepare('INSERT INTO don (description, date_don, quantite, id_restaurant, id_association) VALUES (:d, :dt, :q, :r, :a)');
        $st->execute([':d' => $d->getDescription(), ':dt' => $d->getDateDon(), ':q' => $d->getQuantite(), ':r' => $d->getIdRestaurant(), ':a' => $d->getIdAssociation()]);
    }

    public function modifier(Don $d): void
    {
        $st = $this->db->prepare('UPDATE don SET description=:d, date_don=:dt, quantite=:q, id_restaurant=:r, id_association=:a WHERE id_don=:id');
        $st->execute([':d' => $d->getDescription(), ':dt' => $d->getDateDon(), ':q' => $d->getQuantite(), ':r' => $d->getIdRestaurant(), ':a' => $d->getIdAssociation(), ':id' => $d->getId()]);
    }

    public function supprimer(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM don WHERE id_don = :id');
        $st->execute([':id' => $id]);
    }

    public function compter(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM don')->fetchColumn();
    }

    public function totalQuantite(): int
    {
        return (int) $this->db->query('SELECT COALESCE(SUM(quantite),0) FROM don')->fetchColumn();
    }
}
