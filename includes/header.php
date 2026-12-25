<?php
require_once __DIR__ . '/fonctions.php';

$pageCourante = basename($_SERVER['SCRIPT_NAME']);
$utilisateur = utilisateurConnecte();
$messageFlash = lireFlash();
$liens = estAdmin() ? $menu + $menuAdmin : $menu;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage ?? "Accueil") ?> — <?= NOM_SITE ?></title>
    <link rel="icon" href="images/logo.svg">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="css/style.css?v=6">
</head>
<body>
<header>
    <a href="index.php" class="logo">
        <img src="images/logo.svg" alt="" width="46" height="46">
        <span>
            <strong><?= NOM_SITE ?></strong>
            <small><?= SLOGAN ?></small>
        </span>
    </a>

    <nav class="menu">
        <?php foreach ($liens as $fichier => $libelle): ?>
            <a href="<?= $fichier ?>" class="<?= $fichier === $pageCourante ? 'actif' : '' ?>"><?= $libelle ?></a>
        <?php endforeach; ?>

        <div class="compte">
            <?php if ($utilisateur === null): ?>
                <a href="connexion.php" class="<?= $pageCourante === 'connexion.php' ? 'actif' : '' ?>">Connexion</a>
                <a href="inscription.php" class="bouton">Créer un compte</a>
            <?php else: ?>
                <a href="compte.php" class="<?= $pageCourante === 'compte.php' ? 'actif' : '' ?>">Bonjour <?= e($utilisateur["nom"]) ?></a>
                <form method="post" action="deconnexion.php">
                    <?= champCsrf() ?>
                    <button type="submit" class="lien">Déconnexion</button>
                </form>
            <?php endif; ?>
        </div>
    </nav>
</header>
<main>
<?php if ($messageFlash !== null): ?>
    <p class="alerte <?= e($messageFlash["type"]) ?>"><?= e($messageFlash["texte"]) ?></p>
<?php endif; ?>

