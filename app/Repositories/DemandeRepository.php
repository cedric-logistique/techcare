<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

final class DemandeRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Requete commune de consultation des demandes.
     */
    private const SELECT_BASE = "
        SELECT d.id,
               d.reference,
               d.client_id,
               d.prestation_id,
               d.statut_id,
               d.description,
               d.tarif_applique,
               d.date_creation,
               d.date_modification,
               u.nom AS nom_client,
               u.prenom AS prenom_client,
               u.email AS email_client,
               p.nom AS prestation,
               s.libelle AS statut
        FROM demandes d
        INNER JOIN utilisateurs u ON d.client_id = u.id
        INNER JOIN prestations p ON d.prestation_id = p.id
        INNER JOIN statuts s ON d.statut_id = s.id
    ";

    /**
     * Enregistrer une nouvelle demande.
     */
    public function create(
        string $reference,
        int $clientId,
        int $prestationId,
        string $description
    ): int {
        $sql = "
            INSERT INTO demandes (
                reference,
                client_id,
                prestation_id,
                statut_id,
                description,
                tarif_applique
            )
            SELECT
                :reference,
                u.id,
                p.id,
                s.id,
                :description,
                p.tarif
            FROM utilisateurs u
            INNER JOIN roles r ON u.role_id = r.id
            CROSS JOIN prestations p
            CROSS JOIN statuts s
            WHERE u.id = :client_id
              AND r.libelle = 'client'
              AND p.id = :prestation_id
              AND p.actif = 1
              AND s.libelle = 'Nouvelle demande'
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'reference' => $reference,
            'client_id' => $clientId,
            'prestation_id' => $prestationId,
            'description' => $description
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                'Client, prestation ou statut invalide.'
            );
        }

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Recuperer toutes les demandes.
     */
    public function findAll(): array
    {
        $sql = self::SELECT_BASE . "
            ORDER BY d.date_creation DESC, d.id DESC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Recuperer les demandes d'un client.
     */
    public function findByClient(int $clientId): array
    {
        $sql = self::SELECT_BASE . "
            WHERE d.client_id = :client_id
            ORDER BY d.date_creation DESC, d.id DESC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'client_id' => $clientId
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Recuperer le detail d'une demande.
     */
    public function findById(int $id): ?array
    {
        $sql = self::SELECT_BASE . "
            WHERE d.id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $demande = $stmt->fetch();

        return $demande ?: null;
    }

    /**
     * Recuperer une demande appartenant a un client.
     */
    public function findByIdAndClient(
        int $id,
        int $clientId
    ): ?array {
        $sql = self::SELECT_BASE . "
            WHERE d.id = :id
              AND d.client_id = :client_id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'client_id' => $clientId
        ]);

        $demande = $stmt->fetch();

        return $demande ?: null;
    }

    /**
     * Rechercher et filtrer les demandes.
     */
    public function search(
        string $recherche = '',
        ?int $statutId = null
    ): array {
        $sql = self::SELECT_BASE . " WHERE 1 = 1";

        $params = [];

        if (trim($recherche) !== '') {
            $sql .= "
                AND (
                    d.reference LIKE :reference
                    OR u.nom LIKE :nom
                    OR u.prenom LIKE :prenom
                    OR u.email LIKE :email
                    OR p.nom LIKE :prestation
                    OR d.description LIKE :description
                )
            ";

            $terme = '%' . trim($recherche) . '%';

            $params['reference'] = $terme;
            $params['nom'] = $terme;
            $params['prenom'] = $terme;
            $params['email'] = $terme;
            $params['prestation'] = $terme;
            $params['description'] = $terme;
        }

        if ($statutId !== null) {
            $sql .= " AND d.statut_id = :statut_id";

            $params['statut_id'] = $statutId;
        }

        $sql .= " ORDER BY d.date_creation DESC, d.id DESC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Modifier le statut d'une demande.
     */
    public function updateStatus(
        int $id,
        int $statutId
    ): bool {
        $sql = "
            UPDATE demandes
            SET statut_id = :statut_id
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'statut_id' => $statutId
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Compter les demandes par statut.
     */
    public function countByStatus(): array
    {
        $sql = "
            SELECT s.id,
                   s.libelle AS statut,
                   COUNT(d.id) AS total
            FROM statuts s
            LEFT JOIN demandes d ON s.id = d.statut_id
            GROUP BY s.id, s.libelle
            ORDER BY s.id
        ";

        return $this->pdo->query($sql)->fetchAll();
    }
}
