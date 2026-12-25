<?php

const DIFFICULTES = [
    "facile"    => "Facile",
    "moyen"     => "Moyen",
    "difficile" => "Difficile",
];

// ---------- Formulaire d'un voyage (ajout et modification) ----------

const VOYAGE_VIDE = [
    "titre"          => "",
    "description"    => "",
    "destination_id" => "",
    "date_depart"    => "",
    "duree"          => "1",
    "prix"           => "",
    "places"         => "",
    "difficulte"     => "facile",
    "repas_inclus"   => false,
];

function lireFormulaireVoyage(): array
{
    return [
        "titre"          => champ("titre"),
        "description"    => champ("description"),
        "destination_id" => champ("destination_id"),
        "date_depart"    => champ("date_depart"),
        "duree"          => champ("duree"),
        "prix"           => str_replace(",", ".", champ("prix")),      // pour accepter 12,50
        "places"         => champ("places"),
        "difficulte"     => champ("difficulte"),
        "repas_inclus"   => isset($_POST["repas_inclus"]),
    ];
}

// je vérifie que la date existe (AAAA-MM-JJ)
function dateValide(string $date): bool
{
    if (preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $date) !== 1) {
        return false;
    }
    [$annee, $mois, $jour] = explode("-", $date);
    return checkdate((int) $mois, (int) $jour, (int) $annee);
}

// $ancien = le voyage dans la base (null pour un ajout)
function validerVoyage(array $voyage, array $destinations, ?array $ancien = null): array
{
    $erreurs = [];

    if (mb_strlen($voyage["titre"]) < 3 || mb_strlen($voyage["titre"]) > 150) {
        $erreurs["titre"] = "Le titre doit contenir entre 3 et 150 caractères.";
    }

    if (mb_strlen($voyage["description"]) < 10 || mb_strlen($voyage["description"]) > 2000) {
        $erreurs["description"] = "La description doit contenir entre 10 et 2000 caractères.";
    }

    // je vérifie que la destination existe
    $idsValides = array_column($destinations, "id");
    $destinationId = filter_var($voyage["destination_id"], FILTER_VALIDATE_INT);
    if ($destinationId === false || !in_array($destinationId, $idsValides, true)) {
        $erreurs["destination_id"] = "Veuillez choisir une destination dans la liste.";
    }

    // la date doit être dans le futur (sauf si je garde l'ancienne)
    $ancienneDate = $ancien["date_depart"] ?? "";
    if (!dateValide($voyage["date_depart"])) {
        $erreurs["date_depart"] = "La date de départ n'est pas valide.";
    } elseif ($voyage["date_depart"] !== $ancienneDate && joursAvant($voyage["date_depart"]) <= 0) {
        $erreurs["date_depart"] = "La date de départ doit être dans le futur.";
    }

    $duree = filter_var($voyage["duree"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 30]]);
    if ($duree === false) {
        $erreurs["duree"] = "La durée doit être un nombre entre 1 et 30 jours.";
    }

    $prix = filter_var($voyage["prix"], FILTER_VALIDATE_FLOAT);
    if ($prix === false || $prix <= 0 || $prix > 99999.99) {
        $erreurs["prix"] = "Le prix doit être un nombre positif (ex. 450.00).";
    }

    // pas moins de places que de personnes déjà inscrites
    $dejaInscrits = (int) ($ancien["reservees"] ?? 0);
    $places = filter_var($voyage["places"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 100]]);
    if ($places === false) {
        $erreurs["places"] = "Le nombre de places doit être entre 1 et 100.";
    } elseif ($places < $dejaInscrits) {
        $erreurs["places"] = "Il y a déjà $dejaInscrits personne(s) inscrite(s) à ce voyage.";
    }

    if (!array_key_exists($voyage["difficulte"], DIFFICULTES)) {
        $erreurs["difficulte"] = "Veuillez choisir une difficulté dans la liste.";
    }

    return $erreurs;
}

// je convertis les valeurs avant de les enregistrer
function normaliserVoyage(array $voyage): array
{
    return [
        "titre"          => $voyage["titre"],
        "description"    => $voyage["description"],
        "destination_id" => (int) $voyage["destination_id"],
        "date_depart"    => $voyage["date_depart"],
        "duree"          => (int) $voyage["duree"],
        "prix"           => (float) $voyage["prix"],
        "places"         => (int) $voyage["places"],
        "difficulte"     => $voyage["difficulte"],
        "repas_inclus"   => $voyage["repas_inclus"] ? 1 : 0,
    ];
}

// ---------- Formulaire de réservation ----------

const RESERVATION_VIDE = [
    "nom"          => "",
    "email"        => "",
    "telephone"    => "",
    "nb_personnes" => "1",
    "conditions"   => false,
];

