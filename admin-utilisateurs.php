<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerAdmin();

$titrePage = "Utilisateurs";
$moi = utilisateurConnecte()["id"];

// je change le rôle du compte (client ou admin)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $id = filter_var(champ("id"), FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    $role = champ("role");

    if ($id === false || !array_key_exists($role, ROLES)) {
        flash("echec", "Demande invalide.");
    } elseif ($id === $moi) {
        flash("echec", "Vous ne pouvez pas changer votre propre rôle.");
    } elseif (trouverUtilisateurParId($pdo, $id) === null) {
        flash("echec", "Cet utilisateur n'existe pas (ou plus).");
    } else {
        changerRole($pdo, $id, $role);
        flash("succes", "Le rôle a été changé en « " . ROLES[$role] . " ».");
    }
    header("Location: admin-utilisateurs.php");
    exit;
}

$utilisateurs = listeUtilisateurs($pdo);

require __DIR__ . '/includes/header.php';
?>

<h2>Utilisateurs (<?= count($utilisateurs) ?>)</h2>
<p class="aide">Un client peut réserver. Un administrateur gère les voyages, les réservations et les comptes.</p>

<div class="defile">
<table>
    <thead>
        <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Inscrit le</th><th>Réservations</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php foreach ($utilisateurs as $u): ?>
        <tr>
            <td><?= e($u["nom"]) ?></td>
            <td><?= e($u["email"]) ?></td>
            <td><span class="badge <?= e($u["role"]) ?>"><?= e(ROLES[$u["role"]]) ?></span></td>
            <td><?= formaterDate($u["date_inscription"]) ?></td>
            <td><?= $u["nb_reservations"] ?></td>
            <td>
                <?php if ($u["id"] === $moi): ?>
                    C'est vous
                <?php else: ?>
                    <?php $nouveauRole = $u["role"] === "admin" ? "client" : "admin"; ?>
                    <form method="post" action="admin-utilisateurs.php"
                          onsubmit="return confirm('Changer le rôle de ce compte ?');">
                        <?= champCsrf() ?>
                        <input type="hidden" name="id" value="<?= $u["id"] ?>">
                        <input type="hidden" name="role" value="<?= $nouveauRole ?>">
                        <button type="submit" class="petit-bouton">Passer <?= mb_strtolower(ROLES[$nouveauRole]) ?></button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
