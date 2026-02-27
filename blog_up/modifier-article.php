<?php
require_once 'config.php';
if (!estConnecte()) { rediriger(SITE_URL.'/connexion.php'); }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$req = mysqli_query($connexion, "SELECT * FROM articles WHERE id=$id");
if (mysqli_num_rows($req) == 0) { rediriger(SITE_URL.'/index.php'); }
$article = mysqli_fetch_assoc($req);
if ($article['auteur_id'] != $_SESSION['utilisateur_id'] && !estAdmin()) { rediriger(SITE_URL.'/index.php'); }

$titre_page = 'Modifier l\'article';
$erreur = ''; $succes = '';

if (isset($_POST['modifier_article'])) {
    $titre       = nettoyer($_POST['titre']);
    $contenu     = strip_tags($_POST['contenu'], '<p><br><b><strong><em><i><ul><ol><li><h2><h3><a><blockquote>');
    $extrait     = nettoyer($_POST['extrait']);
    $categorie_id = (int)$_POST['categorie_id'];
    $video_youtube = nettoyer($_POST['video_youtube'] ?? '');
    $tags_choisis  = isset($_POST['tags']) ? $_POST['tags'] : [];
    $statut = in_array($_POST['statut'], ['brouillon','en_attente','publie']) ? $_POST['statut'] : 'en_attente';
    if (!estAdmin() && $statut == 'publie') $statut = 'en_attente';

    if (strlen($titre) < 5) {
        $erreur = 'Le titre est trop court (minimum 5 caractères).';
    } else {
        $image_nom = $article['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif','webp']) && $_FILES['image']['size'] < 5242880) {
                $image_nom = 'img_' . time() . '_' . rand(100,999) . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/uploads/articles/' . $image_nom);
            } else {
                $erreur = 'Image invalide. Formats: JPG, PNG, GIF, WEBP. Max 5 Mo.';
            }
        }
        // Supprimer l'image si demandé
        if (isset($_POST['supprimer_image']) && $_POST['supprimer_image'] == '1') {
            if ($article['image'] && file_exists(__DIR__.'/uploads/articles/'.$article['image'])) {
                @unlink(__DIR__.'/uploads/articles/'.$article['image']);
            }
            $image_nom = null;
        }

        if (!$erreur) {
            $contenu_s = mysqli_real_escape_string($connexion, $contenu);
            $img_sql   = $image_nom ? "'$image_nom'" : 'NULL';
            $vid_sql   = $video_youtube ? "'$video_youtube'" : 'NULL';
            mysqli_query($connexion, "UPDATE articles SET titre='$titre', contenu='$contenu_s', extrait='$extrait', categorie_id=$categorie_id, video_youtube=$vid_sql, statut='$statut', image=$img_sql WHERE id=$id");

            // Mise à jour tags : supprimer les anciens, insérer les nouveaux
            mysqli_query($connexion, "DELETE FROM article_tags WHERE article_id=$id");
            foreach ($tags_choisis as $tag_id) {
                $tid = (int)$tag_id;
                mysqli_query($connexion, "INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES ($id, $tid)");
            }

            $succes = 'Article mis à jour avec succès.';
            $req2 = mysqli_query($connexion, "SELECT * FROM articles WHERE id=$id");
            $article = mysqli_fetch_assoc($req2);
        }
    }
}

include 'includes/header.php';
$req_cats = mysqli_query($connexion, "SELECT * FROM categories ORDER BY nom");
$req_tags = mysqli_query($connexion, "SELECT * FROM tags ORDER BY nom");
$req_tags_art = mysqli_query($connexion, "SELECT tag_id FROM article_tags WHERE article_id=$id");
$tags_actuels = [];
while ($t = mysqli_fetch_assoc($req_tags_art)) { $tags_actuels[] = $t['tag_id']; }
?>
<div class="container" style="padding:40px 20px;">
    <div class="form-container" style="max-width:860px;">
        <h2>✏ Modifier l'article</h2>
        <?php if ($erreur): ?><div class="alerte alerte-erreur"><?php echo $erreur; ?></div><?php endif; ?>
        <?php if ($succes): ?><div class="alerte alerte-succes"><?php echo $succes; ?></div><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="titre" value="<?php echo htmlspecialchars($article['titre']); ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Catégorie</label>
                    <select name="categorie_id">
                        <?php while ($c = mysqli_fetch_assoc($req_cats)): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo ($c['id']==$article['categorie_id'])?'selected':''; ?>>
                            <?php echo htmlspecialchars($c['nom']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Statut</label>
                    <select name="statut">
                        <option value="brouillon" <?php echo $article['statut']=='brouillon'?'selected':''; ?>>💾 Brouillon</option>
                        <option value="en_attente" <?php echo $article['statut']=='en_attente'?'selected':''; ?>>📤 Soumettre pour validation</option>
                        <?php if (estAdmin()): ?>
                        <option value="publie" <?php echo $article['statut']=='publie'?'selected':''; ?>>✅ Publié</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Extrait / Résumé</label>
                <input type="text" name="extrait" value="<?php echo htmlspecialchars($article['extrait'] ?? ''); ?>" placeholder="Court résumé affiché dans la liste">
            </div>

            <div class="form-group">
                <label>Contenu *</label>
                <textarea name="contenu" style="min-height:400px;"><?php echo htmlspecialchars($article['contenu']); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Image principale</label>
                    <?php if ($article['image']): ?>
                    <div style="margin-bottom:10px;">
                        <img src="<?php echo SITE_URL; ?>/uploads/articles/<?php echo htmlspecialchars($article['image']); ?>" style="max-height:120px;border-radius:6px;display:block;margin-bottom:8px;">
                        <label style="font-size:0.85rem;cursor:pointer;color:#dc3545;">
                            <input type="checkbox" name="supprimer_image" value="1" style="width:auto;margin-right:5px;">
                            Supprimer l'image actuelle
                        </label>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*">
                    <small style="color:#777;font-size:0.78rem;">JPG, PNG, GIF, WEBP — max 5 Mo</small>
                </div>
                <div class="form-group">
                    <label>Vidéo YouTube (optionnel)</label>
                    <input type="text" name="video_youtube" value="<?php echo htmlspecialchars($article['video_youtube'] ?? ''); ?>" placeholder="https://www.youtube.com/watch?v=...">
                    <small style="color:#777;font-size:0.78rem;">La vidéo sera intégrée à la fin de l'article</small>
                </div>
            </div>

            <!-- TAGS -->
            <div class="form-group">
                <label>Tags</label>
                <div style="display:flex;flex-wrap:wrap;gap:8px;padding:12px;border:2px solid #e0e0e0;border-radius:6px;background:#fafafa;">
                    <?php while ($tag = mysqli_fetch_assoc($req_tags)): ?>
                    <label style="display:flex;align-items:center;gap:5px;cursor:pointer;background:white;padding:5px 12px;border-radius:20px;border:1px solid #ddd;font-size:0.85rem;">
                        <input type="checkbox" name="tags[]" value="<?php echo $tag['id']; ?>"
                            <?php echo in_array($tag['id'], $tags_actuels) ? 'checked' : ''; ?>
                            style="width:auto;">
                        <?php echo htmlspecialchars($tag['nom']); ?>
                    </label>
                    <?php endwhile; ?>
                </div>
            </div>

            <div style="display:flex;gap:15px;">
                <button type="submit" name="modifier_article" class="btn-submit" style="flex:2;">💾 Enregistrer les modifications</button>
                <a href="mes-articles.php" class="btn-submit" style="flex:0.5;background:#888;text-align:center;">Retour</a>
            </div>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
