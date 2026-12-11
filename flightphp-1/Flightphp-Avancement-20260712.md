# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | PAO-create4259|
| ETU 1 (numéro étudiant du membre 1) | 4259 |
| Membre 2 (nom, prénom) | MRCOLLSKIN-netizen |
| ETU 2 (numéro étudiant du membre 2) |4236 |
| Contexte choisi (gargote, papeterie, autre) | papeterie |
| Nom du projet | PAPETERIE|
| Adresse du dépôt Git | https://github.com/PAO-create4259/PAPETERIE.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 7 déc. 2026 |
| 2 | Environnement installé | Terminé | 7 dec 14h30|
| 3 | Premier « Hello » avec Flight | Terminé | 7 dec 15h15 |
| 4 | Cahier des charges lu et note de recherche commencée |Terminé|7dec 15h 30  |
| 5 | Modèle de données et base SQLite | Terminé |  8déc 10h 50 |
| 6 | Première entité de bout en bout (clients) | Terminé | 9déc 12h 00 |
| 7 | Authentification et rôles | En cours | — |
| 8 | Maquettes et retours visuels | Terminé |9déc |
| 9 | Jalon de fin de séance | En cours | — |

---

## Étape 1 : Organisation du binôme

- [X] Contexte et nom du projet choisis
- [X] Dépôt Git partagé créé, les deux membres y ont accès
- [X] `.gitignore` en place (au minimum `vendor/`)
- [X] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** 1,2(4259-4236),3(4259),4(4259)


**Difficultés rencontrées :** problème de connexion 

---

## Étape 2 : Environnement

- [X] PHP installé (version : 8.2.35)
- [X] Composer installé (version : 2.7.1 )
- [X] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [X] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** pas de difficultés

---

## Étape 3 : Premier « Hello » avec Flight

- [X] FlightPHP installé
- [X] Une première route répond dans le navigateur
- [X] Choix de départ : ~~minimal~~/ squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie une requête HTTP vers le serveur qui exécute `public/index.php` et charge la configuration via `app/config/bootstrap.php`.
FlightPHP compare l'URL et la méthode HTTP avec les routes déclarées dans `app/config/routes.php`, puis appelle le contrôleur ou la fonction associée.
Le résultat (vue dans `app/views/` ou réponse directe) est renvoyé par FlightPHP au navigateur sous forme de réponse HTTP.

---

## Étape 4 : Cahier des charges et note de recherche

- [X] Cahier des charges lu par les deux membres
- [X] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [X] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter la page d'accueil | OUI | OUI | OUI | OUI |
| s'inscrire / se connecter/se déconnecter | NON | OUI | OUI | OUI |
| Consulter et modifier son propre profil / mot de passe | NON | OUI | OUI | OUI |
| Consulter la liste des produits | OUI | OUI | OUI | OUI |
| Consulter la liste et le détail des clients | NON| NON | OUI | OUI |
| Créer ou modifier un client| NON | NON | OUI | OUI |
| Supprimer un client|NON | NON | OUI | OUI |
| Consulter les catégories et les produits | OUI| OUI | OUI | OUI |
| Créer, modifier ou supprimer catégories et produits | NON | NON | OUI | OUI |
| Créer et consulter les commandes | NON | OUI | OUI | OUI |
| Modifier le statut ou annuler/supprimer une commande | NON | NON | OUI | OUI |
| Consulter le tableau de bord | NON | NON | accès limité | OUI |
| Gérer les comptes utilisateurs et attribuer les rôles| NON | NON | OUI | OUI |

**Pistes de recherche traitées :**

