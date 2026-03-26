<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="mb-4">Modifier un trajet</h1>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="/Projet_covoiturage/public/?action=updateTrip">
            <input type="hidden" name="id" value="<?= $trip['id'] ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Agence de départ</label>
                    <select name="departure_agency_id" class="form-select" required>
                        <?php foreach ($agencies as $agency): ?>
                            <option value="<?= $agency['id'] ?>" <?= (int)$agency['id'] === (int)$trip['departure_agency_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($agency['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Agence d'arrivée</label>
                    <select name="arrival_agency_id" class="form-select" required>
                        <?php foreach ($agencies as $agency): ?>
                            <option value="<?= $agency['id'] ?>" <?= (int)$agency['id'] === (int)$trip['arrival_agency_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($agency['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Date et heure de départ</label>
                    <input type="datetime-local" name="departure_datetime" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($trip['departure_datetime'])) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Date et heure d'arrivée</label>
                    <input type="datetime-local" name="arrival_datetime" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($trip['arrival_datetime'])) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre total de places</label>
                    <input type="number" min="1" name="total_places" class="form-control" value="<?= (int)$trip['total_places'] ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Places disponibles</label>
                    <input type="number" min="0" name="available_places" class="form-control" value="<?= (int)$trip['available_places'] ?>" required>
                </div>
            </div>

            <button class="btn btn-primary">Mettre à jour</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>