
// ==================================================
// TECHCARE - Fonctionnalités métier
// ==================================================

// 1. Catalogue des prestations

const prestations = [
    {
        id: "diagnostic",
        nom: "Diagnostic informatique",
        prix: 29,
        description: "Identification des problèmes matériels et logiciels.",
        icone: "🔍"
    },
    {
        id: "reparation",
        nom: "Réparation ordinateur",
        prix: 69,
        description: "Dépannage et remise en état de votre ordinateur.",
        icone: "🛠️"
    },
    {
        id: "nettoyage",
        nom: "Suppression de logiciels indésirables",
        prix: 49,
        description: "Nettoyage des logiciels indésirables et sécurisation.",
        icone: "🛡️"
    },
    {
        id: "installation",
        nom: "Installation et configuration",
        prix: 59,
        description: "Installation de logiciels et configuration des équipements.",
        icone: "⚙️"
    }
];

// 2. Récupération des éléments HTML

const servicesList = document.getElementById("services-list");
const recherche = document.getElementById("recherche");
const formulaire = document.getElementById("intervention-form");
const prestationSelect = document.getElementById("prestation");
const prixEstime = document.getElementById("prix-estime");

const recapitulatif = document.getElementById("recapitulatif");
const recapitulatifContenu = document.getElementById("recapitulatif-contenu");

const boutonModifier = document.getElementById("modifier");
const boutonConfirmer = document.getElementById("confirmer");
const confirmation = document.getElementById("confirmation");

const boutonValidation = formulaire.querySelector(
    'button[type="submit"]'
);

let demandeEnCours = null;

// Activation du formulaire JavaScript

formulaire.noValidate = true;
boutonValidation.disabled = false;

// 3. Création sécurisée des éléments HTML

function creerElement(balise, classe, texte) {
    const element = document.createElement(balise);

    if (classe) {
        element.className = classe;
    }

    if (texte !== undefined) {
        element.textContent = texte;
    }

    return element;
}

// 4. Affichage dynamique du catalogue

function afficherPrestations(liste) {
    servicesList.replaceChildren();

    if (liste.length === 0) {
        const message = creerElement(
            "p",
            "",
            "Aucune prestation trouvée."
        );

        servicesList.appendChild(message);
        return;
    }

    liste.forEach(function (prestation) {

        const carte = creerElement(
            "article",
            "service-card"
        );

        const icone = creerElement(
            "span",
            "service-icon",
            prestation.icone
        );

        icone.setAttribute("aria-hidden", "true");

        const titre = creerElement(
            "h3",
            "",
            prestation.nom
        );

        const description = creerElement(
            "p",
            "",
            prestation.description
        );

        const prix = creerElement(
            "strong",
            "price",
            prestation.prix + " €"
        );

        const bouton = creerElement(
            "button",
            "btn select-service",
            "Sélectionner"
        );

        bouton.type = "button";
        bouton.dataset.service = prestation.id;

        bouton.addEventListener("click", function () {
            selectionnerPrestation(prestation.id);
        });

        carte.append(
            icone,
            titre,
            description,
            prix,
            bouton
        );

        servicesList.appendChild(carte);
    });
}

// 5. Génération des options et du tableau tarifaire

function initialiserCatalogue() {

    prestationSelect.replaceChildren();

    const optionVide = creerElement(
        "option",
        "",
        "Choisir une prestation"
    );

    optionVide.value = "";
    prestationSelect.appendChild(optionVide);

    const tableau = document.querySelector("#tarifs tbody");
    tableau.replaceChildren();

    prestations.forEach(function (prestation) {

        const option = creerElement(
            "option",
            "",
            prestation.nom
        );

        option.value = prestation.id;
        prestationSelect.appendChild(option);

        const ligne = document.createElement("tr");

        const nom = creerElement(
            "td",
            "",
            prestation.nom
        );

        const prix = creerElement(
            "td",
            "",
            prestation.prix + " €"
        );

        ligne.append(nom, prix);
        tableau.appendChild(ligne);
    });
}

// 6. Recherche d'une prestation

function normaliserTexte(texte) {
    return texte
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase()
        .trim();
}

recherche.addEventListener("input", function () {

    const terme = normaliserTexte(recherche.value);

    const resultats = prestations.filter(function (prestation) {

        return normaliserTexte(prestation.nom).includes(terme)
            || normaliserTexte(prestation.description).includes(terme);
    });

    afficherPrestations(resultats);
});

// 7. Sélection et affichage automatique du prix

function selectionnerPrestation(id) {

    prestationSelect.value = id;

    ouvrirFormulaire();
    actualiserPrix();
    effacerErreur("prestation");

    prestationSelect.focus({ preventScroll: true });

    document.getElementById("intervention").scrollIntoView({
        block: "start"
    });
}

function actualiserPrix() {

    const prestation = prestations.find(function (element) {
        return element.id === prestationSelect.value;
    });

    prixEstime.textContent = prestation
        ? prestation.prix + " €"
        : "—";
}

prestationSelect.addEventListener("change", function () {
    actualiserPrix();
    effacerErreur("prestation");
});

// 8. Gestion des messages d'erreur

function afficherErreur(champ, message) {

    const element = document.getElementById(champ);
    const erreur = document.getElementById(champ + "-error");

    erreur.textContent = message;

    element.classList.add("invalid");
    element.setAttribute("aria-invalid", "true");
    element.setAttribute("aria-describedby", erreur.id);
}

