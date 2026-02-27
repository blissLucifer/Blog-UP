<?php
$titre_admin = 'Gestion des articles';
require_once __DIR__.'/includes/admin_header.php';
$filtre = isset($_GET['filtre']) ? nettoyer($_GET['filtre']) : '';
$where = '';
if (in_array($filtre, ['publie','en_attente','brouillon','refuse'])) { $where = "WHERE a.statut='$filtre'"; }
$req = mysqli_query($connexion, "SELECT a.*, u.nom, u.prenom, c.nom as cat FROM articles a JOIN utilisateurs u ON a.auteur_id=u.id JOIN categories c ON a.categorie_id=c.id $where ORDER BY a.date_creation DESC");
?>
<div class="admin-page-header">
    <h2>📝 Articles</h2>
    <a href="<?php echo SITE_URL; ?>/nouvel-article.php" class="btn-admin btn-valider" style="padding:10px 20px;">+ Nouvel article</a>
</div>
<div class="filtre-barre">
    <a href="articles.php" class="btn-admin <?php echo !$filtre?'btn-valider':'btn-voir'; ?>">Tous</a>
    <a href="articles.php?filtre=publie" class="btn-admin <?php echo $filtre=='publie'?'btn-valider':'btn-voir'; ?>">Publiés</a>
    <a href="articles.php?filtre=en_attente" class="btn-admin <?php echo $filtre=='en_attente'?'btn-suspendre':'btn-voir'; ?>">En attente</a>
    <a href="articles.php?filtre=brouillon" class="btn-admin <?php echo $filtre=='brouillon'?'btn-editer':'btn-voir'; ?>">Brouillons</a>
    <a href="articles.php?filtre=refuse" class="btn-admin <?php echo $filtre=='refuse'?'btn-refuser':'btn-voir'; ?>">Refusés</a>
</div>
<div class="admin-carte">
    <table class="admin-table">
        <thead><tr><th>Titre</th><th>Auteur</th><th>Catégorie</th><th>Statut</th><th>Vues</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($a = mysqli_fetch_assoc($req)): ?>
        <tr>
            <td><strong><?php echo htmlspecialchars(substr($a['titre'],0,45)).(strlen($a['titre'])>45?'...':''); ?></strong></td>
            <td><?php echo htmlspecialchars($a['prenom'].' '.$a['nom']); ?></td>
            <td><?php echo htmlspecialchars($a['cat']); ?></td>
            <td><span class="badge-statut badge-<?php echo $a['statut']; ?>"><?php $ls=['publie'=>'Publié','brouillon'=>'Brouillon','en_attente'=>'En attente','refuse'=>'Refusé']; echo $ls[$a['statut']]??$a['statut']; ?></span></td>
            <td>👁 <?php echo $a['vues']; ?></td>
            <td><?php echo date('d/m/Y', strtotime($a['date_creation'])); ?></td>
            <td style="white-space:nowrap;">
                <?php if ($a['statut']!='publie'): ?><a href="action-article.php?action=valider&id=<?php echo $a['id']; ?>&back=articles" class="btn-admin btn-valider">✅ Valider</a><?php endif; ?>
                <?php if ($a['statut']!='refuse'): ?><a href="action-article.php?action=refuser&id=<?php echo $a['id']; ?>&back=articles" class="btn-admin btn-refuser">❌ Refuser</a><?php endif; ?>
                <?php if ($a['statut']=='publie'): ?><a href="<?php echo SITE_URL; ?>/article.php?slug=<?php echo $a['slug']; ?>" target="_blank" class="btn-admin btn-voir">👁</a><?php endif; ?>
                <a href="<?php echo SITE_URL; ?>/modifier-article.php?id=<?php echo $a['id']; ?>" class="btn-admin btn-editer">✏</a>
                <a href="action-article.php?action=supprimer&id=<?php echo $a['id']; ?>&back=articles" class="btn-admin btn-supprimer" onclick="return confirm('Supprimer ?');">🗑</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__.'/includes/admin_footer.php'; ?>
