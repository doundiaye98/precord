<?php
require_once __DIR__ . '/../config.php';

/**
 * Récupérer tous les artistes
 */
function getAllArtists() {
    try {
        $pdo = getDB();
        $stmt = $pdo->query("SELECT * FROM artists ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching artists: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupérer tous les membres de l'équipe
 */
function getAllTeamMembers() {
    try {
        $pdo = getDB();
        $stmt = $pdo->query("SELECT * FROM team_members ORDER BY display_order ASC, created_at ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching team members: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupérer les membres de l'équipe vedettes (limite)
 */
function getFeaturedTeamMembers($limit = 6) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM team_members ORDER BY display_order ASC, created_at ASC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching featured team members: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupérer un membre de l'équipe par ID
 */
function getTeamMemberById($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM team_members WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching team member: " . $e->getMessage());
        return null;
    }
}

/**
 * Récupérer les artistes vedettes (limite)
 */
function getFeaturedArtists($limit = 3) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM artists ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching featured artists: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupérer un artiste par ID
 */
function getArtistById($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM artists WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching artist: " . $e->getMessage());
        return null;
    }
}

/**
 * Récupérer toutes les productions
 */
function getAllProductions() {
    try {
        $pdo = getDB();
        $stmt = $pdo->query("
            SELECT p.*, a.name as artist_name 
            FROM productions p 
            LEFT JOIN artists a ON p.artist_id = a.id 
            ORDER BY p.created_at DESC
        ");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching productions: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupérer les productions récentes
 */
function getRecentProductions($limit = 4) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            SELECT p.*, a.name as artist_name 
            FROM productions p 
            LEFT JOIN artists a ON p.artist_id = a.id 
            ORDER BY p.created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching recent productions: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupérer une production par ID
 */
function getProductionById($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            SELECT p.*, a.name as artist_name, a.id as artist_id
            FROM productions p 
            LEFT JOIN artists a ON p.artist_id = a.id 
            WHERE p.id = :id
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching production: " . $e->getMessage());
        return null;
    }
}

/**
 * Récupérer tous les événements
 */
function getAllEvents() {
    try {
        $pdo = getDB();
        $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching events: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupérer les événements à venir
 */
function getUpcomingEvents($limit = 3) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            SELECT * FROM events 
            WHERE event_date >= NOW() 
            ORDER BY event_date ASC 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching upcoming events: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupérer un événement par ID
 */
function getEventById($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching event: " . $e->getMessage());
        return null;
    }
}

/**
 * Insérer un message de contact
 */
function insertContact($name, $email, $subject, $message) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            INSERT INTO contacts (name, email, subject, message) 
            VALUES (:name, :email, :subject, :message)
        ");
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message
        ]);
    } catch (PDOException $e) {
        error_log("Error inserting contact: " . $e->getMessage());
        return false;
    }
}

function buildContactHandoffUrl($channel, $subject, $lines) {
    $subject = html_entity_decode($subject, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $lines = array_map(function ($line) {
        return html_entity_decode($line, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }, $lines);
    $body = implode("\n", $lines);

    if ($channel === 'email') {
        return 'mailto:papi@precordinternational.com?' . http_build_query(
            ['subject' => $subject, 'body' => $body], '', '&', PHP_QUERY_RFC3986
        );
    }
    if ($channel === 'whatsapp') {
        return 'https://wa.me/33758935554?' . http_build_query(
            ['text' => $subject . "\n\n" . $body], '', '&', PHP_QUERY_RFC3986
        );
    }
    throw new InvalidArgumentException('Canal de contact invalide.');
}

/**
 * Insérer un rendez-vous
 */
function insertAppointment($name, $email, $phone, $serviceType, $budget, $eventDate, $eventTime, $location, $message) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            INSERT INTO appointments (name, email, phone, service_type, budget, event_date, event_time, location, message) 
            VALUES (:name, :email, :phone, :service_type, :budget, :event_date, :event_time, :location, :message)
        ");
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'service_type' => $serviceType,
            'budget' => $budget ?: null,
            'event_date' => $eventDate ?: null,
            'event_time' => $eventTime ?: null,
            'location' => $location,
            'message' => $message
        ]);
    } catch (PDOException $e) {
        error_log("Error inserting appointment: " . $e->getMessage());
        return false;
    }
}

/**
 * Récupérer tous les rendez-vous
 */
function getAllAppointments() {
    try {
        $pdo = getDB();
        $stmt = $pdo->query("SELECT * FROM appointments ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching appointments: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupérer un rendez-vous par ID
 */
function getAppointmentById($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching appointment: " . $e->getMessage());
        return null;
    }
}

/**
 * Mettre à jour le statut d'un rendez-vous
 */
function updateAppointmentStatus($id, $status) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("UPDATE appointments SET status = :status, updated_at = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id, 'status' => $status]);
    } catch (PDOException $e) {
        error_log("Error updating appointment: " . $e->getMessage());
        return false;
    }
}

/**
 * Supprimer un rendez-vous
 */
function deleteAppointment($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
        error_log("Error deleting appointment: " . $e->getMessage());
        return false;
    }
}

/**
 * Récupérer tous les messages de contact
 */
function getAllContacts() {
    try {
        $pdo = getDB();
        $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching contacts: " . $e->getMessage());
        return [];
    }
}

/**
 * Récupérer un contact par ID
 */
function getContactById($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching contact: " . $e->getMessage());
        return null;
    }
}

