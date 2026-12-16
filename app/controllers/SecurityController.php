
<?php

/**
 * Gestion de la sécurité et des autorisations.
 *
 * Vérifie les sessions et les droits des utilisateurs.
 *
 * @package TouchePasAuKlaxon
 */
class SecurityController
{
    /**
     * Vérifie si un utilisateur est connecté.
     *
     * @return bool
     */
    public static function isConnected(): bool
    {
        if (!isset($_SESSION['id_employe'])) {
            return false;
        }

        $idEmploye = filter_var(
            $_SESSION['id_employe'],
            FILTER_VALIDATE_INT
        );

        return $idEmploye !== false && $idEmploye > 0;
    }

    /**
     * Vérifie si l'utilisateur est administrateur.
     *
     * @return bool
     */
    public static function isAdmin(): bool
    {
        return self::isConnected()
            && isset($_SESSION['role'])
            && is_string($_SESSION['role'])
            && $_SESSION['role'] === 'admin';
    }

    /**
     * Réserve l'accès aux utilisateurs connectés.
     *
     * @return void
     */
    public static function requireLogin(): void
    {
        if (!self::isConnected()) {
            header('Location: index.php');
            exit;
        }
    }

    /**
     * Réserve l'accès aux administrateurs.
     *
     * @return void
     */
    public static function requireAdmin(): void
    {
        if (!self::isAdmin()) {
            if (!self::isConnected()) {
                header('Location: index.php');
                exit;
            }

            http_response_code(403);
            exit('Accès interdit : droits administrateur requis.');
        }
    }
}
