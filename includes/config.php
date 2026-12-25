<?php
date_default_timezone_set('Africa/Casablanca');

const NOM_SITE = "Safar Maroc";
const SLOGAN = "Des voyages en petit groupe, partout au Maroc";

const DB_HOST = "localhost";
const DB_NAME = "agence_voyages";
const DB_USER = "root";
const DB_PASS = "";

//LE LLMAMENUEdusite
$menu = [
    "index.php"   => "Accueil",
    "voyages.php" => "Voyages",
    "apropos.php" => "À propos",
];

// le menu de l'admin
$menuAdmin = [
    "admin-voyages.php"      => "Gestion",
    "admin-reservations.php" => "Réservations",
    "stats.php"              => "Statistiques",
    "admin-utilisateurs.php" => "Utilisateurs",
];

// les rôles
const ROLES = [
    "client" => "Client",
    "admin"  => "Administrateur",
];

require_once __DIR__ . '/session.php';
