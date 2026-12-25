<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdmin();

$titrePage = "Réservations reçues";

// j'annule la réservation (en POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $id = filter_var(champ("id"), FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($id !== false && supprimerReservation($pdo, $id)) {
        flash("succes", "La réservation a été annulée.");
    } else {
        flash("echec", "Cette réservation n'existe pas (ou plus).");
    }
    header("Location: admin-reservations.php");
    exit;
}

$reservations = listeReservations($pdo);

require __DIR__ . '/includes/header.php';
?>

<h2>Réservations reçues (<?= count($reservations) ?>)</h2>

<?php if (empty($reservations)): ?>
    <p>Aucune réservation pour le moment.</p>
<?php else: ?>
    <div class="defile">
    <table>
        <thead>
            <tr><th>Date</th><th>Client</th><th>Téléphone</th><th>Voyage</th><th>Pers.</th><th>Total</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php foreach ($reservations as $r): ?>
            <tr>
                <td><?= formaterDateHeure($r["date_reservation"]) ?></td>
                <td><?= e($r["nom"]) ?><br><?= e($r["email"]) ?></td>
                <td><?= e($r["telephone"] ?? "non renseigné") ?></td>
                <td><?= e($r["titre"]) ?></td>
                <td><?= $r["nb_personnes"] ?></td>
                <td><?= formaterPrix((float) $r["prix_total"]) ?></td>
                <td>
                    <form method="post" action="admin-reservations.php"
                          onsubmit="return confirm('Annuler cette réservation ?');">
                        <?= champCsrf() ?>
                        <input type="hidden" name="id" value="<?= $r["id"] ?>">
                        <button type="submit" class="danger">Annuler</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
