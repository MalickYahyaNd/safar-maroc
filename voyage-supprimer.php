<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdmin();

$id = identifiant();
$voyage = ($id !== null) ? trouverVoyage($pdo, $id) : null;

if ($voyage === null) {
    flash("echec", "Ce voyage n'existe pas (ou plus).");
    header("Location: admin-voyages.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    try {
        supprimerVoyage($pdo, $id);
        flash("succes", "Le voyage « " . $voyage["titre"] . " » a été supprimé.");
    } catch (PDOException $e) {
        if ($e->getCode() !== "23000") {
            throw $e;
        }
        flash("echec", "Impossible de supprimer ce voyage : il a des réservations.");
    }
    header("Location: admin-voyages.php");
    exit;
}

$titrePage = "Supprimer un voyage";
require __DIR__ . '/includes/header.php';
?>

<h2>Supprimer un voyage</h2>

<img src="images/<?= e($voyage["image"]) ?>" alt="" class="apercu">

<div class="alerte echec">
    <p>Voulez-vous vraiment supprimer « <strong><?= e($voyage["titre"]) ?></strong> »
       (<?= e($voyage["destination"]) ?>, <?= formaterDate($voyage["date_depart"]) ?>) ?</p>
    <p>Cette action est définitive.</p>
</div>

<form method="post" action="voyage-supprimer.php?id=<?= $voyage["id"] ?>">
    <?= champCsrf() ?>
    <p class="actions">
        <button type="submit" class="danger">Oui, supprimer</button>
        <a href="admin-voyages.php">Annuler</a>
    </p>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
