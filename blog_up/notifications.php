<?php
require_once 'config.php';
if (!estConnecte()) { rediriger(SITE_URL.'/connexion.php'); }
$titre_page = 'Mes notifications';
$uid = $_SESSION['utilisateur_id'];

// Marquer toutes les notifications comme lues
mysqli_query($connexion, "UPDATE notifications SET lu=1 WHERE utilisateur_id=$uid");

// Récupérer toutes les notifications
$req_notifs = mysqli_query($connexion, "SELECT * FROM notifications WHERE utilisateur_id=$uid ORDER BY date_creation DESC LIMIT 50");

include 'includes/header.php';
?>
<div class="container" style="padding:40px 20px;">
    <div style="max-width:700px;margin:0 auto;">
        <h2 style="color:var(--vert-fonce);margin-bottom:25px;">🔔 Mes notifications</h2>

        <?php if (mysqli_num_rows($req_notifs) == 0): ?>
        <div style="background:white;border-radius:10px;padding:40px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06);">
            <p style="color:#999;font-family:Arial,sans-serif;font-size:1rem;">Vous n'avez aucune notification pour le moment.</p>
        </div>
        <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:12px;">
            <?php
            $icons = ['validation'=>'✅','refus'=>'❌','commentaire'=>'💬','like'=>'❤'];
            while ($n = mysqli_fetch_assoc($req_notifs)):
            ?>
            <div style="background:white;border-radius:8px;padding:18px 20px;box-shadow:0 1px 4px rgba(0,0,0,.07);display:flex;align-items:flex-start;gap:15px;">
                <span style="font-size:1.5rem;flex-shrink:0;"><?php echo $icons[$n['type']] ?? '🔔'; ?></span>
                <div style="flex:1;">
                    <p style="font-family:Arial,sans-serif;font-size:0.92rem;color:#333;margin-bottom:5px;"><?php echo htmlspecialchars($n['message']); ?></p>
                    <span style="font-size:0.78rem;color:#aaa;font-family:Arial,sans-serif;"><?php echo date('d M Y à H:i', strtotime($n['date_creation'])); ?></span>
                    <?php if ($n['article_id']): ?>
                    <?php
                    $req_a = mysqli_query($connexion, "SELECT slug FROM articles WHERE id=".(int)$n['article_id']);
                    $art_row = mysqli_fetch_assoc($req_a);
                    if ($art_row): ?>
                    <a href="<?php echo SITE_URL; ?>/article.php?slug=<?php echo $art_row['slug']; ?>" style="display:inline-block;margin-left:10px;color:var(--vert-fonce);font-size:0.8rem;font-family:Arial,sans-serif;">→ Voir l'article</a>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
