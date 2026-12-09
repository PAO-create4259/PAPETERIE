# To-do list --- Application de gestion d'une papeterie

**Technologie :** PHP avec FlightPHP\
**Organisation :** travail en binôme\
**Objectif :** réaliser une application web de gestion d'une papeterie
en respectant les fonctionnalités et les livrables du cahier des charges
de l'ITU.

> Cochez les tâches au fur et à mesure. Les éléments du niveau 1 et du
> niveau 2 sont prioritaires. Le niveau 3 correspond aux fonctionnalités
> avancées.

------------------------------------------------------------------------

## 1. Périmètre fonctionnel de la papeterie

### Entités principales

-   [ ] `User` : comptes des employés, gestionnaires et administrateurs.
-   [ ] `Customer` : clients de la papeterie.
-   [ ] `Category` : catégories de fournitures (stylos, cahiers,
    papiers, etc.).
-   [ ] `Product` : produits vendus par la papeterie.
-   [ ] `Order` : commandes des clients.
-   [ ] `OrderLine` : produits et quantités contenus dans une commande.
-   [ ] `AuditLog` *(facultatif, niveau avancé)* : journal des actions.

### Relations à modéliser

-   [ ] Un client peut passer plusieurs commandes.
-   [ ] Une commande contient plusieurs lignes de commande.
-   [ ] Chaque ligne de commande concerne un produit.
-   [ ] Un produit appartient à une catégorie.

### Rôles à définir

-   [ ] Visiteur : personne non connectée.
-   [ ] Utilisateur : employé qui saisit les commandes.
-   [ ] Gestionnaire : responsable de l'activité.
-   [ ] Administrateur : responsable des comptes et des droits.
-   [ ] Rédiger un tableau précisant les droits de chaque rôle.

------------------------------------------------------------------------

## 2. Répartition des tâches

## Membre 1 --- Authentification, autorisation, clients et profil

### A. Préparation du projet

-   [ ] Créer le dépôt Git.
-   [ ] Initialiser le projet avec FlightPHP.
-   [ ] Configurer la connexion à la base de données.
-   [ ] Définir l'organisation des dossiers.
-   [ ] Définir les conventions de nommage et la structure des routes.
-   [ ] Préparer le fichier `README.md`.
-   [ ] Ajouter le fichier `.gitignore`.
-   [ ] Prévoir la configuration des variables d'environnement.

### B. Base de données --- partie membre 1

-   [ ] Concevoir la table `User`.
-   [ ] Concevoir la table `Customer`.
-   [ ] Définir les clés primaires et étrangères nécessaires.
-   [ ] Définir les types, contraintes et valeurs par défaut.
-   [ ] Préparer des données de démonstration pour les utilisateurs et
    les clients.

### C. Authentification

-   [ ] Créer la page de connexion.
-   [ ] Créer la page d'inscription.
-   [ ] Développer le traitement de connexion.
-   [ ] Développer la déconnexion.
-   [ ] Mettre en place les sessions.
-   [ ] Hacher les mots de passe (ne jamais les stocker en clair).
-   [ ] Protéger les pages réservées aux utilisateurs connectés.
-   [ ] Prévoir des messages d'erreur neutres.
-   [ ] Gérer les tentatives de connexion incorrectes.

### D. Autorisation

-   [ ] Définir les quatre rôles.
-   [ ] Définir les permissions de chaque rôle avec le membre 2.
-   [ ] Mettre en place les vérifications des rôles côté serveur.
-   [ ] Protéger les routes et les actions selon les permissions.
-   [ ] Empêcher un utilisateur de modifier lui-même son rôle ou ses
    privilèges.
-   [ ] Tester l'accès direct à une route interdite.

### E. Gestion des clients

