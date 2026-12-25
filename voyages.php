<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

const VOYAGES_PAR_PAGE = 6;

$titrePage = "Voyages";

$motCle = parametre("q");
$destinationId = identifiant("destination");     
$tri = parametre("tri");

$pageDemandee = filter_var(parametre("page"), FILTER_VALIDATE_INT) ?: 1;     
$total = compterVoyages($pdo, $motCle, $destinationId);
$pagination = paginer($total, VOYAGES_PAR_PAGE, $pageDemandee);

$voyages = rechercherVoyages($pdo, $motCle, $destinationId, $tri, $pagination["parPage"], $pagination["offset"]);
$destinations = destinations($pdo);

$premier = $pagination["offset"] + 1;
$dernier = $pagination["offset"] + count($voyages);

$optionsTri = [
    "date"      => "Date de départ",
    "prix_asc"  => "Prix croissant",
    "prix_desc" => "Prix décroissant",
    "duree"     => "Durée",
];

require __DIR__ . '/includes/header.php';
?>

<h2>Nos voyages</h2>

<form method="get" class="recherche">
    <input type="search" name="q" value="<?= e($motCle) ?>" placeholder="Titre ou destination…" aria-label="Rechercher">

    <select name="destination" aria-label="Destination">
        <option value="">Toutes les destinations</option>
        <?php foreach ($destinations as $destination): ?>
            <option value="<?= $destination["id"] ?>" <?= $destination["id"] === $destinationId ? "selected" : "" ?>>
                <?= e($destination["nom"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="tri" aria-label="Trier par">
        <?php foreach ($optionsTri as $valeur => $libelle): ?>
            <option value="<?= $valeur ?>" <?= $valeur === $tri ? "selected" : "" ?>><?= $libelle ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Rechercher</button>
</form>

<?php if ($total === 0): ?>
    <p>Aucun voyage ne correspond à votre recherche. <a href="voyages.php">Voir tous les voyages</a></p>
<?php else: ?>
    <p>Voyages <?= $premier ?> à <?= $dernier ?> sur <?= $total ?></p>

    <div class="cartes">
        <?php foreach ($voyages as $voyage): ?>
            <?php require __DIR__ . '/includes/carte-voyage.php'; ?>
        <?php endforeach; ?>
    </div>

    <?php require __DIR__ . '/includes/pagination.php'; ?>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
