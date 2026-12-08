<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Association.php';

class AssociationController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    private function hydrate(array $r): Association
    {
        return new Association((int) $r['id_association'], $r['nom'], $r['responsable'], $r['adresse'], $r['email'], $r['telephone']);
    }

    public function lister(): array
    {
        $rows = $this->db->query('SELECT * FROM association ORDER BY id_association DESC')->fetchAll();
        return array_map([$this, 'hydrate'], $rows);
    }

    public function trouver(int $id): ?Association
    {
        $st = $this->db->prepare('SELECT * FROM association WHERE id_association = :id');
        $st->execute([':id' => $id]);
        $r = $st->fetch();
        return $r ? $this->hydrate($r) : null;
    }

    public function ajouter(Association $a): void
    {
        $st = $this->db->prepare('INSERT INTO association (nom, responsable, adresse, email, telephone) VALUES (:nom, :resp, :adresse, :email, :tel)');
        $st->execute([':nom' => $a->getNom(), ':resp' => $a->getResponsable(), ':adresse' => $a->getAdresse(), ':email' => $a->getEmail(), ':tel' => $a->getTelephone()]);
    }

    public function modifier(Association $a): void
    {
        $st = $this->db->prepare('UPDATE association SET nom=:nom, responsable=:resp, adresse=:adresse, email=:email, telephone=:tel WHERE id_association=:id');
        $st->execute([':nom' => $a->getNom(), ':resp' => $a->getResponsable(), ':adresse' => $a->getAdresse(), ':email' => $a->getEmail(), ':tel' => $a->getTelephone(), ':id' => $a->getId()]);
    }

    public function supprimer(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM association WHERE id_association = :id');
        $st->execute([':id' => $id]);
    }

    public function compter(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM association')->fetchColumn();
    }
}
