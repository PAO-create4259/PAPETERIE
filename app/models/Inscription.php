<?php

namespace app\models;

use PDO;

class Inscription
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Vérifier si un email existe déjà
     */
    public function emailExists(string $email): bool
    {
        $sql = "SELECT COUNT(*) FROM users WHERE email = :email";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':email' => $email
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Enregistrer un nouvel utilisateur
     */
    public function register(array $data): bool
    {
        $sql = "
            INSERT INTO users (
                name,
                first_name,
                email,
                phone,
                city,
                password_hash
            ) VALUES (
                :name,
                :first_name,
                :email,
                :phone,
                :city,
                :password_hash
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $data['nom'],
            ':first_name' => $data['prenom'],
            ':email' => $data['email'],
            ':phone' => $data['telephone'],
            ':city' => $data['ville'],
            ':password_hash' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            )
        ]);
    }

    /**
     * Rechercher un utilisateur par son email
     */
    public function findByEmail(string $email): array|false
    {
        $sql = "
            SELECT id, name, first_name, email, is_active
            FROM users
            WHERE email = :email
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Enregistrer un jeton de réinitialisation
     */
    public function saveResetToken(
        int $userId,
        string $tokenHash
    ): bool {
        $this->db->beginTransaction();

        try {
            // Supprimer les anciens jetons de cet utilisateur
            $delete = $this->db->prepare("
                DELETE FROM password_resets
                WHERE user_id = :user_id
            ");

            $delete->execute([
                ':user_id' => $userId
            ]);

            // Créer un nouveau jeton valable 30 minutes
            $sql = "
                INSERT INTO password_resets (
                    user_id,
                    token_hash,
                    expires_at
                ) VALUES (
                    :user_id,
                    :token_hash,
                    datetime('now', '+30 minutes')
                )
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':user_id' => $userId,
                ':token_hash' => $tokenHash
            ]);

            $this->db->commit();

            return true;

        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Réinitialiser le mot de passe
     */
    public function resetPassword(
        string $tokenHash,
        string $newPassword
    ): bool {
        $sql = "
            SELECT user_id
            FROM password_resets
            WHERE token_hash = :token_hash
            AND expires_at > datetime('now')
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':token_hash' => $tokenHash
        ]);

        $reset = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reset) {
            return false;
        }

        $passwordHash = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        $this->db->beginTransaction();

        try {
            // Modifier le mot de passe
            $update = $this->db->prepare("
                UPDATE users
                SET password_hash = :password_hash,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :user_id
            ");

            $update->execute([
                ':password_hash' => $passwordHash,
                ':user_id' => $reset['user_id']
            ]);

            // Supprimer le jeton utilisé
            $delete = $this->db->prepare("
                DELETE FROM password_resets
                WHERE token_hash = :token_hash
            ");

            $delete->execute([
                ':token_hash' => $tokenHash
            ]);

            $this->db->commit();

            return true;

        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}