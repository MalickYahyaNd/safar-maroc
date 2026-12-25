<?php

// je fais la fonction qui protège l'affichage (faille XSS)
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? "", ENT_QUOTES, 'UTF-8');
}

// la fonction qui lit un champ du formulaire (POST)
function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? "";
    return is_string($valeur) ? trim($valeur) : "";
}

// la même chose pour l'URL (GET)
function parametre(string $nom): string
{
    $valeur = $_GET[$nom] ?? "";
    return is_string($valeur) ? trim($valeur) : "";
}

// je récupère l'id dans l'URL, sinon null
function identifiant(string $nom = "id"): ?int
{
    $id = filter_var(parametre($nom), FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    return $id === false ? null : $id;
}

// j'affiche l'erreur du champ s'il y en a une
function erreurChamp(array $erreurs, string $champ): string
{
    if (!isset($erreurs[$champ])) {
        return "";
    }
    return '<p class="erreur">' . e($erreurs[$champ]) . '</p>';
}

// ---------- Affichage ----------

function saluer(): string
{
    $heure = (int) date('H');
    return match (true) {
        $heure < 12 => "Bonjour",
        $heure < 18 => "Bon après-midi",
        default     => "Bonsoir",
    };
}

function formaterPrix(float $prix): string
{
    return number_format($prix, 2, ',', ' ') . ' DH';
}

// "2027-02-12" devient "12 février 2027"
function formaterDate(string $dateSql): string
{
    $mois = [
        1 => "janvier", "février", "mars", "avril", "mai", "juin",
        "juillet", "août", "septembre", "octobre", "novembre", "décembre",
    ];
    $temps = strtotime($dateSql);
    return date('j', $temps) . " " . $mois[(int) date('n', $temps)] . " " . date('Y', $temps);
}

function formaterDateHeure(string $dateSql): string
{
    return date("d/m/Y à H:i", strtotime($dateSql));
}

function libelleDuree(int $jours): string
{
    return $jours === 1 ? "1 jour" : "$jours jours";
}

// je coupe le texte s'il est trop long
function extrait(string $texte, int $longueur = 90): string
{
    if (mb_strlen($texte) <= $longueur) {
        return $texte;
    }
    return trim(mb_substr($texte, 0, $longueur)) . "…";
}


// ---------- Calculs sur les voyages ----------

// le nombre de jours avant le départ
function joursAvant(string $date): int
{
    $difference = strtotime($date) - strtotime(date('Y-m-d'));
    return (int) round($difference / 86400);      // 86400 secondes dans une journée
}

// je calcule les places qui restent ((int) null donne 0 s'il n'y a pas de réservation)
function placesRestantes(array $voyage): int
{
    return max(0, $voyage["places"] - (int) $voyage["reservees"]);
}

function libellePlaces(int $restantes): string
{
    return match (true) {
        $restantes === 0 => "Complet",
        $restantes === 1 => "Dernière place !",
        $restantes <= 4  => "Plus que $restantes places !",
        default          => "$restantes places",
    };
}

// la remise  5 % dès 4 personnes, 10 % dès 6
function tauxRemise(int $personnes): float
{
    return match (true) {
        $personnes >= 6 => 0.10,
        $personnes >= 4 => 0.05,
        default         => 0,
    };
}

function prixTotal(float $prix, int $personnes): float
{
    return round($prix * $personnes * (1 - tauxRemise($personnes)), 2);
}

// ---------- Pagination ----------

function paginer(int $total, int $parPage, int $pageDemandee): array
{
    $nbPages = max(1, (int) ceil($total / $parPage));
    $page = min(max(1, $pageDemandee), $nbPages);      // la page reste entre 1 et nbPages

    return [
        "page"    => $page,
        "nbPages" => $nbPages,
        "parPage" => $parPage,
        "offset"  => ($page - 1) * $parPage,
    ];
}

// je garde les filtres de l'URL pour les liens des pages
function urlAvec(array $parametres): string
{
    return "?" . http_build_query(array_merge($_GET, $parametres));
}
