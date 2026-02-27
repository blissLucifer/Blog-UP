<?php
$titre_admin = 'Gestion des utilisateurs';
require_once __DIR__ . '/includes/admin_header.php';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $uid_a = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($uid_a != $_SESSION['utilisateur_id']) {
        if ($action == 'suspendre')  mysqli_query($connexion,"UPDATE utilisateurs SET statut='suspendu' WHERE id=$uid_a");
        elseif ($action == 'activer') mysqli_query($connexion,"UPDATE utilisateurs SET statut='actif' WHERE id=$uid_a");
        elseif ($action == 'admin')   mysqli_query($connexion,"UPDATE utilisateurs SET role='admin' WHERE id=$uid_a");
        elseif ($action == 'redacteur') mysqli_query($connexion,"UPDATE utilisateurs SET role='redacteur' WHERE id=$uid_a");
        elseif ($action == 'lecteur') mysqli_query($connexion,"UPDATE utilisateurs SET role='lecteur' WHERE id=$uid_a");
        elseif ($action == 'supprimer') mysqli_query($connexion,"DELETE FROM utilisateurs WHERE id=$uid_a");
    }
    rediriger(SITE_URL.'/admin/utilisateurs.php');
}

$req = mysqli_query($connexion,"SELECT u.*,(SELECT COUNT(*) FROM articles WHERE auteur_id=u.id) as nb_art, (SELECT COUNT(*) FROM articles WHERE auteur_id=u.id AND statut='publie') as nb_publie FROM utilisateurs u ORDER BY u.date_inscription DESC");
$total = mysqli_num_rows($req);
?>
<div class="admin-page-header">
    <h2>👥 Utilisateurs <span style="font-size:1rem;color:#777;font-weight:normal;">(<?php echo $total; ?>)</span></h2>
</div>
<div class="admin-carte">
    <table class="admin-table">
        <thead><tr><th>Nom</th><th>Email</th><th>Type</th><th>Rôle</th><th>Statut</th><th>Articles</th><th>Inscription</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($u = mysqli_fetch_assoc($req)): ?>
        <tr>
            <td><strong><?php echo htmlspecialchars($u['prenom'].' '.$u['nom']); ?></strong></td>
            <td style="font-size:0.82rem;"><?php echo htmlspecialchars($u['email']); ?></td>
            <td>
                <?php $tys=['etudiant'=>'🎓 Étudiant','enseignant'=>'👨‍🏫 Enseignant','administration'=>'🏛️ Admin.','autre'=>'👤 Autre'];
                echo $tys[$u['type_compte']] ?? '👤'; ?>
            </td>
            <td><span class="badge-statut badge-<?php echo $u['role']; ?>"><?php $rls=['admin'=>'Admin','redacteur'=>'Rédacteur','lecteur'=>'Lecteur']; echo $rls[$u['role']]??$u['role']; ?></span></td>
            <td><span class="badge-statut badge-<?php echo $u['statut']; ?>"><?php echo $u['statut']=='actif'?'Actif':'Suspendu'; ?></span></td>
            <td style="text-align:center;"><?php echo $u['nb_publie']; ?>/<?php echo $u['nb_art']; ?></td>
            <td><?php echo date('d/m/Y',strtotime($u['date_inscription'])); ?></td>
            <td style="white-space:nowrap;">
                <?php if ($u['id'] != $_SESSION['utilisateur_id']): ?>
                    <?php if ($u['role']!='admin'): ?><a href="utilisateurs.php?action=admin&id=<?php echo $u['id'];?>" class="btn-admin btn-editer">👑 Admin</a><?php endif; ?>
                    <?php if ($u['role']!='redacteur'): ?><a href="utilisateurs.php?action=redacteur&id=<?php echo $u['id'];?>" class="btn-admin btn-valider">✍</a><?php endif; ?>
                    <?php if ($u['role']!='lecteur'): ?><a href="utilisateurs.php?action=lecteur&id=<?php echo $u['id'];?>" class="btn-admin btn-voir">📖</a><?php endif; ?>
                    <?php if ($u['statut']=='actif'): ?>
                    <a href="utilisateurs.php?action=suspendre&id=<?php echo $u['id'];?>" class="btn-admin btn-suspendre">🚫</a>
                    <?php else: ?>
                    <a href="utilisateurs.php?action=activer&id=<?php echo $u['id'];?>" class="btn-admin btn-valider">✅</a>
                    <?php endif; ?>
                    <a href="utilisateurs.php?action=supprimer&id=<?php echo $u['id'];?>" class="btn-admin btn-supprimer" onclick="return confirm('Supprimer cet utilisateur et tous ses articles ?');">🗑</a>
                <?php else: ?><span style="color:#aaa;font-size:0.78rem;">(vous)</span><?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
