<?php
require_once 'config.php';
if (!estConnecte() || !estRedacteur()) { rediriger(SITE_URL.'/connexion.php'); }
$titre_page = 'Nouvel article';
$erreur = ''; $succes = '';

if (isset($_POST['publier_article'])) {
    $titre        = nettoyer($_POST['titre']);
    $contenu      = strip_tags($_POST['contenu'], '<p><br><b><strong><em><i><ul><ol><li><h2><h3><a><blockquote>');
    $extrait      = nettoyer($_POST['extrait']);
    $categorie_id = (int)$_POST['categorie_id'];
    $statut       = in_array($_POST['statut'], ['brouillon','en_attente']) ? $_POST['statut'] : 'en_attente';
    $video_youtube = nettoyer($_POST['video_youtube'] ?? '');
    $tags_choisis = isset($_POST['tags']) ? $_POST['tags'] : [];
    $auteur_id    = $_SESSION['utilisateur_id'];

    if (strlen($titre) < 5) {
        $erreur = 'Le titre est trop court (minimum 5 caractères).';
    } elseif (strlen(strip_tags($contenu)) < 30) {
        $erreur = 'Le contenu est trop court (minimum 30 caractères).';
    } elseif ($categorie_id <= 0) {
        $erreur = 'Veuillez sélectionner une catégorie.';
    } else {
        // Vérifier que la catégorie existe vraiment
        $check_cat = mysqli_query($connexion, "SELECT id FROM categories WHERE id=$categorie_id");
        if (mysqli_num_rows($check_cat) == 0) {
            $erreur = 'Catégorie invalide. Veuillez en sélectionner une dans la liste.';
        } else {
            $slug = creerSlug($titre);
            $check = mysqli_query($connexion, "SELECT id FROM articles WHERE slug='$slug'");
            if (mysqli_num_rows($check) > 0) { $slug .= '-' . time(); }

            // Upload image
            $image_nom = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','gif','webp']) && $_FILES['image']['size'] < 5242880) {
                    $image_nom = 'img_' . time() . '_' . rand(100,999) . '.' . $ext;
                    move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/uploads/articles/' . $image_nom);
                } else {
                    $erreur = 'Image invalide. Formats acceptés : JPG, PNG, GIF, WEBP. Max 5 Mo.';
                }
            }

            if (!$erreur) {
                $contenu_s = mysqli_real_escape_string($connexion, $contenu);
                $img_s = $image_nom ? "'$image_nom'" : 'NULL';
                $vid_s = $video_youtube ? "'$video_youtube'" : 'NULL';

                $ok = mysqli_query($connexion, "INSERT INTO articles (titre, slug, contenu, extrait, image, video_youtube, statut, auteur_id, categorie_id) VALUES ('$titre','$slug','$contenu_s','$extrait',$img_s,$vid_s,'$statut',$auteur_id,$categorie_id)");
                $art_id = mysqli_insert_id($connexion);

                if (!$ok || $art_id == 0) {
                    $erreur = 'Erreur lors de la sauvegarde : ' . mysqli_error($connexion) . '. Vérifiez que la catégorie est bien sélectionnée.';
                } else {
                    // Tags
                    foreach ($tags_choisis as $tag_id) {
                        $tid = (int)$tag_id;
                        mysqli_query($connexion, "INSERT IGNORE INTO article_tags (article_id, tag_id) VALUES ($art_id, $tid)");
                    }

                    // Notification à l'admin si soumis
                    if ($statut == 'en_attente') {
                        $req_admins = mysqli_query($connexion, "SELECT id FROM utilisateurs WHERE role='admin'");
                        while ($adm = mysqli_fetch_assoc($req_admins)) {
                            $msg = mysqli_real_escape_string($connexion, "Nouvel article en attente de validation : $titre");
                            mysqli_query($connexion, "INSERT INTO notifications (utilisateur_id, type, message, article_id) VALUES ({$adm['id']}, 'validation', '$msg', $art_id)");
                        }
                    }

                    $succes = ($statut == 'brouillon')
                        ? 'Article sauvegardé en brouillon.'
                        : '✅ Article soumis pour validation ! Un administrateur le publiera bientôt.';
                }
            }
        }
    }
}