/**
 * Mettre à jour le statut d'un contact
 */
function updateContactStatus($id, $status) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("UPDATE contacts SET status = :status WHERE id = :id");
        return $stmt->execute(['id' => $id, 'status' => $status]);
    } catch (PDOException $e) {
        error_log("Error updating contact: " . $e->getMessage());
        return false;
    }
}

/**
 * Supprimer un contact
 */
function deleteContact($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
        error_log("Error deleting contact: " . $e->getMessage());
        return false;
    }
}

// ========== ADMIN CRUD - Équipe ==========
function insertTeamMember($data) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            INSERT INTO team_members (name, role, bio, image, email, phone, social_facebook, social_twitter, social_instagram, social_linkedin, display_order)
            VALUES (:name, :role, :bio, :image, :email, :phone, :social_facebook, :social_twitter, :social_instagram, :social_linkedin, :display_order)
        ");
        return $stmt->execute([
            'name' => $data['name'],
            'role' => $data['role'] ?? '',
            'bio' => $data['bio'] ?? null,
            'image' => $data['image'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'social_facebook' => $data['social_facebook'] ?? null,
            'social_twitter' => $data['social_twitter'] ?? null,
            'social_instagram' => $data['social_instagram'] ?? null,
            'social_linkedin' => $data['social_linkedin'] ?? null,
            'display_order' => (int)($data['display_order'] ?? 0)
        ]) ? $pdo->lastInsertId() : false;
    } catch (PDOException $e) {
        error_log("Error inserting team member: " . $e->getMessage());
        return false;
    }
}

function updateTeamMember($id, $data) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            UPDATE team_members SET name = :name, role = :role, bio = :bio, image = COALESCE(:image, image), email = :email, phone = :phone,
            social_facebook = :social_facebook, social_twitter = :social_twitter, social_instagram = :social_instagram, social_linkedin = :social_linkedin, display_order = :display_order
            WHERE id = :id
        ");
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'role' => $data['role'] ?? '',
            'bio' => $data['bio'] ?? null,
            'image' => $data['image'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'social_facebook' => $data['social_facebook'] ?? null,
            'social_twitter' => $data['social_twitter'] ?? null,
            'social_instagram' => $data['social_instagram'] ?? null,
            'social_linkedin' => $data['social_linkedin'] ?? null,
            'display_order' => (int)($data['display_order'] ?? 0)
        ]);
    } catch (PDOException $e) {
        error_log("Error updating team member: " . $e->getMessage());
        return false;
    }
}

function deleteTeamMember($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("DELETE FROM team_members WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
        error_log("Error deleting team member: " . $e->getMessage());
        return false;
    }
}

// ========== ADMIN CRUD - Artistes ==========
function insertArtist($data) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("INSERT INTO artists (name, bio, image, genre) VALUES (:name, :bio, :image, :genre)");
        return $stmt->execute([
            'name' => $data['name'],
            'bio' => $data['bio'] ?? null,
            'image' => $data['image'] ?? null,
            'genre' => $data['genre'] ?? null
        ]) ? $pdo->lastInsertId() : false;
    } catch (PDOException $e) {
        error_log("Error inserting artist: " . $e->getMessage());
        return false;
    }
}

