# 1. Ajouter un nouveau menu (une nouvelle catégorie)
INSERT INTO Categorie (libelle) VALUES ('Culture');
# Retournez sur http://localhost/actu-app/ et rafraîchissez (F5)


INSERT INTO Article (titre, contenu, categorie)
VALUES ('Festival international de jazz de Saint-Louis', 
        'Le festival revient cette année avec une programmation exceptionnelle mêlant artistes sénégalais et internationaux...', 
        5);