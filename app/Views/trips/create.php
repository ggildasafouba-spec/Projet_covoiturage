<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="mb-4">Créer un trajet</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="/Projet_covoiturage/public/?action=storeTrip">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Prénom</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($user['firstname'] ?? '') ?>"
                        readonly
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($user['lastname'] ?? '') ?>"
                        readonly
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                        readonly
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Téléphone</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                        readonly
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Agence de départ</label>
                    <select name="departure_agency_id" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($agencies as $agency): ?>
                            <option
                                value="<?= (int)$agency['id'] ?>"
                                <?= (isset($_POST['departure_agency_id']) && (int)$_POST['departure_agency_id'] === (int)$agency['id']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($agency['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Agence d'arrivée</label>
                    <select name="arrival_agency_id" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($agencies as $agency): ?>
                            <option
                                value="<?= (int)$agency['id'] ?>"
                                <?= (isset($_POST['arrival_agency_id']) && (int)$_POST['arrival_agency_id'] === (int)$agency['id']) ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($agency['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Date de départ</label>
                    <input
                        type="datetime-local"
                        name="departure_datetime"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['departure_datetime'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Date d'arrivée</label>
                    <input
                        type="datetime-local"
                        name="arrival_datetime"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['arrival_datetime'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre total de places</label>
                    <input
                        type="number"
                        name="total_places"
                        class="form-control"
                        min="1"
                        value="<?= htmlspecialchars($_POST['total_places'] ?? '') ?>"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Créer</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>