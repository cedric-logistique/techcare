<?php

declare(strict_types=1);

require_once __DIR__ . '/../Repositories/NoteTechniqueRepository.php';
require_once __DIR__ . '/../Repositories/DemandeRepository.php';
require_once __DIR__ . '/../Repositories/UtilisateurRepository.php';
require_once __DIR__ . '/../Repositories/AffectationRepository.php';

final class NoteTechniqueService
{
    private NoteTechniqueRepository $notes;
    private DemandeRepository $demandes;
    private UtilisateurRepository $utilisateurs;
    private AffectationRepository $affectations;

    public function __construct()
    {
        $this->notes = new NoteTechniqueRepository();
        $this->demandes = new DemandeRepository();
        $this->utilisateurs = new UtilisateurRepository();
        $this->affectations = new AffectationRepository();
    }

    // Ajouter une note technique

    public function create(
        array $user,
        int $demandeId,
        array $data
    ): string {

        $this->requireRole($user, 'technicien');

        $this->verifyDemande($demandeId);

        $this->verifyAffectation(
            $user,
            $demandeId
        );

        $data = $this->validate($data);

        return $this->notes->create(
            $demandeId,
            (int) $user['id'],
            $data['categorie'],
            $data['titre'],
            $data['description'],
            $data['informations_complementaires']
        );
    }

    // Consulter les notes d'une intervention

    public function getByDemande(
        array $user,
        int $demandeId
    ): array {

        $this->requireRole(
            $user,
            'administrateur',
            'technicien'
        );

        $this->verifyDemande($demandeId);

        if ($user['role'] === 'technicien') {

            $this->verifyAffectation(
                $user,
                $demandeId
            );
        }

        return $this->notes->findByDemande(
            $demandeId
        );
    }

    // Consulter une note precise

    public function getDetail(
        array $user,
        string $id
    ): array {

        $this->requireRole(
            $user,
            'administrateur',
            'technicien'
        );

        $note = $this->notes->findById($id);

        if ($note === null) {

            throw new InvalidArgumentException(
                'Note technique introuvable.'
            );
        }

        $demandeId = (int) (string) $note['demande_id'];

        $this->verifyDemande($demandeId);

        if ($user['role'] === 'technicien') {

            $this->verifyAffectation(
                $user,
                $demandeId
            );
        }

        return $note;
    }

    // Rechercher des notes techniques

    public function search(
        array $user,
        string $recherche = '',
        ?string $categorie = null,
        ?int $demandeId = null,
        ?int $auteurId = null
    ): array {

        $this->requireRole(
            $user,
            'administrateur',
            'technicien'
        );

        $recherche = trim($recherche);

        if (mb_strlen($recherche) > 255) {

            throw new InvalidArgumentException(
                'Recherche trop longue.'
            );
        }

        if (
            $categorie !== null &&
            mb_strlen($categorie) > 100
        ) {

            throw new InvalidArgumentException(
                'Categorie invalide.'
            );
        }

        if ($demandeId !== null) {

            $this->verifyDemande($demandeId);

            if ($user['role'] === 'technicien') {

                $this->verifyAffectation(
                    $user,
                    $demandeId
                );
            }
        }

        $notes = $this->notes->search(
            $recherche,
            $categorie,
            $demandeId,
            $auteurId
        );

        if ($user['role'] === 'administrateur') {

            return $notes;
        }

        // Limiter les resultats aux interventions affectees

        $interventions = $this->affectations
            ->findByTechnicien((int) $user['id']);

        $idsAutorises = array_map(
            static fn(array $demande): int =>
                (int) $demande['id'],
            $interventions
        );

        return array_values(
            array_filter(
                $notes,
                static fn(array $note): bool =>
                    in_array(
                        (int) (string) $note['demande_id'],
                        $idsAutorises,
                        true
                    )
            )
        );
    }

    // Modifier une note

    public function update(
        array $user,
        string $id,
        array $data
    ): bool {

        $this->requireRole($user, 'technicien');

        $note = $this->getDetail($user, $id);

        $this->verifyAuteur($user, $note);

        $data = $this->validate($data);

        return $this->notes->update(
            $id,
            $data['categorie'],
            $data['titre'],
            $data['description'],
            $data['informations_complementaires']
        );
    }

    // Supprimer une note

    public function delete(
        array $user,
        string $id
    ): bool {

        $this->requireRole($user, 'technicien');

        $note = $this->getDetail($user, $id);

        $this->verifyAuteur($user, $note);

        return $this->notes->delete($id);
    }

    // Verification des roles et de l'utilisateur MySQL

