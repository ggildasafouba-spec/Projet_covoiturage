<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="mb-4">Mes réservations</h1>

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
    <?php if (!empty($reservations)): ?>
        <?php foreach ($reservations as $reservation): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?= htmlspecialchars($reservation['departure_agency']) ?>
                            →
                            <?= htmlspecialchars($reservation['arrival_agency']) ?>
                        </h5>

                        <p class="mb-1">
                            <strong>Départ :</strong>
                            <?= htmlspecialchars($reservation['departure_datetime']) ?>
                        </p>

                        <p class="mb-1">
                            <strong>Arrivée :</strong>
                            <?= htmlspecialchars($reservation['arrival_datetime']) ?>
                        </p>

                        <p class="mb-2">
                            <strong>Réservé le :</strong>
                            <?= htmlspecialchars($reservation['reserved_at']) ?>
                        </p>

                        <a
                            href="/Projet_covoiturage/public/?action=cancelReservation&id=<?= (int)$reservation['id'] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Annuler cette réservation ?')"
                        >
                            Annuler la réservation
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">
                Vous n’avez encore aucune réservation.
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>