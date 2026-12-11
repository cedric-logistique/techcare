"use strict";

const prestation = document.getElementById("prestation_id");
const tarifAffiche = document.getElementById("tarif-affiche");

function actualiserTarif() {
    if (!prestation || !tarifAffiche) {
        return;
    }

    const option = prestation.options[prestation.selectedIndex];
    const tarif = option?.dataset.tarif;

    tarifAffiche.textContent = tarif
        ? Number(tarif).toLocaleString("fr-FR", {
            style: "currency",
            currency: "EUR"
        })
        : "-- €";
}

if (prestation) {
    prestation.addEventListener("change", actualiserTarif);
    actualiserTarif();
}