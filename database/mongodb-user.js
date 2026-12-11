const database = db.getSiblingDB("techcare");

const username = process.env.MONGO_APP_USERNAME;
const password = process.env.MONGO_APP_PASSWORD;

if (!username || !password) {
    throw new Error(
        "Identifiants applicatifs manquants."
    );
}

const roles = [
    {
        role: "readWrite",
        db: "techcare"
    }
];

if (!database.getUser(username)) {

    database.createUser({
        user: username,
        pwd: password,
        roles: roles
    });

    print("Compte applicatif MongoDB : CREE");

} else {

    database.updateUser(username, {
        pwd: password,
        roles: roles
    });

    print("Compte applicatif MongoDB : MIS A JOUR");
}

const user = database.getUser(username);

print("Utilisateur : " + user.user);

print("Base d'authentification : " + user.db);

print("Permissions :");

printjson(user.roles);