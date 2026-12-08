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