| Piste | Réponse courte (FlightPHP & AJAX) | Source |
|---|---|---|
| Mot de passe sécurisé | Hacher avec `password_hash()` (bcrypt/Argon2id) et vérifier avec `password_verify()` côté serveur PHP, jamais en clair. | https://www.php.net/manual/fr/function.password-hash.php |
| Session ou jeton | Utiliser les sessions PHP côté serveur pour l'application web ; un jeton convient mieux aux API sans état ou multi-clients. | https://developer.mozilla.org/fr/docs/Web/HTTP/Guides/Cookies |
| Authentification et autorisation | L'authentification vérifie l'identité, l'autorisation vérifie les droits selon le rôle dans un middleware/contrôleur FlightPHP (y compris en AJAX). | https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html |
| Route et adresse inexistante | Une route associe méthode HTTP et URL dans FlightPHP ; une adresse inexistante renvoie une 404 (vue HTML ou `Flight::json(..., 404)` en AJAX). | https://docs.flightphp.com/learn/routing |
| Pagination, tri et filtres | Paginer, trier (liste blanche de colonnes) et filtrer en SQL (`WHERE`, `ORDER BY`, `LIMIT`, `OFFSET`) et actualiser la liste via `fetch` (AJAX). | https://www.php.net/manual/fr/book.pdo.php |
| Problème N+1 et ID inexistant | Éviter les requêtes répétées en boucle via jointures SQL ou chargement groupé ; renvoyer une erreur 404 si l'identifiant n'existe pas. | https://docs.flightphp.com/learn/error-handling |
| Validation et double envoi | Valider les données côté serveur dans FlightPHP ; bloquer le double clic en désactivant le bouton pendant l'AJAX et en utilisant un jeton/PRG. | https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html |
| Suppression logique ou définitive et données liées | Choisir une suppression logique (statut/date) ou physique et encadrer les relations SQL (`OrderLine`, commandes) selon les règles métier. | https://www.sqlite.org/foreignkeys.html |
| Indicateurs et graphiques du tableau de bord | Afficher les KPI clés (clients, produits, commandes, CA) et un graphique alimenté par une route FlightPHP renvoyant du JSON via AJAX. | https://www.chartjs.org/docs/latest/ |
| Modifications du profil nécessitant une vérification | Exiger la confirmation du mot de passe actuel pour modifier le mot de passe ou des informations sensibles du compte. | https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html |
| États d'un écran et erreur sans détail technique | Prévoir les états chargement, succès, erreur et vide (notamment sur les appels AJAX) avec des messages clairs sans stack trace technique. | https://www.nngroup.com/articles/visibility-of-system-status/ |
| Persona et parcours utilisateur | Le persona représente un profil type (ex. employé de papeterie) ; le parcours décrit ses étapes pour accomplir une tâche (ex. créer une commande). | https://www.nngroup.com/articles/persona/ |
| Menu et tri par cartes | Regrouper les entrées du menu par tâches et rôles ; le tri par cartes aide à structurer les catégories selon la logique des utilisateurs. | https://www.nngroup.com/articles/card-sorting-definition/ |
| Charte graphique | Document cadrant logo, couleurs, typographies, icônes et règles d'usage visuel pour garder une identité cohérente. | https://www.nngroup.com/articles/design-systems-101/ |
| Grille, espacement et hiérarchie typo | Utiliser une grille alignée, une échelle d'espacement régulière et une hiérarchie de titres claire pour structurer les pages et vues. | https://developer.mozilla.org/fr/docs/Web/CSS/CSS_grid_layout |
| Contraste minimal et zone tactile | Respecter les seuils de contraste WCAG et prévoir des zones interactives assez larges pour un usage confortable sur écran tactile. | https://www.w3.org/WAI/WCAG22/quickref/ |
| Design system | Bibliothèque de composants réutilisables (boutons, formulaires, tableaux, alertes) et de règles partagées pour harmoniser l'interface. | https://www.nngroup.com/articles/design-systems-101/ |
| États d'un composant et tests utilisateurs | Dessiner les états repos, survol/focus, actif, désactivé, chargement et erreur ; observer 3 à 5 utilisateurs sur des tâches concrètes. | https://www.nngroup.com/articles/why-you-only-need-to-test-with-5-users/ |



---

## Étape 5 : Modèle de données et base SQLite

- [X] Attributs, types, clés et contraintes définis pour chaque entité
- [X] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [X] Fichier `schema.sql` écrit
- [X] Fichier `seed.sql` avec des données de démonstration
- [X] Base SQLite créée à partir des scripts
- [X] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

