const database = db.getSiblingDB("techcare");

const collection = database.getCollection("notes_techniques");

const notes = [
    {
        demande_id: NumberLong("2"),
        auteur_id: NumberLong("8"),
        categorie: "Diagnostic matériel",
        titre: "Diagnostic du disque dur",
        description: "Le disque présente plusieurs erreurs de lecture. Un remplacement est recommandé.",
        date_creation: ISODate("2026-12-03T09:30:00Z"),
        informations_complementaires: {
            marque: "Dell",
            systeme_exploitation: "Windows 11",
            stockage: "512 Go",
            memoire_ram: "16 Go",
            diagnostic: "Défaillance du disque"
        }
    },
    {
        demande_id: NumberLong("2"),
        auteur_id: NumberLong("9"),
        categorie: "Réparation",
        titre: "Préparation du remplacement du disque",
        description: "Sauvegarde des données utilisateur avant remplacement du disque défectueux.",
        date_creation: ISODate("2026-12-03T14:00:00Z"),
        informations_complementaires: {
            composant: "SSD",
            capacite: "1 To",
            sauvegarde_effectuee: true
        }
    },
    {
        demande_id: NumberLong("3"),
        auteur_id: NumberLong("10"),
        categorie: "Sécurité informatique",
        titre: "Suppression des logiciels indésirables",
        description: "Analyse complète du système et suppression des logiciels malveillants détectés.",
        date_creation: ISODate("2026-12-04T10:15:00Z"),
        informations_complementaires: {
            antivirus: "Microsoft Defender",
            menaces_detectees: 4,
            menaces_supprimees: 4,
            analyse_complete: true
        }
    },
    {
        demande_id: NumberLong("4"),
        auteur_id: NumberLong("8"),
        categorie: "Installation",
        titre: "Préparation de l'installation",
        description: "Vérification de la compatibilité du matériel avant installation du système.",
        date_creation: ISODate("2026-12-05T11:00:00Z"),
        informations_complementaires: {
            systeme_cible: "Windows 11",
            processeur: "Intel Core i5",
            memoire_ram: "8 Go",
            compatibilite: true
        }
    },
    {
        demande_id: NumberLong("6"),
        auteur_id: NumberLong("9"),
        categorie: "Configuration",
        titre: "Configuration des logiciels",
        description: "Installation des logiciels demandés et vérification de leur fonctionnement.",
        date_creation: ISODate("2026-12-07T15:30:00Z"),
        informations_complementaires: {
            logiciels: [
                "LibreOffice",
                "Mozilla Firefox",
                "VLC"
            ],
            mises_a_jour: true,
            tests_fonctionnels: "Réussis"
        }
    },
    {
        demande_id: NumberLong("8"),
        auteur_id: NumberLong("10"),
        categorie: "Diagnostic logiciel",
        titre: "Analyse des ralentissements",
        description: "Identification des applications consommant excessivement les ressources du système.",
        date_creation: ISODate("2026-12-09T09:00:00Z"),
        informations_complementaires: {
            utilisation_cpu: "95 %",
            utilisation_ram: "87 %",
            solution_proposee: "Optimisation des applications au démarrage"
        }
    }
];

let inserted = 0;

for (const note of notes) {

    const result = collection.updateOne(
        {
            demande_id: note.demande_id,
            auteur_id: note.auteur_id,
            titre: note.titre
        },
        {
            $setOnInsert: note
        },
        {
            upsert: true
        }
    );

    inserted += result.upsertedCount;
}

print("=== INITIALISATION DES NOTES TECHNIQUES ===");

print("Nouvelles notes inserees : " + inserted);

print("Nombre total de notes : " + collection.countDocuments());

print("");
print("=== NOTES ENREGISTREES ===");

collection.find(
    {},
    {
        _id: 0,
        demande_id: 1,
        auteur_id: 1,
        categorie: 1,
        titre: 1
    }
).sort({
    demande_id: 1
}).forEach(function(note) {
    printjson(note);
});

print("");
print("INITIALISATION TERMINEE");