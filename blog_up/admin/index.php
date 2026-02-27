<?php
$titre_admin = "Vue d'ensemble";
require_once __DIR__ . '/includes/admin_header.php';

$nb_articles   = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT COUNT(*) as n FROM articles"))['n'];
$nb_publies    = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT COUNT(*) as n FROM articles WHERE statut='publie'"))['n'];
$nb_attente    = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT COUNT(*) as n FROM articles WHERE statut='en_attente'"))['n'];
$nb_users      = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT COUNT(*) as n FROM utilisateurs"))['n'];
$nb_comments   = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT COUNT(*) as n FROM commentaires WHERE statut='approuve'"))['n'];
$nb_likes      = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT COUNT(*) as n FROM likes"))['n'];
$total_vues    = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT COALESCE(SUM(vues),0) as t FROM articles WHERE statut='publie'"))['t'];
$nb_newsletter = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT COUNT(*) as n FROM newsletter_abonnes"))['n'];

$req_attente = mysqli_query($connexion,"SELECT a.id,a.titre,a.date_creation,u.nom,u.prenom FROM articles a JOIN utilisateurs u ON a.auteur_id=u.id WHERE a.statut='en_attente' ORDER BY a.date_creation ASC LIMIT 6");
$req_recent  = mysqli_query($connexion,"SELECT a.titre,a.slug,a.statut,a.vues,a.date_creation,u.nom,u.prenom,c.nom as cat FROM articles a JOIN utilisateurs u ON a.auteur_id=u.id JOIN categories c ON a.categorie_id=c.id ORDER BY a.date_creation DESC LIMIT 8");
$req_top     = mysqli_query($connexion,"SELECT a.titre,a.slug,a.vues,c.nom as cat FROM articles a JOIN categories c ON a.categorie_id=c.id WHERE a.statut='publie' ORDER BY a.vues DESC LIMIT 5");
$req_auteurs = mysqli_query($connexion,"SELECT u.nom,u.prenom,u.type_compte,COUNT(a.id) as nb_art,COALESCE(SUM(a.vues),0) as total_vues FROM utilisateurs u LEFT JOIN articles a ON a.auteur_id=u.id AND a.statut='publie' WHERE u.role='redacteur' OR u.role='admin' GROUP BY u.id ORDER BY nb_art DESC LIMIT 6");
?>

<!-- STATS PRINCIPALES -->
<div class="stats-grille">
    <div class="stat-carte vert"><div class="stat-info"><h3><?php echo $nb_publies;?></h3><p>Articles publiés</p></div><div class="stat-icone">✅</div></div>
    <div class="stat-carte orange"><div class="stat-info"><h3><?php echo $nb_attente;?></h3><p>En attente</p></div><div class="stat-icone">⏳</div></div>
    <div class="stat-carte bleu"><div class="stat-info"><h3><?php echo $nb_users;?></h3><p>Utilisateurs</p></div><div class="stat-icone">👥</div></div>
    <div class="stat-carte rouge"><div class="stat-info"><h3><?php echo $nb_comments;?></h3><p>Commentaires</p></div><div class="stat-icone">💬</div></div>
</div>
<div class="stats-grille" style="margin-bottom:30px;">
    <div class="stat-carte vert"><div class="stat-info"><h3><?php echo number_format($total_vues);?></h3><p>Total vues</p></div><div class="stat-icone">👁</div></div>
    <div class="stat-carte bleu"><div class="stat-info"><h3><?php echo $nb_likes;?></h3><p>Likes</p></div><div class="stat-icone">❤</div></div>
    <div class="stat-carte orange"><div class="stat-info"><h3><?php echo $nb_newsletter;?></h3><p>Abonnés newsletter</p></div><div class="stat-icone">📧</div></div>
    <div class="stat-carte rouge"><div class="stat-info"><h3><?php echo $nb_articles;?></h3><p>Total articles</p></div><div class="stat-icone">📝</div></div>
</div>

