<?php

declare(strict_types=1);

require_once __DIR__ . '/../Repositories/PrestationRepository.php';

final class PrestationService
{
    private PrestationRepository $prestations;

    public function __construct()
    {
        $this->prestations = new PrestationRepository();
    }

    /**
     * Consulter le catalogue public.
     */
    public function getCatalogue(): array
    {
        return $this->prestations->findAllActive();
    }

    /**
     * Consulter toutes les prestations.
     */
    public function getAll(array $admin): array
    {
        $this->requireAdmin($admin);

        return $this->prestations->findAll();
    }

    /**
     * Consulter une prestation.
     */
    public function getDetail(
        array $admin,
        int $id
    ): ?array {
        $this->requireAdmin($admin);

        return $this->prestations->findById($id);
    }

    /**
     * Ajouter une prestation.
     */
    public function create(
        array $admin,
        array $data
    ): int {
        $this->requireAdmin($admin);

        $data = $this->validate($data);

        try {
            return $this->prestations->create(
                $data['nom'],
                $data['description'],
                $data['tarif'],
                $data['actif']
            );
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                throw new InvalidArgumentException(
                    'Cette prestation existe deja.'
                );
            }

            throw $exception;
        }
    }

    /**
     * Modifier une prestation.
     */
    public function update(
        array $admin,
        int $id,
        array $data
    ): bool {
        $this->requireAdmin($admin);

        if ($this->prestations->findById($id) === null) {
            throw new InvalidArgumentException(
                'Prestation introuvable.'
            );
        }

        $data = $this->validate($data);

        try {
            $this->prestations->update(
                $id,
                $data['nom'],
                $data['description'],
                $data['tarif'],
                $data['actif']
            );

            return true;
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                throw new InvalidArgumentException(
                    'Ce nom de prestation existe deja.'
                );
            }

            throw $exception;
        }
    }

    /**
     * Supprimer une prestation non utilisee.
     */
    public function delete(
        array $admin,
        int $id
    ): bool {
        $this->requireAdmin($admin);

        if ($this->prestations->findById($id) === null) {
            throw new InvalidArgumentException(
                'Prestation introuvable.'
            );
        }

        if ($this->prestations->isUsed($id)) {
            throw new InvalidArgumentException(
                'Cette prestation est associee a des demandes. Vous pouvez la desactiver.'
            );
        }

        try {
            return $this->prestations->delete($id);
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1451) {
                throw new InvalidArgumentException(
                    'Cette prestation est utilisee.'
                );
            }

            throw $exception;
        }
    }

    /**
     * Desactiver une prestation.
     */
    public function deactivate(
        array $admin,
        int $id
    ): bool {
        $this->requireAdmin($admin);

        $prestation = $this->prestations->findById($id);

        if ($prestation === null) {
            throw new InvalidArgumentException(
                'Prestation introuvable.'
            );
        }

        if ((int) $prestation['actif'] === 0) {
            return true;
        }

        return $this->prestations->deactivate($id);
    }

    /**
     * Valider les informations d'une prestation.
     */
    private function validate(array $data): array
    {
        $nom = $data['nom'] ?? '';
        $description = $data['description'] ?? '';
        $tarif = $data['tarif'] ?? '';

        if (
            !is_string($nom) ||
            !is_string($description) ||
            !is_scalar($tarif)
        ) {
            throw new InvalidArgumentException(
                'Donnees invalides.'
            );
        }

        $nom = trim($nom);
        $description = trim($description);

        $tarif = str_replace(
            ',',
            '.',
            trim((string) $tarif)
        );

        if (
            $nom === '' ||
            mb_strlen($nom) > 150
        ) {
            throw new InvalidArgumentException(
                'Nom de prestation invalide.'
            );
        }

        if (
            $description === '' ||
            mb_strlen($description) > 5000
        ) {
            throw new InvalidArgumentException(
                'Description invalide.'
            );
        }

        if (!preg_match(
            '/^\d{1,8}(\.\d{1,2})?$/D',
            $tarif
        )) {
            throw new InvalidArgumentException(
                'Tarif invalide.'
            );
        }

        $actif = filter_var(
            $data['actif'] ?? true,
            FILTER_VALIDATE_BOOLEAN,
            FILTER_NULL_ON_FAILURE
        );

        if ($actif === null) {
            throw new InvalidArgumentException(
                'Etat de la prestation invalide.'
            );
        }

        return [
            'nom' => $nom,
            'description' => $description,
            'tarif' => $tarif,
            'actif' => $actif
        ];
    }

    /**
     * Verifier les droits administratifs.
     */
    private function requireAdmin(array $admin): void
    {
        if (
            ($admin['role'] ?? '') !== 'administrateur' ||
            (int) ($admin['id'] ?? 0) < 1
        ) {
            throw new RuntimeException(
                'Acces interdit.'
            );
        }
    }
}