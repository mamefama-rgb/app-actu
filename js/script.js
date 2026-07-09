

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
