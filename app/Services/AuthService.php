<?php

declare(strict_types=1);

require_once __DIR__ . '/../Repositories/UtilisateurRepository.php';

final class AuthService
{
    private UtilisateurRepository $utilisateurs;

    public function __construct()
    {
        $this->utilisateurs = new UtilisateurRepository();
    }

    /**
     * Inscription d'un nouveau client.
     */
    public function register(array $data): int
    {
        $nom = trim((string) ($data['nom'] ?? ''));
        $prenom = trim((string) ($data['prenom'] ?? ''));
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $telephone = trim((string) ($data['telephone'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $confirmation = (string) ($data['password_confirmation'] ?? '');

        // Validation du nom et du prenom.
        if (
            $nom === '' ||
            $prenom === '' ||
            mb_strlen($nom) > 100 ||
            mb_strlen($prenom) > 100
        ) {
            throw new InvalidArgumentException(
                'Nom ou prenom invalide.'
            );
        }

        // Validation de l'adresse email.
        if (
            strlen($email) > 255 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            throw new InvalidArgumentException(
                'Adresse email invalide.'
            );
        }

        // Validation du numero de telephone.
        if (
            strlen($telephone) > 20 ||
            !preg_match('/^\+?[0-9 .-]+$/', $telephone) ||
            strlen(preg_replace('/\D/', '', $telephone)) < 8 ||
            strlen(preg_replace('/\D/', '', $telephone)) > 15
        ) {
            throw new InvalidArgumentException(
                'Numero de telephone invalide.'
            );
        }

        // Validation du mot de passe.
        if (
            mb_strlen($password) < 8 ||
            strlen($password) > 72 ||
            str_contains($password, "\0")
        ) {
            throw new InvalidArgumentException(
                'Le mot de passe doit contenir au moins 8 caracteres et au maximum 72 octets.'
            );
        }

        if ($password !== $confirmation) {
            throw new InvalidArgumentException(
                'Les mots de passe ne correspondent pas.'
            );
        }

        // Verification de l'unicite de l'email.
        if ($this->utilisateurs->findByEmail($email) !== null) {
            throw new InvalidArgumentException(
                'Cette adresse email est deja utilisee.'
            );
        }

        // Hachage du mot de passe.
        $hash = password_hash(
            $password,
            PASSWORD_BCRYPT
        );

        // Enregistrement du client.
        try {
            return $this->utilisateurs->createClient(
                $nom,
                $prenom,
                $email,
                $telephone,
                $hash
            );
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                throw new InvalidArgumentException(
                    'Cette adresse email est deja utilisee.'
                );
            }

            throw $exception;
        }
    }

    /**
     * Verification des identifiants.
     */
    public function login(
        string $email,
        string $password
    ): array {
        $email = strtolower(trim($email));

        if (
            strlen($email) > 255 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $password === '' ||
            strlen($password) > 72 ||
            str_contains($password, "\0")
        ) {
            throw new InvalidArgumentException(
                'Identifiants incorrects.'
            );
        }

        $utilisateur = $this->utilisateurs->findByEmail($email);

        if (
            $utilisateur === null ||
            !password_verify(
                $password,
                $utilisateur['mot_de_passe']
            )
        ) {
            throw new InvalidArgumentException(
                'Identifiants incorrects.'
            );
        }

        // Ne jamais retourner le mot de passe hache.
        return [
            'id' => (int) $utilisateur['id'],
            'nom' => $utilisateur['nom'],
            'prenom' => $utilisateur['prenom'],
            'email' => $utilisateur['email'],
            'role' => $utilisateur['role']
        ];
    }
}