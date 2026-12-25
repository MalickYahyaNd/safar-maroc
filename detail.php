<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';
require_once __DIR__ . '/includes/validation.php';

$id = identifiant();
$voyage = ($id !== null) ? trouverVoyage($pdo, $id) : null;

if ($voyage === null) {
    http_response_code(404);
    $titrePage = "Voyage introuvable";
    require __DIR__ . '/includes/header.php';
    echo '<h2>Voyage introuvable</h2>';
    echo '<p>Ce voyage n\'existe pas ou n\'est plus proposé.</p>';
    echo '<p><a href="voyages.php">Retour aux voyages</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$restantes = placesRestantes($voyage);
$jours = joursAvant($voyage["date_depart"]);
$estParti = $jours <= 0;

$reservation = RESERVATION_VIDE;
$erreurs = [];

// je remplis le nom et l'email avec ceux du compte
$connecte = utilisateurConnecte();
if ($connecte !== null) {
    $compte = trouverUtilisateurParId($pdo, $connecte["id"]);
    $reservation["nom"] = $compte["nom"];
    $reservation["email"] = $compte["email"];
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$estParti) {
    verifierCsrf();
    exigerConnexion();
    $reservation = lireFormulaireReservation();
    $erreurs = validerReservation($reservation, $restantes);

    if (empty($erreurs)) {
        ajouterReservation($pdo, $voyage, $reservation, $connecte["id"]);
        flash("succes", "Merci, votre réservation est bien enregistrée. Retrouvez-la dans « Mon compte ».");
        header("Location: detail.php?id=" . $voyage["id"]);
        exit;
    }
}

$titrePage = $voyage["titre"];
require __DIR__ . '/includes/header.php';
?>

<p class="retour"><a href="voyages.php">Retour aux voyages</a></p>

<div class="entete-voyage">
    <img src="images/<?= e($voyage["image"]) ?>" alt="<?= e($voyage["destination"]) ?>">
    <div class="titre-entete">
        <span class="etiquette"><?= e($voyage["destination"]) ?></span>
        <h2><?= e($voyage["titre"]) ?></h2>
    </div>
</div>

<div class="colonnes">
<div>
<p class="description"><?= nl2br(e($voyage["description"])) ?></p>

<dl class="fiche boite">
    <dt>Région</dt>      <dd><?= e($voyage["region"]) ?></dd>
    <dt>Départ</dt>      <dd><?= formaterDate($voyage["date_depart"]) ?><?= $estParti ? "" : " (dans $jours jour(s))" ?></dd>
    <dt>Durée</dt>       <dd><?= libelleDuree($voyage["duree"]) ?></dd>
    <dt>Difficulté</dt>  <dd><?= e(DIFFICULTES[$voyage["difficulte"]] ?? "Non renseignée") ?></dd>
    <dt>Repas</dt>       <dd><?= $voyage["repas_inclus"] ? "Inclus" : "Non inclus" ?></dd>
    <dt>Prix</dt>        <dd><?= formaterPrix((float) $voyage["prix"]) ?> par personne</dd>
    <dt>Places</dt>      <dd><?= libellePlaces($restantes) ?></dd>
</dl>

<?php if (!$estParti && $restantes > 0): ?>
    <h3>Prix selon le nombre de personnes</h3>
    <table class="petit">
        <thead>
            <tr><th>Personnes</th><th>Remise</th><th>Total</th></tr>
        </thead>
        <tbody>
        <?php for ($n = 1; $n <= min(6, $restantes); $n++): ?>
            <tr>
                <td><?= $n ?></td>
                <td><?= tauxRemise($n) > 0 ? tauxRemise($n) * 100 . " %" : "—" ?></td>
                <td><?= formaterPrix(prixTotal((float) $voyage["prix"], $n)) ?></td>
            </tr>
        <?php endfor; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>

<aside class="boite reservation">
<p class="prix-grand"><?= formaterPrix((float) $voyage["prix"]) ?> <small>par personne</small></p>

<?php if ($estParti): ?>
    <p class="alerte echec">Ce voyage est déjà parti, on ne peut plus le réserver.</p>
<?php elseif ($restantes === 0): ?>
    <p class="alerte echec">Ce voyage est complet.</p>
<?php elseif ($connecte === null): ?>
    <h3>Réserver ce voyage</h3>
    <p>Pour réserver, il faut un compte client. C'est gratuit et rapide.</p>
    <p class="actions">
        <a href="connexion.php" class="bouton">Se connecter</a>
        <a href="inscription.php">Créer un compte</a>
    </p>
<?php else: ?>
    <h3>Réserver ce voyage</h3>
    <?php if (!empty($erreurs)): ?>
        <p class="alerte echec">Le formulaire contient <?= count($erreurs) ?> erreur(s).</p>
    <?php endif; ?>

    <form method="post" action="detail.php?id=<?= $voyage["id"] ?>" class="formulaire" novalidate>
        <?= champCsrf() ?>

        <label for="nom">Nom complet</label>
        <input type="text" id="nom" name="nom" value="<?= e($reservation["nom"]) ?>">
        <?= erreurChamp($erreurs, "nom") ?>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($reservation["email"]) ?>">
        <?= erreurChamp($erreurs, "email") ?>

        <label for="telephone">Téléphone (facultatif)</label>
        <input type="tel" id="telephone" name="telephone" value="<?= e($reservation["telephone"]) ?>">
        <?= erreurChamp($erreurs, "telephone") ?>

        <label for="nb_personnes">Nombre de personnes</label>
        <input type="number" id="nb_personnes" name="nb_personnes" min="1" max="<?= $restantes ?>"
               value="<?= e($reservation["nb_personnes"]) ?>">
        <?= erreurChamp($erreurs, "nb_personnes") ?>

        <label class="case">
            <input type="checkbox" name="conditions" value="1" <?= $reservation["conditions"] ? "checked" : "" ?>>
            J'accepte que mes données soient utilisées pour ma réservation
        </label>
        <?= erreurChamp($erreurs, "conditions") ?>

        <button type="submit">Réserver</button>
    </form>
<?php endif; ?>
</aside>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
