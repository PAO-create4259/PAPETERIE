<?php

namespace app\models;

use flight\database\PdoWrapper;

class Inscription
{
    protected PdoWrapper $db;

    public function __construct(PdoWrapper $db)
    {
        $this->db = $db;
    }

    /**
     * Vérifier si un email existe déjà.
     */
    public function emailExists(string $email): bool
    {
        return (int) $this->db->fetchField(
            'SELECT COUNT(*) FROM users WHERE email = ?',
            [$email]
        ) > 0;
    }

    /**
     * Inscrire un utilisateur.
     */
    public function register(array $data): void
    {
        $passwordHash = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $this->db->runQuery(
            'INSERT INTO users
            (name, first_name, email, password_hash, phone, city, role)
            VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                $data['nom'],
                $data['prenom'],
                $data['email'],
                $passwordHash,
                $data['telephone'],
                $data['ville'],
                'user'
            ]
        );
    }

    /**
     * Récupérer un utilisateur par son email.
     */
    public function findByEmail(string $email): ?array
    {
        $users = $this->db->fetchAll(
            'SELECT * FROM users WHERE email = ? LIMIT 1',
            [$email]
        );

        return $users[0] ?? null;
    }

    /**
     * Enregistrer un jeton de réinitialisation.
     */
    public function saveResetToken(
        int $userId,
        string $tokenHash
    ): void {
        $this->db->runQuery(
            'INSERT INTO password_resets
            (user_id, token_hash, expires_at)
            VALUES (?, ?, datetime("now", "+30 minutes"))',
            [$userId, $tokenHash]
        );
    }

    /**
     * Rechercher un jeton valide.
     */
    public function findByResetToken(string $tokenHash): ?array
    {
        $resets = $this->db->fetchAll(
            'SELECT id, user_id
             FROM password_resets
             WHERE token_hash = ?
             AND expires_at > datetime("now")
             AND used_at IS NULL
             LIMIT 1',
            [$tokenHash]
        );

        return $resets[0] ?? null;
    }

    /**
     * Modifier le mot de passe et invalider le jeton.
     */
    public function updatePassword(
        int $userId,
        int $resetId,
        string $newPassword
    ): void {
        $passwordHash = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        $this->db->runQuery(
            'UPDATE users
             SET password_hash = ?,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = ?',
            [$passwordHash, $userId]
        );

        $this->db->runQuery(
            'UPDATE password_resets
             SET used_at = CURRENT_TIMESTAMP
             WHERE id = ?',
            [$resetId]
        );
    }
}
