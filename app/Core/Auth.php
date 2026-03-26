<?php

class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'ADMIN';
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            $_SESSION['error'] = 'Veuillez vous connecter.';
            header('Location: /Projet_covoiturage/public/?action=login');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();

        if (!self::isAdmin()) {
            $_SESSION['error'] = 'Accès réservé à l’administrateur.';
            header('Location: /Projet_covoiturage/public/');
            exit;
        }
    }
}