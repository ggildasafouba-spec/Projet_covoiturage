<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Touché pas au klaxon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a
            class="navbar-brand"
            href="/Projet_covoiturage/public/?action=<?= (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'ADMIN') ? 'admin' : 'home' ?>"
        >
            Touché pas au klaxon
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <div class="ms-auto d-flex flex-wrap align-items-center gap-2">

                <?php if (isset($_SESSION['user'])): ?>

                    <?php if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'ADMIN'): ?>
                        <a href="/Projet_covoiturage/public/?action=admin" class="btn btn-dark btn-sm">
                            Dashboard
                        </a>

                        <a href="/Projet_covoiturage/public/?action=adminUsers" class="btn btn-dark btn-sm">
                            Utilisateurs
                        </a>

                        <a href="/Projet_covoiturage/public/?action=adminAgencies" class="btn btn-dark btn-sm">
                            Agences
                        </a>

                        <a href="/Projet_covoiturage/public/?action=adminTrips" class="btn btn-dark btn-sm">
                            Trajets
                        </a>
                    <?php endif; ?>

                    <a href="/Projet_covoiturage/public/?action=createTrip" class="btn btn-light btn-sm">
                        Créer un trajet
                    </a>

                    <a href="/Projet_covoiturage/public/?action=myReservations" class="btn btn-warning btn-sm">
                        Mes réservations
                    </a>

                    <span class="text-white">
                        <?= htmlspecialchars(($_SESSION['user']['firstname'] ?? '') . ' ' . ($_SESSION['user']['lastname'] ?? '')) ?>
                    </span>

                    <a href="/Projet_covoiturage/public/?action=profile" class="btn btn-info btn-sm">
                        Mon profil
                    </a>

                    <a href="/Projet_covoiturage/public/?action=logout" class="btn btn-danger btn-sm">
                        Déconnexion
                    </a>

                <?php else: ?>

                    <a href="/Projet_covoiturage/public/?action=login" class="btn btn-light btn-sm">
                        Connexion
                    </a>

                    <a href="/Projet_covoiturage/public/?action=register" class="btn btn-warning btn-sm">
                        Inscription
                    </a>

                <?php endif; ?>

            </div>
        </div>
    </div>
</nav>

<div class="container mt-4">