function lireFormulaireReservation(): array
{
    return [
        "nom"          => champ("nom"),
        "email"        => champ("email"),
        "telephone"    => str_replace(" ", "", champ("telephone")),
        "nb_personnes" => champ("nb_personnes"),
        "conditions"   => isset($_POST["conditions"]),
    ];
}

function validerReservation(array $reservation, int $restantes): array
{
    $erreurs = [];

    if ($reservation["nom"] === "") {
        $erreurs["nom"] = "Le nom est obligatoire.";
    } elseif (mb_strlen($reservation["nom"]) < 2 || mb_strlen($reservation["nom"]) > 50) {
        $erreurs["nom"] = "Le nom doit contenir entre 2 et 50 caractères.";
    }

    if ($reservation["email"] === "") {
        $erreurs["email"] = "L'email est obligatoire.";
    } elseif (filter_var($reservation["email"], FILTER_VALIDATE_EMAIL) === false || mb_strlen($reservation["email"]) > 150) {
        $erreurs["email"] = "L'adresse email n'est pas valide.";
    }

    // le téléphone est facultatif : 10 chiffres qui commencent par 0
    if ($reservation["telephone"] !== "" && preg_match('/^0[0-9]{9}$/', $reservation["telephone"]) !== 1) {
        $erreurs["telephone"] = "Le téléphone doit contenir 10 chiffres (ex. 0612345678).";
    }

    $personnes = filter_var($reservation["nb_personnes"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($personnes === false) {
        $erreurs["nb_personnes"] = "Indiquez au moins 1 personne.";
    } elseif ($personnes > $restantes) {
        $erreurs["nb_personnes"] = "Il ne reste que $restantes place(s) pour ce voyage.";
    }

    if (!$reservation["conditions"]) {
        $erreurs["conditions"] = "Vous devez accepter les conditions pour réserver.";
    }

    return $erreurs;
}

// ---------- Formulaire d'inscription ----------

// je lis le mot de passe sans trim()
function champMotDePasse(string $nom): string
{
    $valeur = $_POST[$nom] ?? "";
    return is_string($valeur) ? $valeur : "";
}

function validerInscription(PDO $pdo, array $donnees): array
{
    $erreurs = [];

    if (mb_strlen($donnees["nom"]) < 2 || mb_strlen($donnees["nom"]) > 50) {
        $erreurs["nom"] = "Le nom doit contenir entre 2 et 50 caractères.";
    }

    if (filter_var($donnees["email"], FILTER_VALIDATE_EMAIL) === false || mb_strlen($donnees["email"]) > 150) {
        $erreurs["email"] = "L'adresse email n'est pas valide.";
    } elseif (trouverUtilisateurParEmail($pdo, $donnees["email"]) !== null) {
        $erreurs["email"] = "Un compte existe déjà avec cette adresse.";
    }

    $erreur = erreurMotDePasse($donnees["mot_de_passe"]);
    if ($erreur !== null) {
        $erreurs["mot_de_passe"] = $erreur;
    }

    if ($donnees["confirmation"] !== $donnees["mot_de_passe"]) {
        $erreurs["confirmation"] = "Les deux mots de passe ne sont pas identiques.";
    }

    return $erreurs;
}

// je fais la fonction qui vérifie le mot de passe
function erreurMotDePasse(string $motDePasse): ?string
{
    if (mb_strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {      // bcrypt s'arrête à 72
        return "Le mot de passe doit contenir entre 8 et 72 caractères.";
    }
    if (!preg_match('/[A-Za-z]/', $motDePasse) || !preg_match('/[0-9]/', $motDePasse)) {
        return "Le mot de passe doit contenir au moins une lettre et un chiffre.";
    }
    return null;
}

// je vérifie le changement de mot de passe (l'ancien est obligatoire)
function validerChangementMotDePasse(array $donnees, string $empreinte): array
{
    $erreurs = [];

    if (!password_verify($donnees["ancien"], $empreinte)) {
        $erreurs["ancien"] = "L'ancien mot de passe est incorrect.";
    }

    $erreur = erreurMotDePasse($donnees["mot_de_passe"]);
    if ($erreur !== null) {
        $erreurs["mot_de_passe"] = $erreur;
    } elseif ($donnees["mot_de_passe"] === $donnees["ancien"]) {
        $erreurs["mot_de_passe"] = "Le nouveau mot de passe doit être différent de l'ancien.";
    }

    if ($donnees["confirmation"] !== $donnees["mot_de_passe"]) {
        $erreurs["confirmation"] = "Les deux mots de passe ne sont pas identiques.";
    }

    return $erreurs;
}
