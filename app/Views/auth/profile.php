<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="mb-4">Mon profil</h1>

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
        <p><strong>Prénom :</strong> <?= htmlspecialchars($user['firstname'] ?? '') ?></p>
        <p><strong>Nom :</strong> <?= htmlspecialchars($user['lastname'] ?? '') ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($user['email'] ?? '') ?></p>
        <p><strong>Téléphone :</strong> <?= htmlspecialchars($user['phone'] ?? '') ?></p>
        <p><strong>Rôle :</strong> <?= htmlspecialchars($user['role'] ?? '') ?></p>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>