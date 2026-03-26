<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="mb-4">📊 Dashboard administrateur</h1>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body">
                <h5>👤 Utilisateurs</h5>
                <p class="display-6 mb-3"><?= (int)$userCount ?></p>
                <a href="/Projet_covoiturage/public/?action=adminUsers" class="btn btn-primary btn-sm">
                    Voir les utilisateurs
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body">
                <h5>🚗 Trajets</h5>
                <p class="display-6 mb-3"><?= (int)$tripCount ?></p>
                <a href="/Projet_covoiturage/public/?action=adminTrips" class="btn btn-primary btn-sm">
                    Voir les trajets
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body">
                <h5>🏢 Agences</h5>
                <p class="display-6 mb-3"><?= (int)$agencyCount ?></p>
                <a href="/Projet_covoiturage/public/?action=adminAgencies" class="btn btn-primary btn-sm">
                    Voir les agences
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body">
                <h5>📌 Réservations</h5>
                <p class="display-6 mb-3"><?= (int)$reservationCount ?></p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>