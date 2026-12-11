<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/mongodb.php';

use MongoDB\Collection;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\Int64;
use MongoDB\BSON\UTCDateTime;
use MongoDB\BSON\Regex;

final class NoteTechniqueRepository
{
    private Collection $collection;

    public function __construct()
    {
        $this->collection = MongoDBConnection::getDatabase()
            ->selectCollection(
                'notes_techniques',
                [
                    'typeMap' => [
                        'root' => 'array',
                        'document' => 'array',
                        'array' => 'array'
                    ]
                ]
            );
    }

    // CREATE : ajouter une note technique

    public function create(
        int $demandeId,
        int $auteurId,
        string $categorie,
        string $titre,
        string $description,
        array $informations = []
    ): string {

        $document = [
            'demande_id' => new Int64((string) $demandeId),
            'auteur_id' => new Int64((string) $auteurId),
            'categorie' => $categorie,
            'titre' => $titre,
            'description' => $description,
            'date_creation' => new UTCDateTime(),
            'informations_complementaires' => (object) $informations
        ];

        $resultat = $this->collection->insertOne($document);

        return (string) $resultat->getInsertedId();
    }

    // READ : recuperer toutes les notes

    public function findAll(): array
    {
        return $this->collection->find(
            [],
            [
                'sort' => [
                    'date_creation' => -1
                ]
            ]
        )->toArray();
    }

    // READ : rechercher une note par identifiant

    public function findById(string $id): ?array
    {
        if (!$this->isValidId($id)) {
            return null;
        }

        return $this->collection->findOne([
            '_id' => new ObjectId($id)
        ]);
    }

    // READ : rechercher les notes d'une intervention

    public function findByDemande(int $demandeId): array
    {
        return $this->collection->find(
            [
                'demande_id' => new Int64(
                    (string) $demandeId
                )
            ],
            [
                'sort' => [
                    'date_creation' => -1
                ]
            ]
        )->toArray();
    }

    // READ : rechercher les notes d'un technicien

    public function findByAuteur(int $auteurId): array
    {
        return $this->collection->find(
            [
                'auteur_id' => new Int64(
                    (string) $auteurId
                )
            ],
            [
                'sort' => [
                    'date_creation' => -1
                ]
            ]
        )->toArray();
    }

    // SEARCH : recherche multicritere

    public function search(
        string $recherche = '',
        ?string $categorie = null,
        ?int $demandeId = null,
        ?int $auteurId = null
    ): array {

        $filter = [];

        if ($recherche !== '') {

            $regex = new Regex(
                preg_quote($recherche, '/'),
                'i'
            );

            $filter['$or'] = [
                ['titre' => $regex],
                ['description' => $regex],
                ['categorie' => $regex]
            ];
        }

        if ($categorie !== null && $categorie !== '') {
            $filter['categorie'] = $categorie;
        }

        if ($demandeId !== null) {

            $filter['demande_id'] = new Int64(
                (string) $demandeId
            );
        }

        if ($auteurId !== null) {

            $filter['auteur_id'] = new Int64(
                (string) $auteurId
            );
        }

        return $this->collection->find(
            $filter,
            [
                'sort' => [
                    'date_creation' => -1
                ]
            ]
        )->toArray();
    }

    // UPDATE : modifier une note technique

    public function update(
        string $id,
        string $categorie,
        string $titre,
        string $description,
        array $informations = []
    ): bool {

        if (!$this->isValidId($id)) {
            return false;
        }

        $resultat = $this->collection->updateOne(
            [
                '_id' => new ObjectId($id)
            ],
            [
                '$set' => [
                    'categorie' => $categorie,
                    'titre' => $titre,
                    'description' => $description,
                    'informations_complementaires' => (object) $informations,
                    'date_modification' => new UTCDateTime()
                ]
            ]
        );

        return $resultat->getMatchedCount() === 1;
    }

    // DELETE : supprimer une note technique

    public function delete(string $id): bool
    {
        if (!$this->isValidId($id)) {
            return false;
        }

        $resultat = $this->collection->deleteOne([
            '_id' => new ObjectId($id)
        ]);

        return $resultat->getDeletedCount() === 1;
    }

    // COUNT : compter les notes

    public function count(): int
    {
        return $this->collection->countDocuments();
    }

    // Verification du format ObjectId

    private function isValidId(string $id): bool
    {
        return preg_match(
            '/^[a-fA-F0-9]{24}$/D',
            $id
        ) === 1;
    }
}