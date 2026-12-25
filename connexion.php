<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';
require_once __DIR__ . '/includes/validation.php';

// après 5 essais ratés, je bloque la connexion 5 minutes
const ESSAIS_MAX = 5;
const DUREE_BLOCAGE = 5 * 60;      

if (utilisateurConnecte() !== null) {
    header("Location: compte.php");
    exit;
}

$email = "";
$erreur = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $email = mb_strtolower(champ("email"));

    if (time() >= ($_SESSION["bloque_jusqua"] ?? 0)) {
        $compte = trouverUtilisateurParEmail($pdo, $email);

        if ($compte !== null && password_verify(champMotDePasse("mot_de_passe"), $compte["mot_de_passe"])) {
            unset($_SESSION["echecs"], $_SESSION["bloque_jusqua"]);
            connecter($compte);
            flash("succes", "Vous êtes connecté. Bonjour " . $compte["nom"] . " !");
            header("Location: " . ($compte["role"] === "admin" ? "admin-voyages.php" : "compte.php"));
            exit;
        }

        $_SESSION["echecs"] = ($_SESSION["echecs"] ?? 0) + 1;
        if ($_SESSION["echecs"] >= ESSAIS_MAX) {
            $_SESSION["bloque_jusqua"] = time() + DUREE_BLOCAGE;
            $_SESSION["echecs"] = 0;
        }
        // je mets le même message pour ne pas dire si l'email existe
        $erreur = "Email ou mot de passe incorrect.";
    }
}

$secondesRestantes = ($_SESSION["bloque_jusqua"] ?? 0) - time();
$estBloque = $secondesRestantes > 0;
if ($estBloque) {
    $erreur = "Trop de tentatives. Réessayez dans " . ceil($secondesRestantes / 60) . " minute(s).";
}

$titrePage = "Connexion";
require __DIR__ . '/includes/header.php';
?>

<div class="boite etroite">
    <h2>Connexion</h2>

    <?php if ($erreur !== null): ?>
        <p class="alerte echec"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="connexion.php" class="formulaire" novalidate>
        <?= champCsrf() ?>
        <fieldset <?= $estBloque ? "disabled" : "" ?>>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" autocomplete="email" value="<?= e($email) ?>">

            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password">

            <button type="submit">Se connecter</button>
        </fieldset>
    </form>

    <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
