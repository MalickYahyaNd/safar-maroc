<?php
// je mets toutes mes requêtes SQL ici

// ---------- Destinations ----------

function destinations(PDO $pdo): array
{
    return $pdo->query("SELECT id, nom, region, paysage, image FROM destinations ORDER BY nom")->fetchAll();
}

// ---------- Voyages : lecture ----------

// je fais la partie WHERE pour la recherche et le comptage
function filtresVoyages(string $motCle, ?int $destinationId, bool $aVenir): array
{
    $conditions = [];
    $parametres = [];

    if ($motCle !== "") {
        // je mets 2 marqueurs car PDO refuse le même 2 fois
        $conditions[] = "(voyages.titre LIKE :motif OR destinations.nom LIKE :motif2)";
        $parametres["motif"] = "%" . $motCle . "%";
        $parametres["motif2"] = "%" . $motCle . "%";
    }
    if ($destinationId !== null) {
        $conditions[] = "voyages.destination_id = :destination";
        $parametres["destination"] = $destinationId;
    }
    if ($aVenir) {
        $conditions[] = "voyages.date_depart > CURDATE()";
    }

    $where = empty($conditions) ? "" : " WHERE " . implode(" AND ", $conditions);
    return [$where, $parametres];
}

function compterVoyages(PDO $pdo, string $motCle = "", ?int $destinationId = null, bool $aVenir = true): int
{
    [$where, $parametres] = filtresVoyages($motCle, $destinationId, $aVenir);
    $requete = $pdo->prepare(
        "SELECT COUNT(*) FROM voyages
         INNER JOIN destinations ON voyages.destination_id = destinations.id" . $where
    );
    $requete->execute($parametres);
    return (int) $requete->fetchColumn();
}

