<?php
require_once __DIR__ . '/../config/Database.php';

class Categorie {
    private PDO $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /** Retourne toutes les catégories */
    public function getAll(): array {
        $stmt = $this->db->query('SELECT * FROM categories ORDER BY libelle');
        return $stmt->fetchAll();
    }

    /** Retourne une catégorie par son identifiant */
    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Crée une nouvelle catégorie */
    public function create(string $libelle): bool {
        $stmt = $this->db->prepare('INSERT INTO categories (libelle) VALUES (:libelle)');
        return $stmt->execute([':libelle' => htmlspecialchars(trim($libelle))]);
    }

    /** Met à jour une catégorie existante */
    public function update(int $id, string $libelle): bool {
        $stmt = $this->db->prepare('UPDATE categories SET libelle = :libelle WHERE id = :id');
        return $stmt->execute([
            ':libelle' => htmlspecialchars(trim($libelle)),
            ':id'      => $id,
        ]);
    }

    /** Supprime une catégorie */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
