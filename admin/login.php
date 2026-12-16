<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

// Créer un admin par défaut s'il n'existe aucun compte
try {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT COUNT(*) FROM admins");
    if ($stmt && (int) $stmt->fetchColumn() === 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO admins (username, email, password) VALUES ('admin', 'admin@precord.com', " . $pdo->quote($hash) . ")");
    }
} catch (Exception $e) {
    // ignorer si table n'existe pas ou erreur
}

// Si déjà connecté, rediriger vers le tableau de bord
if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        try {
            $pdo = getDB();

            // Normaliser : accepter "admin" ou "admin@precord.com"
            $login = (strtolower($username) === 'admin@precord.com' || strtolower($username) === 'admin') ? 'admin' : $username;

            $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE LOWER(TRIM(username)) = :u OR LOWER(TRIM(email)) = :e LIMIT 1");
            $stmt->execute(['u' => strtolower(trim($username)), 'e' => strtolower(trim($username))]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = (int) $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: index.php');
                exit;
            }

            // Si identifiant = admin (ou email) et mot de passe = admin123 : créer ou corriger le compte puis connecter
            if ((strtolower(trim($username)) === 'admin' || strtolower(trim($username)) === 'admin@precord.com') && trim($password) === 'admin123') {
                $newHash = password_hash('admin123', PASSWORD_DEFAULT);
                if ($admin) {
                    $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?")->execute([$newHash, $admin['id']]);
                    $_SESSION['admin_id'] = (int) $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                } else {
                    try {
                        $pdo->prepare("INSERT INTO admins (username, email, password) VALUES ('admin', 'admin@precord.com', ?)")->execute([$newHash]);
                        $_SESSION['admin_id'] = (int) $pdo->lastInsertId();
                        $_SESSION['admin_username'] = 'admin';
                    } catch (PDOException $e) {
                        $error = 'Compte admin introuvable. Exécutez d\'abord <a href="reinit_admin.php" style="color:#ff6b9d">reinit_admin.php</a>.';
                    }
                }
                if (isset($_SESSION['admin_id'])) {
                    header('Location: index.php');
                    exit;
                }
            } else {
                $error = 'Identifiants incorrects.';
            }
        } catch (PDOException $e) {
            error_log("Admin login error: " . $e->getMessage());
            $error = 'Erreur de connexion à la base de données.';
        }
    }
}

$siteBase = rtrim(SITE_URL, '/');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - <?php echo SITE_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
            overflow: hidden;
        }
        .login-page::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(ellipse 80% 50% at 50% -20%, rgba(233, 69, 96, 0.25), transparent),
                radial-gradient(ellipse 60% 40% at 100% 50%, rgba(233, 69, 96, 0.12), transparent),
                radial-gradient(ellipse 60% 40% at 0% 80%, rgba(255, 107, 157, 0.1), transparent);
            pointer-events: none;
        }
        .login-card {
            position: relative;
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .login-card .logo-wrap {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-card .logo-wrap .icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 1rem;
            border-radius: 16px;
            background: linear-gradient(135deg, #e94560, #ff6b9d);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            color: #fff;
        }
        .login-card h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 0.25rem;
            color: #fff;
        }
        .login-card .subtitle {
            font-size: 0.9rem;
            color: #94a3b8;
            margin: 0;
        }
        .login-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #f87171;
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        .login-card .form-group {
            margin-bottom: 1.25rem;
        }
        .login-card label {
            display: block;
            margin-bottom: 0.5rem;
            color: #94a3b8;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .login-card input {
            width: 100%;
            padding: 1rem 1.25rem;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #fff;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        .login-card input:focus {
            outline: none;
            border-color: #e94560;
        }
        .login-card input::placeholder {
            color: #64748b;
        }
        .login-card .btn-submit {
            width: 100%;
            padding: 1rem 1.5rem;
            margin-top: 0.5rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #e94560, #ff6b9d);
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: filter 0.2s, transform 0.2s;
        }
        .login-card .btn-submit:hover {
            filter: brightness(1.1);
            transform: translateY(-1px);
        }
        .login-card .back-home {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            color: #94a3b8;
            font-size: 0.9rem;
            text-decoration: none;
            transition: color 0.2s;
        }
        .login-card .back-home:hover {
            color: #ff6b9d;
        }
    </style>
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="logo-wrap">
                <div class="icon"><i class="fas fa-shield-halved"></i></div>
                <h1>Administration</h1>
                <p class="subtitle"><?php echo htmlspecialchars(SITE_NAME); ?></p>
            </div>
            <?php if ($error): ?>
                <div class="login-error"><?php echo htmlspecialchars($error); ?></div>
                <p style="text-align: center; margin: -0.5rem 0 1rem; font-size: 0.85rem;">
                    <a href="reinit_admin.php" style="color: #94a3b8;">Réinitialiser le compte admin</a>
                </p>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Identifiant</label>
                    <input type="text" id="username" name="username" required autocomplete="username" placeholder="Nom d'utilisateur ou email" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                </div>
                <button type="submit" class="btn-submit"><i class="fas fa-right-to-bracket"></i> Se connecter</button>
            </form>
            <a href="<?php echo htmlspecialchars($siteBase . '/index.php'); ?>" class="back-home"><i class="fas fa-arrow-left"></i> Retour au site</a>
        </div>
    </div>
</body>
</html>