function rechercherVoyages(
    PDO $pdo,
    string $motCle = "",
    ?int $destinationId = null,
    string $tri = "date",
    int $limite = 6,
    int $offset = 0,
    bool $aVenir = true
): array {
    [$where, $parametres] = filtresVoyages($motCle, $destinationId, $aVenir);

    // liste blanche pour le tri
    $tris = [
        "date"      => "voyages.date_depart",
        "prix_asc"  => "voyages.prix ASC",
        "prix_desc" => "voyages.prix DESC",
        "duree"     => "voyages.duree",
    ];
    $ordre = $tris[$tri] ?? $tris["date"];

    // LEFT JOIN pour avoir aussi les voyages sans réservation
    $requete = $pdo->prepare(
        "SELECT voyages.*, destinations.nom AS destination, destinations.paysage, destinations.image,
                SUM(reservations.nb_personnes) AS reservees
         FROM voyages
         INNER JOIN destinations ON voyages.destination_id = destinations.id
         LEFT JOIN reservations ON reservations.voyage_id = voyages.id"
        . $where .
        " GROUP BY voyages.id
          ORDER BY $ordre, voyages.id
          LIMIT :limite OFFSET :decalage"
    );
    foreach ($parametres as $nom => $valeur) {
        $requete->bindValue($nom, $valeur);
    }
    $requete->bindValue("limite", $limite, PDO::PARAM_INT);
    $requete->bindValue("decalage", $offset, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}

function trouverVoyage(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare(
        "SELECT voyages.*, destinations.nom AS destination, destinations.region, destinations.paysage,
                destinations.image,
                SUM(reservations.nb_personnes) AS reservees
         FROM voyages
         INNER JOIN destinations ON voyages.destination_id = destinations.id
         LEFT JOIN reservations ON reservations.voyage_id = voyages.id
         WHERE voyages.id = ?
         GROUP BY voyages.id"
    );
    $requete->execute([$id]);
    return $requete->fetch() ?: null;      // null si je ne trouve rien
}

// ---------- Voyages : ajout, modification, suppression ----------

function ajouterVoyage(PDO $pdo, array $voyage): int
{
    $requete = $pdo->prepare(
        "INSERT INTO voyages (titre, description, destination_id, date_depart, duree, prix, places, difficulte, repas_inclus)
         VALUES (:titre, :description, :destination_id, :date_depart, :duree, :prix, :places, :difficulte, :repas_inclus)"
    );
    $requete->execute(normaliserVoyage($voyage));
    return (int) $pdo->lastInsertId();
}

function modifierVoyage(PDO $pdo, int $id, array $voyage): void
{
    $requete = $pdo->prepare(
        "UPDATE voyages
         SET titre = :titre, description = :description, destination_id = :destination_id,
             date_depart = :date_depart, duree = :duree, prix = :prix, places = :places,
             difficulte = :difficulte, repas_inclus = :repas_inclus
         WHERE id = :id"
    );
    $requete->execute(normaliserVoyage($voyage) + ["id" => $id]);
}

function supprimerVoyage(PDO $pdo, int $id): bool
{
    $requete = $pdo->prepare("DELETE FROM voyages WHERE id = ?");
    $requete->execute([$id]);
    return $requete->rowCount() === 1;
}

// ---------- Réservations ----------

function ajouterReservation(PDO $pdo, array $voyage, array $reservation, int $utilisateurId): int
{
    $personnes = (int) $reservation["nb_personnes"];
    $requete = $pdo->prepare(
        "INSERT INTO reservations (voyage_id, nom, email, telephone, nb_personnes, prix_total, utilisateur_id)
         VALUES (:voyage_id, :nom, :email, :telephone, :nb_personnes, :prix_total, :utilisateur_id)"
    );
    $requete->execute([
        "voyage_id"    => $voyage["id"],
        "nom"          => $reservation["nom"],
        "email"        => $reservation["email"],
        "telephone"    => $reservation["telephone"] === "" ? null : $reservation["telephone"],
        "nb_personnes" => $personnes,
        "prix_total"   => prixTotal((float) $voyage["prix"], $personnes),
        "utilisateur_id" => $utilisateurId,
    ]);
    return (int) $pdo->lastInsertId();
}

function listeReservations(PDO $pdo): array
{
    return $pdo->query(
        "SELECT reservations.*, voyages.titre, voyages.date_depart
         FROM reservations
         INNER JOIN voyages ON reservations.voyage_id = voyages.id
         ORDER BY reservations.date_reservation DESC, reservations.id DESC"
    )->fetchAll();
}

// les réservations du client pour la page Mon compte
function reservationsUtilisateur(PDO $pdo, int $utilisateurId): array
{
    $requete = $pdo->prepare(
        "SELECT reservations.*, voyages.titre, voyages.date_depart
         FROM reservations
         INNER JOIN voyages ON reservations.voyage_id = voyages.id
         WHERE reservations.utilisateur_id = ?
         ORDER BY voyages.date_depart DESC"
    );
    $requete->execute([$utilisateurId]);
    return $requete->fetchAll();
}

function supprimerReservation(PDO $pdo, int $id): bool
{
    $requete = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
    $requete->execute([$id]);
    return $requete->rowCount() === 1;
}

// ---------- Statistiques ----------

function statistiquesVoyages(PDO $pdo): array
{
    return $pdo->query(
        "SELECT destinations.nom, COUNT(voyages.id) AS nb, AVG(voyages.prix) AS prix_moyen
         FROM destinations
         LEFT JOIN voyages ON voyages.destination_id = destinations.id
         GROUP BY destinations.id
         ORDER BY nb DESC, destinations.nom"
    )->fetchAll();
}

function statistiquesReservations(PDO $pdo): array
{
    return $pdo->query(
        "SELECT destinations.nom, SUM(reservations.nb_personnes) AS personnes,
                SUM(reservations.prix_total) AS total
         FROM reservations
         INNER JOIN voyages ON reservations.voyage_id = voyages.id
         INNER JOIN destinations ON voyages.destination_id = destinations.id
         GROUP BY destinations.id
         ORDER BY total DESC"
    )->fetchAll();
}

// ---------- Utilisateurs ----------

function trouverUtilisateurParEmail(PDO $pdo, string $email): ?array
{
    $requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $requete->execute([$email]);
    return $requete->fetch() ?: null;
}

// je ne prends pas le mot de passe
function trouverUtilisateurParId(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare("SELECT id, nom, email, role, date_inscription FROM utilisateurs WHERE id = ?");
    $requete->execute([$id]);
    return $requete->fetch() ?: null;
}

// un nouvel inscrit est client
function creerUtilisateur(PDO $pdo, string $nom, string $email, string $motDePasse): int
{
    $requete = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
    $requete->execute([$nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT)]);
    return (int) $pdo->lastInsertId();
}

function changerMotDePasse(PDO $pdo, int $id, string $motDePasse): void
{
    $requete = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?");
    $requete->execute([password_hash($motDePasse, PASSWORD_DEFAULT), $id]);
}

// ---------- Gestion des utilisateurs ----------

function listeUtilisateurs(PDO $pdo): array
{
    return $pdo->query(
        "SELECT utilisateurs.id, utilisateurs.nom, utilisateurs.email, utilisateurs.role,
                utilisateurs.date_inscription, COUNT(reservations.id) AS nb_reservations
         FROM utilisateurs
         LEFT JOIN reservations ON reservations.utilisateur_id = utilisateurs.id
         GROUP BY utilisateurs.id
         ORDER BY utilisateurs.role, utilisateurs.nom"
    )->fetchAll();
}

function changerRole(PDO $pdo, int $id, string $role): void
{
    $requete = $pdo->prepare("UPDATE utilisateurs SET role = ? WHERE id = ?");
    $requete->execute([$role, $id]);
}
