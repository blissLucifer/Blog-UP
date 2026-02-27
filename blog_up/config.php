<?php
// =============================================
// CONFIGURATION - Connexion à la base de données
// Modifier ces valeurs selon votre configuration XAMPP
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Utilisateur MySQL (XAMPP = root)
define('DB_PASS', '');            // Mot de passe MySQL (XAMPP = vide)
define('DB_NAME', 'blog_up');     // Nom de la base de données

define('SITE_NAME', 'Université de Parakou');
define('SITE_SLOGAN', 'La Science Nous Éclaire');
define('SITE_URL', 'http://localhost/blog_up');

// Connexion à la base de données
$connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$connexion) {
    die('<div style="background:#dc3545;color:white;padding:20px;font-family:Arial;">
        <h2>Erreur de connexion à la base de données</h2>
        <p>Vérifiez que : XAMPP est démarré, Apache et MySQL sont actifs, et la base de données "blog_up" existe.</p>
        <p>Erreur : ' . mysqli_connect_error() . '</p>
    </div>');
}

mysqli_set_charset($connexion, 'utf8mb4');

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fonctions utilitaires
function nettoyer($donnee) {
    global $connexion;
    return mysqli_real_escape_string($connexion, trim($donnee));
}

function estConnecte() {
    return isset($_SESSION['utilisateur_id']);
}

function estAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function estRedacteur() {
    return isset($_SESSION['role']) && ($_SESSION['role'] === 'redacteur' || $_SESSION['role'] === 'admin');
}

function rediriger($url) {
    header('Location: ' . $url);
    exit();
}

function creerSlug($texte) {
    $texte = strtolower(trim($texte));
    $texte = str_replace(['à','á','â','ã','ä','å'], 'a', $texte);
    $texte = str_replace(['è','é','ê','ë'], 'e', $texte);
    $texte = str_replace(['ì','í','î','ï'], 'i', $texte);
    $texte = str_replace(['ò','ó','ô','õ','ö'], 'o', $texte);
    $texte = str_replace(['ù','ú','û','ü'], 'u', $texte);
    $texte = str_replace(['ç'], 'c', $texte);
    $texte = str_replace(['ñ'], 'n', $texte);
    $texte = preg_replace('/[^a-z0-9\s-]/', '', $texte);
    $texte = preg_replace('/[\s-]+/', '-', $texte);
    return trim($texte, '-');
}
?>
