<?php

namespace app\controllers;

use app\models\Inscription;
use flight\Engine;
use PDOException;

class InscriptionController
{
    protected Engine $app;
    protected Inscription $inscription;

    public function __construct($app)
    {
        $this->app = $app;
        $this->inscription = new Inscription($this->app->db());
    }

    /**
     * Récupération sécurisée des données du formulaire
     */
    private function input(string $key): string
    {
        $data = $this->app->request()->data;

        if (is_array($data)) {
            return trim((string) ($data[$key] ?? ''));
        }

        if (is_object($data)) {
            return trim((string) ($data->$key ?? ''));
        }

        return '';
    }

    /**
     * Afficher le formulaire d'inscription
     */
   public function showInscription(): void
{
    $this->app->render('inscription', [], 'content');

    $this->app->render('layout', [
        'title' => 'Inscription'
    ]);
}
    /**
     * Inscrire un nouvel utilisateur
     */
    public function inscription()
    {
        $nom = $this->input('nom');
        $prenom = $this->input('prenom');
        $email = strtolower($this->input('email'));
        $telephone = $this->input('telephone');
        $ville = $this->input('ville');
        $password = $this->input('password');
        $confirmation = $this->input('confirmation');

        // Vérification des champs obligatoires
        if (
            empty($nom) ||
            empty($prenom) ||
            empty($email) ||
            empty($telephone) ||
            empty($ville) ||
            empty($password) ||
            empty($confirmation)
        ) {
            return $this->app->json([
                'success' => false,
                'message' => 'Veuillez remplir tous les champs.'
            ], 400);
        }

        // Vérification de l'adresse email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->app->json([
                'success' => false,
                'message' => 'Adresse email invalide.'
            ], 400);
        }

        // Vérification du mot de passe
        if (strlen($password) < 8) {
            return $this->app->json([
                'success' => false,
                'message' => 'Le mot de passe doit contenir au moins 8 caractères.'
            ], 400);
        }

        if ($password !== $confirmation) {
            return $this->app->json([
                'success' => false,
                'message' => 'Les mots de passe ne correspondent pas.'
            ], 400);
        }

        // Vérification des doublons
        if ($this->inscription->emailExists($email)) {
            return $this->app->json([
                'success' => false,
                'message' => 'Cette adresse email est déjà utilisée.'
            ], 409);
        }

        try {
            $this->inscription->register([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone,
                'ville' => $ville,
                'password' => $password
            ]);

            return $this->app->json([
                'success' => true,
                'message' => 'Votre inscription a été effectuée avec succès.'
            ]);

        } catch (PDOException $e) {
            return $this->app->json([
                'success' => false,
                'message' => 'Une erreur est survenue pendant l’inscription.'
            ], 500);
        }
    }

    /**
     * Demander une réinitialisation du mot de passe
     */
    public function demanderReinitialisation()
    {
        $email = strtolower($this->input('email'));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->app->json([
                'success' => false,
                'message' => 'Adresse email invalide.'
            ], 400);
        }

        $user = $this->inscription->findByEmail($email);

        // Même réponse, que le compte existe ou non
        $message = 'Si un compte existe avec cette adresse, un lien de réinitialisation sera envoyé.';

        if ($user && $user['is_active']) {
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);

            $this->inscription->saveResetToken(
                $user['id'],
                $tokenHash
            );

            $baseUrl = rtrim(
                getenv('APP_URL') ?: 'http://localhost:8000',
                '/'
            );

            $lien = $baseUrl . '/reinitialiser?token=' . urlencode($token);

            $sujet = 'Réinitialisation de votre mot de passe';

            $contenu = "Bonjour,\n\n";
            $contenu .= "Pour réinitialiser votre mot de passe, cliquez sur ce lien :\n";
            $contenu .= $lien . "\n\n";
            $contenu .= "Ce lien est valable pendant 30 minutes.";

            $headers = "From: noreply@papeterie.local\r\n";

            mail($email, $sujet, $contenu, $headers);
        }

        return $this->app->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Afficher le formulaire de réinitialisation
     */
    public function showReinitialisation(): void
{
    $query = $this->app->request()->query;

    $token = $query['token'] ?? '';

    if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
        $this->app->response()->status(400);

        $this->app->render('page404', [], 'content');
        $this->app->render('layout', [
            'title' => 'Lien invalide'
        ]);

        return;
    }

    $this->app->render('reinitialisation', [
        'token' => $token
    ], 'content');

    $this->app->render('layout', [
        'title' => 'Nouveau mot de passe'
    ]);
}

    /**
     * Enregistrer le nouveau mot de passe
     */
    public function reinitialiserMotDePasse()
    {
        $token = $this->input('token');
        $password = $this->input('password');
        $confirmation = $this->input('confirmation');

        if (!preg_match('/^[a-f0-9]{64}$/', 
          password_hash TEXT NOT NULL,
    first_name TEXT NOT NULL DEFAULT '',
    phone TEXT NOT NULL DEFAULT '',
    city TEXT NOT NULL DEFAULT '',
    role TEXT NOT NULL DEFAULT 'visitor', $token)) {
            return $this->app->json([
                'success' => false,
                'message' => 'Lien invalide.'
            ], 400);
        }

        if (strlen($password) < 8) {
            return $this->app->json([
                'success' => false,
                'message' => 'Le mot de passe doit contenir au moins 8 caractères.'
            ], 400);
        }

        if ($password !== $confirmation) {
            return $this->app->json([
                'success' => false,
                'message' => 'Les mots de passe ne correspondent pas.'
            ], 400);
        }

        $tokenHash = hash('sha256', $token);

        $success = $this->inscription->resetPassword(
            $tokenHash,
            $password
        );

        if (!$success) {
            return $this->app->json([
                'success' => false,
                'message' => 'Le lien est invalide ou a expiré.'
            ], 400);
        }

        return $this->app->json([
            'success' => true,
            'message' => 'Votre mot de passe a été modifié avec succès.'
        ]);
    }
}