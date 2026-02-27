<?php
require_once __DIR__.'/../../config.php';
if (!estAdmin()) { rediriger(SITE_URL.'/connexion.php'); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titre_admin) ? $titre_admin.' - ' : ''; ?>Admin - Blog UP</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/admin.css">
</head>
<body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <div class="logo-icon">UP</div>
            <h2>Administration</h2>
            <p>Blog Université de Parakou</p>
        </div>
        <nav class="admin-nav">
            <div class="admin-nav-section">Tableau de bord</div>
            <a href="<?php echo SITE_URL; ?>/admin/index.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='index.php'?'actif':''; ?>">
                <span class="icone">📊</span> Vue d'ensemble
            </a>
            <div class="admin-nav-section">Contenu</div>
            <a href="<?php echo SITE_URL; ?>/admin/articles.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='articles.php'?'actif':''; ?>">
                <span class="icone">📝</span> Articles
                <?php
                $req_att = mysqli_query($connexion, "SELECT COUNT(*) as n FROM articles WHERE statut='en_attente'");
                $n_att = mysqli_fetch_assoc($req_att)['n'];
                if ($n_att > 0): ?><span class="badge-nav"><?php echo $n_att; ?></span><?php endif;
                ?>
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/commentaires.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='commentaires.php'?'actif':''; ?>">
                <span class="icone">💬</span> Commentaires
                <?php
                $req_com = mysqli_query($connexion, "SELECT COUNT(*) as n FROM commentaires WHERE statut='en_attente'");
                $n_com = mysqli_fetch_assoc($req_com)['n'];
                if ($n_com > 0): ?><span class="badge-nav"><?php echo $n_com; ?></span><?php endif;
                ?>
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/categories.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='categories.php'?'actif':''; ?>">
                <span class="icone">📂</span> Catégories
            </a>
            <div class="admin-nav-section">Utilisateurs</div>
            <a href="<?php echo SITE_URL; ?>/admin/utilisateurs.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='utilisateurs.php'?'actif':''; ?>">
                <span class="icone">👥</span> Utilisateurs
            </a>
            <div class="admin-nav-section">Liens</div>
            <a href="<?php echo SITE_URL; ?>/index.php" target="_blank">
                <span class="icone">🌐</span> Voir le blog
            </a>
        </nav>
        <div class="admin-sidebar-footer">
            👤 <?php echo htmlspecialchars($_SESSION['prenom'].' '.$_SESSION['nom']); ?><br>
            <a href="<?php echo SITE_URL; ?>/deconnexion.php" style="color:#f88;font-size:0.78rem;">Déconnexion</a>
        </div>
    </aside>
    <div class="admin-main">
        <div class="admin-topbar">
            <h1><?php echo isset($titre_admin) ? htmlspecialchars($titre_admin) : 'Dashboard'; ?></h1>
            <div class="admin-topbar-right">
                <span class="admin-topbar-user">👤 <?php echo htmlspecialchars($_SESSION['prenom'].' '.$_SESSION['nom']); ?> — Admin</span>
            </div>
        </div>
        <div class="admin-content">
