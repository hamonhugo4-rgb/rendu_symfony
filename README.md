# Billetterie d'événements - Projet Symfony

Plateforme de réservation d'événements (concerts, conférences, spectacles, ateliers...) réalisée avec Symfony 7.4.

## Membres

- Hugo
- *(binôme : à compléter)*

## Fonctionnalités

- Accueil : événements à venir triés par date, filtre par catégorie
- Fiche événement avec le nombre de places restantes et la réservation
- Mes réservations (montant, état, annulation protégée par jeton CSRF)
- Mon compte (modification du nom, prénom, email)
- Administration (ROLE_ADMIN) : CRUD des événements (avec upload d'affiche) et des catégories
- Super administration (ROLE_SUPER_ADMIN) : événements complets, réservations d'un événement, inscrits du jour
- Site traduit en français et en anglais (`/fr/...` et `/en/...`)
- Pages d'erreurs 403, 404 et 500 personnalisées

## Installation

```bash
git clone URL_DU_DEPOT
cd rendu_symfony
composer install
```

Dupliquer le fichier `.env` en `.env.local` et y mettre à jour l'accès à la base de données, par exemple avec Laragon :

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/billetterie?serverVersion=8.0.30&charset=utf8mb4"
```

Puis créer la base et lancer les migrations :

```bash
php bin/console d:d:c
php bin/console d:m:m
```

Lancer le serveur :

```bash
symfony serve
```

## Créer un administrateur

1. S'inscrire sur le site via la page « Inscription ».
2. Dans PHPMyAdmin, table `utilisateur`, modifier la colonne `roles` de l'utilisateur :
   - administrateur : `["ROLE_ADMIN"]`
   - super administrateur : `["ROLE_SUPER_ADMIN"]` (possède aussi tous les droits de `ROLE_ADMIN`)
3. Se déconnecter / se reconnecter.

## Pages d'erreurs

Les pages d'erreurs personnalisées ne s'affichent qu'en environnement de production (`APP_ENV=prod` dans `.env.local`).
En développement, on peut les prévisualiser avec : `/_error/403`, `/_error/404`, `/_error/500`.
