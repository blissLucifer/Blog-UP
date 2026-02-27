<?php
require_once 'config.php';
$slug = isset($_GET['slug']) ? nettoyer($_GET['slug']) : '';
if (!$slug) { rediriger(SITE_URL.'/index.php'); }

$req = mysqli_query($connexion, "SELECT a.*, c.nom as categorie_nom, c.slug as categorie_slug, u.nom as auteur_nom, u.prenom as auteur_prenom, u.id as auteur_id, u.type_compte FROM articles a JOIN categories c ON a.categorie_id=c.id JOIN utilisateurs u ON a.auteur_id=u.id WHERE a.slug='$slug' AND a.statut='publie'");
if (mysqli_num_rows($req) == 0) { rediriger(SITE_URL.'/index.php'); }
$article = mysqli_fetch_assoc($req);
$titre_page = $article['titre'];

// Incrémenter vues
mysqli_query($connexion, "UPDATE articles SET vues=vues+1 WHERE id=" . $article['id']);

// Likes
$req_likes = mysqli_query($connexion, "SELECT COUNT(*) as t FROM likes WHERE article_id=" . $article['id']);
$nb_likes = mysqli_fetch_assoc($req_likes)['t'];
$deja_aime = false;
if (estConnecte()) {
    $uid = $_SESSION['utilisateur_id'];
    $req_dl = mysqli_query($connexion, "SELECT id FROM likes WHERE article_id=" . $article['id'] . " AND utilisateur_id=$uid");
    $deja_aime = mysqli_num_rows($req_dl) > 0;
}

// Traitement like
if (isset($_POST['action_like']) && estConnecte()) {
    $uid = $_SESSION['utilisateur_id'];
    if ($deja_aime) {
        mysqli_query($connexion, "DELETE FROM likes WHERE article_id=" . $article['id'] . " AND utilisateur_id=$uid");
    } else {
        mysqli_query($connexion, "INSERT INTO likes (article_id, utilisateur_id) VALUES (" . $article['id'] . ", $uid)");
        // Notification à l'auteur
        if ($uid != $article['auteur_id']) {
            $msg_n = "Votre article a reçu un like : " . mysqli_real_escape_string($connexion, $article['titre']);
            mysqli_query($connexion, "INSERT INTO notifications (utilisateur_id, type, message, article_id) VALUES ({$article['auteur_id']}, 'like', '$msg_n', {$article['id']})");
        }
    }
    rediriger(SITE_URL . '/article.php?slug=' . $slug);
}

// Traitement commentaire
$msg_comment = '';
if (isset($_POST['soumettre_commentaire']) && estConnecte()) {
    $contenu_com = nettoyer($_POST['contenu_commentaire']);
    if (strlen($contenu_com) > 3) {
        $uid = $_SESSION['utilisateur_id'];
        mysqli_query($connexion, "INSERT INTO commentaires (contenu, article_id, auteur_id, statut) VALUES ('$contenu_com', " . $article['id'] . ", $uid, 'en_attente')");
        // Notification à l'auteur
        if ($uid != $article['auteur_id']) {
            $msg_n = "Nouveau commentaire sur votre article : " . mysqli_real_escape_string($connexion, $article['titre']);
            mysqli_query($connexion, "INSERT INTO notifications (utilisateur_id, type, message, article_id) VALUES ({$article['auteur_id']}, 'commentaire', '$msg_n', {$article['id']})");
        }
        $msg_comment = 'succes';
    } else {
        $msg_comment = 'erreur';
    }
}

// Commentaires
$req_comments = mysqli_query($connexion, "SELECT com.*, u.nom, u.prenom FROM commentaires com JOIN utilisateurs u ON com.auteur_id=u.id WHERE com.article_id=" . $article['id'] . " AND com.statut='approuve' ORDER BY com.date_creation ASC");
$nb_comments_total = $req_comments ? mysqli_num_rows($req_comments) : 0;

// Tags de l'article
$req_tags = mysqli_query($connexion, "SELECT t.nom, t.slug FROM tags t JOIN article_tags at ON t.id=at.tag_id WHERE at.article_id=" . $article['id']);

