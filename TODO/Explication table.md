## TABLE PASSWORD_RESETS
Marie clique sur « Mot de passe oublié ».
L'application lui envoie un lien de réinitialisation par e-mail.
Un jeton (token) sécurisé est généré et son empreinte est enregistrée dans password_resets.
Marie clique sur le lien et saisit un nouveau mot de passe.
L'application vérifie que le jeton est valide, qu'il n'a pas expiré et qu'il n'a pas déjà été utilisé.
Le nouveau mot de passe est enregistré dans users.
Le jeton est marqué comme utilisé.

Colonne	Utilité
id	Identifiant de la demande
user_id	Utilisateur concerné
token_hash	Empreinte du jeton de réinitialisation
expires_at	Date limite de validité du jeton
used_at	Date à laquelle le jeton a été utilisé

-Mettre une image pour les produits
papeterie/
│
├── papeterie.db
│
├── images/
│   ├── stylo_bleu.jpg
│   ├── cahier_200_pages.jpg
│   ├── crayon.jpg
│   └── gomme.jpg
│
└── application/
    └── ...


===========================================================
Comment faire pour créer une base SQLite créé à partir des scripts:
cela va créer la papeterie.db:

sqlite3 papeterie.db < schema.sql
sqlite3 papeterie.db < seed.sql

Pour vérifier que la base contient les tables :
sqlite3 papeterie.db ".tables"


## Comment pull es changements
git pull --rebase origin main
git push origin main:main

## Protection contre le double envoi des formulaires

La protection contre le double envoi est appliquée aux formulaires de création d'un client et d'un produit. Elle évite qu'un clic répété ou qu'une nouvelle soumission pendant l'envoi déclenche plusieurs soumissions depuis la page. Elle repose sur JavaScript côté navigateur : ce n'est pas une garantie contre l'envoi manuel de requêtes HTTP ni contre un utilisateur qui désactive JavaScript.

### Fichiers concernés

- [`public/js/form-submit.js`](../public/js/form-submit.js) contient la logique commune de protection.
- [`app/views/customers/creation.php`](../app/views/customers/creation.php) active la protection sur le formulaire « Ajouter un client » avec l'attribut `data-disable-on-submit`.
- [`app/views/products/form.php`](../app/views/products/form.php) active cet attribut uniquement en création de produit. La vue sert aussi à modifier un produit ; dans ce cas, `$editing` est vrai et l'attribut n'est pas ajouté.
- [`app/views/layout.php`](../app/views/layout.php) charge le fichier JavaScript avec `defer` uniquement sur les routes d'ajout `/admin/customers/ajouter` et `/products/create`. Le script externe respecte la politique CSP du projet, qui autorise les scripts de même origine.
- [`app/controllers/CustomerController.php`](../app/controllers/CustomerController.php) et [`app/controllers/ProductController.php`](../app/controllers/ProductController.php) reçoivent et traitent les requêtes POST. Le navigateur empêche les soumissions répétées courantes, mais ces contrôleurs n'utilisent pas de jeton d'idempotence à usage unique.

### Fonctionnement

1. La page affiche le formulaire avec `data-disable-on-submit`.
2. À la première soumission valide, le gestionnaire JavaScript passe son indicateur local `submitting` à `true`, désactive le bouton qui a envoyé le formulaire et lui ajoute `aria-busy="true"`.
3. Si un autre événement de soumission survient ensuite, le gestionnaire appelle `preventDefault()` : le navigateur ne renvoie pas une deuxième fois le formulaire.
4. Les champs restent soumis normalement lors du premier envoi ; seul le bouton d'envoi est désactivé.
5. Si le serveur renvoie la page avec des erreurs de validation, la page est rechargée et le formulaire reçoit un nouvel état JavaScript, permettant à l'utilisateur de corriger les champs et de réessayer.

Le jeton `_csrf` présent dans le formulaire produit sert à vérifier l'origine de la requête ; il n'est pas consommé après usage et ne constitue donc pas, à lui seul, une protection contre les envois répétés. Pour empêcher aussi les répétitions directement au niveau serveur, il faudrait ajouter un mécanisme d'idempotence à usage unique vérifié dans les méthodes `store()`.