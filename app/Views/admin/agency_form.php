<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="mb-4">
    <?= !empty($agency['id']) ? 'Modifier une agence' : 'Créer une agence' ?>
</h1>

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
        <form method="POST" action="/Projet_covoiturage/public/?action=saveAgency">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">

            <?php if (!empty($agency['id'])): ?>
                <input type="hidden" name="id" value="<?= (int)$agency['id'] ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Nom de l'agence</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="<?= htmlspecialchars($agency['name'] ?? '') ?>"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                <?= !empty($agency['id']) ? 'Mettre à jour' : 'Créer' ?>
            </button>

            <a href="/Projet_covoiturage/public/?action=adminAgencies" class="btn btn-secondary">
                Retour
            </a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>