# IMDb & Co

## Présentation du projet

Ce projet a été réalisé dans le cadre d'une demande de l'entreprise **Internet Movies DataBase & co**. L'objectif est de remplacer les informations sur papier par un site où les utilisateurs peuvent retrouver les films directement en ligne.

J'ai donc créé un site qui permet de rechercher des films, de voir leurs informations et de les acheter. Pour réaliser ce projet, j'ai utilisé HTML, CSS, PHP et MySQL.

## Les fonctionnalités du site

Sur le site, il est possible de :

- Voir les derniers films ajoutés sur la page d'accueil.
- Rechercher un film avec son titre ou le nom de son réalisateur.
- Voir les films par catégorie : Action, Drame et Science-fiction.
- Consulter les informations d'un film (affiche, réalisateur, acteurs et prix).
- Cliquer sur le nom d'un réalisateur pour voir les autres films qu'il a réalisés.
- Créer un compte et se connecter ou se déconnecter.
- Ajouter des films au panier et en supprimer.
- Retrouver son panier même après s'être déconnecté.
- Voir les films achetés dans son profil.
- Changer son mot de passe.

J'ai aussi fait en sorte que le site puisse être utilisé sur ordinateur, tablette et téléphone.

## Installation

Pour faire fonctionner le projet en local, il faut :

1. Installer XAMPP.
2. Ouvrir XAMPP et démarrer Apache et MySQL.
3. Copier le dossier `Projet` dans `C:\xampp\htdocs\`.
4. Ouvrir phpMyAdmin avec cette adresse : `http://localhost/phpmyadmin`.
5. Aller dans l'onglet **Importer** et choisir le fichier `BDD/imdb_co.sql`.
6. Une fois l'importation terminée, vérifier que la base de données `imdb_co` apparaît bien dans phpMyAdmin.

Il faut aussi vérifier le port MySQL dans le fichier `includes/db.php`.

Actuellement, le port utilisé dans mon projet est :

```php
$port = 3307;
```

Si votre MySQL utilise le port 3306, il faudra simplement remplacer 3307 par 3306.

Pour accéder au site, ouvrir un navigateur et entrer :

`http://localhost/Projet/`

## Tester le site

Il n'y a pas de compte utilisateur déjà créé dans la base de données. Il faut donc commencer par créer un compte depuis la page **Inscription**.

Après l'inscription, on est automatiquement connecté. On peut ensuite tester les différentes fonctionnalités :

1. Ajouter quelques films au panier.
2. Supprimer un film ou vider le panier.
3. Cliquer sur **Commander** pour effectuer un achat.
4. Aller dans son profil pour retrouver les films achetés.
5. Se déconnecter puis se reconnecter pour vérifier que le panier est toujours enregistré.

## La base de données

Pour enregistrer les informations du site, j'ai utilisé MySQL.

La base de données contient plusieurs tables :

| Table | Ce qu'elle contient |
|---|---|
| `utilisateurs` | Les informations des comptes créés |
| `films` | Les films, leurs prix et leurs affiches |
| `categories` | Les catégories des films |
| `realisateurs` | Les informations sur les réalisateurs |
| `acteurs` | Les informations sur les acteurs |
| `films_acteurs` | Les liens entre les films et leurs acteurs |
| `panier` | Les films ajoutés au panier des utilisateurs |
| `achats` | Les films achetés |

Les informations concernant les films viennent d'IMDb. Les prix ont été définis pour le projet et ne correspondent pas à de vrais prix de vente.

## Organisation des fichiers

Voici les principaux fichiers que j'ai utilisés pour réaliser le site :

| Fichier | Rôle |
|---|---|
| `index.php` | Page d'accueil |
| `recherche.php` | Affiche les résultats d'une recherche |
| `categories.php` | Affiche les films par catégorie |
| `movie.php` | Affiche les informations d'un film |
| `realisateur.php` | Affiche les films d'un réalisateur |
| `inscription.php` | Permet de créer un compte |
| `connexion.php` | Permet de se connecter |
| `deconnexion.php` | Permet de se déconnecter |
| `ajout_panier.php` | Permet d'ajouter un film au panier |
| `panier.php` | Affiche le contenu du panier |
| `profile.php` | Page du profil utilisateur |
| `includes/` | Contient les fichiers communs du site (connexion à la base de données, header et footer) |
| `css/style.css` | Contient le CSS du site |
| `images/` | Contient les affiches des films |
| `BDD/imdb_co.sql` | Permet de créer et remplir la base de données |

## Sécurité

Pendant le développement, j'ai également utilisé quelques fonctions PHP pour sécuriser le site :

- `password_hash()` permet de hacher les mots de passe avant de les enregistrer dans la base de données.
- `password_verify()` permet de vérifier le mot de passe lors de la connexion.
- Les requêtes préparées sont utilisées pour éviter les injections SQL.
- `htmlspecialchars()` permet de protéger l'affichage des données saisies par les utilisateurs.
- Il faut être connecté pour accéder au panier et au profil.

## Auteur
Lien du dépot GitHub : github.com/CHOC-MAN77/Movies_Database
Athanase NGAIPORO-YAGBENGUE
