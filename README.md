# Actualités Polytechniciennes — Version 1 (sans MVC)

## Pourquoi cette version est différente de la précédente

Le prof a précisé que la version 1 ne doit **pas** utiliser le patron
d'architecture **MVC** (Modèle-Vue-Contrôleur). Ici, tout est regroupé dans
`index.php` : la connexion, les requêtes SQL, la logique métier (quelle
catégorie afficher) et le HTML. C'est une approche procédurale simple,
typique d'une "version 1" avant d'introduire une architecture plus
structurée dans une version suivante.

```
actu-app/
├── connexion.php     → connexion PDO à la base (pas de classe)
├── index.php          → tout le reste : requêtes SQL + HTML mélangés
├── css/style.css
├── js/script.js
└── mglsi_news.sql
```

## Ce qui reste pareil (peu importe l'architecture)

- Le **menu de navigation reste dynamique** : il est généré par une boucle
  PHP (`foreach ($categories as $cat)`) sur le résultat d'une requête SQL
  `SELECT * FROM Categorie`. Aucune catégorie n'est écrite en dur dans le
  HTML. Ajouter une catégorie = un simple `INSERT` dans phpMyAdmin, sans
  toucher au code.
- L'**Accueil** regroupe tous les articles (toutes catégories confondues).
- Chaque **rubrique** (Sport, Santé, Education, Politique, ...) n'affiche
  que ses propres articles, via `?categorie=id` dans l'URL.

## Installation

Identique à la version précédente :
1. Copier ce dossier dans `C:\xampp\htdocs\actu-app`
2. Importer `mglsi_news.sql` dans phpMyAdmin
3. Vérifier les identifiants dans `connexion.php`
4. Ouvrir `http://localhost/actu-app/`
