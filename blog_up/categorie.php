<?php
require_once 'config.php';
$slug = isset($_GET['slug']) ? nettoyer($_GET['slug']) : '';
if (!$slug) { rediriger(SITE_URL.'/index.php'); }
$req_cat = mysqli_query($connexion, "SELECT * FROM categories WHERE slug='$slug'");
if (mysqli_num_rows($req_cat) == 0) { rediriger(SITE_URL.'/index.php'); }
$categorie = mysqli_fetch_assoc($req_cat);
$titre_page = $categorie['nom'];
$par_page = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $par_page;
$cat_id = $categorie['id'];
$req_total = mysqli_query($connexion, "SELECT COUNT(*) as t FROM articles WHERE statut='publie' AND categorie_id=$cat_id");
$total = mysqli_fetch_assoc($req_total)['t'];
$total_pages = ceil($total / $par_page);
$req_arts = mysqli_query($connexion, "SELECT a.*, u.nom as auteur_nom, u.prenom as auteur_prenom FROM articles a JOIN utilisateurs u ON a.auteur_id=u.id WHERE a.statut='publie' AND a.categorie_id=$cat_id ORDER BY a.date_creation DESC LIMIT $par_page OFFSET $offset");
include 'includes/header.php';
?>
<section class="hero" style="padding:35px 0;">
    <div class="container hero-content">
        <h1><?php echo htmlspecialchars($categorie['nom']); ?></h1>
        <p>Tous les articles dans la catégorie <?php echo htmlspecialchars($categorie['nom']); ?></p>
    </div>
</section>
<div class="container">
    <div class="main-layout">
        <main class="content-area">
            <h2><?php echo $total; ?> article(s) dans <?php echo htmlspecialchars($categorie['nom']); ?></h2>
            <?php if (mysqli_num_rows($req_arts) > 0): ?>
            <div class="articles-grille">
                <?php while ($art = mysqli_fetch_assoc($req_arts)): ?>
                <article class="carte-article">
                    <?php if ($art['image']): ?><img src="uploads/articles/<?php echo htmlspecialchars($art['image']); ?>" alt="" class="carte-img"><?php else: ?><div class="img-placeholder">📄</div><?php endif; ?>
                    <div class="carte-body">
                        <a href="article.php?slug=<?php echo $art['slug']; ?>" class="carte-titre"><?php echo htmlspecialchars($art['titre']); ?></a>
                        <div class="carte-meta"><span>📅 <?php echo date('d M Y', strtotime($art['date_creation'])); ?></span><span>✍ <?php echo htmlspecialchars($art['auteur_prenom'].' '.$art['auteur_nom']); ?></span></div>
                        <a href="article.php?slug=<?php echo $art['slug']; ?>" class="btn-lire">En savoir plus</a>
                    </div>
                </article>
                <?php endwhile; ?>
            </div>
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php for($i=1;$i<=$total_pages;$i++): ?><a href="?slug=<?php echo $slug; ?>&page=<?php echo $i; ?>" class="<?php echo ($i==$page)?'actif':''; ?>"><?php echo $i; ?></a><?php endfor; ?>
            </div>
            <?php endif; ?>
            <?php else: ?><div class="aucun-article"><p>Aucun article dans cette catégorie.</p></div><?php endif; ?>
        </main>
        <?php include 'includes/sidebar.php'; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
