<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = "À propos";

require __DIR__ . '/includes/header.php';
?>

<section class="presentation">
    <div>
        <h2>Qui sommes-nous ?</h2>
        <p><?= NOM_SITE ?> organise des voyages en petit groupe partout au Maroc : une nuit dans les dunes de Merzouga,
           un week-end dans les ruelles bleues de Chefchaouen, une semaine sur la lagune de Dakhla.</p>
        <p>Chaque voyage est mené par un guide de la région. On dort chez l'habitant ou en bivouac, on mange les plats
           du coin et on prend le temps de discuter.</p>
        <p class="aide"><?= NOM_SITE ?> est une agence imaginaire, réalisée pour le module Développement Web.</p>
    </div>
    <img src="images/chefchaouen.jpg" alt="Une ruelle bleue de Chefchaouen" class="arche">
</section>

<h2>Réserver un voyage</h2>
<ol class="etapes">
    <li><strong>Choisissez</strong> un voyage dans la <a href="voyages.php">liste des voyages</a>.</li>
    <li><strong>Créez un compte</strong> client sur la page <a href="inscription.php">inscription</a>.</li>
    <li><strong>Réservez</strong> avec le formulaire de la fiche du voyage.</li>
    <li><strong>Payez le jour du départ</strong> et retrouvez vos réservations dans « Mon compte ».</li>
</ol>

<h2>Remises de groupe</h2>
<table class="petit">
    <thead>
        <tr><th>Nombre de personnes</th><th>Remise</th></tr>
    </thead>
    <tbody>
        <tr><td>1 à 3</td><td>Aucune</td></tr>
        <tr><td>4 ou 5</td><td>5 %</td></tr>
        <tr><td>6 et plus</td><td>10 %</td></tr>
    </tbody>
</table>

<?php require __DIR__ . '/includes/footer.php'; ?>
