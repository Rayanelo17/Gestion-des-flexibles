<?php
// core/Session.php
// Classe statique pour la gestion sécurisée des sessions
class Session
{
    // Démarre la session si ce n'est pas déjà fait
    public static function init()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Définit une variable de session
    public static function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    // Récupère une variable de session
    public static function get($key)
    {
        return $_SESSION[$key] ?? null;
    }

    // Supprime une variable de session
    public static function unset($key)
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    // Détruit la session
    public static function destroy()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_unset();
            session_destroy();
        }
    }
}
