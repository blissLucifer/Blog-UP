<?php
require_once 'config.php';
if (!estConnecte()) { rediriger(SITE_URL.'/connexion.php'); }
$titre_page = 'Mon profil';
$uid = $_SESSION['utilisateur_id'];
$erreur = ''; $succes = '';

if (isset($_POST['modifier_profil'])) {
    $nom          = nettoyer($_POST['nom']);
    $prenom       = nettoyer($_POST['prenom']);
    $type_compte  = nettoyer($_POST['type_compte']);
    $bio          = nettoyer($_POST['bio']);
    $types_ok = ['etudiant','enseignant','administration','autre'];
    if (!in_array($type_compte, $types_ok)) $type_compte = 'etudiant';
    if (strlen($nom) < 2 || strlen($prenom) < 2) {
        $erreur = 'Nom et prénom requis (min. 2 caractères).';
    } else {
        mysqli_query($connexion, "UPDATE utilisateurs SET nom='$nom', prenom='$prenom', type_compte='$type_compte', bio='$bio' WHERE id=$uid");
        $_SESSION['nom']    = $nom;
        $_SESSION['prenom'] = $prenom;
        $succes = 'Profil mis à jour avec succès.';
    }
}

if (isset($_POST['changer_mdp'])) {
    $ancien   = $_POST['ancien_mdp'];
    $nouveau  = $_POST['nouveau_mdp'];
    $confirmer = $_POST['confirmer_nouveau'];
    $req_u = mysqli_query($connexion, "SELECT mot_de_passe FROM utilisateurs WHERE id=$uid");
    $u = mysqli_fetch_assoc($req_u);
    if (!password_verify($ancien, $u['mot_de_passe'])) { $erreur = 'Ancien mot de passe incorrect.'; }
    elseif (strlen($nouveau) < 6) { $erreur = 'Nouveau mot de passe trop court (min. 6 caractères).'; }
    elseif ($nouveau !== $confirmer) { $erreur = 'Les mots de passe ne correspondent pas.'; }
    else {
        $hash = password_hash($nouveau, PASSWORD_DEFAULT);
        mysqli_query($connexion, "UPDATE utilisateurs SET mot_de_passe='$hash' WHERE id=$uid");
        $succes = 'Mot de passe changé avec succès.';
    }
}

$req_u = mysqli_query($connexion, "SELECT * FROM utilisateurs WHERE id=$uid");
$user  = mysqli_fetch_assoc($req_u);

// Stats de l'utilisateur
$nb_articles  = mysqli_fetch_assoc(mysqli_query($connexion, "SELECT COUNT(*) as n FROM articles WHERE auteur_id=$uid AND statut='publie'"))['n'];
$nb_total     = mysqli_fetch_assoc(mysqli_query($connexion, "SELECT COUNT(*) as n FROM articles WHERE auteur_id=$uid"))['n'];
$nb_vues      = mysqli_fetch_assoc(mysqli_query($connexion, "SELECT COALESCE(SUM(vues),0) as s FROM articles WHERE auteur_id=$uid"))['s'];

// Articles récents de l'utilisateur
$req_arts = mysqli_query($connexion, "SELECT titre, slug, statut, date_creation FROM articles WHERE auteur_id=$uid ORDER BY date_creation DESC LIMIT 5");

