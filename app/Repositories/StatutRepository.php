<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

final class StatutRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Recuperer tous les statuts disponibles.
     */
    public function findAll(): array
    {
        $sql = "
            SELECT id, libelle
            FROM statuts
            ORDER BY id
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Rechercher un statut par son identifiant.
     */
    public function findById(int $id): ?array
    {
        $sql = "
            SELECT id, libelle
            FROM statuts
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $statut = $stmt->fetch();

        return $statut ?: null;
    }

    /**
     * Rechercher un statut par son libelle.
     */
    public function findByLibelle(string $libelle): ?array
    {
        $sql = "
            SELECT id, libelle
            FROM statuts
            WHERE libelle = :libelle
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'libelle' => $libelle
        ]);

        $statut = $stmt->fetch();

        return $statut ?: null;
    }

    /**
     * Verifier l'existence d'un statut.
     */
    public function exists(int $id): bool
    {
        return $this->findById($id) !== null;
    }
}
