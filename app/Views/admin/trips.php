<?php require __DIR__ . '/../layouts/header.php'; ?>

<h1 class="mb-4">Gestion des trajets</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Départ</th>
                    <th>Arrivée</th>
                    <th>Date départ</th>
                    <th>Date arrivée</th>
                    <th>Places</th>
                    <th>Disponibles</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trips as $trip): ?>
                    <tr>
                        <td><?= (int)$trip['id'] ?></td>
                        <td><?= htmlspecialchars($trip['departure_agency']) ?></td>
                        <td><?= htmlspecialchars($trip['arrival_agency']) ?></td>
                        <td><?= htmlspecialchars($trip['departure_datetime']) ?></td>
                        <td><?= htmlspecialchars($trip['arrival_datetime']) ?></td>
                        <td><?= (int)$trip['total_places'] ?></td>
                        <td><?= (int)$trip['available_places'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>