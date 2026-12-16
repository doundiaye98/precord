<?php
/**
 * Script d'import de la base de données via navigateur
 * Accédez à: http://localhost/p record/setup_database.php
 * Supprimez ce fichier après utilisation pour la sécurité
 */

// Afficher les erreurs pour le debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

$success = false;
$errors = [];
$messages = [];
$mysql_password = '';

// Si un mot de passe est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['password'])) {
        $mysql_password = $_POST['password'] ?? '';
    }
    
    if (isset($_POST['import'])) {
        try {
            // Connexion à MySQL sans spécifier la base de données
            $host = 'localhost';
            $user = 'root';
            // Si aucun mot de passe n'est fourni, utiliser 'root' par défaut (mot de passe WAMP commun)
            $pass = $mysql_password !== '' ? $mysql_password : 'root';
            
            $pdo = new PDO(
                "mysql:host=$host;charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            // Lire le fichier SQL
            $sqlFile = __DIR__ . '/database.sql';
            
            if (!file_exists($sqlFile)) {
                throw new Exception("Le fichier database.sql n'existe pas!");
            }

            $sql = file_get_contents($sqlFile);
            
            if ($sql === false) {
                throw new Exception("Impossible de lire le fichier database.sql!");
            }

            // Diviser en commandes (séparées par ;)
            $statements = explode(';', $sql);
            
            foreach ($statements as $statement) {
                $statement = trim($statement);
                
                // Ignorer les lignes vides et les commentaires
                if (empty($statement) || strlen($statement) < 5) {
                    continue;
                }
                
                // Ignorer les commentaires SQL
                if (preg_match('/^--/', $statement)) {
                    continue;
                }
                
                try {
                    $pdo->exec($statement);
                    
                    // Afficher le type de commande exécutée
                    if (stripos($statement, 'CREATE DATABASE') !== false) {
                        $messages[] = "✓ Base de données créée";
                    } elseif (stripos($statement, 'CREATE TABLE') !== false) {
                        preg_match('/CREATE TABLE.*?`?(\w+)`?/i', $statement, $matches);
                        $tableName = $matches[1] ?? 'inconnue';
                        $messages[] = "✓ Table '$tableName' créée";
                    } elseif (stripos($statement, 'INSERT INTO') !== false) {
                        preg_match('/INSERT INTO.*?`?(\w+)`?/i', $statement, $matches);
                        $tableName = $matches[1] ?? 'inconnue';
                        $messages[] = "✓ Données insérées dans '$tableName'";
                    }
                } catch (PDOException $e) {
                    // Ignorer les erreurs "déjà existe" mais noter les autres
                    if (strpos($e->getMessage(), 'already exists') === false && 
                        strpos($e->getMessage(), 'existe déjà') === false) {
                        $errors[] = "⚠ " . $e->getMessage();
                    }
                }
            }
            
            // Vérifier que les tables existent
            $pdo->exec("USE precord_db");
            $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
            
            if (count($tables) > 0) {
                $success = true;
                $messages[] = "✓ " . count($tables) . " table(s) créée(s): " . implode(', ', $tables);
            }
            
        } catch (Exception $e) {
            $errors[] = "ERREUR: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration Base de Données - P Record</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #1a1a2e;
            color: #fff;
        }
        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }
        h1 {
            color: #e94560;
            margin-bottom: 20px;
        }
        h2 {
            color: #fff;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        .alert {
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .alert-success {
            background: rgba(76, 175, 80, 0.3);
            border: 1px solid #4caf50;
            color: #81c784;
        }
        .alert-error {
            background: rgba(244, 67, 54, 0.3);
            border: 1px solid #f44336;
            color: #ef5350;
        }
        .alert-info {
            background: rgba(33, 150, 243, 0.3);
            border: 1px solid #2196f3;
            color: #64b5f6;
        }
        .alert-warning {
            background: rgba(255, 152, 0, 0.3);
            border: 1px solid #ff9800;
            color: #ffb74d;
        }
        .btn {
            background: #e94560;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #ff6b9d;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            margin-left: 10px;
        }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            color: #fff;
            font-size: 16px;
        }
        input[type="password"]:focus {
            outline: none;
            border-color: #e94560;
            background: rgba(255, 255, 255, 0.15);
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            padding: 5px 0;
        }
        .instructions {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .instructions ol {
            margin-left: 20px;
        }
        .instructions li {
            margin: 10px 0;
        }
        code {
            background: rgba(0, 0, 0, 0.3);
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        a {
            color: #64b5f6;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Configuration de la Base de Données</h1>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <h2>✓ Import réussi!</h2>
                <p>La base de données a été créée avec succès.</p>
                <ul>
                    <?php foreach ($messages as $msg): ?>
                        <li><?php echo htmlspecialchars($msg); ?></li>
                    <?php endforeach; ?>
                </ul>
                <p><strong>Vous pouvez maintenant accéder au site web!</strong></p>
                <p>
                    <a href="index.php" class="btn">Accéder au site</a>
                    <strong style="color: #ff9800;">⚠ IMPORTANT: Supprimez ce fichier (setup_database.php) maintenant pour la sécurité!</strong>
                </p>
            </div>
        <?php else: ?>
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-error">
                    <h2>⚠ Erreur de connexion MySQL</h2>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p><strong>Le mot de passe MySQL root n'est pas correct ou MySQL n'est pas configuré.</strong></p>
                </div>
            <?php endif; ?>
            
            <div class="alert alert-info">
                <h2>Option 1: Importer via ce script</h2>
                <p>Si vous connaissez le mot de passe MySQL root, entrez-le ci-dessous:</p>
                <form method="POST">
                    <label for="password">Mot de passe MySQL (root):</label>
                    <input type="password" id="password" name="password" placeholder="Laissez vide si pas de mot de passe" value="">
                    <button type="submit" name="import" class="btn">Importer la Base de Données</button>
                </form>
                <p style="margin-top: 15px; font-size: 0.9em; color: #bbb;">
                    <strong>Note:</strong> Si vous n'avez pas défini de mot de passe, laissez le champ vide et cliquez sur le bouton.
                </p>
            </div>
            
            <div class="alert alert-warning">
                <h2>Option 2: Importer via phpMyAdmin (RECOMMANDÉ)</h2>
                <p>Si le script ne fonctionne pas, utilisez phpMyAdmin (plus simple et fiable):</p>
                <div class="instructions">
                    <ol>
                        <li>Ouvrez votre navigateur et allez sur: <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a></li>
                        <li>Dans le menu de gauche, cliquez sur <strong>"Nouvelle"</strong> ou créez une base de données nommée <code>precord_db</code></li>
                        <li>Sélectionnez la base <code>precord_db</code> dans le menu de gauche</li>
                        <li>Cliquez sur l'onglet <strong>"Importer"</strong> (en haut)</li>
                        <li>Cliquez sur <strong>"Choisir un fichier"</strong></li>
                        <li>Sélectionnez le fichier: <code>C:\wamp\www\p record\database.sql</code></li>
                        <li>Cliquez sur <strong>"Exécuter"</strong> (en bas de la page)</li>
                    </ol>
                </div>
                <p style="margin-top: 15px;">
                    <a href="http://localhost/phpmyadmin" target="_blank" class="btn btn-secondary">Ouvrir phpMyAdmin</a>
                </p>
            </div>
            
            <div class="alert alert-info" style="margin-top: 30px;">
                <p><strong>ℹ Note de sécurité:</strong> Supprimez ce fichier (setup_database.php) après l'import réussi!</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
