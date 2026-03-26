<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="mb-4">🚗 Liste des trajets</h1>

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

<form method="GET" action="/Projet_covoiturage/public/" class="row mb-4">
    <input type="hidden" name="action" value="home">

    <div class="col-md-3 mb-2">
        <select name="departure" class="form-control">
            <option value="">Agence de départ</option>
            <?php foreach (($agencies ?? []) as $agency): ?>
                <option
                    value="<?= (int)$agency['id'] ?>"
                    <?= (isset($_GET['departure']) && $_GET['departure'] == $agency['id']) ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($agency['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3 mb-2">
        <select name="arrival" class="form-control">
            <option value="">Agence d'arrivée</option>
            <?php foreach (($agencies ?? []) as $agency): ?>
                <option
                    value="<?= (int)$agency['id'] ?>"
                    <?= (isset($_GET['arrival']) && $_GET['arrival'] == $agency['id']) ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($agency['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3 mb-2">
        <input
            type="date"
            name="date"
            class="form-control"
            value="<?= htmlspecialchars($_GET['date'] ?? '') ?>"
        >
    </div>

    <div class="col-md-3 mb-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100">Rechercher</button>
        <a href="/Projet_covoiturage/public/" class="btn btn-secondary w-100">Réinitialiser</a>
    </div>
</form>

<div class="row">
    <?php if (!empty($trips)): ?>
        <?php foreach ($trips as $trip): ?>
            <?php
                $isReserved = in_array((int)$trip['id'], $reservedTripIds ?? [], true);
                $isOwner = isset($_SESSION['user']['id']) && (int)$trip['user_id'] === (int)$_SESSION['user']['id'];
                $isAdmin = isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'ADMIN';
                $modalId = 'tripDetailsModal' . (int)$trip['id'];
            ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">

                        <h5 class="card-title">
                            <?= htmlspecialchars($trip['departure_agency']) ?>
                            →
                            <?= htmlspecialchars($trip['arrival_agency']) ?>
                        </h5>

                        <p class="mb-1">
                            <strong>Départ :</strong>
                            <?= htmlspecialchars($trip['departure_datetime']) ?>
                        </p>

                        <p class="mb-1">
                            <strong>Arrivée :</strong>
                            <?= htmlspecialchars($trip['arrival_datetime']) ?>
                        </p>

                        <p class="mb-2">
                            <strong>Places disponibles :</strong>
                            <?= (int)$trip['available_places'] ?>
                        </p>

                        <button
                            type="button"
                            class="btn btn-outline-primary btn-sm mb-2"
                            data-bs-toggle="modal"
                            data-bs-target="#<?= $modalId ?>"
                        >
                            Détails
                        </button>

                        <div class="modal fade" id="<?= $modalId ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Détails du trajet</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>
                                            <strong>Trajet :</strong>
                                            <?= htmlspecialchars($trip['departure_agency']) ?>
                                            →
                                            <?= htmlspecialchars($trip['arrival_agency']) ?>
                                        </p>
                                        <p><strong>Nom :</strong> <?= htmlspecialchars(($trip['firstname'] ?? '') . ' ' . ($trip['lastname'] ?? '')) ?></p>
                                        <p><strong>Email :</strong> <?= htmlspecialchars($trip['email'] ?? '') ?></p>
                                        <p><strong>Téléphone :</strong> <?= htmlspecialchars($trip['phone'] ?? '') ?></p>
                                        <p><strong>Nombre total de places :</strong> <?= (int)$trip['total_places'] ?></p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if (isset($_SESSION['user'])): ?>

                            <?php if ($isReserved): ?>
                                <span class="badge bg-success mb-2">Déjà réservé</span><br>
                                <a
                                    href="/Projet_covoiturage/public/?action=cancelReservation&id=<?= (int)$trip['id'] ?>"
                                    class="btn btn-outline-danger btn-sm mt-2"
                                    onclick="return confirm('Annuler la réservation ?')"
                                >
                                    Annuler
                                </a>
                            <?php elseif (!$isOwner && (int)$trip['available_places'] > 0): ?>
                                <a
                                    href="/Projet_covoiturage/public/?action=reserveTrip&id=<?= (int)$trip['id'] ?>"
                                    class="btn btn-success btn-sm"
                                >
                                    Réserver
                                </a>
                            <?php elseif (!$isOwner && (int)$trip['available_places'] <= 0): ?>
                                <button class="btn btn-secondary btn-sm" disabled>
                                    Complet
                                </button>
                            <?php endif; ?>

                            <?php if ($isOwner || $isAdmin): ?>
                                <div class="mt-2">
                                    <a
                                        href="/Projet_covoiturage/public/?action=editTrip&id=<?= (int)$trip['id'] ?>"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Modifier
                                    </a>

                                    <a
                                        href="/Projet_covoiturage/public/?action=deleteTrip&id=<?= (int)$trip['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Supprimer ce trajet ?')"
                                    >
                                        Supprimer
                                    </a>
                                </div>
                            <?php endif; ?>

                        <?php else: ?>

                            <a
                                href="/Projet_covoiturage/public/?action=login"
                                class="btn btn-primary btn-sm"
                            >
                                Se connecter pour réserver
                            </a>

                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">
                Aucun trajet trouvé pour cette recherche.
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>