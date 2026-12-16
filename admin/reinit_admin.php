<?php
/**
 * Réinitialisation du compte administrateur
 * À ouvrir dans le navigateur une seule fois si vous ne parvenez pas à vous connecter.
 * Crée ou remet le mot de passe du compte "admin" à : admin123
 */
require_once __DIR__ . '/../config.php';

$message = '';
$error = '';
$done = false;

try {
    $pdo = getDB();

    // Vérifier si la table admins existe, sinon la créer
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(100) NOT NULL UNIQUE,
            email VARCHAR(191) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $hash = password_hash('admin123', PASSWORD_DEFAULT);

    // Vérifier si l'admin existe
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = 'admin' LIMIT 1");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $up = $pdo->prepare("UPDATE admins SET password = ?, email = ? WHERE username = 'admin'");
        $up->execute([$hash, 'admin@precord.com']);
        $message = 'Le mot de passe du compte <strong>admin</strong> a été réinitialisé.';
    } else {
        $pdo->prepare("INSERT INTO admins (username, email, password) VALUES ('admin', 'admin@precord.com', ?)")->execute([$hash]);
        $message = 'Le compte administrateur <strong>admin</strong> a été créé.';
    }

    $done = true;
} catch (PDOException $e) {
    $error = 'Erreur base de données : ' . htmlspecialchars($e->getMessage());
} catch (Exception $e) {
    $error = 'Erreur : ' . htmlspecialchars($e->getMessage());
}

$loginUrl = dirname($_SERVER['PHP_SELF']) . '/login.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation admin - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; font-family: 'Montserrat', sans-serif; background: #0a0e17; color: #fff; }
        .box { max-width: 480px; width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 2rem; text-align: center; }
        .box h1 { font-size: 1.35rem; margin: 0 0 1.5rem; color: #ff6b9d; }
        .box .msg { padding: 1rem; border-radius: 10px; margin-bottom: 1.25rem; font-size: 0.95rem; }
        .box .msg.ok { background: rgba(34, 197, 94, 0.2); color: #4ade80; }
        .box .msg.err { background: rgba(239, 68, 68, 0.2); color: #f87171; }
        .box .creds { background: rgba(255,255,255,0.08); padding: 1rem 1.25rem; border-radius: 10px; margin: 1.25rem 0; text-align: left; font-size: 0.95rem; }
        .box .creds strong { color: #ff6b9d; }
        .box a.btn { display: inline-block; margin-top: 1rem; padding: 0.9rem 1.5rem; background: linear-gradient(135deg, #e94560, #ff6b9d); color: #fff; text-decoration: none; border-radius: 10px; font-weight: 600; }
        .box a.btn:hover { filter: brightness(1.1); }
    </style>
</head>
<body>
    <div class="box">
        <h1>Réinitialisation du compte admin</h1>
        <?php if ($error): ?>
            <div class="msg err"><?php echo $error; ?></div>
            <p>Vérifiez que la base de données <strong><?php echo htmlspecialchars(DB_NAME); ?></strong> existe et que les identifiants dans <code>config.php</code> sont corrects (DB_HOST, DB_USER, DB_PASS).</p>
        <?php elseif ($done): ?>
            <div class="msg ok"><?php echo $message; ?></div>
            <p>Utilisez ces identifiants pour vous connecter :</p>
            <div class="creds">
                <strong>Identifiant :</strong> admin<br>
                <strong>Mot de passe :</strong> admin123
            </div>
            <a href="<?php echo htmlspecialchars($loginUrl); ?>" class="btn">Aller à la page de connexion</a>
        <?php endif; ?>
    </div>
</body>
</html>
