<?php
require_once 'config.php';
$titre_page = 'Newsletter';
$erreur = ''; $succes = '';

if (isset($_POST['sinscrire_newsletter'])) {
    $email = trim($_POST['email']);
    $nom   = mysqli_real_escape_string($connexion, trim($_POST['nom'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse email invalide.';
    } else {
        $email_s = mysqli_real_escape_string($connexion, $email);
        $check = mysqli_query($connexion, "SELECT id FROM newsletter_abonnes WHERE email='$email_s'");
        if (mysqli_num_rows($check) > 0) {
            $erreur = 'Cette adresse email est déjà abonnée à la newsletter.';
        } else {
            $token = bin2hex(random_bytes(32));
            mysqli_query($connexion, "INSERT INTO newsletter_abonnes (email, nom, token_desinscription) VALUES ('$email_s', '$nom', '$token')");
            $succes = 'Abonnement confirmé ! Vous recevrez les prochains articles par email.';
        }
    }
}

if (isset($_GET['desinscrire']) && !empty($_GET['token'])) {
    $token_s = mysqli_real_escape_string($connexion, $_GET['token']);
    $r = mysqli_query($connexion, "SELECT id FROM newsletter_abonnes WHERE token_desinscription='$token_s'");
    if (mysqli_num_rows($r) > 0) {
        mysqli_query($connexion, "DELETE FROM newsletter_abonnes WHERE token_desinscription='$token_s'");
        $succes = 'Vous avez été désabonné(e) avec succès.';
    } else {
        $erreur = 'Lien de désinscription invalide ou expiré.';
    }
}

include 'includes/header.php';
?>
<div class="container" style="padding:40px 20px;">
    <div class="form-container" style="max-width:560px;">
        <h2>📧 Newsletter</h2>
        <p class="sous-titre">Recevez les derniers articles du blog universitaire directement dans votre boîte mail.</p>

        <?php if ($erreur): ?><div class="alerte alerte-erreur"><?php echo htmlspecialchars($erreur); ?></div><?php endif; ?>
        <?php if ($succes): ?>
            <div class="alerte alerte-succes"><?php echo htmlspecialchars($succes); ?></div>
            <p style="text-align:center;margin-top:15px;font-family:Arial,sans-serif;"><a href="index.php" style="color:var(--vert-fonce);">← Retour au blog</a></p>
        <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>Votre prénom / nom (optionnel)</label>
                <input type="text" name="nom" placeholder="Ex: Kofi Mensah" value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Adresse email *</label>
                <input type="email" name="email" placeholder="votre@email.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <button type="submit" name="sinscrire_newsletter" class="btn-submit">📧 S'abonner gratuitement</button>
        </form>
        <p style="text-align:center;margin-top:15px;font-family:Arial,sans-serif;font-size:0.82rem;color:#999;">
            Vous pouvez vous désabonner à tout moment. Aucun spam.
        </p>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
