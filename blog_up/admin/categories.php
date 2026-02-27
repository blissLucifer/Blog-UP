<?php
$titre_admin = 'Catégories';
require_once __DIR__.'/includes/admin_header.php';
$erreur=''; $succes='';
if (isset($_POST['ajouter_cat'])) {
    $nom = nettoyer($_POST['nom_cat']);
    $slug = creerSlug($nom);
    if (strlen($nom)<2) { $erreur='Nom trop court.'; }
    else {
        $rc = mysqli_query($connexion,"SELECT id FROM categories WHERE slug='$slug'");
        if (mysqli_num_rows($rc)>0) { $erreur='Catégorie déjà existante.'; }
        else { mysqli_query($connexion,"INSERT INTO categories (nom,slug) VALUES ('$nom','$slug')"); $succes='Ajoutée !'; }
    }
}
if (isset($_GET['supprimer'])) {
    $cid=(int)$_GET['supprimer'];
    $rc=mysqli_query($connexion,"SELECT COUNT(*) as n FROM articles WHERE categorie_id=$cid");
    $nb=mysqli_fetch_assoc($rc)['n'];
    if ($nb>0) { $erreur="Impossible : $nb article(s) utilisent cette catégorie."; }
    else { mysqli_query($connexion,"DELETE FROM categories WHERE id=$cid"); $succes='Supprimée.'; }
}
$req=mysqli_query($connexion,"SELECT c.*,COUNT(a.id) as nb FROM categories c LEFT JOIN articles a ON a.categorie_id=c.id GROUP BY c.id ORDER BY c.nom");
?>
<div class="admin-page-header"><h2>📂 Catégories</h2></div>
<?php if($erreur): ?><div class="alerte alerte-erreur" style="margin-bottom:15px;"><?php echo $erreur;?></div><?php endif;?>
<?php if($succes): ?><div class="alerte alerte-succes" style="margin-bottom:15px;"><?php echo $succes;?></div><?php endif;?>
<div class="admin-grille-2">
    <div class="form-admin">
        <h3>Ajouter une catégorie</h3>
        <form method="POST">
            <div class="form-group" style="margin-bottom:15px;"><label style="display:block;margin-bottom:6px;font-family:Arial,sans-serif;font-weight:600;">Nom</label><input type="text" name="nom_cat" placeholder="Ex: Sciences sociales" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;font-family:Arial,sans-serif;"></div>
            <button type="submit" name="ajouter_cat" class="btn-admin btn-valider" style="padding:10px 20px;">+ Ajouter</button>
        </form>
    </div>
    <div class="admin-carte">
        <div class="admin-carte-header"><h3>Catégories existantes</h3></div>
        <table class="admin-table">
            <thead><tr><th>Nom</th><th>Articles</th><th>Action</th></tr></thead>
            <tbody>
            <?php while($c=mysqli_fetch_assoc($req)): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($c['nom']);?></strong> <small style="color:#aaa;"><?php echo $c['slug'];?></small></td>
                <td><?php echo $c['nb'];?></td>
                <td><?php if($c['nb']==0): ?><a href="categories.php?supprimer=<?php echo $c['id'];?>" class="btn-admin btn-supprimer" onclick="return confirm('Supprimer ?');">🗑</a><?php else: ?><span style="color:#aaa;font-size:0.8rem;">En usage</span><?php endif;?></td>
            </tr>
            <?php endwhile;?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__.'/includes/admin_footer.php'; ?>
