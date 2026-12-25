<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

$titrePage = "Accueil";
$nbVoyages = compterVoyages($pdo);
$prochains = rechercherVoyages($pdo, "", null, "date", 3);
$destinations = destinations($pdo);

require __DIR__ . '/includes/header.php';
?>

<section class="accueil">
    <img src="images/merzouga.jpg" alt="Les dunes de l'erg Chebbi à Merzouga">
    <div class="texte">
        <p class="bonjour"><?= saluer() ?> et bienvenue !</p>
        <h2>Le Maroc en petit groupe, du désert à l'océan</h2>
        <p><?= $nbVoyages ?> voyages vers <?= count($destinations) ?> destinations, avec des guides qui vivent sur place.</p>
        <form method="get" action="voyages.php" class="recherche">
            <input type="search" name="q" placeholder="Merzouga, surf, médina…" aria-label="Rechercher un voyage">
            <button type="submit">Rechercher</button>
        </form>
    </div>
</section>

<ul class="atouts">
    <li><strong>25 voyageurs au maximum</strong> pour garder le temps de parler avec les habitants.</li>
    <li><strong>Des guides de la région</strong> qui connaissent chaque village et chaque piste.</li>
    <li><strong>Jusqu'à 10 % de remise</strong> quand vous partez à 6 personnes ou plus.</li>
</ul>

<div class="titre-section">
    <h2>Prochains départs</h2>
    <a href="voyages.php">Voir tous les voyages</a>
</div>
<div class="cartes">
    <?php foreach ($prochains as $voyage): ?>
        <?php require __DIR__ . '/includes/carte-voyage.php'; ?>
    <?php endforeach; ?>
</div>

<h2>Nos destinations</h2>
<ul class="destinations">
    <?php foreach ($destinations as $destination): ?>
        <li>
            <a href="voyages.php?destination=<?= $destination["id"] ?>">
                <img src="images/<?= e($destination["image"]) ?>" alt="">
                <strong><?= e($destination["nom"]) ?></strong>
                <small><?= e($destination["region"]) ?></small>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<?php require __DIR__ . '/includes/footer.php'; ?>
