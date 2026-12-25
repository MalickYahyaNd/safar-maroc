<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';
require_once __DIR__ . '/includes/validation.php';

exigerAdmin();

$id = identifiant();
$voyageBase = ($id !== null) ? trouverVoyage($pdo, $id) : null;

if ($voyageBase === null) {
    http_response_code(404);
    $titrePage = "Voyage introuvable";
    require __DIR__ . '/includes/header.php';
    echo '<h2>Voyage introuvable</h2><p><a href="admin-voyages.php">Retour à la gestion</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$destinations = destinations($pdo);
$voyage = $voyageBase;
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $voyage = lireFormulaireVoyage();
    $erreurs = validerVoyage($voyage, $destinations, $voyageBase);

    if (empty($erreurs)) {
        modifierVoyage($pdo, $id, $voyage);
        flash("succes", "Les modifications ont été enregistrées.");
        header("Location: admin-voyages.php");
        exit;
    }
}

$titrePage = "Modifier un voyage";
$action = "voyage-modifier.php?id=" . $id;
$libelleBouton = "Enregistrer les modifications";

require __DIR__ . '/includes/header.php';
?>

<h2>Modifier « <?= e($voyageBase["titre"]) ?> »</h2>
<?php require __DIR__ . '/includes/formulaire-voyage.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
