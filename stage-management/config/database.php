<?php
/**
 * StageLink v3 - Configuration Base de Données & Application
 * MODIFIEZ ces constantes selon votre environnement XAMPP/WAMP
 * * * INCLUSION AUTOMATIQUE :
 * - Inclusion de app.php pour charger dynamiquement APP_URL et les chemins système globaux.
 */

// Charger la configuration globale (APP_URL, ROOT_PATH...) automatiquement
require_once __DIR__ . '/app.php';

if (!defined('DB_HOST')) define('DB_HOST',    'localhost');  // Hôte MySQL
if (!defined('DB_NAME')) define('DB_NAME',    'stagelink'); // Nom de la base
if (!defined('DB_USER')) define('DB_USER',    'root');      // Utilisateur MySQL
if (!defined('DB_PASS')) define('DB_PASS',    '');          // Mot de passe MySQL (vide sur XAMPP par défaut)
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

/**
 * Retourne une instance PDO (singleton)
 * Tous les bugs de connexion sont gérés ici de façon centralisée
 */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST
             . ';dbname=' . DB_NAME
             . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Affiche un message clair au lieu d'une page blanche
            die('<div style="font-family:sans-serif;max-width:600px;margin:50px auto;padding:20px;background:#fff3cd;border:1px solid #ffc107;border-radius:8px;">
                <h2>⚠️ Erreur de connexion à la base de données</h2>
                <p>Vérifiez <strong>config/database.php</strong> :</p>
                <ul>
                  <li>DB_HOST = <code>localhost</code></li>
                  <li>DB_NAME = <code>stagelink</code> (doit exister dans phpMyAdmin)</li>
                  <li>DB_USER = <code>root</code></li>
                  <li>DB_PASS = <code>votre mot de passe MySQL</code></li>
                </ul>
                <p><small>Erreur technique : ' . htmlspecialchars($e->getMessage()) . '</small></p>
            </div>');
        }
    }
    return $pdo;
}