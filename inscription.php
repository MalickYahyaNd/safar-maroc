<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';
require_once __DIR__ . '/includes/validation.php';

if (utilisateurConnecte() !== null) {
    header("Location: compte.php");
    exit;
}

$donnees = ["nom" => "", "email" => "", "mot_de_passe" => "", "confirmation" => ""];
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $donnees = [
        "nom"          => champ("nom"),
        "email"        => mb_strtolower(champ("email")),
        "mot_de_passe" => champMotDePasse("mot_de_passe"),
        "confirmation" => champMotDePasse("confirmation"),
    ];
    $erreurs = validerInscription($pdo, $donnees);

    if (empty($erreurs)) {
        try {
            $id = creerUtilisateur($pdo, $donnees["nom"], $donnees["email"], $donnees["mot_de_passe"]);
            connecter(["id" => $id, "nom" => $donnees["nom"], "role" => "client"]);
            flash("succes", "Bienvenue ! Votre compte a été créé.");
            header("Location: compte.php");
            exit;
        } catch (PDOException $e) {
            // 23000 = email déjà pris (UNIQUE)
            if ($e->getCode() !== "23000") {
                throw $e;
            }
            $erreurs["email"] = "Un compte existe déjà avec cette adresse.";
        }
    }
}

$titrePage = "Inscription";
require __DIR__ . '/includes/header.php';
?>

<div class="boite etroite">
<h2>Créer un compte</h2>
<p class="aide">Un compte client permet de réserver un voyage et de retrouver ses réservations.</p>

<form method="post" action="inscription.php" class="formulaire" novalidate>
    <?= champCsrf() ?>

    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" autocomplete="name" value="<?= e($donnees["nom"]) ?>">
    <?= erreurChamp($erreurs, "nom") ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" autocomplete="email" value="<?= e($donnees["email"]) ?>">
    <?= erreurChamp($erreurs, "email") ?>

    <label for="mot_de_passe">Mot de passe (8 caractères, une lettre et un chiffre)</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="new-password">
    <?= erreurChamp($erreurs, "mot_de_passe") ?>

    <label for="confirmation">Confirmer le mot de passe</label>
    <input type="password" id="confirmation" name="confirmation" autocomplete="new-password">
    <?= erreurChamp($erreurs, "confirmation") ?>

    <button type="submit">Créer mon compte</button>
</form>

<p>Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
