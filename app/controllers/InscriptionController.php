<?php

namespace app\controllers;

use app\models\Inscription;

class InscriptionController
{
    protected Inscription $inscription;

    public function __construct(Inscription $inscription)
    {
        $this->inscription = $inscription;
    }

    /**
     * Afficher la page d'inscription.
     */
    public function showInscription()
    {
        \Flight::render('inscription');
    }

    /**
     * Traiter l'inscription.
     */
    public function inscription()
    {
        $data = \Flight::request()->data;

        $nom = trim($data->nom ?? '');
        $prenom = trim($data->prenom ?? '');
        $email = trim($data->email ?? '');
        $telephone = trim($data->telephone ?? '');
        $ville = trim($data->ville ?? '');

        $password = $data->password ?? '';
        $confirmation = $data->confirmation ?? '';

        if (
            $nom === '' ||
            $prenom === '' ||
            $email === '' ||
            $telephone === '' ||
            $ville === '' ||
            $password === ''
        ) {
            \Flight::json([
                'success' => false,
                'message' => 'Veuillez remplir tous les champs.'
            ], 400);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            \Flight::json([
                'success' => false,
                'message' => 'Adresse email invalide.'
            ], 400);
            return;
        }

        if ($password !== $confirmation) {
            \Flight::json([
                'success' => false,
                'message' => 'Les mots de passe ne correspondent pas.'
            ], 400);
            return;
        }

        if (strlen($password) < 8) {
            \Flight::json([
                'success' => false,
                'message' => 'Le mot de passe doit contenir au moins 8 caractères.'
            ], 400);
            return;
        }

        if ($this->inscription->emailExists($email)) {
            \Flight::json([
                'success' => false,
                'message' => 'Cette adresse email existe déjà.'
            ], 409);
            return;
        }

        $this->inscription->register([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            'ville' => $ville,
            'password' => $password
        ]);

        \Flight::json([
            'success' => true,
            'message' => 'Inscription réussie !'
        ]);
    }

    /**
     * Demander une réinitialisation du mot de passe.
     */
    public function demanderReinitialisation()
    {
        $data = \Flight::request()->data;
        $email = trim($data->email ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            \Flight::json([
                'success' => false,
                'message' => 'Adresse email invalide.'
            ], 400);
            return;
        }

        $user = $this->inscription->findByEmail($email);

        if ($user && (int) $user['is_active'] === 1) {

            $token = bin2hex(random_bytes(32));

            $tokenHash = hash('sha256', $token);

            $this->inscription->saveResetToken(
                (int) $user['id'],
                $tokenHash
            );

            $lien = 'http://localhost/monprojet/reinitialiser?token='
                    . urlencode($token);

            $sujet = 'Réinitialisation du mot de passe';

            $message = "Bonjour,\n\n";
            $message .= "Pour réinitialiser votre mot de passe, ";
            $message .= "cliquez sur ce lien :\n";
            $message .= $lien . "\n\n";
            $message .= "Ce lien expire dans 30 minutes.";

            $headers = "From: papeterie@example.com";

            mail($email, $sujet, $message, $headers);
        }

        \Flight::json([
            'success' => true,
            'message' => 'Si un compte existe avec cette adresse, un lien sera envoyé.'
        ]);
    }

    /**
     * Afficher le formulaire de réinitialisation.
     */
    public function showReinitialisation()
    {
        $token = $_GET['token'] ?? '';

        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            \Flight::halt(400, 'Lien invalide.');
            return;
        }

        \Flight::render('reinitialisation', [
            'token' => $token
        ]);
    }

    /**
     * Enregistrer le nouveau mot de passe.
     */
    public function reinitialiserMotDePasse()
    {
        $data = \Flight::request()->data;

        $token = $data->token ?? '';
        $password = $data->password ?? '';
        $confirmation = $data->confirmation ?? '';

        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            \Flight::json([
                'success' => false,
                'message' => 'Jeton invalide.'
            ], 400);
            return;
        }

        if (strlen($password) < 8) {
            \Flight::json([
                'success' => false,
                'message' => 'Le mot de passe doit contenir au moins 8 caractères.'
            ], 400);
            return;
        }

        if ($password !== $confirmation) {
            \Flight::json([
                'success' => false,
                'message' => 'Les mots de passe ne correspondent pas.'
            ], 400);
            return;
        }

        $tokenHash = hash('sha256', $token);

        $reset = $this->inscription->findByResetToken($tokenHash);

        if (!$reset) {
            \Flight::json([
                'success' => false,
                'message' => 'Lien invalide ou expiré.'
            ], 400);
            return;
        }

        $this->inscription->updatePassword(
            (int) $reset['user_id'],
            (int) $reset['id'],
            $password
        );

        \Flight::json([
            'success' => true,
            'message' => 'Mot de passe modifié avec succès !'
        ]);
    }
}
