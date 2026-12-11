<?php

declare(strict_types=1);

require_once __DIR__ . '/../Repositories/DemandeRepository.php';
require_once __DIR__ . '/../Repositories/PrestationRepository.php';
require_once __DIR__ . '/../Repositories/StatutRepository.php';

final class DemandeService
{
    private DemandeRepository $demandes;
    private PrestationRepository $prestations;
    private StatutRepository $statuts;

    public function __construct()
    {
        $this->demandes = new DemandeRepository();
        $this->prestations = new PrestationRepository();
        $this->statuts = new StatutRepository();
    }

    /**
     * Creer une demande d'intervention.
     */
    public function create(array $client, array $data): int
    {
        $this->requireRole($client, 'client');

        $prestationId = filter_var(
            $data['prestation_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $description = $data['description'] ?? '';

        if (!is_string($description)) {
            throw new InvalidArgumentException(
                'Description invalide.'
            );
        }

        $description = trim($description);

        if (
            $prestationId === false ||
            $prestationId < 1
        ) {
            throw new InvalidArgumentException(
                'Prestation invalide.'
            );
        }

        if (
            mb_strlen($description) < 20 ||
            mb_strlen($description) > 5000
        ) {
            throw new InvalidArgumentException(
                'La description doit contenir entre 20 et 5000 caracteres.'
            );
        }

        $prestation = $this->prestations->findById(
            $prestationId
        );

        if (
            $prestation === null ||
            (int) $prestation['actif'] !== 1
        ) {
            throw new InvalidArgumentException(
                'Cette prestation est indisponible.'
            );
        }

        // Generation d'une reference unique.
        $reference = 'TC-' . date('Y') . '-'
            . strtoupper(bin2hex(random_bytes(8)));

        return $this->demandes->create(
            $reference,
            (int) $client['id'],
            $prestationId,
            $description
        );
    }

    /**
     * Recuperer l'historique du client.
     */
    public function getHistorique(array $client): array
    {
        $this->requireRole($client, 'client');

        return $this->demandes->findByClient(
            (int) $client['id']
        );
    }

    /**
     * Consulter une demande appartenant au client.
     */
    public function getDetailClient(
        array $client,
        int $id
    ): ?array {
        $this->requireRole($client, 'client');

        return $this->demandes->findByIdAndClient(
            $id,
            (int) $client['id']
        );
    }

    /**
     * Consulter toutes les demandes.
     */
    public function getAll(array $admin): array
    {
        $this->requireRole($admin, 'administrateur');

        return $this->demandes->findAll();
    }

    /**
     * Consulter le detail administratif.
     */
    public function getDetailAdmin(
        array $admin,
        int $id
    ): ?array {
        $this->requireRole($admin, 'administrateur');

        return $this->demandes->findById($id);
    }

    /**
     * Rechercher et filtrer les demandes.
     */
    public function search(
        array $admin,
        string $recherche = '',
        ?int $statutId = null
    ): array {
        $this->requireRole($admin, 'administrateur');

        if (mb_strlen($recherche) > 255) {
            throw new InvalidArgumentException(
                'Recherche trop longue.'
            );
        }

        if (
            $statutId !== null &&
            !$this->statuts->exists($statutId)
        ) {
            throw new InvalidArgumentException(
                'Statut invalide.'
            );
        }

        return $this->demandes->search(
            trim($recherche),
            $statutId
        );
    }

    /**
     * Modifier le statut d'une intervention.
     */
    public function updateStatus(
        array $admin,
        int $id,
        int $statutId
    ): bool {
        $this->requireRole($admin, 'administrateur');

        $demande = $this->demandes->findById($id);

        if ($demande === null) {
            throw new InvalidArgumentException(
                'Demande introuvable.'
            );
        }

        if (!$this->statuts->exists($statutId)) {
            throw new InvalidArgumentException(
                'Statut invalide.'
            );
        }

        if ((int) $demande['statut_id'] === $statutId) {
            return true;
        }

        return $this->demandes->updateStatus(
            $id,
            $statutId
        );
    }

    /**
     * Recuperer les statistiques administratives.
     */
    public function getStatistiques(array $admin): array
    {
        $this->requireRole($admin, 'administrateur');

        return $this->demandes->countByStatus();
    }

    /**
     * Verifier le role de l'utilisateur.
     */
    private function requireRole(
        array $utilisateur,
        string $role
    ): void {
        if (
            ($utilisateur['role'] ?? '') !== $role ||
            (int) ($utilisateur['id'] ?? 0) < 1
        ) {
            throw new RuntimeException(
                'Acces interdit.'
            );
        }
    }
}