function updateArtist($id, $data) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("UPDATE artists SET name = :name, bio = :bio, image = COALESCE(:image, image), genre = :genre WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'bio' => $data['bio'] ?? null,
            'image' => $data['image'] ?? null,
            'genre' => $data['genre'] ?? null
        ]);
    } catch (PDOException $e) {
        error_log("Error updating artist: " . $e->getMessage());
        return false;
    }
}

function deleteArtist($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("UPDATE productions SET artist_id = NULL WHERE artist_id = :id");
        $stmt->execute(['id' => $id]);
        $stmt = $pdo->prepare("DELETE FROM artists WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
        error_log("Error deleting artist: " . $e->getMessage());
        return false;
    }
}

// ========== ADMIN CRUD - Productions ==========
function insertProduction($data) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            INSERT INTO productions (title, artist_id, description, cover_image, release_date, genre, status)
            VALUES (:title, :artist_id, :description, :cover_image, :release_date, :genre, :status)
        ");
        return $stmt->execute([
            'title' => $data['title'],
            'artist_id' => !empty($data['artist_id']) ? $data['artist_id'] : null,
            'description' => $data['description'] ?? null,
            'cover_image' => $data['cover_image'] ?? null,
            'release_date' => !empty($data['release_date']) ? $data['release_date'] : null,
            'genre' => $data['genre'] ?? null,
            'status' => $data['status'] ?? 'upcoming'
        ]) ? $pdo->lastInsertId() : false;
    } catch (PDOException $e) {
        error_log("Error inserting production: " . $e->getMessage());
        return false;
    }
}

function updateProduction($id, $data) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            UPDATE productions SET title = :title, artist_id = :artist_id, description = :description, cover_image = COALESCE(:cover_image, cover_image), release_date = :release_date, genre = :genre, status = :status
            WHERE id = :id
        ");
        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'artist_id' => !empty($data['artist_id']) ? $data['artist_id'] : null,
            'description' => $data['description'] ?? null,
            'cover_image' => $data['cover_image'] ?? null,
            'release_date' => !empty($data['release_date']) ? $data['release_date'] : null,
            'genre' => $data['genre'] ?? null,
            'status' => $data['status'] ?? 'upcoming'
        ]);
    } catch (PDOException $e) {
        error_log("Error updating production: " . $e->getMessage());
        return false;
    }
}

function deleteProduction($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("DELETE FROM productions WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
        error_log("Error deleting production: " . $e->getMessage());
        return false;
    }
}

// ========== ADMIN CRUD - Événements ==========
function insertEvent($data) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            INSERT INTO events (title, description, event_date, location, image)
            VALUES (:title, :description, :event_date, :location, :image)
        ");
        return $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'event_date' => $data['event_date'] ?? null,
            'location' => $data['location'] ?? null,
            'image' => $data['image'] ?? null
        ]) ? $pdo->lastInsertId() : false;
    } catch (PDOException $e) {
        error_log("Error inserting event: " . $e->getMessage());
        return false;
    }
}

function updateEvent($id, $data) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            UPDATE events SET title = :title, description = :description, event_date = :event_date, location = :location, image = COALESCE(:image, image)
            WHERE id = :id
        ");
        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'event_date' => $data['event_date'] ?? null,
            'location' => $data['location'] ?? null,
            'image' => $data['image'] ?? null
        ]);
    } catch (PDOException $e) {
        error_log("Error updating event: " . $e->getMessage());
        return false;
    }
}

function deleteEvent($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
        error_log("Error deleting event: " . $e->getMessage());
        return false;
    }
}

/**
 * Upload d'image (depuis admin). Retourne le nom du fichier ou null.
 * $inputName = nom du champ file, $subdir = sous-dossier dans uploads/ (ex: '')
 */
function adminUploadImage($inputName, $subdir = '') {
    if (empty($_FILES[$inputName]['name']) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES[$inputName]['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed)) {
        return null;
    }
    $ext = pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION) ?: 'jpg';
    $name = preg_replace('/[^a-zA-Z0-9_-]/', '', pathinfo($_FILES[$inputName]['name'], PATHINFO_FILENAME)) ?: 'img';
    $filename = $name . '_' . time() . '.' . strtolower($ext);
    $baseDir = defined('ADMIN_UPLOAD_BASE') ? ADMIN_UPLOAD_BASE : (__DIR__ . '/../' . UPLOAD_DIR);
    $dir = $subdir ? $baseDir . '/' . trim($subdir, '/') : $baseDir;
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $path = $dir . '/' . $filename;
    if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $path)) {
        return $filename;
    }
    return null;
}

?>

