"use strict";

const recherche = document.getElementById("recherche-client");

const lignes = document.querySelectorAll(
    "#table-clients tbody tr"
);

if (recherche) {
    recherche.addEventListener("input", function () {
        const valeur = recherche.value.toLowerCase().trim();

        lignes.forEach(function (ligne) {
            ligne.hidden = !ligne.textContent
                .toLowerCase()
                .includes(valeur);
        });
    });
}