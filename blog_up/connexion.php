<?php
require_once 'config.php';
if (estConnecte()) { rediriger(SITE_URL.'/index.php'); }
$titre_page = 'Connexion';
$erreur = '';

if (isset($_POST['se_connecter'])) {
    // Email brut, pas de nettoyer() pour éviter toute transformation
    $email = trim($_POST['email']);
    $mdp   = $_POST['mot_de_passe'];

    if (empty($email) || empty($mdp)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        $email_s = mysqli_real_escape_string($connexion, $email);
        $req = mysqli_query($connexion, "SELECT * FROM utilisateurs WHERE email='$email_s' AND statut='actif'");

        if (!$req || mysqli_num_rows($req) == 0) {
            $erreur = 'Email introuvable ou compte suspendu.';
        } else {
            $user = mysqli_fetch_assoc($req);
            if (password_verify($mdp, $user['mot_de_passe'])) {
                // Connexion réussie
                $_SESSION['utilisateur_id'] = $user['id'];
                $_SESSION['nom']            = $user['nom'];
                $_SESSION['prenom']         = $user['prenom'];
                $_SESSION['role']           = $user['role'];
                $_SESSION['email']          = $user['email'];

                if ($user['role'] == 'admin') {
                    rediriger(SITE_URL . '/admin/index.php');
                } else {
                    rediriger(SITE_URL . '/index.php');
                }
            } else {
                $erreur = 'Mot de passe incorrect.';
            }
        }
    }
}
include 'includes/header.php';
?>
<div class="container" style="padding-top:40px;padding-bottom:40px;">
    <div class="form-container">
        <h2>Connexion</h2>
        <p class="sous-titre">Accédez à votre espace blog universitaire</p>

        <?php if ($erreur): ?>
            <div class="alerte alerte-erreur"><?php echo htmlspecialchars($erreur); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Adresse email</label>
                <input type="email" name="email" placeholder="votre@email.com" required
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" placeholder="Votre mot de passe" required>
            </div>
            <button type="submit" name="se_connecter" class="btn-submit">🔐 Se connecter</button>
        </form>

        <div class="form-lien">Pas encore de compte ? <a href="inscription.php">S'inscrire ici</a></div>
        <div class="form-lien" style="margin-top:10px;font-size:0.8rem;color:#888;">
            Compte admin : admin@univ-parakou.bj / Admin2024
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
