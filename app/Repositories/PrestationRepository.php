<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

final class PrestationRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Recuperer toutes les prestations.
     */
    public function findAll(): array
    {
        $sql = "
            SELECT *
            FROM prestations
            ORDER BY nom
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Recuperer uniquement les prestations actives.
     */
    public function findAllActive(): array
    {
        $sql = "
            SELECT *
            FROM prestations
            WHERE actif = 1
            ORDER BY nom
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Rechercher une prestation par son identifiant.
     */
    public function findById(int $id): ?array
    {
        $sql = "
            SELECT *
            FROM prestations
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $prestation = $stmt->fetch();

        return $prestation ?: null;
    }

    /**
     * Ajouter une nouvelle prestation.
     */
    public function create(
        string $nom,
        string $description,
        string $tarif,
        bool $actif = true
    ): int {
        $sql = "
            INSERT INTO prestations (
                nom,
                description,
                tarif,
                actif
            )
            VALUES (
                :nom,
                :description,
                :tarif,
                :actif
            )
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'nom' => $nom,
            'description' => $description,
            'tarif' => $tarif,
            'actif' => (int) $actif
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Modifier une prestation existante.
     */
    public function update(
        int $id,
        string $nom,
        string $description,
        string $tarif,
        bool $actif
    ): bool {
        $sql = "
            UPDATE prestations
            SET nom = :nom,
                description = :description,
                tarif = :tarif,
                actif = :actif
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'nom' => $nom,
            'description' => $description,
            'tarif' => $tarif,
            'actif' => (int) $actif
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Verifier si une prestation est utilisee
     * dans une demande d'intervention.
     */
    public function isUsed(int $id): bool
    {
        $sql = "
            SELECT COUNT(*)
            FROM demandes
            WHERE prestation_id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Supprimer une prestation non referencee.
     */
    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM prestations
            WHERE id = :id
            AND NOT EXISTS (
                SELECT 1
                FROM demandes
                WHERE prestation_id = :prestation_id
            )
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'prestation_id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Desactiver une prestation sans la supprimer.
     */
    public function deactivate(int $id): bool
    {
        $sql = "
            UPDATE prestations
            SET actif = 0
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }
}
