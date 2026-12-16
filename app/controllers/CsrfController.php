
<?php

/**
 * Gestion de la protection CSRF.
 *
 * @package TouchePasAuKlaxon
 */
class CsrfController
{
    /**
     * Génère un jeton CSRF si nécessaire.
     *
     * @return string
     */
    public static function getToken(): string
    {
        if (
            !isset($_SESSION['csrf_token']) ||
            !is_string($_SESSION['csrf_token']) ||
            strlen($_SESSION['csrf_token']) !== 64
        ) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Régénère le jeton CSRF.
     *
     * À appeler après une connexion réussie.
     *
     * @return string
     */
    public static function regenerateToken(): string
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        return $_SESSION['csrf_token'];
    }

    /**
     * Vérifie le jeton envoyé par le formulaire.
     *
     * @return bool
     */
    public static function verifyToken(): bool
    {
        if (
            !isset($_SESSION['csrf_token']) ||
            !is_string($_SESSION['csrf_token']) ||
            strlen($_SESSION['csrf_token']) !== 64 ||
            !isset($_POST['csrf_token']) ||
            !is_string($_POST['csrf_token'])
        ) {
            return false;
        }

        return hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        );
    }
}