-   [ ] Créer la liste des clients.
-   [ ] Ajouter un client.
-   [ ] Consulter la fiche détaillée d'un client.
-   [ ] Modifier les informations d'un client.
-   [ ] Supprimer un client avec confirmation.
-   [ ] Ajouter une recherche.
-   [ ] Ajouter des filtres pertinents.
-   [ ] Ajouter un tri.
-   [ ] Ajouter une pagination.
-   [ ] Prévoir un message lorsque la liste est vide.
-   [ ] Gérer le cas d'un client inexistant.
-   [ ] Définir ce qui se passe lorsqu'un client possède déjà des
    commandes.

### F. Profil et paramètres

-   [ ] Afficher les informations du compte connecté.
-   [ ] Modifier les informations personnelles.
-   [ ] Permettre le changement de mot de passe.
-   [ ] Vérifier l'ancien mot de passe avant le changement.
-   [ ] Ne pas permettre la modification du rôle depuis le profil.

**Résultats attendus du membre 1 :** authentification, autorisation,
gestion des clients et profil fonctionnels et testés.

------------------------------------------------------------------------

## Membre 2 --- Catégories, produits, commandes et tableau de bord

### A. Base de données --- partie membre 2

-   [ ] Concevoir la table `Category`.
-   [ ] Concevoir la table `Product`.
-   [ ] Concevoir la table `Order`.
-   [ ] Concevoir la table `OrderLine`.
-   [ ] Définir les clés primaires et étrangères nécessaires.
-   [ ] Définir les types, contraintes et valeurs par défaut.
-   [ ] Préparer des données de démonstration pour les catégories,
    produits et commandes.
-   [ ] Valider les relations avec le membre 1.

### B. Gestion des catégories

-   [ ] Créer la liste des catégories.
-   [ ] Ajouter une catégorie.
-   [ ] Consulter une catégorie.
-   [ ] Modifier une catégorie.
-   [ ] Supprimer une catégorie avec confirmation.
-   [ ] Gérer le cas d'une catégorie qui contient déjà des produits.
-   [ ] Prévoir un message lorsque la liste est vide.

### C. Gestion des produits

-   [ ] Créer la liste des produits.
-   [ ] Ajouter un produit.
-   [ ] Consulter la fiche détaillée d'un produit.
-   [ ] Modifier un produit.
-   [ ] Supprimer un produit avec confirmation.
-   [ ] Ajouter une recherche.
-   [ ] Ajouter des filtres, notamment par catégorie.
-   [ ] Ajouter un tri.
-   [ ] Ajouter une pagination.
-   [ ] Gérer les références de produits en double.
-   [ ] Prévoir un message lorsque la liste est vide.

**Informations possibles d'un produit :**

-   [ ] Nom.
-   [ ] Référence.
-   [ ] Description.
-   [ ] Prix unitaire.
-   [ ] Catégorie.
-   [ ] Statut (actif ou inactif).
-   [ ] Quantité en stock *(amélioration métier facultative, à décider
    ensemble)*.

### D. Gestion des commandes

-   [ ] Créer une commande.
-   [ ] Sélectionner un client existant.
-   [ ] Ajouter plusieurs produits à une commande.
-   [ ] Définir la quantité de chaque produit.
-   [ ] Calculer automatiquement le sous-total de chaque ligne.
-   [ ] Calculer le montant total de la commande.
-   [ ] Enregistrer la commande et ses lignes.
-   [ ] Consulter la liste des commandes.
-   [ ] Consulter les détails d'une commande.
-   [ ] Afficher le client et les produits liés à la commande.
-   [ ] Définir les statuts utiles d'une commande.
-   [ ] Modifier une commande selon les droits définis.
-   [ ] Annuler ou supprimer une commande avec confirmation.
-   [ ] Ajouter une recherche.
-   [ ] Ajouter des filtres (client, date, statut).
-   [ ] Ajouter un tri et une pagination.
-   [ ] Éviter les doubles soumissions de formulaire.
-   [ ] Vérifier les calculs et les données côté serveur.

### E. Tableau de bord

