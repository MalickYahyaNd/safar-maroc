<?php
// la carte d'un voyage (je l'utilise dans index.php et voyages.php)
$restantes = placesRestantes($voyage);
?>
<article class="carte">
    <a href="detail.php?id=<?= $voyage["id"] ?>" class="carte-image" tabindex="-1" aria-hidden="true">
        <img src="images/<?= e($voyage["image"]) ?>" alt="">
    </a>
    <div class="contenu">
        <p class="lieu"><?= e($voyage["destination"]) ?></p>
        <h3><a href="detail.php?id=<?= $voyage["id"] ?>"><?= e($voyage["titre"]) ?></a></h3>
        <p class="infos">Départ le <?= formaterDate($voyage["date_depart"]) ?>, <?= libelleDuree($voyage["duree"]) ?></p>
        <p class="bas">
            <strong class="prix"><?= formaterPrix((float) $voyage["prix"]) ?></strong>
            <span class="places <?= $restantes <= 4 ? 'peu' : '' ?>"><?= libellePlaces($restantes) ?></span>
        </p>
    </div>
</article>
