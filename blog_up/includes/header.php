<?php
require_once __DIR__ . '/../config.php';

$req_cats = mysqli_query($connexion, "SELECT * FROM categories ORDER BY nom");
$categories_menu = [];
while ($cat = mysqli_fetch_assoc($req_cats)) { $categories_menu[] = $cat; }

// Compter notifications non lues
$nb_notifs_nl = 0;
if (estConnecte()) {
    $uid_h = $_SESSION['utilisateur_id'];
    $req_nl = mysqli_query($connexion, "SELECT COUNT(*) as n FROM notifications WHERE utilisateur_id=$uid_h AND lu=0");
    $nb_notifs_nl = mysqli_fetch_assoc($req_nl)['n'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titre_page) ? htmlspecialchars($titre_page) . ' — ' : ''; ?>Blog Université de Parakou</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container nav-container">
        <a href="<?php echo SITE_URL; ?>/index.php" class="logo">
            <div class="logo-icon">UP</div>
            <div class="logo-text">
                <span class="logo-nom">Université de Parakou</span>
                <span class="logo-slogan">La Science Nous Éclaire</span>
            </div>
        </a>

        <ul class="nav-liens">
            <li><a href="<?php echo SITE_URL; ?>/index.php">Accueil</a></li>
            <li class="dropdown">
                <a href="#">Catégories</a>
                <ul class="dropdown-menu">
                    <?php foreach ($categories_menu as $cat): ?>
                    <li><a href="<?php echo SITE_URL; ?>/categorie.php?slug=<?php echo $cat['slug']; ?>"><?php echo htmlspecialchars($cat['nom']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <li><a href="<?php echo SITE_URL; ?>/newsletter.php">📧 Newsletter</a></li>
            <li><a href="<?php echo SITE_URL; ?>/a-propos.php">À propos</a></li>
            <?php if (estAdmin()): ?>
            <li><a href="<?php echo SITE_URL; ?>/admin/index.php" style="color:#f0a500;">⚙ Dashboard</a></li>
            <?php endif; ?>
        </ul>

        <div class="nav-actions">
            <?php if (estConnecte()): ?>
                <!-- Cloche notifications -->
                <a href="<?php echo SITE_URL; ?>/notifications.php" style="position:relative;text-decoration:none;font-size:1.3rem;">
                    🔔
                    <?php if ($nb_notifs_nl > 0): ?>
                    <span style="position:absolute;top:-5px;right:-8px;background:#dc3545;color:white;border-radius:50%;font-size:0.65rem;width:18px;height:18px;display:flex;align-items:center;justify-content:center;font-family:Arial,sans-serif;"><?php echo $nb_notifs_nl; ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo SITE_URL; ?>/profil.php" class="nav-user">👤 <?php echo htmlspecialchars($_SESSION['prenom']); ?></a>
                <?php if (estRedacteur()): ?>
                <a href="<?php echo SITE_URL; ?>/nouvel-article.php" class="btn-publier">✍ Publier</a>
                <?php endif; ?>
                <a href="<?php echo SITE_URL; ?>/mes-articles.php" class="btn-connexion" style="font-size:0.85rem;">Mes articles</a>
                <a href="<?php echo SITE_URL; ?>/deconnexion.php" class="btn-deconnexion">Déconnexion</a>
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/connexion.php" class="btn-connexion">Connexion</a>
                <a href="<?php echo SITE_URL; ?>/inscription.php" class="btn-publier">S'inscrire</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