-   [ ] Afficher le nombre total de clients.
-   [ ] Afficher le nombre de produits.
-   [ ] Afficher le nombre de commandes.
-   [ ] Afficher le chiffre d'affaires sur une période choisie.
-   [ ] Ajouter un graphique adapté aux données.
-   [ ] Ajouter des raccourcis vers les actions principales.
-   [ ] Indiquer clairement la période des indicateurs.
-   [ ] Vérifier que les chiffres correspondent aux données des listes.

**Résultats attendus du membre 2 :** gestion des catégories, des
produits, des commandes et tableau de bord fonctionnels et testés.

------------------------------------------------------------------------

## 3. Tâches à réaliser ensemble

### A. Analyse et recherche

-   [ ] Lire et analyser les deux documents de consignes.
-   [ ] Définir le fonctionnement concret de la papeterie.
-   [ ] Identifier les utilisateurs et leurs besoins.
-   [ ] Définir les parcours utilisateurs.
-   [ ] Définir les droits des quatre rôles dans un tableau.
-   [ ] Répondre à chaque piste de recherche en 3 à 5 lignes.
-   [ ] Ajouter au moins une source fiable pour chaque piste.
-   [ ] Justifier les choix techniques : FlightPHP, méthode, outils et
    bibliothèques.
-   [ ] Signaler les points laissés ouverts ou non résolus.

### B. Conception de la base de données

-   [ ] Définir ensemble les attributs de chaque entité.
-   [ ] Définir les types de données.
-   [ ] Définir les clés primaires et étrangères.
-   [ ] Définir les contraintes et les règles de suppression.
-   [ ] Réaliser le schéma du modèle de données.
-   [ ] Vérifier la cohérence des relations entre les tables.
-   [ ] Préparer le script SQL complet.
-   [ ] Préparer un jeu de données de démonstration.

### C. Design et maquettes

-   [ ] Choisir le nom de l'application.
-   [ ] Définir l'identité visuelle.
-   [ ] Choisir les couleurs et les typographies.
-   [ ] Définir l'organisation du menu selon les rôles.
-   [ ] Concevoir la maquette de connexion et d'inscription.
-   [ ] Concevoir la maquette du tableau de bord.
-   [ ] Concevoir les listes et leurs filtres.
-   [ ] Concevoir les fiches détaillées.
-   [ ] Concevoir les formulaires de création et de modification.
-   [ ] Concevoir les confirmations de suppression.
-   [ ] Concevoir les états de chargement, succès, erreur et liste vide.
-   [ ] Tester les maquettes auprès de quelques utilisateurs.

### D. Intégration des modules

-   [ ] Réunir les modules des deux membres.
-   [ ] Harmoniser les interfaces.
-   [ ] Vérifier les routes FlightPHP.
-   [ ] Vérifier les connexions à la base de données.
-   [ ] Vérifier les relations entre les tables.
-   [ ] Vérifier les permissions sur les pages et les actions.
-   [ ] Vérifier la navigation et les liens.
-   [ ] Tester le retour arrière et le rafraîchissement des pages.
-   [ ] Corriger les conflits et les erreurs d'intégration.

### E. Tests et corrections

-   [ ] Tester l'inscription, la connexion et la déconnexion.
-   [ ] Tester les droits de chaque rôle.
-   [ ] Tester les opérations de création, lecture, modification et
    suppression.
-   [ ] Tester les recherches, tris, filtres et paginations.
-   [ ] Tester les formulaires avec des données incorrectes.
-   [ ] Tester les identifiants inexistants.
-   [ ] Tester les suppressions avec confirmation.
-   [ ] Tester les messages de succès et d'erreur.
-   [ ] Vérifier les états de chargement et les listes vides.
-   [ ] Vérifier les calculs des commandes.
-   [ ] Vérifier que les données d'un utilisateur ne sont pas
    accessibles sans autorisation.

------------------------------------------------------------------------

## 4. Organisation technique proposée avec FlightPHP

Structure indicative à adapter à la version de FlightPHP et à votre
organisation :

