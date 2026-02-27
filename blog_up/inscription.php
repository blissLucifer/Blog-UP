<?php
require_once 'config.php';
if (estConnecte()) { rediriger(SITE_URL.'/index.php'); }
$titre_page = 'Inscription';
$erreur = ''; $succes = '';

if (isset($_POST['sinscrire'])) {
    // Récupération brute SANS nettoyer() pour éviter corruption
    $nom         = trim($_POST['nom']);
    $prenom      = trim($_POST['prenom']);
    $email       = trim($_POST['email']);
    $mdp         = $_POST['mot_de_passe'];
    $mdp2        = $_POST['confirmer_mdp'];
    $type_compte = trim($_POST['type_compte']);
    $role_choisi = trim($_POST['role_choisi']);

    $types_ok = ['etudiant','enseignant','administration','autre'];
    $roles_ok = ['redacteur','lecteur'];
    if (!in_array($type_compte, $types_ok)) $type_compte = 'etudiant';
    if (!in_array($role_choisi, $roles_ok))  $role_choisi = 'redacteur';

    // Validations
    if (strlen($nom) < 2 || strlen($prenom) < 2) {
        $erreur = 'Nom et prénom requis (minimum 2 caractères).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse email invalide.';
    } elseif (strlen($mdp) < 6) {
        $erreur = 'Mot de passe trop court (minimum 6 caractères).';
    } elseif ($mdp !== $mdp2) {
        $erreur = 'Les deux mots de passe ne correspondent pas.';
    } else {
        // Echappement SQL UNIQUEMENT pour les requêtes
        $nom_s         = mysqli_real_escape_string($connexion, $nom);
        $prenom_s      = mysqli_real_escape_string($connexion, $prenom);
        $email_s       = mysqli_real_escape_string($connexion, $email);
        $type_compte_s = mysqli_real_escape_string($connexion, $type_compte);
        $role_s        = mysqli_real_escape_string($connexion, $role_choisi);

        $check = mysqli_query($connexion, "SELECT id FROM utilisateurs WHERE email='$email_s'");
        if (mysqli_num_rows($check) > 0) {
            $erreur = 'Cette adresse email est déjà utilisée.';
        } else {
            $hash   = password_hash($mdp, PASSWORD_DEFAULT);
            $hash_s = mysqli_real_escape_string($connexion, $hash);
            $ok = mysqli_query($connexion, "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, type_compte) VALUES ('$nom_s','$prenom_s','$email_s','$hash_s','$role_s','$type_compte_s')");
            if ($ok) {
                $succes = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
            } else {
                $erreur = 'Erreur lors de la création du compte : ' . mysqli_error($connexion);
            }
        }
    }
}
include 'includes/header.php';
?>
<div class="container" style="padding:40px 20px;">
    <div class="form-container" style="max-width:680px;">
        <h2>Créer un compte</h2>
        <p class="sous-titre">Rejoignez la communauté académique de l'Université de Parakou</p>

        <?php if ($erreur): ?>
            <div class="alerte alerte-erreur"><?php echo htmlspecialchars($erreur); ?></div>
        <?php endif; ?>

        <?php if ($succes): ?>
            <div class="alerte alerte-succes">
                <?php echo htmlspecialchars($succes); ?>
                <a href="connexion.php" style="font-weight:bold;">→ Se connecter</a>
            </div>
        <?php else: ?>

        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" placeholder="Votre nom de famille" required
                        value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" placeholder="Votre prénom" required
                        value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Adresse email *</label>
                <input type="email" name="email" placeholder="votre@email.com" required
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Vous êtes *</label>
                    <select name="type_compte" required>
                        <option value="etudiant"       <?php echo (!isset($_POST['type_compte']) || $_POST['type_compte']=='etudiant')       ? 'selected' : ''; ?>>🎓 Étudiant</option>
                        <option value="enseignant"     <?php echo (isset($_POST['type_compte']) && $_POST['type_compte']=='enseignant')     ? 'selected' : ''; ?>>👨‍🏫 Enseignant / Chercheur</option>
                        <option value="administration" <?php echo (isset($_POST['type_compte']) && $_POST['type_compte']=='administration') ? 'selected' : ''; ?>>🏛️ Administration</option>
                        <option value="autre"          <?php echo (isset($_POST['type_compte']) && $_POST['type_compte']=='autre')          ? 'selected' : ''; ?>>👤 Autre</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Je veux *</label>
                    <select name="role_choisi" required>
                        <option value="redacteur" <?php echo (!isset($_POST['role_choisi']) || $_POST['role_choisi']=='redacteur') ? 'selected' : ''; ?>>✍️ Publier des articles</option>
                        <option value="lecteur"   <?php echo (isset($_POST['role_choisi']) && $_POST['role_choisi']=='lecteur')   ? 'selected' : ''; ?>>📖 Lire les articles seulement</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Mot de passe *</label>
                    <input type="password" name="mot_de_passe" placeholder="Minimum 6 caractères" required>
                </div>
                <div class="form-group">
                    <label>Confirmer le mot de passe *</label>
                    <input type="password" name="confirmer_mdp" placeholder="Répéter le mot de passe" required>
                </div>
            </div>

            <button type="submit" name="sinscrire" class="btn-submit">✅ Créer mon compte</button>
        </form>
        <?php endif; ?>

        <div class="form-lien">Déjà inscrit ? <a href="connexion.php">Se connecter ici</a></div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
