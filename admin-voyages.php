<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdmin();

const LIGNES_PAR_PAGE = 10;

$titrePage = "Gestion des voyages";

// je mets false pour voir aussi les voyagesdeja partis
$pageDemandee = filter_var(parametre("page"), FILTER_VALIDATE_INT) ?: 1;
$total = compterVoyages($pdo, "", null, false);
$pagination = paginer($total, LIGNES_PAR_PAGE, $pageDemandee);
$voyages = rechercherVoyages($pdo, "", null, "date", $pagination["parPage"], $pagination["offset"], false);

require __DIR__ . '/includes/header.php';
?>

<h2>Gestion des voyages (<?= $total ?>)</h2>

<p><a href="voyage-ajouter.php" class="bouton">+ Ajouter un voyage</a></p>

<div class="defile">
<table>
    <thead>
        <tr><th>N°</th><th>Image</th><th>Titre</th><th>Destination</th><th>Départ</th><th>Prix</th><th>Inscrits</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($voyages as $voyage): ?>
        <tr>
            <td><?= $voyage["id"] ?></td>
            <td><img src="images/<?= e($voyage["image"]) ?>" alt="" class="vignette"></td>
            <td><a href="detail.php?id=<?= $voyage["id"] ?>"><?= e($voyage["titre"]) ?></a></td>
            <td><?= e($voyage["destination"]) ?></td>
            <td><?= formaterDate($voyage["date_depart"]) ?><?= joursAvant($voyage["date_depart"]) <= 0 ? " (parti)" : "" ?></td>
            <td><?= formaterPrix((float) $voyage["prix"]) ?></td>
            <td><?= (int) $voyage["reservees"] ?> / <?= $voyage["places"] ?></td>
            <td>
                <a href="voyage-modifier.php?id=<?= $voyage["id"] ?>">Modifier</a>
                <a href="voyage-supprimer.php?id=<?= $voyage["id"] ?>" class="lien-danger">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php require __DIR__ . '/includes/pagination.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