1. Entités retenues

La base de données de l'application de gestion de papeterie est composée de huit entités principales :

Users : gère les comptes des utilisateurs de l'application (clients, gestionnaires et administrateurs).
Password_resets : permet de gérer les demandes de réinitialisation des mots de passe oubliés.
Customers : contient les informations personnelles des clients.
Categories : permet de classer les produits par catégories.
Products : contient les informations des produits (référence, nom, description, prix, stock et image).
Orders : permet d'enregistrer les commandes des clients.
Order_lines : contient les détails des commandes (produits commandés, quantités et prix unitaires).
Audit_logs : conserve l'historique des actions effectuées dans l'application.
2. Choix des clés

Chaque table possède une clé primaire (id) de type INTEGER PRIMARY KEY AUTOINCREMENT, permettant d'identifier chaque enregistrement de manière unique.

Les clés étrangères permettent d'établir les relations entre les différentes tables :

password_resets.user_id référence users.id.
customers.created_by référence users.id.
products.category_id référence categories.id.
orders.customer_id référence customers.id.
orders.created_by référence users.id.
order_lines.order_id référence orders.id.
order_lines.product_id référence products.id.
audit_logs.user_id référence users.id.
3. Contraintes d'intégrité

Plusieurs contraintes sont utilisées pour garantir la cohérence des données :

NOT NULL : rend obligatoires les informations essentielles.
UNIQUE : empêche les doublons pour les adresses e-mail, les références des produits et les noms des catégories.
CHECK : vérifie certaines conditions, comme l'interdiction des prix et des stocks négatifs.
DEFAULT : attribue automatiquement certaines valeurs, comme le rôle d'un utilisateur ou le statut initial d'une commande.
FOREIGN KEY : garantit la cohérence des relations entre les tables.

Une contrainte UNIQUE(order_id, product_id) empêche également qu'un même produit apparaisse plusieurs fois dans une même commande.

4. Choix concernant la suppression des données

La suppression logique et la suppression physique sont utilisées selon les besoins.

Suppression logique :

Pour les utilisateurs et les produits, des colonnes is_active permettent de désactiver un compte ou un produit sans supprimer définitivement ses informations.

Suppression physique :

Certaines données peuvent être supprimées définitivement lorsque cela est approprié.

Les règles suivantes sont définies pour les relations :

ON DELETE CASCADE : lorsqu'un utilisateur est supprimé, ses demandes de réinitialisation de mot de passe sont également supprimées. Lorsqu'une commande est supprimée, ses lignes de commande sont également supprimées.
ON DELETE SET NULL : lorsqu'un utilisateur est supprimé, les références à cet utilisateur dans les clients, les commandes et les historiques sont remplacées par NULL.
ON DELETE RESTRICT : empêche la suppression d'un client possédant des commandes ou d'une catégorie contenant des produits.
5. Autres choix importants
Les mots de passe sont enregistrés sous forme de hash pour garantir leur confidentialité.
Les prix unitaires sont conservés dans order_lines afin de préserver le prix appliqué au moment de chaque commande.
Les dates de création et de modification permettent de suivre l'évolution des enregistrements.
Les index sont utilisés pour accélérer les recherches fréquentes, notamment sur les noms des clients, les noms des produits, les dates et les statuts des commandes.
Les clés étrangères sont activées avec PRAGMA foreign_keys = ON pour garantir l'intégrité référentielle dans SQLite.

**Difficultés rencontrées :** Ma binome n'est pas présente le 8 décembre mais ele travaille à distance et a eu une coupure d'électricité.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 8déc 11h48 | 4259 |
| Pagination | [x] | 8déc 11h48 | 4259 |
| Détail | [x] | 8déc 16h30 | 4259 |
| Page 404 pour un identifiant inexistant | [x] | 8déc 16h30 | 4259 |
| Formulaire de création avec validation côté serveur | [x] | 9déc 12h00 | 4259 |
| Modification  | [x] | 9déc 11h30 | 4259 |
| Suppression avec confirmation | [x] | 9déc 11h30 | 4259 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**
la logique est répartie entre le contrôleur, qui gère les routes et les réponses, le modèle, qui effectue les requêtes SQL préparées, et les vues, qui affichent les pages. Les données sont validées côté serveur, notamment les champs obligatoires et le format de l’adresse e-mail; en cas d’erreur, le formulaire est réaffiché avec les valeurs saisies et les messages correspondants. Les identifiants inexistants renvoient une 404, et la suppression est refusée lorsqu’un client possède des commandes, afin de préserver l’intégrité des données.


