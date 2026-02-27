<?php
$titre_admin = 'Gestion des commentaires';
require_once __DIR__.'/includes/admin_header.php';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $cid = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action == 'approuver') { mysqli_query($connexion, "UPDATE commentaires SET statut='approuve' WHERE id=$cid"); }
    elseif ($action == 'refuser') { mysqli_query($connexion, "UPDATE commentaires SET statut='refuse' WHERE id=$cid"); }
    elseif ($action == 'supprimer') { mysqli_query($connexion, "DELETE FROM commentaires WHERE id=$cid"); }
    rediriger(SITE_URL.'/admin/commentaires.php');
}

$filtre = isset($_GET['filtre']) ? nettoyer($_GET['filtre']) : '';
$where = '';
if (in_array($filtre, ['en_attente','approuve','refuse'])) { $where = "WHERE com.statut='$filtre'"; }
$req = mysqli_query($connexion, "SELECT com.*, u.nom, u.prenom, a.titre as art_titre, a.slug FROM commentaires com JOIN utilisateurs u ON com.auteur_id=u.id JOIN articles a ON com.article_id=a.id $where ORDER BY com.date_creation DESC");
?>
<div class="admin-page-header"><h2>💬 Commentaires</h2></div>
<div class="filtre-barre">
    Filtrer :
    <a href="commentaires.php" class="btn-admin <?php echo !$filtre?'btn-valider':'btn-voir'; ?>">Tous</a>
    <a href="commentaires.php?filtre=en_attente" class="btn-admin <?php echo $filtre=='en_attente'?'btn-suspendre':'btn-voir'; ?>">En attente</a>
    <a href="commentaires.php?filtre=approuve" class="btn-admin <?php echo $filtre=='approuve'?'btn-valider':'btn-voir'; ?>">Approuvés</a>
    <a href="commentaires.php?filtre=refuse" class="btn-admin <?php echo $filtre=='refuse'?'btn-refuser':'btn-voir'; ?>">Refusés</a>
</div>
<div class="admin-carte">
    <table class="admin-table">
        <thead><tr><th>Commentaire</th><th>Auteur</th><th>Article</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($c = mysqli_fetch_assoc($req)): ?>
        <tr>
            <td style="max-width:200px;"><?php echo htmlspecialchars(substr($c['contenu'],0,80)).'...'; ?></td>
            <td><?php echo htmlspecialchars($c['prenom'].' '.$c['nom']); ?></td>
            <td style="max-width:150px;"><a href="<?php echo SITE_URL; ?>/article.php?slug=<?php echo $c['slug']; ?>" target="_blank" style="color:var(--vert-fonce);"><?php echo htmlspecialchars(substr($c['art_titre'],0,30)).'...'; ?></a></td>
            <td><span class="badge-statut badge-<?php echo $c['statut']=='approuve'?'publie':($c['statut']=='en_attente'?'en_attente':'refuse'); ?>"><?php $ls=['en_attente'=>'En attente','approuve'=>'Approuvé','refuse'=>'Refusé']; echo $ls[$c['statut']]??$c['statut']; ?></span></td>
            <td><?php echo date('d/m/Y H:i', strtotime($c['date_creation'])); ?></td>
            <td style="white-space:nowrap;">
                <?php if ($c['statut']!='approuve'): ?><a href="commentaires.php?action=approuver&id=<?php echo $c['id']; ?>" class="btn-admin btn-valider">✅</a><?php endif; ?>
                <?php if ($c['statut']!='refuse'): ?><a href="commentaires.php?action=refuser&id=<?php echo $c['id']; ?>" class="btn-admin btn-refuser">❌</a><?php endif; ?>
                <a href="commentaires.php?action=supprimer&id=<?php echo $c['id']; ?>" class="btn-admin btn-supprimer" onclick="return confirm('Supprimer ?');">🗑</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__.'/includes/admin_footer.php'; ?>
