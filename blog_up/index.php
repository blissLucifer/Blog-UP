<?php
require_once 'config.php';
$titre_page = 'Accueil';
$par_page = 6;
$page_courante = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page_courante < 1) $page_courante = 1;
$offset = ($page_courante - 1) * $par_page;
$filtre_cat = isset($_GET['cat']) ? nettoyer($_GET['cat']) : '';
$where = "WHERE a.statut = 'publie'";
if ($filtre_cat) { $where .= " AND c.slug = '$filtre_cat'"; }
$req_total = mysqli_query($connexion, "SELECT COUNT(*) as total FROM articles a JOIN categories c ON a.categorie_id = c.id $where");
$total_row = mysqli_fetch_assoc($req_total);
$total_articles = $total_row['total'];
$total_pages = ceil($total_articles / $par_page);
$req_articles = mysqli_query($connexion, "SELECT a.id, a.titre, a.slug, a.extrait, a.image, a.vues, a.date_creation, c.nom as categorie_nom, c.slug as categorie_slug, u.nom as auteur_nom, u.prenom as auteur_prenom FROM articles a JOIN categories c ON a.categorie_id = c.id JOIN utilisateurs u ON a.auteur_id = u.id $where ORDER BY a.date_creation DESC LIMIT $par_page OFFSET $offset");
include 'includes/header.php';
?>
<section class="hero">
    <div class="container hero-content">
        <h1>Espace Blog de l'Université de Parakou</h1>
        <p>Partagez vos connaissances, recherches et actualités avec la communauté universitaire.</p>
        <form class="hero-search" action="recherche.php" method="GET">
            <input type="text" name="q" placeholder="Rechercher un article...">
            <button type="submit">Rechercher</button>
        </form>
        <div class="hero-categories">
            <a href="index.php" class="hero-cat-btn <?php echo !$filtre_cat ? 'hero-cat-btn-actif' : ''; ?>">Toutes catégories</a>
            <?php $req_cats_h = mysqli_query($connexion, "SELECT * FROM categories ORDER BY nom"); while ($c = mysqli_fetch_assoc($req_cats_h)): ?>
            <a href="index.php?cat=<?php echo $c['slug']; ?>" class="hero-cat-btn <?php echo ($filtre_cat==$c['slug'])?'hero-cat-btn-actif':''; ?>"><?php echo htmlspecialchars($c['nom']); ?></a>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<div class="container">
    <div class="main-layout">
        <main class="content-area">
            <h2><?php if($filtre_cat){$r=mysqli_query($connexion,"SELECT nom FROM categories WHERE slug='$filtre_cat'");$rw=mysqli_fetch_assoc($r);echo 'Articles : '.htmlspecialchars($rw['nom']??'');}else{echo 'Derniers Articles';} ?></h2>
            <?php if (mysqli_num_rows($req_articles) > 0): ?>
            <div class="articles-grille">
                <?php while ($article = mysqli_fetch_assoc($req_articles)): ?>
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
                        </div>
                        <?php if ($article['extrait']): ?><p style="font-size:0.88rem;color:#555;margin-bottom:12px;line-height:1.5;"><?php echo htmlspecialchars(substr($article['extrait'],0,100)).'...'; ?></p><?php endif; ?>
                        <a href="article.php?slug=<?php echo $article['slug']; ?>" class="btn-lire">En savoir plus</a>
                    </div>
                </article>
                <?php endwhile; ?>
            </div>
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if($page_courante>1): ?><a href="?page=<?php echo $page_courante-1; ?><?php echo $filtre_cat?'&cat='.$filtre_cat:''; ?>">&#8249;</a><?php endif; ?>
                <?php for($i=1;$i<=$total_pages;$i++): ?><a href="?page=<?php echo $i; ?><?php echo $filtre_cat?'&cat='.$filtre_cat:''; ?>" class="<?php echo ($i==$page_courante)?'actif':''; ?>"><?php echo $i; ?></a><?php endfor; ?>
                <?php if($page_courante<$total_pages): ?><a href="?page=<?php echo $page_courante+1; ?><?php echo $filtre_cat?'&cat='.$filtre_cat:''; ?>" class="suivant">Suivant ›</a><?php endif; ?>
            </div>
            <?php endif; ?>
            <?php else: ?>
            <div class="aucun-article"><p>Aucun article pour le moment.</p></div>
            <?php endif; ?>
        </main>
        <?php include 'includes/sidebar.php'; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