    private function requireRole(
        array $user,
        string ...$roles
    ): void {

        $id = filter_var(
            $user['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {

            throw new InvalidArgumentException(
                'Utilisateur invalide.'
            );
        }

        $utilisateur = $this->utilisateurs->findById($id);

        if (
            $utilisateur === null ||
            $utilisateur['role'] !== ($user['role'] ?? '') ||
            !in_array($utilisateur['role'], $roles, true)
        ) {

            throw new InvalidArgumentException(
                'Acces interdit.'
            );
        }
    }

    // Verification de l'existence de la demande

    private function verifyDemande(
        int $demandeId
    ): void {

        if (
            $demandeId < 1 ||
            $this->demandes->findById($demandeId) === null
        ) {

            throw new InvalidArgumentException(
                'Intervention introuvable.'
            );
        }
    }

    // Verification de l'affectation du technicien

    private function verifyAffectation(
        array $user,
        int $demandeId
    ): void {

        if (!$this->affectations->exists(
            $demandeId,
            (int) $user['id']
        )) {

            throw new InvalidArgumentException(
                'Vous ne disposez pas de cette intervention.'
            );
        }
    }

    // Verification du proprietaire de la note

    private function verifyAuteur(
        array $user,
        array $note
    ): void {

        if (
            (int) (string) $note['auteur_id']
                !== (int) $user['id']
        ) {

            throw new InvalidArgumentException(
                'Vous pouvez uniquement gerer vos propres notes.'
            );
        }
    }

    // Validation des donnees

    private function validate(array $data): array
    {
        foreach (
            ['categorie', 'titre', 'description']
            as $champ
        ) {

            if (
                !isset($data[$champ]) ||
                !is_string($data[$champ])
            ) {

                throw new InvalidArgumentException(
                    'Champ invalide : ' . $champ
                );
            }
        }

        $categorie = trim($data['categorie']);
        $titre = trim($data['titre']);
        $description = trim($data['description']);

        if (
            $categorie === '' ||
            mb_strlen($categorie) > 100
        ) {

            throw new InvalidArgumentException(
                'Categorie obligatoire : 100 caracteres maximum.'
            );
        }

        if (
            $titre === '' ||
            mb_strlen($titre) > 150
        ) {

            throw new InvalidArgumentException(
                'Titre obligatoire : 150 caracteres maximum.'
            );
        }

        if (
            $description === '' ||
            mb_strlen($description) > 10000
        ) {

            throw new InvalidArgumentException(
                'Description obligatoire : 10000 caracteres maximum.'
            );
        }

        $informations =
            $data['informations_complementaires'] ?? [];

        // Accepter un objet JSON depuis le formulaire

        if (is_string($informations)) {

            $informations = trim($informations);

            if ($informations === '') {

                $informations = [];

            } else {

                try {

                    $objet = json_decode(
                        $informations,
                        false,
                        32,
                        JSON_THROW_ON_ERROR
                    );

                } catch (JsonException $e) {

                    throw new InvalidArgumentException(
                        'Informations JSON invalides.'
                    );
                }

                if (!$objet instanceof stdClass) {

                    throw new InvalidArgumentException(
                        'Un objet JSON est attendu.'
                    );
                }

                $informations = (array) $objet;
            }
        }

        if (
            !is_array($informations) ||
            (
                $informations !== [] &&
                array_is_list($informations)
            )
        ) {

            throw new InvalidArgumentException(
                'Informations complementaires invalides.'
            );
        }

        $this->validateInformations($informations);

        $json = json_encode(
            $informations,
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );

        if (strlen($json) > 20000) {

            throw new InvalidArgumentException(
                'Informations complementaires trop volumineuses.'
            );
        }

        return [
            'categorie' => $categorie,
            'titre' => $titre,
            'description' => $description,
            'informations_complementaires' => $informations
        ];
    }

    // Refuser les cles MongoDB problematiques

    private function validateInformations(
        array|stdClass $informations,
        int $profondeur = 0
    ): void {

        if ($profondeur > 10) {

            throw new InvalidArgumentException(
                'Structure des informations trop profonde.'
            );
        }

        foreach ($informations as $cle => $valeur) {

            $cle = (string) $cle;

            if (
                $cle === '' ||
                str_starts_with($cle, '$') ||
                str_contains($cle, '.') ||
                str_contains($cle, "\0")
            ) {

                throw new InvalidArgumentException(
                    'Cle technique invalide.'
                );
            }

            if (
                is_array($valeur) ||
                $valeur instanceof stdClass
            ) {

                $this->validateInformations(
                    $valeur,
                    $profondeur + 1
                );

            } elseif (
                !is_scalar($valeur) &&
                $valeur !== null
            ) {

                throw new InvalidArgumentException(
                    'Valeur technique invalide.'
                );
            }
        }
    }
}