include 'includes/header.php';
$req_cats = mysqli_query($connexion, "SELECT * FROM categories ORDER BY nom");
$nb_cats  = mysqli_num_rows($req_cats);
$req_tags = mysqli_query($connexion, "SELECT * FROM tags ORDER BY nom");
?>
<div class="container" style="padding:40px 20px;">
    <div class="form-container" style="max-width:860px;">
        <h2>✏ Nouvel article</h2>
        <p class="sous-titre">Rédigez et soumettez votre article à la communauté universitaire</p>

        <?php if ($erreur): ?><div class="alerte alerte-erreur"><?php echo htmlspecialchars($erreur); ?></div><?php endif; ?>
        <?php if ($succes): ?>
            <div class="alerte alerte-succes"><?php echo $succes; ?> <a href="mes-articles.php">→ Voir mes articles</a></div>
        <?php else: ?>

        <?php if ($nb_cats == 0): ?>
        <div class="alerte alerte-erreur">⚠️ Aucune catégorie disponible. Contactez l'administrateur pour qu'il en crée.</div>
        <?php else: ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Titre de l'article *</label>
                <input type="text" name="titre" placeholder="Entrez un titre clair et accrocheur" required value="<?php echo isset($_POST['titre']) ? htmlspecialchars($_POST['titre']) : ''; ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Catégorie *</label>
                    <select name="categorie_id" required>
                        <option value="">-- Choisir une catégorie --</option>
                        <?php while ($c = mysqli_fetch_assoc($req_cats)): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo (isset($_POST['categorie_id']) && $_POST['categorie_id']==$c['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['nom']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Statut</label>
                    <select name="statut">
                        <option value="en_attente">📤 Soumettre pour validation</option>
                        <option value="brouillon">💾 Sauvegarder en brouillon</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Extrait / Résumé (affiché dans la liste)</label>
                <input type="text" name="extrait" placeholder="Un court résumé de votre article (1-2 phrases)" value="<?php echo isset($_POST['extrait']) ? htmlspecialchars($_POST['extrait']) : ''; ?>">
            </div>

            <div class="form-group">
                <label>Contenu de l'article *</label>
                <textarea name="contenu" placeholder="Rédigez votre article ici..." style="min-height:380px;"><?php echo isset($_POST['contenu']) ? htmlspecialchars($_POST['contenu']) : ''; ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Image principale (JPG, PNG — max 5 Mo)</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Vidéo YouTube (lien optionnel)</label>
                    <input type="text" name="video_youtube" placeholder="Ex: https://www.youtube.com/watch?v=xxxxx" value="<?php echo isset($_POST['video_youtube']) ? htmlspecialchars($_POST['video_youtube']) : ''; ?>">
                    <small style="color:#777;font-size:0.78rem;">La vidéo sera affichée à la fin de l'article</small>
                </div>
            </div>

            <!-- TAGS -->
            <div class="form-group">
                <label>Tags (sélectionnez ceux qui correspondent)</label>
                <div style="display:flex;flex-wrap:wrap;gap:8px;padding:12px;border:2px solid #e0e0e0;border-radius:6px;background:#fafafa;">
                    <?php while ($tag = mysqli_fetch_assoc($req_tags)): ?>
                    <label style="display:flex;align-items:center;gap:5px;cursor:pointer;background:white;padding:5px 12px;border-radius:20px;border:1px solid #ddd;font-size:0.85rem;">
                        <input type="checkbox" name="tags[]" value="<?php echo $tag['id']; ?>"
                            <?php echo (isset($_POST['tags']) && in_array($tag['id'], $_POST['tags'])) ? 'checked' : ''; ?>
                            style="width:auto;">
                        <?php echo htmlspecialchars($tag['nom']); ?>
                    </label>
                    <?php endwhile; ?>
                </div>
            </div>

            <div style="display:flex;gap:15px;">
                <button type="submit" name="publier_article" class="btn-submit" style="flex:2;">📤 Publier / Soumettre</button>
                <a href="index.php" class="btn-submit" style="flex:0.5;background:#888;text-align:center;">Annuler</a>
            </div>
        </form>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