---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription (formulaire et enregistrement) | [x] | 11 Déc 13h43 | 4236 |
| Connexion avec mot de passe haché | [ ] | — | — |
| Déconnexion | [ ] | — | — |
| Protection des pages selon le rôle | [ ] | — | — |
| Contrôle des droits sur chaque route | [ ] | — | — |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Non réalisé à ce jour. La connexion, la déconnexion et le contrôle des rôles ne sont pas implémentés. Le formulaire d'inscription envoie `name`, `first_name`, `phone`, `city` et `password_confirmation`, alors que le contrôleur attend `nom`, `prenom`, `telephone`, `ville` et `confirmation` ; l'inscription ne fonctionne donc pas encore.

---

## Étape 8 : Maquettes et retours visuels

- [X] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [X] Messages de succès et d'erreur présents
- [X] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** 

Décisions de design prises (couleurs, polices, composants)

L'identité visuelle de la maquette marie l'esprit rétro-moderne et éditorial inspiré de l'univers Nectar à la clarté e-commerce d'une boutique de papeterie : 
- une palette articulée autour du bordeaux profond (#82152D) comme teinte signature, 
- du rouge cerise (#D52D35), 
- du rose poudré (#F5B9C8) et du rose clair (#FCE5E8) pour les accents,
- posée sur des fonds crème (#FFF8EF) et beige papier (#F3EBDD) 
- avec un texte foncé (#542332) pour garantir un contraste lisible. 

Côté typographie:
- une police Serif expressive structure les grands titres et accroches éditoriales 
- une police Sans Serif soignée assure la lisibilité des paragraphes, formulaires, tableaux et fiches fonctionnelles. 

Enfin, les composants équilibrent l'expression graphique et l'efficacité : la boutique met en avant photographies produits uniformes, catégories circulaires, quadrillages fins, festons et étiquettes discrètes, tandis que l'espace de gestion adopte une mise en page plus sobre (barre latérale, barre supérieure, cartes KPI, tableaux filtrables et badges de statut) adaptée au PC comme au mobile.


---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [X] `README` expliquant comment installer et lancer le projet
- [X] Base SQLite créée par script
- [X] Liste des clients affichée depuis la base

**Adresse du dernier commit : https://github.com/PAO-create4259/PAPETERIE/commit/efdb826657ef473a1c86f872515a5222465bf5db**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 7 décembre 2026| 4heure | 1,2,3,4 | 5, 6, 7, 8 et 9 | 1|
| 8 décembre 2026| 4heure | 5,6,8|Indicateur de chargement ou retour après une action| |
---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Gestion des clients ; développement des produits et catégories ; interfaces et styles associés. |
| Membre 2 | Maquettes ; schéma de la base et colonnes des utilisateurs ; début du système d'inscription, à finaliser. |

---

## Bilan du binôme

**Points réussis :** Les parcours de gestion des clients et des produits/catégories sont présents dans le code. Les maquettes et le README d'installation sont également présents.

**Difficultés principales du projet :** Le formulaire d'inscription et son contrôleur n'utilisent pas les mêmes noms de champs. La connexion, la déconnexion et la protection des routes selon les rôles restent à implémenter.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Le projet sépare les routes, les contrôleurs, les modèles PDO et les vues. Les formulaires envoient des données au serveur, où elles doivent être validées avant les requêtes à la base SQLite.

**Points à reprendre avec l'enseignant :** Vérifier les noms de champs entre formulaires et contrôleurs, puis terminer et tester la connexion, la déconnexion et les autorisations par rôle.
