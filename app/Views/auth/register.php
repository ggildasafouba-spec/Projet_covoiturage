<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="mb-4">Inscription</h1>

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
        <form method="POST" action="/Projet_covoiturage/public/?action=register">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Prénom</label>
                    <input
                        type="text"
                        name="firstname"
                        class="form-control"
                        value="<?= htmlspecialchars($old['firstname'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom</label>
                    <input
                        type="text"
                        name="lastname"
                        class="form-control"
                        value="<?= htmlspecialchars($old['lastname'] ?? '') ?>"
                        required
                    >
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Téléphone</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
                        required
                    >
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mot de passe</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirmer le mot de passe</label>
                    <input
                        type="password"
                        name="password_confirm"
                        class="form-control"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="btn btn-primary">S’inscrire</button>
            <a href="/Projet_covoiturage/public/?action=login" class="btn btn-secondary">
                Retour connexion
            </a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>