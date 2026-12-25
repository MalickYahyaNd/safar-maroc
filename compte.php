<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';
require_once __DIR__ . '/includes/validation.php';

exigerConnexion();

$id = utilisateurConnecte()["id"];
$compte = trouverUtilisateurParId($pdo, $id);

if ($compte === null) {      
    deconnecter();
    header("Location: connexion.php");
    exit;
}

// je change le mot de passe
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $donnees = [
        "ancien"       => champMotDePasse("ancien"),
        "mot_de_passe" => champMotDePasse("mot_de_passe"),
        "confirmation" => champMotDePasse("confirmation"),
    ];
    $empreinte = trouverUtilisateurParEmail($pdo, $compte["email"])["mot_de_passe"];
    $erreurs = validerChangementMotDePasse($donnees, $empreinte);

    if (empty($erreurs)) {
        changerMotDePasse($pdo, $id, $donnees["mot_de_passe"]);
        session_regenerate_id(true);
        flash("succes", "Votre mot de passe a été changé.");
        header("Location: compte.php");
        exit;
    }
}

$reservations = reservationsUtilisateur($pdo, $id);

$titrePage = "Mon compte";
require __DIR__ . '/includes/header.php';
?>

<h2>Mon compte</h2>

<div class="grille-compte">
    <section class="boite">
        <h3>Mes informations</h3>
        <dl class="fiche">
            <dt>Nom</dt>        <dd><?= e($compte["nom"]) ?></dd>
            <dt>Email</dt>      <dd><?= e($compte["email"]) ?></dd>
            <dt>Rôle</dt>       <dd><span class="badge <?= e($compte["role"]) ?>"><?= e(ROLES[$compte["role"]]) ?></span></dd>
            <dt>Inscrit le</dt> <dd><?= formaterDate($compte["date_inscription"]) ?></dd>
        </dl>
        <?php if ($compte["role"] === "admin"): ?>
            <p><a href="admin-voyages.php" class="bouton">Gérer les voyages</a></p>
        <?php endif; ?>
    </section>

    <section class="boite">
        <h3>Mes réservations (<?= count($reservations) ?>)</h3>
        <?php if (empty($reservations)): ?>
            <p>Vous n'avez pas encore réservé de voyage.</p>
            <p><a href="voyages.php" class="bouton">Voir les voyages</a></p>
        <?php else: ?>
            <div class="defile">
            <table>
                <thead>
                    <tr><th>Voyage</th><th>Départ</th><th>Pers.</th><th>Total</th></tr>
                </thead>
                <tbody>
                <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td><a href="detail.php?id=<?= $r["voyage_id"] ?>"><?= e($r["titre"]) ?></a></td>
                        <td><?= formaterDate($r["date_depart"]) ?><?= joursAvant($r["date_depart"]) <= 0 ? " (passé)" : "" ?></td>
                        <td><?= $r["nb_personnes"] ?></td>
                        <td><?= formaterPrix((float) $r["prix_total"]) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<section class="boite">
    <h3>Changer mon mot de passe</h3>
    <form method="post" action="compte.php" class="formulaire" novalidate>
        <?= champCsrf() ?>

        <label for="ancien">Mot de passe actuel</label>
        <input type="password" id="ancien" name="ancien" autocomplete="current-password">
        <?= erreurChamp($erreurs, "ancien") ?>

        <label for="mot_de_passe">Nouveau mot de passe (8 caractères, une lettre et un chiffre)</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="new-password">
        <?= erreurChamp($erreurs, "mot_de_passe") ?>

        <label for="confirmation">Confirmer le nouveau mot de passe</label>
        <input type="password" id="confirmation" name="confirmation" autocomplete="new-password">
        <?= erreurChamp($erreurs, "confirmation") ?>

        <button type="submit">Changer le mot de passe</button>
    </form>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
