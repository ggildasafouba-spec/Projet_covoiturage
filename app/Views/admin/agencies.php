<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4">Gestion des agences</h2>

<a href="/Projet_covoiturage/public/?action=agencyForm" class="btn btn-success mb-3">
    Ajouter une agence
</a>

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

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th style="width: 220px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($agencies)): ?>
                    <?php foreach ($agencies as $agency): ?>
                        <tr>
                            <td><?= (int)$agency['id'] ?></td>
                            <td><?= htmlspecialchars($agency['name']) ?></td>
                            <td>
                                <a
                                    href="/Projet_covoiturage/public/?action=agencyForm&id=<?= (int)$agency['id'] ?>"
                                    class="btn btn-warning btn-sm"
                                >
                                    Modifier
                                </a>

                                <a
                                    href="/Projet_covoiturage/public/?action=deleteAgency&id=<?= (int)$agency['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Supprimer cette agence ?')"
                                >
                                    Supprimer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">Aucune agence trouvée.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>