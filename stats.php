<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdmin();

$titrePage = "Statistiques";
$statsVoyages = statistiquesVoyages($pdo);
$statsReservations = statistiquesReservations($pdo);

$totalPersonnes = array_sum(array_column($statsReservations, "personnes"));
$totalArgent = array_sum(array_column($statsReservations, "total"));

require __DIR__ . '/includes/header.php';
?>

<h2>Statistiques</h2>

<h3>Voyages par destination</h3>
<table>
    <thead>
        <tr><th>Destination</th><th>Nombre de voyages</th><th>Prix moyen</th></tr>
    </thead>
    <tbody>
    <?php foreach ($statsVoyages as $ligne): ?>
        <tr>
            <td><?= e($ligne["nom"]) ?></td>
            <td><?= $ligne["nb"] ?></td>
            <td><?= $ligne["prix_moyen"] === null ? "—" : formaterPrix((float) $ligne["prix_moyen"]) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>Réservations par destination</h3>
<?php if (empty($statsReservations)): ?>
    <p>Aucune réservation pour le moment.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Destination</th><th>Personnes inscrites</th><th>Total des réservations</th></tr>
        </thead>
        <tbody>
        <?php foreach ($statsReservations as $ligne): ?>
            <tr>
                <td><?= e($ligne["nom"]) ?></td>
                <td><?= $ligne["personnes"] ?></td>
                <td><?= formaterPrix((float) $ligne["total"]) ?></td>
            </tr>
        <?php endforeach; ?>
            <tr>
                <th>Total</th>
                <th><?= $totalPersonnes ?></th>
                <th><?= formaterPrix((float) $totalArgent) ?></th>
            </tr>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
