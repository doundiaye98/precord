<?php
// Configuration de la base de données
if (PHP_SAPI !== 'cli' && in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1'], true)) {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'precord_db');
    define('DB_USER', 'root');
    define('DB_PASS', 'root');
} else {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'u482771854_Precord');
    define('DB_USER', 'u482771854_precord');
    define('DB_PASS', 'Papis2027');
}

// Configuration du site
define('SITE_NAME', 'P Record International');
define('SITE_URL', 'http://localhost/p record');
define('UPLOAD_DIR', 'uploads/');

// Connexion à la base de données
function getDB() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

// Fonction de sécurité
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fonction pour vérifier si l'utilisateur est connecté
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Fonction pour rediriger si non connecté (URL absolue pour fonctionner depuis /admin/)
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . rtrim(SITE_URL, '/') . '/admin/login.php');
        exit;
    }
}
?>

