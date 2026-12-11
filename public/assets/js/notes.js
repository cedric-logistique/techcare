'use strict';

document.querySelectorAll('.tc-confirm-delete')
    .forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const confirmation = window.confirm(
                'Voulez-vous vraiment supprimer cette note technique ?'
            );

            if (!confirmation) {
                event.preventDefault();
            }

        });

    });