include 'includes/header.php';
?>
<div class="container">
    <div class="main-layout">
        <main class="content-area">
            <!-- Fil d'ariane -->
            <p style="margin-bottom:15px;font-size:0.85rem;font-family:Arial,sans-serif;color:#777;">
                <a href="<?php echo SITE_URL; ?>/index.php" style="color:var(--vert-fonce);">Accueil</a> ›
                <a href="<?php echo SITE_URL; ?>/categorie.php?slug=<?php echo $article['categorie_slug']; ?>" style="color:var(--vert-fonce);"><?php echo htmlspecialchars($article['categorie_nom']); ?></a> ›
                <?php echo htmlspecialchars(substr($article['titre'], 0, 45)); ?>...
            </p>

            <div class="article-detail">
                <?php if ($article['image']): ?>
                <img src="<?php echo SITE_URL; ?>/uploads/articles/<?php echo htmlspecialchars($article['image']); ?>" alt="<?php echo htmlspecialchars($article['titre']); ?>" class="article-image-principale">
                <?php else: ?>
                <div style="height:200px;background:linear-gradient(135deg,#c8e6c9,#a5d6a7);display:flex;align-items:center;justify-content:center;font-size:4rem;">📄</div>
                <?php endif; ?>

                <div class="article-header">
                    <span class="article-categorie-label"><?php echo htmlspecialchars($article['categorie_nom']); ?></span>
                    <h1 class="article-titre-detail"><?php echo htmlspecialchars($article['titre']); ?></h1>
                    <div class="article-meta-detail">
                        <span>📅 <?php echo date('d M Y', strtotime($article['date_creation'])); ?></span>
                        <span>✍ <?php echo htmlspecialchars($article['auteur_prenom'] . ' ' . $article['auteur_nom']); ?>
                            <?php
                            $types = ['etudiant'=>'Étudiant','enseignant'=>'Enseignant','administration'=>'Administration','autre'=>''];
                            $tc = $types[$article['type_compte']] ?? '';
                            if ($tc): ?> <em style="font-size:0.8rem;color:#aaa;">(<?php echo $tc; ?>)</em><?php endif; ?>
                        </span>
                        <span>👁 <?php echo $article['vues']; ?> vues</span>
                        <span>❤ <?php echo $nb_likes; ?> likes</span>
                        <span>💬 <?php echo $nb_comments_total; ?> commentaires</span>
                    </div>
                </div>

                <div class="article-contenu">
                    <?php echo $article['contenu']; ?>

                    <!-- Vidéo YouTube si présente -->
                    <?php if ($article['video_youtube']): ?>
                    <div style="margin-top:25px;">
                        <h3 style="color:var(--vert-fonce);margin-bottom:12px;">🎬 Vidéo associée</h3>
                        <?php
                        $yt_url = $article['video_youtube'];
                        // Extraire l'ID YouTube
                        preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $yt_url, $matches);
                        $yt_id = $matches[1] ?? '';
                        if ($yt_id):
                        ?>
                        <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:8px;">
                            <iframe src="https://www.youtube.com/embed/<?php echo htmlspecialchars($yt_id); ?>"
                                style="position:absolute;top:0;left:0;width:100%;height:100%;border:none;"
                                allowfullscreen loading="lazy"></iframe>
                        </div>
                        <?php else: ?>
                        <p><a href="<?php echo htmlspecialchars($yt_url); ?>" target="_blank" style="color:var(--vert-fonce);">🔗 Voir la vidéo</a></p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Tags -->
                <?php
                $tags_art = [];
                while ($tg = mysqli_fetch_assoc($req_tags)) { $tags_art[] = $tg; }
                if (!empty($tags_art)):
                ?>
                <div style="padding:15px 30px;border-top:1px solid #eee;">
                    <span style="font-size:0.85rem;color:#777;font-family:Arial,sans-serif;">🏷 Tags : </span>
                    <?php foreach ($tags_art as $tg): ?>
                    <a href="<?php echo SITE_URL; ?>/recherche.php?q=<?php echo urlencode($tg['nom']); ?>"
                       style="display:inline-block;background:#f0f0f0;color:var(--vert-fonce);padding:3px 12px;border-radius:20px;font-size:0.82rem;font-family:Arial,sans-serif;margin:2px;border:1px solid #ddd;text-decoration:none;">
                        <?php echo htmlspecialchars($tg['nom']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Actions : likes + partage -->
                <div class="article-actions">
                    <?php if (estConnecte()): ?>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action_like" value="1">
                        <button type="submit" class="btn-like <?php echo $deja_aime ? 'aime' : ''; ?>">
                            <?php echo $deja_aime ? '❤ Je n\'aime plus' : '🤍 J\'aime'; ?> (<?php echo $nb_likes; ?>)
                        </button>
                    </form>
                    <?php else: ?>
                    <span style="font-family:Arial,sans-serif;font-size:0.88rem;">❤ <?php echo $nb_likes; ?> — <a href="connexion.php" style="color:var(--vert-fonce);">Connectez-vous pour liker</a></span>
                    <?php endif; ?>

                    <!-- Partage réseaux sociaux -->
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-left:auto;">
                        <span style="font-size:0.85rem;color:#777;font-family:Arial,sans-serif;align-self:center;">Partager :</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL.'/article.php?slug='.$slug); ?>"
                           target="_blank" rel="noopener" class="btn-sm" style="background:#1877F2;color:white;padding:6px 14px;">Facebook</a>
                        <a href="https://wa.me/?text=<?php echo urlencode($article['titre'].' — '.SITE_URL.'/article.php?slug='.$slug); ?>"
                           target="_blank" rel="noopener" class="btn-sm" style="background:#25D366;color:white;padding:6px 14px;">WhatsApp</a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(SITE_URL.'/article.php?slug='.$slug); ?>&title=<?php echo urlencode($article['titre']); ?>"
                           target="_blank" rel="noopener" class="btn-sm" style="background:#0A66C2;color:white;padding:6px 14px;">LinkedIn</a>
                    </div>

                    <?php if (estConnecte() && ($_SESSION['utilisateur_id'] == $article['auteur_id'] || estAdmin())): ?>
                    <a href="<?php echo SITE_URL; ?>/modifier-article.php?id=<?php echo $article['id']; ?>" class="btn-sm btn-edit">✏ Modifier</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- COMMENTAIRES -->
            <div class="commentaires-section">
                <h3>💬 Commentaires (<?php echo $nb_comments_total; ?>)</h3>

                <?php if ($msg_comment == 'succes'): ?><div class="alerte alerte-succes">✅ Commentaire soumis ! Il sera visible après validation par un modérateur.</div><?php endif; ?>
                <?php if ($msg_comment == 'erreur'): ?><div class="alerte alerte-erreur">❌ Commentaire trop court.</div><?php endif; ?>

                <?php if (estConnecte()): ?>
                <form method="POST" style="margin-bottom:25px;">
                    <div class="form-group">
                        <label>Votre commentaire</label>
                        <textarea name="contenu_commentaire" rows="4" placeholder="Partagez votre avis sur cet article..."></textarea>
                    </div>
                    <button type="submit" name="soumettre_commentaire" class="btn-submit" style="width:auto;padding:10px 25px;">💬 Publier</button>
                </form>
                <?php else: ?>
                <div class="alerte alerte-info">
                    <a href="connexion.php" style="color:#004085;font-weight:bold;">Connectez-vous</a> pour laisser un commentaire.
                </div>
                <?php endif; ?>

                <?php
                $nb_coms = 0;
                while ($com = mysqli_fetch_assoc($req_comments)):
                $nb_coms++;
                ?>
                <div class="commentaire-item">
                    <div class="commentaire-auteur">👤 <?php echo htmlspecialchars($com['prenom'] . ' ' . $com['nom']); ?></div>
                    <div class="commentaire-date">📅 <?php echo date('d M Y à H:i', strtotime($com['date_creation'])); ?></div>
                    <div class="commentaire-texte"><?php echo nl2br(htmlspecialchars($com['contenu'])); ?></div>
                    <?php if (estAdmin()): ?>
                    <a href="admin/supprimer-commentaire.php?id=<?php echo $com['id']; ?>&article=<?php echo $slug; ?>"
                       class="btn-sm btn-delete" style="margin-top:8px;display:inline-block;"
                       onclick="return confirm('Supprimer ce commentaire ?');">🗑 Supprimer</a>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>

                <?php if ($nb_coms == 0): ?>
                <p style="color:#999;font-family:Arial,sans-serif;text-align:center;padding:20px;">Aucun commentaire. Soyez le premier à réagir !</p>
                <?php endif; ?>
            </div>
        </main>

        <?php include 'includes/sidebar.php'; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
