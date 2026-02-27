<?php
require_once 'config.php';
$titre_page = 'Recherche';
$q = isset($_GET['q']) ? nettoyer($_GET['q']) : '';
$articles = [];
$nb = 0;
if ($q) {
    // Recherche dans titre, contenu, extrait ET tags
    $req = mysqli_query($connexion, "
        SELECT DISTINCT a.id, a.titre, a.slug, a.extrait, a.image, a.vues, a.date_creation,
               c.nom as categorie_nom, c.slug as categorie_slug,
               u.nom as auteur_nom, u.prenom as auteur_prenom
        FROM articles a
        JOIN categories c ON a.categorie_id = c.id
        JOIN utilisateurs u ON a.auteur_id = u.id
        LEFT JOIN article_tags at2 ON at2.article_id = a.id
        LEFT JOIN tags tg ON tg.id = at2.tag_id
        WHERE a.statut = 'publie'
          AND (
              a.titre LIKE '%$q%'
              OR a.contenu LIKE '%$q%'
              OR a.extrait LIKE '%$q%'
              OR c.nom LIKE '%$q%'
              OR tg.nom LIKE '%$q%'
          )
        ORDER BY a.date_creation DESC
        LIMIT 30
    ");
    while ($r = mysqli_fetch_assoc($req)) { $articles[] = $r; }
    $nb = count($articles);
}
include 'includes/header.php';
?>
<div class="container" style="padding:40px 20px;">
    <div class="main-layout">
        <main class="content-area">
            <div class="recherche-header">
                <form class="recherche-form" method="GET">
                    <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Rechercher par titre, contenu, catégorie ou tag...">
                    <button type="submit">🔍 Rechercher</button>
                </form>
            </div>

            <?php if ($q): ?>
            <h2 style="margin-bottom:20px;"><?php echo $nb; ?> résultat(s) pour "<em><?php echo htmlspecialchars($q); ?></em>"</h2>

            <?php if ($nb > 0): ?>
            <div class="articles-grille">
                <?php foreach ($articles as $article): ?>
                <article class="carte-article">
                    <?php if ($article['image']): ?>
                    <img src="uploads/articles/<?php echo htmlspecialchars($article['image']); ?>" alt="" class="carte-img">
                    <?php else: ?>
                    <div class="img-placeholder">📄</div>
                    <?php endif; ?>
                    <div class="carte-body">
                        <a href="article.php?slug=<?php echo $article['slug']; ?>" class="carte-titre"><?php echo htmlspecialchars($article['titre']); ?></a>
                        <div class="carte-meta">
                            <span>📅 <?php echo date('d M Y', strtotime($article['date_creation'])); ?></span>
                            <span class="meta-cat"><?php echo htmlspecialchars($article['categorie_nom']); ?></span>
                            <span>✍ <?php echo htmlspecialchars($article['auteur_prenom'].' '.$article['auteur_nom']); ?></span>
                            <span>👁 <?php echo $article['vues']; ?></span>
                        </div>
                        <?php if ($article['extrait']): ?>
                        <p style="font-size:0.88rem;color:#555;margin-bottom:12px;line-height:1.5;"><?php echo htmlspecialchars(substr($article['extrait'],0,120)).'...'; ?></p>
                        <?php endif; ?>
                        <a href="article.php?slug=<?php echo $article['slug']; ?>" class="btn-lire">Lire l'article</a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="aucun-article">
                <p>Aucun article trouvé pour "<strong><?php echo htmlspecialchars($q); ?></strong>".</p>
                <p style="margin-top:10px;font-size:0.9rem;">Essayez avec d'autres mots-clés ou parcourez les <a href="index.php" style="color:var(--vert-fonce);">catégories</a>.</p>
            </div>
            <?php endif; ?>

            <?php else: ?>
            <div class="aucun-article">
                <p>Entrez un mot-clé pour rechercher des articles par titre, contenu, catégorie ou tag.</p>
            </div>
            <?php endif; ?>
        </main>

        <?php include 'includes/sidebar.php'; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
