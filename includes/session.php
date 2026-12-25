<?php
// la session (j'inclus ce fichier dans config.php)

// ---------- Démarrage de la session ----------

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "lifetime" => 0,                          // le cookie part quand on ferme le navigateur
        "path"     => "/",
        "httponly" => true,                       // le JavaScript ne peut pas lire le cookie
        "samesite" => "Lax",
        "secure"   => isset($_SERVER["HTTPS"]),
    ]);
    ini_set("session.use_strict_mode", "1");      // refuse un identifiant de session inventé
    session_start();
}

// ---------- Messages flash ----------

function flash(string $type, string $texte): void
{
    $_SESSION["flash"] = ["type" => $type, "texte" => $texte];
}

function lireFlash(): ?array
{
    $message = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);      // je l'efface après l'avoir lu
    return $message;
}

// ---------- Utilisateur connecté ----------

function utilisateurConnecte(): ?array
{
    return $_SESSION["utilisateur"] ?? null;
}

function estAdmin(): bool
{
    return (utilisateurConnecte()["role"] ?? "") === "admin";
}

// je garde seulement l'id, le nom et le rôle (pas le mot de passe)
function connecter(array $utilisateur): void
{
    session_regenerate_id(true);      // nouvel id de session
    $_SESSION["utilisateur"] = [
        "id"   => $utilisateur["id"],
        "nom"  => $utilisateur["nom"],
        "role" => $utilisateur["role"],
    ];
}

// je relis le nom et le rôle dans la base (si l'admin a changé le rôle)
function actualiserUtilisateur(PDO $pdo): void
{
    $utilisateur = utilisateurConnecte();
    if ($utilisateur === null) {
        return;
    }
    $requete = $pdo->prepare("SELECT nom, role FROM utilisateurs WHERE id = ?");
    $requete->execute([$utilisateur["id"]]);
    $compte = $requete->fetch();

    if ($compte === false) {      // le compte n'existe plus
        deconnecter();
        return;
    }
    $_SESSION["utilisateur"]["nom"] = $compte["nom"];
    $_SESSION["utilisateur"]["role"] = $compte["role"];
}

function deconnecter(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

// ---------- Protection des pages ----------

function exigerConnexion(): void
{
    if (utilisateurConnecte() === null) {
        if (!isset($_SESSION["flash"])) {      // je ne remplace pas un message déjà là
            flash("echec", "Veuillez vous connecter pour accéder à cette page.");
        }
        header("Location: connexion.php");
        exit;      // je n'oublie pas exit
    }
}

function exigerAdmin(): void
{
    exigerConnexion();
    if (!estAdmin()) {
        http_response_code(403);
        exit("Accès réservé aux administrateurs.");
    }
}

// ---------- Jeton CSRF ----------

function jetonCsrf(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

// le champ caché pour les formulaires
function champCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . jetonCsrf() . '">';
}

// je vérifie le jeton au début de chaque POST
function verifierCsrf(): void
{
    $jeton = $_POST["csrf"] ?? "";
    if (!is_string($jeton) || !hash_equals(jetonCsrf(), $jeton)) {
        http_response_code(403);
        exit("Requête refusée (jeton de sécurité invalide). Rechargez la page et réessayez.");
    }
}

// ---------- Déconnexion après 30 minutes sans rien faire ----------

const DUREE_INACTIVITE = 30 * 60;      // en secondes

if (utilisateurConnecte() !== null && time() - ($_SESSION["derniere_activite"] ?? time()) > DUREE_INACTIVITE) {
    deconnecter();
    flash("echec", "Vous avez été déconnecté après 30 minutes sans activité.");
}
$_SESSION["derniere_activite"] = time();
