<?php
// le formulaire pour ajouter et modifier un voyage
?>
<?php if (!empty($erreurs)): ?>
    <p class="alerte echec">Le formulaire contient <?= count($erreurs) ?> erreur(s).</p>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="formulaire" novalidate>
    <?= champCsrf() ?>

    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" value="<?= e($voyage["titre"]) ?>">
    <?= erreurChamp($erreurs, "titre") ?>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5"><?= e($voyage["description"]) ?></textarea>
    <?= erreurChamp($erreurs, "description") ?>

    <label for="destination_id">Destination</label>
    <select id="destination_id" name="destination_id">
        <option value="">— Choisir —</option>
        <?php foreach ($destinations as $destination): ?>
            <option value="<?= $destination["id"] ?>"
                <?= (string) $destination["id"] === (string) $voyage["destination_id"] ? "selected" : "" ?>>
                <?= e($destination["nom"]) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?= erreurChamp($erreurs, "destination_id") ?>

    <label for="date_depart">Date de départ</label>
    <input type="date" id="date_depart" name="date_depart" value="<?= e($voyage["date_depart"]) ?>">
    <?= erreurChamp($erreurs, "date_depart") ?>

    <label for="duree">Durée (en jours)</label>
    <input type="number" id="duree" name="duree" min="1" max="30" value="<?= e((string) $voyage["duree"]) ?>">
    <?= erreurChamp($erreurs, "duree") ?>

    <label for="prix">Prix par personne (DH)</label>
    <input type="text" id="prix" name="prix" inputmode="decimal" value="<?= e((string) $voyage["prix"]) ?>">
    <?= erreurChamp($erreurs, "prix") ?>

    <label for="places">Nombre de places</label>
    <input type="number" id="places" name="places" min="1" max="100" value="<?= e((string) $voyage["places"]) ?>">
    <?= erreurChamp($erreurs, "places") ?>

    <label for="difficulte">Difficulté</label>
    <select id="difficulte" name="difficulte">
        <?php foreach (DIFFICULTES as $valeur => $libelle): ?>
            <option value="<?= $valeur ?>" <?= $valeur === $voyage["difficulte"] ? "selected" : "" ?>><?= $libelle ?></option>
        <?php endforeach; ?>
    </select>
    <?= erreurChamp($erreurs, "difficulte") ?>

    <label class="case">
        <input type="checkbox" name="repas_inclus" value="1" <?= $voyage["repas_inclus"] ? "checked" : "" ?>>
        Repas inclus
    </label>

    <p class="actions">
        <button type="submit"><?= e($libelleBouton) ?></button>
        <a href="admin-voyages.php">Annuler</a>
    </p>
</form>