function effacerErreur(champ) {

    const element = document.getElementById(champ);
    const erreur = document.getElementById(champ + "-error");

    erreur.textContent = "";

    element.classList.remove("invalid");
    element.removeAttribute("aria-invalid");
}

function effacerToutesLesErreurs() {

    const champs = [
        "nom",
        "prenom",
        "email",
        "telephone",
        "prestation",
        "description"
    ];

    champs.forEach(effacerErreur);
}

// 9. Récupération des données du formulaire

function recupererDonnees() {

    return {
        nom: document.getElementById("nom").value.trim(),
        prenom: document.getElementById("prenom").value.trim(),
        email: document.getElementById("email").value.trim(),
        telephone: document.getElementById("telephone").value.trim(),
        prestation: prestationSelect.value,
        description: document.getElementById("description").value.trim()
    };
}

// 10. Validation des données

function validerDonnees(donnees) {

    let valide = true;

    const formatNom = /^[\p{L}\p{M}][\p{L}\p{M} '\u2019-]*$/u;

    const formatEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    const telephoneNettoye = donnees.telephone.replace(
        /[\s().-]/g,
        ""
    );

    const formatTelephone = /^\+?\d{8,15}$/;

    effacerToutesLesErreurs();

    if (!formatNom.test(donnees.nom)) {

        afficherErreur(
            "nom",
            "Veuillez saisir un nom valide."
        );

        valide = false;
    }

    if (!formatNom.test(donnees.prenom)) {

        afficherErreur(
            "prenom",
            "Veuillez saisir un prénom valide."
        );

        valide = false;
    }

    if (!formatEmail.test(donnees.email)) {

        afficherErreur(
            "email",
            "Veuillez saisir une adresse électronique valide."
        );

        valide = false;
    }

    if (!formatTelephone.test(telephoneNettoye)) {

        afficherErreur(
            "telephone",
            "Veuillez saisir un numéro de téléphone valide."
        );

        valide = false;
    }

    const prestationExiste = prestations.some(function (element) {
        return element.id === donnees.prestation;
    });

    if (!prestationExiste) {

        afficherErreur(
            "prestation",
            "Veuillez sélectionner une prestation."
        );

        valide = false;
    }

    if (donnees.description.length < 20) {

        afficherErreur(
            "description",
            "La description doit contenir au moins 20 caractères."
        );

        valide = false;
    }

    return valide;
}

// 11. Affichage sécurisé du récapitulatif

function ajouterInformation(libelle, valeur) {

    const ligne = document.createElement("p");

    const titre = creerElement(
        "strong",
        "",
        libelle + " : "
    );

    const contenu = creerElement(
        "span",
        "",
        valeur
    );

    ligne.append(titre, contenu);
    recapitulatifContenu.appendChild(ligne);
}

function afficherRecapitulatif(donnees) {

    const prestation = prestations.find(function (element) {
        return element.id === donnees.prestation;
    });

    recapitulatifContenu.replaceChildren();

    ajouterInformation("Nom", donnees.nom);
    ajouterInformation("Prénom", donnees.prenom);
    ajouterInformation("Email", donnees.email);
    ajouterInformation("Téléphone", donnees.telephone);
    ajouterInformation("Prestation", prestation.nom);
    ajouterInformation("Tarif", prestation.prix + " €");
    ajouterInformation("Description", donnees.description);

    formulaire.hidden = true;
    confirmation.hidden = true;
    recapitulatif.hidden = false;

    recapitulatif.scrollIntoView({
        block: "start"
    });

    boutonModifier.focus({ preventScroll: true });
}

// 12. Traitement du formulaire

formulaire.addEventListener("submit", function (event) {

    event.preventDefault();

    const donnees = recupererDonnees();

    if (!validerDonnees(donnees)) {

        const premierChampInvalide =
            formulaire.querySelector(".invalid");

        if (premierChampInvalide) {
            premierChampInvalide.focus();
        }

        return;
    }

    demandeEnCours = donnees;

    afficherRecapitulatif(donnees);
});

// 13. Modification de la demande

function ouvrirFormulaire() {

    demandeEnCours = null;

    recapitulatif.hidden = true;
    confirmation.hidden = true;
    formulaire.hidden = false;
}

boutonModifier.addEventListener("click", function () {

    ouvrirFormulaire();

    formulaire.scrollIntoView({
        block: "start"
    });

    document.getElementById("nom").focus({
        preventScroll: true
    });
});

// 14. Confirmation simulée

boutonConfirmer.addEventListener("click", function () {

    if (!demandeEnCours) {
        return;
    }

    recapitulatif.hidden = true;

    confirmation.textContent =
        "Votre demande a été confirmée en simulation. " +
        "Aucune donnée n'a été envoyée à un serveur.";

    confirmation.hidden = false;

    formulaire.reset();
    formulaire.hidden = false;

    actualiserPrix();
    effacerToutesLesErreurs();

    demandeEnCours = null;
    recapitulatifContenu.replaceChildren();

    confirmation.scrollIntoView({
        block: "center"
    });
});

// 15. Suppression des erreurs pendant la saisie

const champs = [
    "nom",
    "prenom",
    "email",
    "telephone",
    "description"
];

champs.forEach(function (champ) {

    document.getElementById(champ).addEventListener(
        "input",
        function () {
            effacerErreur(champ);
            confirmation.hidden = true;
        }
    );
});

// 16. Initialisation de l'application

initialiserCatalogue();
afficherPrestations(prestations);
actualiserPrix();

console.log("Application TechCare initialisée.");
