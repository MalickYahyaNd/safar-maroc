<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';
require_once __DIR__ . '/includes/validation.php';

exigerAdmin();

$destinations = destinations($pdo);
$voyage = VOYAGE_VIDE;
$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();
    $voyage = lireFormulaireVoyage();
    $erreurs = validerVoyage($voyage, $destinations);

    if (empty($erreurs)) {
        ajouterVoyage($pdo, $voyage);
        flash("succes", "Le voyage « " . $voyage["titre"] . " » a été ajouté.");
        header("Location: admin-voyages.php");
        exit;
    }
}

$titrePage = "Ajouter un voyage";
$action = "voyage-ajouter.php";
$libelleBouton = "Ajouter";

require __DIR__ . '/includes/header.php';
?>

<h2>Ajouter un voyage</h2>
<?php require __DIR__ . '/includes/formulaire-voyage.php'; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
