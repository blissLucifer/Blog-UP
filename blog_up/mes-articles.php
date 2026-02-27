<?php
require_once 'config.php';
if (!estConnecte()) { rediriger(SITE_URL.'/connexion.php'); }
$titre_page = 'Mes articles';
$uid = $_SESSION['utilisateur_id'];

// Suppression
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer'])) {
    $sid = (int)$_GET['supprimer'];
    $req_check = mysqli_query($connexion, "SELECT id, image FROM articles WHERE id=$sid AND auteur_id=$uid");
    if (mysqli_num_rows($req_check) > 0) {
        $art_del = mysqli_fetch_assoc($req_check);
        if ($art_del['image'] && file_exists(__DIR__.'/uploads/articles/'.$art_del['image'])) {
            unlink(__DIR__.'/uploads/articles/'.$art_del['image']);
        }
        mysqli_query($connexion, "DELETE FROM articles WHERE id=$sid");
    }
    rediriger(SITE_URL.'/mes-articles.php?supprime=1');
}

$req_arts = mysqli_query($connexion, "SELECT a.*, c.nom as categorie_nom FROM articles a JOIN categories c ON a.categorie_id=c.id WHERE a.auteur_id=$uid ORDER BY a.date_creation DESC");
include 'includes/header.php';
?>
<div class="container" style="padding:40px 20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;">
        <h2 style="color:var(--vert-fonce);font-size:1.6rem;">Mes articles</h2>
        <?php if (estRedacteur()): ?><a href="nouvel-article.php" class="btn-publier">+ Nouvel article</a><?php endif; ?>
    </div>
    <?php if (isset($_GET['supprime'])): ?><div class="alerte alerte-succes">Article supprimé avec succès.</div><?php endif; ?>
    <?php if (mysqli_num_rows($req_arts) > 0): ?>
    <div class="mes-articles-liste">
        <?php while ($art = mysqli_fetch_assoc($req_arts)): ?>
        <div class="article-ligne">
            <div style="flex:1;">
                <div class="article-ligne-titre"><?php echo htmlspecialchars($art['titre']); ?></div>
                <div class="article-ligne-meta">
                    📅 <?php echo date('d M Y', strtotime($art['date_creation'])); ?> · 
                    <?php echo htmlspecialchars($art['categorie_nom']); ?> · 
                    👁 <?php echo $art['vues']; ?> vues
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-shrink:0;">
                <span class="statut-badge statut-<?php echo $art['statut']; ?>">
                    <?php
                    $labels = ['publie'=>'Publié','brouillon'=>'Brouillon','en_attente'=>'En attente','refuse'=>'Refusé'];
                    echo $labels[$art['statut']] ?? $art['statut'];
                    ?>
                </span>
                <?php if ($art['statut']=='publie'): ?><a href="article.php?slug=<?php echo $art['slug']; ?>" class="btn-sm btn-edit">👁 Voir</a><?php endif; ?>
                <a href="modifier-article.php?id=<?php echo $art['id']; ?>" class="btn-sm btn-edit">✏ Modifier</a>
                <a href="mes-articles.php?supprimer=<?php echo $art['id']; ?>" class="btn-sm btn-delete" onclick="return confirm('Supprimer cet article ?');">🗑 Supprimer</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="aucun-article"><p>Vous n'avez pas encore d'articles. <a href="nouvel-article.php">Créez votre premier article</a>.</p></div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
