/**
 * COUCHE JAVASCRIPT (comportement côté client)
 * ------------------------------------------------
 * Ce fichier n'a aucun rôle dans l'affichage des données (ça, c'est le
 * travail de PHP côté serveur). Il ajoute uniquement de l'interactivité
 * une fois la page chargée dans le navigateur : ici, on met en
 * évidence la carte d'article survolée par la souris, en lui ajoutant
 * / retirant dynamiquement la classe CSS "card-hover".
 */

document.addEventListener('DOMContentLoaded', function () {
    const cartes = document.querySelectorAll('.article-card');

    cartes.forEach(function (carte) {
        carte.addEventListener('mouseenter', function () {
            carte.classList.add('card-hover');
        });

        carte.addEventListener('mouseleave', function () {
            carte.classList.remove('card-hover');
        });
    });
});