``` text
papeterie/
├── index.php
├── composer.json
├── .env
├── .gitignore
├── README.md
│
├── config/
│   └── database.php
│
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── CustomerController.php
│   │   ├── CategoryController.php
│   │   ├── ProductController.php
│   │   ├── OrderController.php
│   │   └── DashboardController.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Customer.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   └── OrderLine.php
│   │
│   └── Middleware/
│       ├── AuthMiddleware.php
│       └── RoleMiddleware.php
│
├── views/
│   ├── layouts/
│   ├── auth/
│   ├── customers/
│   ├── categories/
│   ├── products/
│   ├── orders/
│   └── dashboard/
│
├── public/
│   ├── css/
│   ├── js/
│   └── images/
│
└── database/
    ├── schema.sql
    └── seed.sql
```

### Conventions communes à respecter

-   [ ] Utiliser les mêmes noms de tables et d'attributs.
-   [ ] Utiliser la même configuration de base de données.
-   [ ] Se mettre d'accord sur les conventions des routes.
-   [ ] Se mettre d'accord sur le format des réponses et des messages.
-   [ ] Ne pas modifier directement le travail de l'autre sans
    coordination.
-   [ ] Documenter les fonctions et les routes importantes.
-   [ ] Ne jamais versionner le fichier `.env` contenant les secrets.

------------------------------------------------------------------------

## 5. Planning de réalisation

  ------------------------------------------------------------------------
  Étape             Travail            Responsable       Statut
  ----------------- ------------------ ----------------- -----------------
  1                 Analyse du cahier  Ensemble          À faire
                    des charges et                       
                    choix du                             
                    fonctionnement                       

  2                 Recherche          Partagé           À faire
                    documentaire                         

  3                 Modélisation de la Ensemble          À faire
                    base de données                      

  4                 Maquettes et       Ensemble          À faire
                    identité visuelle                    

  5                 Initialisation de  Membre 1          À faire
                    FlightPHP et Git                     

  6                 Authentification   Membre 1          À faire
                    et autorisation                      

  7                 Gestion des        Membre 1          À faire
                    clients                              

  8                 Gestion des        Membre 2          À faire
                    catégories et                        
                    produits                             

  9                 Gestion des        Membre 2          À faire
                    commandes                            

  10                Tableau de bord    Membre 2          À faire

  11                Profil et          Membre 1          À faire
                    paramètres                           

  12                Intégration des    Ensemble          À faire
                    modules                              

  13                Tests et           Ensemble          À faire
                    corrections                          

  14                Finalisation des   Ensemble          À faire
                    livrables                            

  15                Préparation de la  Ensemble          À faire
                    démonstration                        
  ------------------------------------------------------------------------

### Ordre logique de développement

1.  Authentification et structure générale.
2.  Gestion des clients.
3.  Gestion des catégories.
4.  Gestion des produits.
5.  Gestion des commandes.
6.  Tableau de bord.
7.  Profil et paramètres.
8.  Tests, intégration et corrections.

> Les commandes dépendent des clients et des produits : attendez que ces
> modules soient suffisamment opérationnels avant de finaliser le module
> des commandes.

------------------------------------------------------------------------

## 6. Vérification des dix besoins fondamentaux

-   [ ] **1. Authentification :** inscription, connexion, déconnexion et
    réinitialisation du mot de passe.
-   [ ] **2. Autorisation :** quatre rôles, pages et actions réservées
    selon les permissions.
-   [ ] **3. Navigation :** menu, une adresse par écran, page
    introuvable et retour arrière.
-   [ ] **4. Liste :** listes des clients, produits et commandes avec
    pagination, tri, recherche et filtres.
-   [ ] **5. Détail :** fiche détaillée d'un élément avec ses données
    liées.
-   [ ] **6. Formulaire :** création et modification avec validation.
-   [ ] **7. Suppression :** suppression avec confirmation et gestion
    des données liées.
-   [ ] **8. Tableau de bord :** indicateurs clés et graphique.
-   [ ] **9. Profil et paramètres :** modification du profil et du mot
    de passe.