<div class="admin-grille-2">
    <!-- Articles en attente -->
    <div class="admin-carte">
        <div class="admin-carte-header">
            <h3>🔔 En attente de validation</h3>
            <a href="articles.php?filtre=en_attente" class="btn-admin btn-voir">Tous</a>
        </div>
        <div class="admin-carte-body">
            <?php if (mysqli_num_rows($req_attente) > 0): ?>
            <table class="admin-table">
                <thead><tr><th>Titre</th><th>Auteur</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                <?php while ($a = mysqli_fetch_assoc($req_attente)): ?>
                <tr>
                    <td><?php echo htmlspecialchars(substr($a['titre'],0,30)).'...'; ?></td>
                    <td><?php echo htmlspecialchars($a['prenom'].' '.$a['nom']); ?></td>
                    <td><?php echo date('d/m',strtotime($a['date_creation'])); ?></td>
                    <td>
                        <a href="action-article.php?action=valider&id=<?php echo $a['id']; ?>&back=index" class="btn-admin btn-valider">✅</a>
                        <a href="action-article.php?action=refuser&id=<?php echo $a['id']; ?>&back=index" class="btn-admin btn-refuser">❌</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?><p style="padding:20px;color:#777;font-family:Arial,sans-serif;">✅ Aucun article en attente.</p><?php endif; ?>
        </div>
    </div>

    <!-- Articles les plus lus -->
    <div class="admin-carte">
        <div class="admin-carte-header"><h3>🔥 Articles les plus lus</h3></div>
        <div class="admin-carte-body">
            <table class="admin-table">
                <thead><tr><th>Titre</th><th>Catégorie</th><th>Vues</th></tr></thead>
                <tbody>
                <?php while ($a = mysqli_fetch_assoc($req_top)): ?>
                <tr>
                    <td><a href="<?php echo SITE_URL;?>/article.php?slug=<?php echo $a['slug'];?>" target="_blank" style="color:var(--vert-fonce);"><?php echo htmlspecialchars(substr($a['titre'],0,35)).'...'; ?></a></td>
                    <td><?php echo htmlspecialchars($a['cat']); ?></td>
                    <td><strong>👁 <?php echo $a['vues']; ?></strong></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Activité des auteurs + Articles récents -->
<div class="admin-grille-2">
    <div class="admin-carte">
        <div class="admin-carte-header"><h3>✍ Activité des auteurs</h3></div>
        <div class="admin-carte-body">
            <table class="admin-table">
                <thead><tr><th>Auteur</th><th>Type</th><th>Articles</th><th>Vues</th></tr></thead>
                <tbody>
                <?php while ($u = mysqli_fetch_assoc($req_auteurs)): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($u['prenom'].' '.$u['nom']); ?></strong></td>
                    <td><?php $tys=['etudiant'=>'🎓','enseignant'=>'👨‍🏫','administration'=>'🏛️','autre'=>'👤']; echo $tys[$u['type_compte']]??'👤'; ?></td>
                    <td><?php echo $u['nb_art']; ?> articles</td>
                    <td>👁 <?php echo number_format($u['total_vues']); ?></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-carte">
        <div class="admin-carte-header"><h3>📝 Articles récents</h3><a href="articles.php" class="btn-admin btn-voir">Tous</a></div>
        <div class="admin-carte-body">
            <table class="admin-table">
                <thead><tr><th>Titre</th><th>Statut</th><th>Vues</th></tr></thead>
                <tbody>
                <?php while ($a = mysqli_fetch_assoc($req_recent)): ?>
                <tr>
                    <td><?php echo htmlspecialchars(substr($a['titre'],0,32)).'...'; ?></td>
                    <td><span class="badge-statut badge-<?php echo $a['statut'];?>"><?php $ls=['publie'=>'Publié','brouillon'=>'Brouillon','en_attente'=>'En att.','refuse'=>'Refusé']; echo $ls[$a['statut']]??$a['statut']; ?></span></td>
                    <td>👁 <?php echo $a['vues']; ?></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Newsletter admin -->
<div class="admin-carte" style="margin-top:20px;">
    <div class="admin-carte-header"><h3>📧 Abonnés Newsletter</h3></div>
    <div class="admin-carte-body">
        <?php
        $req_nl = mysqli_query($connexion, "SELECT * FROM newsletter_abonnes ORDER BY date_inscription DESC LIMIT 10");
        if (mysqli_num_rows($req_nl) > 0):
        ?>
        <table class="admin-table">
            <thead><tr><th>Email</th><th>Nom</th><th>Date</th></tr></thead>
            <tbody>
            <?php while ($nl = mysqli_fetch_assoc($req_nl)): ?>
            <tr>
                <td><?php echo htmlspecialchars($nl['email']); ?></td>
                <td><?php echo htmlspecialchars($nl['nom'] ?? '—'); ?></td>
                <td><?php echo date('d/m/Y', strtotime($nl['date_inscription'])); ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?><p style="padding:20px;color:#777;font-family:Arial,sans-serif;">Aucun abonné pour le moment.</p><?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
