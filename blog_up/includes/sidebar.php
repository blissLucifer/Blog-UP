<?php
// Catégories avec comptage
$req_sidebar_cats = mysqli_query($connexion, "
    SELECT c.id, c.nom, c.slug, COUNT(a.id) as nb_articles
    FROM categories c
    LEFT JOIN articles a ON a.categorie_id = c.id AND a.statut = 'publie'
    GROUP BY c.id
    ORDER BY nb_articles DESC
");

// Articles populaires (plus vus)
$req_populaires = mysqli_query($connexion, "
    SELECT a.titre, a.slug, a.vues, a.date_creation, a.image, u.nom, u.prenom
    FROM articles a
    JOIN utilisateurs u ON a.auteur_id = u.id
    WHERE a.statut = 'publie'
    ORDER BY a.vues DESC
    LIMIT 4
");

// Tags populaires (avec comptage)
$req_tags_pop = mysqli_query($connexion, "
    SELECT t.nom, t.slug, COUNT(at2.article_id) as nb
    FROM tags t
    JOIN article_tags at2 ON t.id = at2.tag_id
    JOIN articles a ON at2.article_id = a.id AND a.statut = 'publie'
    GROUP BY t.id
    ORDER BY nb DESC
    LIMIT 15
");
?>
<aside class="sidebar">

    <!-- Widget Catégories -->
    <div class="sidebar-widget">
        <h3 class="widget-titre">📂 Catégories</h3>
        <ul class="categories-liste">
            <?php while ($cat = mysqli_fetch_assoc($req_sidebar_cats)): ?>
            <li>
                <a href="<?php echo SITE_URL; ?>/categorie.php?slug=<?php echo $cat['slug']; ?>">
                    <?php echo htmlspecialchars($cat['nom']); ?>
                </a>
                <span class="badge"><?php echo $cat['nb_articles']; ?></span>
            </li>
            <?php endwhile; ?>
        </ul>
    </div>

    <!-- Widget Tags populaires -->
    <?php
    $tags_array = [];
    while ($t = mysqli_fetch_assoc($req_tags_pop)) { $tags_array[] = $t; }
    if (!empty($tags_array)):
    ?>
    <div class="sidebar-widget">
        <h3 class="widget-titre">🏷 Tags populaires</h3>
        <div style="display:flex;flex-wrap:wrap;gap:6px;padding-top:4px;">
            <?php foreach ($tags_array as $tag): ?>
            <a href="<?php echo SITE_URL; ?>/recherche.php?q=<?php echo urlencode($tag['nom']); ?>"
               style="display:inline-block;background:#f0f0f0;color:var(--vert-fonce);padding:4px 12px;border-radius:20px;font-size:0.8rem;font-family:Arial,sans-serif;border:1px solid #ddd;text-decoration:none;transition:background .2s;"
               onmouseover="this.style.background='var(--vert-fonce)';this.style.color='white';"
               onmouseout="this.style.background='#f0f0f0';this.style.color='var(--vert-fonce)';">
                <?php echo htmlspecialchars($tag['nom']); ?> <span style="opacity:.6;font-size:.75rem;">(<?php echo $tag['nb']; ?>)</span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Widget Articles Populaires -->
    <div class="sidebar-widget">
        <h3 class="widget-titre">🔥 Articles Populaires</h3>
        <?php while ($art = mysqli_fetch_assoc($req_populaires)): ?>
        <div class="art-populaire">
            <div class="art-pop-img">
                <?php if ($art['image']): ?>
                <img src="<?php echo SITE_URL; ?>/uploads/articles/<?php echo htmlspecialchars($art['image']); ?>" alt="">
                <?php else: ?>
                <div class="img-placeholder-small"></div>
                <?php endif; ?>
            </div>
            <div class="art-pop-info">
                <a href="<?php echo SITE_URL; ?>/article.php?slug=<?php echo $art['slug']; ?>" class="art-pop-titre">
                    <?php echo htmlspecialchars(substr($art['titre'], 0, 55)) . (strlen($art['titre']) > 55 ? '...' : ''); ?>
                </a>
                <span class="art-pop-date">📅 <?php echo date('d M Y', strtotime($art['date_creation'])); ?></span>
                <div class="art-pop-stats">
                    <span class="btn-tag">👁 <?php echo $art['vues']; ?> vues</span>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <!-- Widget Newsletter -->
    <div class="sidebar-widget" style="background:linear-gradient(135deg,#1a4731,#2d6a4f);border-radius:10px;padding:20px;">
        <h3 class="widget-titre" style="color:white;border-bottom-color:rgba(255,255,255,.3);">📧 Newsletter</h3>
        <p style="color:rgba(255,255,255,.85);font-size:0.85rem;margin-bottom:12px;line-height:1.5;">Recevez les articles par email</p>
        <a href="<?php echo SITE_URL; ?>/newsletter.php" class="btn-sidebar" style="background:#f0a500;color:#333;display:block;text-align:center;padding:10px;border-radius:6px;font-family:Arial,sans-serif;font-size:0.88rem;font-weight:bold;">S'abonner gratuitement →</a>
    </div>

    <!-- Widget À propos -->
    <div class="sidebar-widget">
        <h3 class="widget-titre">ℹ À propos du Blog</h3>
        <p style="font-size:0.88rem;color:#555;line-height:1.6;font-family:Arial,sans-serif;">
            Espace de publication académique de l'Université de Parakou. Étudiants, enseignants et administration partagent leurs recherches et actualités.
        </p>
        <?php if (!estConnecte()): ?>
        <a href="<?php echo SITE_URL; ?>/inscription.php" class="btn-sidebar">Rejoindre la communauté</a>
        <?php else: ?>
        <a href="<?php echo SITE_URL; ?>/nouvel-article.php" class="btn-sidebar">✍ Publier un article</a>
        <?php endif; ?>
    </div>

</aside>
