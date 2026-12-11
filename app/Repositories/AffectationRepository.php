<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

final class AffectationRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findAllTechniciens(): array
    {
        $sql = "
            SELECT u.id, u.nom, u.prenom, u.email
            FROM utilisateurs u
            INNER JOIN roles r ON r.id = u.role_id
            WHERE r.libelle = 'technicien'
            ORDER BY u.nom, u.prenom
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function findByDemande(int $demandeId): array
    {
        $sql = "
            SELECT
                a.demande_id,
                a.technicien_id,
                a.date_affectation,
                u.nom,
                u.prenom,
                u.email
            FROM affectations a
            INNER JOIN utilisateurs u
                ON u.id = a.technicien_id
            WHERE a.demande_id = :demande_id
            ORDER BY u.nom, u.prenom
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'demande_id' => $demandeId
        ]);

        return $stmt->fetchAll();
    }

    public function findByTechnicien(int $technicienId): array
    {
        $sql = "
            SELECT
                d.id,
                d.reference,
                d.description,
                d.date_creation,
                p.nom AS prestation,
                s.libelle AS statut,
                a.date_affectation
            FROM affectations a
            INNER JOIN demandes d
                ON d.id = a.demande_id
            INNER JOIN prestations p
                ON p.id = d.prestation_id
            INNER JOIN statuts s
                ON s.id = d.statut_id
            WHERE a.technicien_id = :technicien_id
            ORDER BY d.date_creation DESC, d.id DESC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'technicien_id' => $technicienId
        ]);

        return $stmt->fetchAll();
    }

    public function exists(
        int $demandeId,
        int $technicienId
    ): bool {
        $sql = "
            SELECT COUNT(*)
            FROM affectations
            WHERE demande_id = :demande_id
              AND technicien_id = :technicien_id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'demande_id' => $demandeId,
            'technicien_id' => $technicienId
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(
        int $demandeId,
        int $technicienId
    ): bool {
        $sql = "
            INSERT INTO affectations (
                demande_id,
                technicien_id
            )
            SELECT d.id, u.id
            FROM demandes d
            CROSS JOIN utilisateurs u
            INNER JOIN roles r ON r.id = u.role_id
            WHERE d.id = :demande_id
              AND u.id = :technicien_id
              AND r.libelle = 'technicien'
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'demande_id' => $demandeId,
            'technicien_id' => $technicienId
        ]);

        return $stmt->rowCount() === 1;
    }

    public function delete(
        int $demandeId,
        int $technicienId
    ): bool {
        $sql = "
            DELETE FROM affectations
            WHERE demande_id = :demande_id
              AND technicien_id = :technicien_id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'demande_id' => $demandeId,
            'technicien_id' => $technicienId
        ]);

        return $stmt->rowCount() === 1;
    }
}