const database = db.getSiblingDB("techcare");

const validator = {
    $jsonSchema: {
        bsonType: "object",

        required: [
            "demande_id",
            "auteur_id",
            "categorie",
            "titre",
            "description",
            "date_creation"
        ],

        properties: {

            _id: {
                bsonType: "objectId"
            },

            demande_id: {
                bsonType: "long",
                minimum: 1
            },

            auteur_id: {
                bsonType: "long",
                minimum: 1
            },

            categorie: {
                bsonType: "string",
                minLength: 1,
                maxLength: 100
            },

            titre: {
                bsonType: "string",
                minLength: 1,
                maxLength: 150
            },

            description: {
                bsonType: "string",
                minLength: 1,
                maxLength: 10000
            },

            date_creation: {
                bsonType: "date"
            },

            date_modification: {
                bsonType: "date"
            },

            informations_complementaires: {
                bsonType: "object"
            }
        }
    }
};

if (!database.getCollectionNames().includes("notes_techniques")) {

    database.createCollection("notes_techniques", {
        validator: validator,
        validationLevel: "strict",
        validationAction: "error"
    });

    print("Collection notes_techniques : CREEE");

} else {

    database.runCommand({
        collMod: "notes_techniques",
        validator: validator,
        validationLevel: "strict",
        validationAction: "error"
    });

    print("Collection notes_techniques : EXISTANTE");
}

const collection = database.getCollection("notes_techniques");

collection.createIndex(
    { demande_id: 1 },
    { name: "idx_notes_demande" }
);

collection.createIndex(
    { auteur_id: 1 },
    { name: "idx_notes_auteur" }
);

collection.createIndex(
    { categorie: 1 },
    { name: "idx_notes_categorie" }
);

collection.createIndex(
    { date_creation: -1 },
    { name: "idx_notes_date" }
);

print("");
print("=== COLLECTIONS ===");
printjson(database.getCollectionNames());

print("");
print("=== INDEX ===");
printjson(collection.getIndexes());

print("");
print("INITIALISATION MONGODB TERMINEE");