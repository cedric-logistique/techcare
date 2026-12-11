<?php

declare(strict_types=1);

require_once __DIR__ . '/../Repositories/AffectationRepository.php';
require_once __DIR__ . '/../Repositories/DemandeRepository.php';
require_once __DIR__ . '/../Repositories/UtilisateurRepository.php';

final class AffectationService
{
    private AffectationRepository $affectations;
    private DemandeRepository $demandes;
    private UtilisateurRepository $utilisateurs;

    public function __construct()
    {
        $this->affectations = new AffectationRepository();
        $this->demandes = new DemandeRepository();
        $this->utilisateurs = new UtilisateurRepository();
    }

    private function requireRole(
        array $user,
        string $role
    ): void {
        if (
            ($user['role'] ?? '') !== $role ||
            (int) ($user['id'] ?? 0) <= 0
        ) {
            throw new InvalidArgumentException(
                'Action non autorisée.'
            );
        }
    }

    public function getTechniciens(array $admin): array
    {
        $this->requireRole($admin, 'administrateur');

        return $this->affectations->findAllTechniciens();
    }

    public function getByDemande(
        array $admin,
        int $demandeId
    ): array {
        $this->requireRole($admin, 'administrateur');

        return $this->affectations->findByDemande(
            $demandeId
        );
    }

    public function getMesInterventions(
        array $technicien
    ): array {
        $this->requireRole($technicien, 'technicien');

        return $this->affectations->findByTechnicien(
            (int) $technicien['id']
        );
    }

    public function peutIntervenir(
        array $technicien,
        int $demandeId
    ): bool {
        $this->requireRole($technicien, 'technicien');

        return $this->affectations->exists(
            $demandeId,
            (int) $technicien['id']
        );
    }

    public function assigner(
        array $admin,
        int $demandeId,
        int $technicienId
    ): bool {
        $this->requireRole($admin, 'administrateur');

        if (!$this->demandes->findById($demandeId)) {
            throw new InvalidArgumentException(
                'Demande introuvable.'
            );
        }

        $technicien = $this->utilisateurs->findById(
            $technicienId
        );

        if (
            !$technicien ||
            $technicien['role'] !== 'technicien'
        ) {
            throw new InvalidArgumentException(
                'Technicien invalide.'
            );
        }

        if ($this->affectations->exists(
            $demandeId,
            $technicienId
        )) {
            throw new InvalidArgumentException(
                'Ce technicien est déjà affecté à cette intervention.'
            );
        }

        try {
            $created = $this->affectations->create(
                $demandeId,
                $technicienId
            );

            if (!$created) {
                throw new InvalidArgumentException(
                    'Affectation impossible.'
                );
            }

            return true;

        } catch (PDOException $e) {

            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                throw new InvalidArgumentException(
                    'Cette affectation existe déjà.'
                );
            }

            throw $e;
        }
    }

    public function retirer(
        array $admin,
        int $demandeId,
        int $technicienId
    ): bool {
        $this->requireRole($admin, 'administrateur');

        if (!$this->affectations->delete(
            $demandeId,
            $technicienId
        )) {
            throw new InvalidArgumentException(
                'Affectation introuvable.'
            );
        }

        return true;
    }
}