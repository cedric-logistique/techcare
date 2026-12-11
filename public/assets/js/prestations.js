"use strict";

document.querySelectorAll(".tc-delete-form").forEach(function (form) {
    form.addEventListener("submit", function (event) {
        const confirmation = window.confirm(
            "Voulez-vous vraiment supprimer cette prestation ?"
        );

        if (!confirmation) {
            event.preventDefault();
        }
    });
});