include 'includes/header.php';
?>
<div class="container" style="padding:40px 20px;">
    <div class="profil-container">
        <!-- En-tête profil -->
        <div class="profil-header">
            <div class="profil-avatar"><?php echo strtoupper(substr($user['prenom'],0,1) . substr($user['nom'],0,1)); ?></div>
            <h2 class="profil-nom"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></h2>
            <?php
            $rls  = ['admin'=>'Administrateur','redacteur'=>'Rédacteur','lecteur'=>'Lecteur'];
            $tys  = ['etudiant'=>'🎓 Étudiant','enseignant'=>'👨‍🏫 Enseignant','administration'=>'🏛️ Administration','autre'=>'👤 Autre'];
            ?>
            <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:8px;">
                <span class="profil-role"><?php echo $rls[$user['role']] ?? $user['role']; ?></span>
                <span style="background:#e8f4e8;color:#1a4731;padding:4px 14px;border-radius:20px;font-family:Arial,sans-serif;font-size:0.85rem;"><?php echo $tys[$user['type_compte']] ?? ''; ?></span>
            </div>
            <p style="color:#777;font-size:0.88rem;margin-top:8px;font-family:Arial,sans-serif;">Membre depuis le <?php echo date('d M Y', strtotime($user['date_inscription'])); ?></p>
            <?php if ($user['bio']): ?><p style="color:#555;font-size:0.92rem;margin-top:10px;max-width:480px;font-family:Arial,sans-serif;"><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p><?php endif; ?>

            <!-- Stats -->
            <div style="display:flex;gap:20px;justify-content:center;margin-top:20px;flex-wrap:wrap;">
                <div style="text-align:center;"><strong style="font-size:1.5rem;color:var(--vert-fonce);"><?php echo $nb_articles; ?></strong><br><span style="font-size:0.8rem;color:#777;font-family:Arial,sans-serif;">Articles publiés</span></div>
                <div style="text-align:center;"><strong style="font-size:1.5rem;color:var(--vert-fonce);"><?php echo $nb_total; ?></strong><br><span style="font-size:0.8rem;color:#777;font-family:Arial,sans-serif;">Total articles</span></div>
                <div style="text-align:center;"><strong style="font-size:1.5rem;color:var(--vert-fonce);"><?php echo number_format($nb_vues); ?></strong><br><span style="font-size:0.8rem;color:#777;font-family:Arial,sans-serif;">Total vues</span></div>
            </div>
        </div>

        <?php if ($erreur): ?><div class="alerte alerte-erreur"><?php echo $erreur; ?></div><?php endif; ?>
        <?php if ($succes): ?><div class="alerte alerte-succes"><?php echo $succes; ?></div><?php endif; ?>

        <!-- Articles récents -->
        <?php if (mysqli_num_rows($req_arts) > 0): ?>
        <div style="background:white;border-radius:10px;padding:25px;box-shadow:0 2px 8px rgba(0,0,0,.06);margin-bottom:25px;">
            <h3 style="color:var(--vert-fonce);margin-bottom:15px;">📝 Mes derniers articles</h3>
            <?php while ($a = mysqli_fetch_assoc($req_arts)): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #eee;">
                <div>
                    <?php if ($a['statut']=='publie'): ?>
                    <a href="<?php echo SITE_URL; ?>/article.php?slug=<?php echo $a['slug']; ?>" style="color:var(--vert-fonce);font-family:Arial,sans-serif;font-size:0.9rem;"><?php echo htmlspecialchars(substr($a['titre'],0,55)).'...'; ?></a>
                    <?php else: ?><span style="font-family:Arial,sans-serif;font-size:0.9rem;color:#555;"><?php echo htmlspecialchars(substr($a['titre'],0,55)).'...'; ?></span><?php endif; ?>
                    <span style="font-size:0.75rem;color:#aaa;font-family:Arial,sans-serif;display:block;"><?php echo date('d M Y', strtotime($a['date_creation'])); ?></span>
                </div>
                <?php $stlabels=['publie'=>'Publié','brouillon'=>'Brouillon','en_attente'=>'En attente','refuse'=>'Refusé']; ?>
                <span class="statut-badge statut-<?php echo $a['statut']; ?>" style="flex-shrink:0;"><?php echo $stlabels[$a['statut']]??$a['statut']; ?></span>
            </div>
            <?php endwhile; ?>
            <a href="mes-articles.php" style="display:block;margin-top:12px;color:var(--vert-fonce);font-family:Arial,sans-serif;font-size:0.88rem;">Voir tous mes articles →</a>
        </div>
        <?php endif; ?>

        <div class="form-container" style="margin:0;">
            <!-- Modifier infos -->
            <h3 style="color:var(--vert-fonce);margin-bottom:20px;">✏ Modifier mes informations</h3>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom *</label>
                        <input type="text" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Prénom *</label>
                        <input type="text" name="prenom" value="<?php echo htmlspecialchars($user['prenom']); ?>" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email (non modifiable)</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background:#f0f0f0;">
                    </div>
                    <div class="form-group">
                        <label>Vous êtes</label>
                        <select name="type_compte">
                            <option value="etudiant" <?php echo $user['type_compte']=='etudiant'?'selected':''; ?>>🎓 Étudiant</option>
                            <option value="enseignant" <?php echo $user['type_compte']=='enseignant'?'selected':''; ?>>👨‍🏫 Enseignant / Chercheur</option>
                            <option value="administration" <?php echo $user['type_compte']=='administration'?'selected':''; ?>>🏛️ Administration</option>
                            <option value="autre" <?php echo $user['type_compte']=='autre'?'selected':''; ?>>👤 Autre</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Biographie (optionnel)</label>
                    <textarea name="bio" placeholder="Parlez de vous, votre département, vos recherches..." style="min-height:100px;"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                </div>
                <button type="submit" name="modifier_profil" class="btn-submit">💾 Mettre à jour le profil</button>
            </form>

            <hr style="margin:30px 0;border:none;border-top:2px solid #eee;">

            <!-- Changer MDP -->
            <h3 style="color:var(--vert-fonce);margin-bottom:20px;">🔒 Changer mon mot de passe</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Ancien mot de passe</label>
                    <input type="password" name="ancien_mdp" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="nouveau_mdp" placeholder="Minimum 6 caractères" required>
                    </div>
                    <div class="form-group">
                        <label>Confirmer</label>
                        <input type="password" name="confirmer_nouveau" required>
                    </div>
                </div>
                <button type="submit" name="changer_mdp" class="btn-submit">🔒 Changer le mot de passe</button>
            </form>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