-   [ ] **10. Retour utilisateur :** messages de succès et d'erreur,
    chargement et état vide.

Pour chaque écran, vérifier les quatre états : chargement, succès,
erreur et vide.

------------------------------------------------------------------------

## 7. Niveaux de réalisation et priorités

### Niveau 1 --- Socle

-   [ ] Inscription.
-   [ ] Connexion.
-   [ ] Gestion des quatre rôles.
-   [ ] Gestion des clients : liste, détail, formulaire et suppression.

### Niveau 2 --- Complet

-   [ ] Gestion des produits.
-   [ ] Gestion des catégories.
-   [ ] Gestion des commandes.
-   [ ] Tri, recherche et filtres.
-   [ ] Pagination.
-   [ ] Tableau de bord.
-   [ ] Profil.

### Niveau 3 --- Avancé

-   [ ] Mot de passe oublié par e-mail.
-   [ ] Historique.
-   [ ] Corbeille.
-   [ ] Journal des actions (`AuditLog`).

**Priorité de l'équipe : terminer les niveaux 1 et 2 avant de commencer
les fonctionnalités du niveau 3.**

------------------------------------------------------------------------

## 8. Livrables à remettre

### 1. Dépôt Git avec README

-   [ ] Code source complet.
-   [ ] Organisation claire des dossiers.
-   [ ] Instructions d'installation et de lancement.
-   [ ] Configuration nécessaire.
-   [ ] Présentation des fonctionnalités.
-   [ ] Comptes de démonstration si nécessaire (sans mots de passe
    réels).

### 2. Script SQL

-   [ ] Script de création des tables.
-   [ ] Clés primaires et étrangères.
-   [ ] Contraintes.
-   [ ] Relations.
-   [ ] Jeu de données de démonstration.

### 3. Maquettes de l'interface

-   [ ] Maquettes des principaux écrans.
-   [ ] Parcours utilisateurs.
-   [ ] Identité visuelle.
-   [ ] États des composants.

### 4. Application fonctionnelle

-   [ ] Fonctionnalités du niveau 1.
-   [ ] Fonctionnalités du niveau 2.
-   [ ] Gestion des rôles et permissions.
-   [ ] Tests effectués.
-   [ ] Démonstration possible.

### 5. Note de recherche

-   [ ] Une réponse de 3 à 5 lignes par piste.
-   [ ] Au moins une source fiable par piste.
-   [ ] Justification des choix techniques.
-   [ ] Points non résolus clairement signalés.

------------------------------------------------------------------------

## 9. Scénario de démonstration

Préparer et tester ce parcours avant la présentation :

1.  [ ] Un utilisateur s'inscrit.
2.  [ ] Il se connecte.
3.  [ ] Il accède au tableau de bord.
4.  [ ] Il crée un nouveau client.
5.  [ ] Il consulte la liste des produits.
6.  [ ] Il crée une commande pour ce client.
7.  [ ] Il ajoute plusieurs produits à la commande.
8.  [ ] Il vérifie le calcul du montant total.
9.  [ ] Il consulte les détails de la commande.
10. [ ] Il filtre une liste.
11. [ ] Il tente une action qui lui est interdite.
12. [ ] Il supprime un élément avec confirmation.
13. [ ] Il consulte le tableau de bord pour constater les changements.

------------------------------------------------------------------------

## 10. Règles de travail en binôme

-   [ ] Valider ensemble la base de données avant de développer les
    modules.
-   [ ] Se mettre d'accord sur les routes et les conventions de code.
-   [ ] Utiliser Git régulièrement et faire des commits compréhensibles.
-   [ ] Travailler sur des branches distinctes lorsque c'est pertinent.
-   [ ] Intégrer les modules progressivement, sans attendre la fin du
    projet.
-   [ ] Tester chaque fonctionnalité avant de la déclarer terminée.
-   [ ] Faire régulièrement le point sur les tâches en cours.
-   [ ] Chaque membre doit comprendre les fonctionnalités développées
    par l'autre.
