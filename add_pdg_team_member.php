<?php
/**
 * Installation ponctuelle du profil Papi Medoune Ndiaye.
 * Après utilisation, supprimer ce fichier pour des raisons de sécurité.
 */
require_once __DIR__ . '/config.php';

$source = __DIR__ . '/image/WhatsApp Image 2026-12-13 at 15.19.55.jpeg';
$targetName = 'papi-medoune-ndiaye.jpeg';
$target = __DIR__ . '/uploads/' . $targetName;

if (!is_dir(__DIR__ . '/uploads')) {
    mkdir(__DIR__ . '/uploads', 0775, true);
}

if (!file_exists($source)) {
    die('Photo source introuvable : ' . htmlspecialchars($source));
}

if (!copy($source, $target)) {
    die('Impossible de copier la photo dans le dossier uploads.');
}

$name = 'Papi Medoune Ndiaye';
$role = 'PDG & Réalisateur Audiovisuel';
$bio = "Réalisateur, caméraman et photographe professionnel spécialisé dans les films institutionnels, les documentaires, ainsi que la couverture vidéo et photo d’événements.\n\nP-J Events — Indépendant : décembre 2020 à aujourd’hui.\nP Record International — PDG : février 2023 à aujourd’hui.\nArt bi management — Chef d’équipe : février 2006 à octobre 2018.";

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT id FROM team_members WHERE name = :name LIMIT 1");
    $stmt->execute(['name' => $name]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare("UPDATE team_members SET role = :role, bio = :bio, image = :image, display_order = 1 WHERE id = :id");
        $ok = $stmt->execute([
            'role' => $role,
            'bio' => $bio,
            'image' => $targetName,
            'id' => $existing['id'],
        ]);
        $message = $ok ? 'Profil du PDG mis à jour.' : 'Échec de la mise à jour du profil.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO team_members (name, role, bio, image, display_order) VALUES (:name, :role, :bio, :image, 1)");
        $ok = $stmt->execute([
            'name' => $name,
            'role' => $role,
            'bio' => $bio,
            'image' => $targetName,
        ]);
        $message = $ok ? 'Profil du PDG ajouté.' : 'Échec de l’ajout du profil.';
    }

    echo $message;
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Erreur base de données : ' . htmlspecialchars($e->getMessage());
}
