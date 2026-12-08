<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Restaurant.php';

class RestaurantController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    private function hydrate(array $r): Restaurant
    {
        return new Restaurant((int) $r['id_restaurant'], $r['nom'], $r['adresse'], $r['telephone'], $r['type'], $r['statut']);
    }

    public function lister(): array
    {
        $rows = $this->db->query('SELECT * FROM restaurant ORDER BY id_restaurant DESC')->fetchAll();
        return array_map([$this, 'hydrate'], $rows);
    }

    public function trouver(int $id): ?Restaurant
    {
        $st = $this->db->prepare('SELECT * FROM restaurant WHERE id_restaurant = :id');
        $st->execute([':id' => $id]);
        $r = $st->fetch();
        return $r ? $this->hydrate($r) : null;
    }

    public function ajouter(Restaurant $r): void
    {
        $st = $this->db->prepare('INSERT INTO restaurant (nom, adresse, telephone, type, statut) VALUES (:nom, :adresse, :tel, :type, :statut)');
        $st->execute([':nom' => $r->getNom(), ':adresse' => $r->getAdresse(), ':tel' => $r->getTelephone(), ':type' => $r->getType(), ':statut' => $r->getStatut()]);
    }

    public function modifier(Restaurant $r): void
    {
        $st = $this->db->prepare('UPDATE restaurant SET nom=:nom, adresse=:adresse, telephone=:tel, type=:type, statut=:statut WHERE id_restaurant=:id');
        $st->execute([':nom' => $r->getNom(), ':adresse' => $r->getAdresse(), ':tel' => $r->getTelephone(), ':type' => $r->getType(), ':statut' => $r->getStatut(), ':id' => $r->getId()]);
    }

    public function supprimer(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM restaurant WHERE id_restaurant = :id');
        $st->execute([':id' => $id]);
    }

    public function compter(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM restaurant')->fetchColumn();
    }
}