-   [ ] Les deux membres doivent être capables de présenter l'ensemble
    de l'application.

### Tableau de suivi rapide

  Fonctionnalité             Responsable   Statut    Commentaire
  -------------------------- ------------- --------- -------------
  Initialisation FlightPHP   Membre 1      À faire   
  Authentification           Membre 1      À faire   
  Autorisation               Membre 1      À faire   
  Clients                    Membre 1      À faire   
  Profil                     Membre 1      À faire   
  Catégories                 Membre 2      À faire   
  Produits                   Membre 2      À faire   
  Commandes                  Membre 2      À faire   
  Tableau de bord            Membre 2      À faire   
  Base de données complète   Ensemble      À faire   
  Maquettes                  Ensemble      À faire   
  Intégration                Ensemble      À faire   
  Tests                      Ensemble      À faire   
  Note de recherche          Partagé       À faire   
  Démonstration              Ensemble      À faire   

------------------------------------------------------------------------

## Objectif final

À la fin du projet, la papeterie doit disposer d'une application web qui
permet de gérer les clients, les catégories, les produits et les
commandes, avec une authentification sécurisée, quatre rôles et des
droits adaptés, un tableau de bord et des retours clairs pour
l'utilisateur.

**Important :** la gestion du stock peut être ajoutée comme amélioration
métier, mais elle n'est pas explicitement imposée dans le socle
fonctionnel du cahier des charges. Décidez ensemble de son périmètre
avant de l'ajouter.


--Je veux faire un site de e-commerce d' un magasin de papeterie, je veux que tu me génères une maquette intéractive s'inspirant du style d'image que je t'ai donné et voici les pages principales dont j'ai besoin:
1. Accès (visiteur)

Écran	Adresse	Niveau
Accueil	/	1
Connexion	/login	1 ok
Inscription	/register	1ok
Mot de passe oublié (demande, puis nouveau mot de passe)	/forgot, /reset/{jeton}	2 ok

2. Clients (gestionnaire, administrateur)

Écran	Adresse	État chez vous
Liste (pagination, recherche, filtres)	/customers	fait (pagination)ok
Fiche détaillée avec ses commandes	/customers/{id}	fait
Création	/customers/create	à faire ok
Modification	/customers/{id}/edit	fait ok
Confirmation de suppression	/customers/{id}/delete	fait

3. Produits et catégories (consultation pour tous, écriture pour gestionnaire et administrateur)

Écran	Adresse
Liste des produits (tri, recherche, filtre par catégorie)	/products
Fiche produit	/products/{id}
Formulaire création/modification	/products/create, /products/{id}/edit
Confirmation de suppression	/products/{id}/delete
Liste des catégories	/categories
Formulaire catégorie	/categories/create, /categories/{id}/edit
Confirmation de suppression catégorie	/categories/{id}/delete

4. Commandes (utilisateur, gestionnaire, administrateur)

Écran	Adresse
Liste (filtres par statut, client, date)	/orders
Détail avec ses lignes et le total	/orders/{id}
Nouvelle commande : client + lignes de produits	/orders/create
Modification du statut	/orders/{id}/edit
Confirmation d'annulation ou suppression	/orders/{id}/delete

5. Tableau de bord : /dashboard
Quelques indicateurs (clients, produits, commandes, chiffre d'affaires) et un graphique. Votre tableau de droits le limite au gestionnaire (accès restreint) et à l'administrateur.

6. Profil (tout utilisateur connecté)

Écran	Adresse
Mon profil (nom, e-mail)	/profile
Changement de mot de passe, avec le mot de passe actuel	/profile/password

7. Administration (administrateur, et gestionnaire pour les comptes selon votre tableau)

Écran	Adresse	Niveau
Liste des comptes	/users	2
Modification d'un rôle ou d'un statut	/users/{id}/edit	2
Journal des actions	/audit	3

8. Pages système
404 « Page introuvable » : déjà faite.

Mon projet est en SQLite et flightPHP
