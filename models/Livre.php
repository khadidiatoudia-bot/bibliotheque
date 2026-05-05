<?php
require_once __DIR__ . '/../config/Database.php';

class Livre {
    private PDO $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /** Retourne tous les livres avec les noms de l'auteur et de la catégorie */
    public function getAll(): array {
        $sql = 'SELECT l.*, 
                       CONCAT(a.prenom, \' \', a.nom) AS auteur_nom,
                       c.libelle AS categorie_nom
                FROM livres l
                LEFT JOIN auteurs    a ON l.auteur_id    = a.id
                LEFT JOIN categories c ON l.categorie_id = c.id
                ORDER BY l.titre';
        return $this->db->query($sql)->fetchAll();
    }

    /** Retourne un livre par son identifiant */
    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM livres WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Crée un nouveau livre */
    public function create(
        string $titre,
        string $isbn,
        int $annee,
        int $quantite,
        int $auteur_id,
        int $categorie_id
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id)
             VALUES (:titre, :isbn, :annee, :quantite, :auteur_id, :categorie_id)'
        );
        return $stmt->execute([
            ':titre'        => htmlspecialchars(trim($titre)),
            ':isbn'         => htmlspecialchars(trim($isbn)),
            ':annee'        => $annee,
            ':quantite'     => $quantite,
            ':auteur_id'    => $auteur_id,
            ':categorie_id' => $categorie_id,
        ]);
    }

    /** Met à jour un livre existant */
    public function update(
        int $id,
        string $titre,
        string $isbn,
        int $annee,
        int $quantite,
        int $auteur_id,
        int $categorie_id
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE livres 
             SET titre = :titre, isbn = :isbn, annee = :annee, quantite = :quantite,
                 auteur_id = :auteur_id, categorie_id = :categorie_id
             WHERE id = :id'
        );
        return $stmt->execute([
            ':titre'        => htmlspecialchars(trim($titre)),
            ':isbn'         => htmlspecialchars(trim($isbn)),
            ':annee'        => $annee,
            ':quantite'     => $quantite,
            ':auteur_id'    => $auteur_id,
            ':categorie_id' => $categorie_id,
            ':id'           => $id,
        ]);
    }

    /** Supprime un livre */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM livres WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
