<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

final class UtilisateurRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Rechercher un utilisateur par son adresse email.
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "
            SELECT u.*, r.libelle AS role
            FROM utilisateurs u
            INNER JOIN roles r ON u.role_id = r.id
            WHERE u.email = :email
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'email' => $email
        ]);

        $utilisateur = $stmt->fetch();

        return $utilisateur ?: null;
    }

    /**
     * Rechercher un utilisateur par son identifiant.
     */
    public function findById(int $id): ?array
    {
        $sql = "
            SELECT u.id, u.nom, u.prenom, u.email,
                   u.telephone, u.date_creation,
                   r.libelle AS role
            FROM utilisateurs u
            INNER JOIN roles r ON u.role_id = r.id
            WHERE u.id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $utilisateur = $stmt->fetch();

        return $utilisateur ?: null;
    }

    /**
     * Enregistrer un nouveau compte client.
     */
    public function createClient(
        string $nom,
        string $prenom,
        string $email,
        string $telephone,
        string $passwordHash
    ): int {
        $sql = "
            INSERT INTO utilisateurs (
                role_id,
                nom,
                prenom,
                email,
                telephone,
                mot_de_passe
            )
            VALUES (
                (SELECT id FROM roles WHERE libelle = 'client'),
                :nom,
                :prenom,
                :email,
                :telephone,
                :mot_de_passe
            )
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            'mot_de_passe' => $passwordHash
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Recuperer la liste des clients.
     */
    public function findAllClients(): array
    {
        $sql = "
            SELECT u.id, u.nom, u.prenom,
                   u.email, u.telephone,
                   u.date_creation
            FROM utilisateurs u
            INNER JOIN roles r ON u.role_id = r.id
            WHERE r.libelle = :role
            ORDER BY u.nom, u.prenom
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'role' => 'client'
        ]);

        return $stmt->fetchAll();
    }
}
