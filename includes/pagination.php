<?php
// les liens des pages
if ($pagination["nbPages"] <= 1) {
    return;      // s'il y a une seule page, je n'affiche rien
}
$page = $pagination["page"];
?>
<nav class="pagination" aria-label="Pagination">
    <?php if ($page > 1): ?>
        <a href="<?= e(urlAvec(["page" => $page - 1])) ?>">← Précédent</a>
    <?php endif; ?>

    <?php for ($p = 1; $p <= $pagination["nbPages"]; $p++): ?>
        <?php if ($p === $page): ?>
            <span class="actif" aria-current="page"><?= $p ?></span>
        <?php else: ?>
            <a href="<?= e(urlAvec(["page" => $p])) ?>"><?= $p ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($page < $pagination["nbPages"]): ?>
        <a href="<?= e(urlAvec(["page" => $page + 1])) ?>">Suivant →</a>
    <?php endif; ?>
</nav>
