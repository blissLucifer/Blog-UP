<?php
$host = 'localhost'; $user = 'root'; $pass = ''; $dbname = 'blog_up';
$conn = mysqli_connect($host, $user, $pass);
if (!$conn) { die('<p style="color:red;font-family:Arial;padding:20px;">❌ MySQL non disponible. Vérifiez XAMPP.<br>'.mysqli_connect_error().'</p>'); }
$erreurs = []; $succes = [];

// Créer la base
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn, $dbname);
mysqli_set_charset($conn, 'utf8mb4');
$succes[] = "✅ Base de données '$dbname' prête.";

// Créer toutes les tables
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");
$drops = ['likes','commentaires','notifications','newsletter_abonnes','article_tags','tags','articles','categories','utilisateurs'];
foreach($drops as $t) mysqli_query($conn, "DROP TABLE IF EXISTS `$t`");

$tables = [
"CREATE TABLE `utilisateurs` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin','redacteur','lecteur') DEFAULT 'lecteur',
    type_compte ENUM('etudiant','enseignant','administration','autre') DEFAULT 'etudiant',
    statut ENUM('actif','suspendu') DEFAULT 'actif',
    bio TEXT DEFAULT NULL,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
)",
"CREATE TABLE `categories` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) DEFAULT NULL
)",
"CREATE TABLE `tags` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL UNIQUE,
    slug VARCHAR(80) NOT NULL UNIQUE
)",
"CREATE TABLE `articles` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    contenu TEXT NOT NULL,
    extrait VARCHAR(500) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    video_youtube VARCHAR(255) DEFAULT NULL,
    statut ENUM('brouillon','en_attente','publie','refuse') DEFAULT 'en_attente',
    vues INT DEFAULT 0,
    auteur_id INT NOT NULL,
    categorie_id INT NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
)",
"CREATE TABLE `article_tags` (
    article_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (article_id, tag_id),
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
)",
"CREATE TABLE `commentaires` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contenu TEXT NOT NULL,
    article_id INT NOT NULL,
    auteur_id INT NOT NULL,
    statut ENUM('en_attente','approuve','refuse') DEFAULT 'en_attente',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
)",
"CREATE TABLE `likes` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    date_like DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_like (article_id, utilisateur_id),
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
)",
"CREATE TABLE `newsletter_abonnes` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    nom VARCHAR(100) DEFAULT NULL,
    token_desinscription VARCHAR(64) DEFAULT NULL,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
)",
"CREATE TABLE `notifications` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    type ENUM('commentaire','validation','refus','like') NOT NULL,
    message TEXT NOT NULL,
    article_id INT DEFAULT NULL,
    lu TINYINT(1) DEFAULT 0,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
)"
];

foreach ($tables as $sql) {
    if (!mysqli_query($conn, $sql)) { $erreurs[] = "❌ ".mysqli_error($conn); }
}
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");
if (empty($erreurs)) $succes[] = "✅ Toutes les tables créées (utilisateurs, articles, tags, commentaires, likes, newsletter, notifications).";

// Données
$mdp = password_hash('Admin2024', PASSWORD_DEFAULT);
$mdp_s = mysqli_real_escape_string($conn, $mdp);

// Catégories
$cats = [['Actualités','actualites','Actualités de l\'université'],['Événements','evenements','Événements et manifestations'],['Recherche','recherche','Travaux et publications scientifiques'],['Vie étudiante','vie-etudiante','Vie sur le campus'],['Annonces','annonces','Annonces officielles']];
foreach($cats as $c) { $n=mysqli_real_escape_string($conn,$c[0]); $d=mysqli_real_escape_string($conn,$c[2]); mysqli_query($conn,"INSERT IGNORE INTO categories (nom,slug,description) VALUES ('$n','{$c[1]}','$d')"); }
$succes[] = "✅ Catégories insérées.";

// Tags
$tags_list = ['bénin','université','parakou','recherche','science','médecine','agriculture','informatique','sport','culture','événement','bourse','stage','concours','santé'];
foreach($tags_list as $t) { $ts=mysqli_real_escape_string($conn,$t); $sl=str_replace([' '],'-',$t); mysqli_query($conn,"INSERT IGNORE INTO tags (nom,slug) VALUES ('$ts','$sl')"); }
$succes[] = "✅ Tags insérés.";

// Utilisateurs
$users=[['Admin','Super','admin@univ-parakou.bj','admin','administration'],['Kossi','Adéola','akossi@univ-parakou.bj','redacteur','enseignant'],['Houngto','Emmanuel','ehoungto@univ-parakou.bj','redacteur','enseignant'],['Zinsou','Nadège','nzinsou@univ-parakou.bj','redacteur','enseignant'],['Adama','Soumanou','adama@univ-parakou.bj','redacteur','etudiant']];
foreach($users as $u){ $n=mysqli_real_escape_string($conn,$u[0]); $p=mysqli_real_escape_string($conn,$u[1]); $e=mysqli_real_escape_string($conn,$u[2]); mysqli_query($conn,"INSERT IGNORE INTO utilisateurs (nom,prenom,email,mot_de_passe,role,type_compte) VALUES ('$n','$p','$e','$mdp_s','{$u[3]}','{$u[4]}')"); }
$succes[] = "✅ Utilisateurs créés (mot de passe : Admin2024).";

// Articles avec images
$arts=[
['La rentrée universitaire : Conseils pour bien commencer l\'année','rentree-universitaire-conseils','<p>La rentrée universitaire est une période charnière pour tous les étudiants. Que vous soyez en première année ou en master, il est essentiel de bien s\'organiser dès les premiers jours.</p><p><strong>1. Organisez votre emploi du temps</strong> : Notez tous vos cours, examens et dates importantes dans un agenda.</p><p><strong>2. Prenez contact avec vos enseignants</strong> : Présentez-vous en début d\'année, cela montre votre motivation.</p><p><strong>3. Rejoignez des groupes d\'étude</strong> : Travailler en groupe améliore la compréhension des cours difficiles.</p><p><strong>4. Utilisez la bibliothèque universitaire</strong> : Une mine d\'or souvent sous-exploitée par les étudiants.</p>','Conseils pratiques pour bien commencer l\'année universitaire.','rentree.jpg',2,1,245],
['Méthodologie de la recherche scientifique pour les étudiants','methodologie-recherche-scientifique','<p>La recherche scientifique est au cœur de la mission universitaire. Maîtriser sa méthodologie est indispensable pour tout étudiant.</p><p><strong>Étape 1 : Définir sa problématique</strong> - Une bonne recherche commence par une question précise et délimitée. Évitez les sujets trop vastes.</p><p><strong>Étape 2 : Revue de littérature</strong> - Consultez les travaux existants pour situer votre recherche dans un contexte scientifique.</p><p><strong>Étape 3 : Choix de la méthode</strong> - Quantitative, qualitative ou mixte ? Votre choix dépend de votre question.</p><p><strong>Étape 4 : Collecte et analyse des données</strong> - Soyez rigoureux dans votre collecte et honnête dans votre analyse.</p>','Guide sur la méthodologie de recherche scientifique.','recherche.jpg',3,3,189],
['Conférence sur les innovations en médecine tropicale','conference-innovations-medecine-tropicale','<p>L\'Université de Parakou accueille une conférence internationale sur les innovations en médecine tropicale réunissant des chercheurs du monde entier.</p><p>Thématiques abordées :</p><p>- Nouvelles thérapies contre le paludisme</p><p>- Vaccins et maladies tropicales négligées</p><p>- Santé communautaire en Afrique subsaharienne</p><p>- Technologies médicales adaptées aux contextes locaux</p><p>Les inscriptions sont ouvertes à tous les étudiants en médecine et sciences de la santé.</p>','Conférence internationale sur les innovations en médecine tropicale.','medecine.jpg',2,2,312],
['Innovations en agriculture durable pour le Bénin','innovations-agriculture-durable-benin','<p>L\'agriculture constitue le pilier de l\'économie béninoise. L\'Université de Parakou s\'engage dans la recherche de solutions durables face aux défis climatiques.</p><p><strong>Culture hydroponique</strong> : Des tests sont en cours pour adapter cette technique aux conditions climatiques locales, permettant une production sans sol.</p><p><strong>Agroforesterie</strong> : L\'association d\'arbres et de cultures agricoles pour améliorer les rendements tout en préservant l\'environnement.</p><p><strong>Agriculture de précision</strong> : L\'utilisation de capteurs pour optimiser l\'irrigation et la fertilisation.</p>','Les chercheurs développent des solutions agricoles durables pour le Bénin.','agriculture.jpg',4,3,423],
['Retour sur la journée sportive inter-facultés 2024','journee-sportive-inter-facultes-2024','<p>La journée sportive inter-facultés 2024 a réuni plus de 500 étudiants de toutes les facultés dans un esprit de compétition saine et de fraternité.</p><p>Au programme : football, basketball, volleyball, athlétisme et arts martiaux.</p><p>Classement final :</p><p>🥇 1ère place : Faculté des Sciences</p><p>🥈 2ème place : Faculté de Médecine</p><p>🥉 3ème place : Faculté de Droit</p><p>Félicitations à tous les participants pour leur fair-play et leur engagement !</p>','La journée sportive a réuni 500 étudiants sur le campus.','sport.jpg',4,4,156],
['Conférence sur l\'intelligence artificielle et l\'avenir du travail','conference-intelligence-artificielle','<p>L\'intelligence artificielle transforme profondément notre monde. Le Pr. T. Dacuda a présenté les grandes tendances de l\'IA et leurs implications pour le marché du travail africain.</p><p>Points clés :</p><p>- L\'IA n\'est pas une menace mais une opportunité si on se forme correctement</p><p>- Les métiers créatifs et humains seront valorisés</p><p>- L\'Afrique peut devenir acteur majeur de l\'IA avec les bons investissements</p><p>Des ateliers pratiques de découverte de l\'IA sont prévus pour les étudiants.</p>','La conférence explore les opportunités de l\'IA pour les jeunes africains.','informatique.jpg',2,2,267],
['Journée portes ouvertes : Bienvenue à l\'Université de Parakou','journee-portes-ouvertes-2024','<p>L\'Université de Parakou ouvre ses portes aux lycéens et futurs étudiants le samedi 20 avril 2024.</p><p>Au programme :</p><p>- Visite guidée du campus et des laboratoires</p><p>- Présentation de toutes les facultés et filières</p><p>- Témoignages d\'étudiants et d\'anciens diplômés</p><p>- Rencontre avec les équipes pédagogiques</p><p>Entrée libre. Venez nombreux découvrir votre future université !</p>','Portes ouvertes à l\'Université de Parakou pour les futurs étudiants.','evenement.jpg',2,2,98],
['La vie associative sur le campus : s\'engager et s\'épanouir','vie-associative-campus','<p>La vie associative est une composante essentielle de l\'expérience universitaire. À l\'Université de Parakou, plus de 30 clubs et associations accueillent les étudiants.</p><p>Les associations culturelles organisent des événements tout au long de l\'année. Les clubs sportifs permettent de se dépenser et de créer des liens solides.</p><p>S\'engager dans une association, c\'est développer des compétences précieuses : leadership, travail en équipe, gestion de projets.</p>','Découvrez la richesse de la vie associative sur le campus universitaire.','vie_etudiante.jpg',4,4,134],
];

foreach($arts as $a){
    $t=mysqli_real_escape_string($conn,$a[0]);
    $sl=$a[1];
    $c=mysqli_real_escape_string($conn,$a[2]);
    $ex=mysqli_real_escape_string($conn,$a[3]);
    $img=$a[4];
    $au=$a[5]; $ca=$a[6]; $v=$a[7];
    mysqli_query($conn,"INSERT IGNORE INTO articles (titre,slug,contenu,extrait,image,statut,vues,auteur_id,categorie_id) VALUES ('$t','$sl','$c','$ex','$img','publie',$v,$au,$ca)");
}
$succes[] = "✅ ".count($arts)." articles de démonstration avec images insérés.";

// Tags pour les articles
$tag_assoc = [
    ['rentree-universitaire-conseils', ['université','bénin','parakou']],
    ['methodologie-recherche-scientifique', ['recherche','science']],
    ['conference-innovations-medecine-tropicale', ['médecine','santé','événement']],
    ['innovations-agriculture-durable-benin', ['agriculture','bénin','science']],
    ['journee-sportive-inter-facultes-2024', ['sport','événement','université']],
    ['conference-intelligence-artificielle', ['informatique','science','événement']],
    ['journee-portes-ouvertes-2024', ['université','événement','parakou']],
    ['vie-associative-campus', ['culture','université','vie-etudiante']],
];
foreach($tag_assoc as $ta){
    $req_a = mysqli_query($conn,"SELECT id FROM articles WHERE slug='{$ta[0]}'");
    if(mysqli_num_rows($req_a)>0){
        $art_row=mysqli_fetch_assoc($req_a);
        foreach($ta[1] as $tg){
            $req_t=mysqli_query($conn,"SELECT id FROM tags WHERE slug='$tg'");
            if(mysqli_num_rows($req_t)>0){
                $trow=mysqli_fetch_assoc($req_t);
                mysqli_query($conn,"INSERT IGNORE INTO article_tags (article_id,tag_id) VALUES ({$art_row['id']},{$trow['id']})");
            }
        }
    }
}
$succes[] = "✅ Tags associés aux articles.";

// Commentaires
$req_a1=mysqli_query($conn,"SELECT id FROM articles WHERE slug='rentree-universitaire-conseils'");
$req_a2=mysqli_query($conn,"SELECT id FROM articles WHERE slug='methodologie-recherche-scientifique'");
$req_a3=mysqli_query($conn,"SELECT id FROM articles WHERE slug='innovations-agriculture-durable-benin'");
if(mysqli_num_rows($req_a1)>0){
    $id1=mysqli_fetch_assoc($req_a1)['id'];
    mysqli_query($conn,"INSERT IGNORE INTO commentaires (contenu,article_id,auteur_id,statut) VALUES ('Excellent article ! Ces conseils sont vraiment utiles pour les nouveaux étudiants.',$id1,3,'approuve')");
    mysqli_query($conn,"INSERT IGNORE INTO commentaires (contenu,article_id,auteur_id,statut) VALUES ('Merci pour ces précieux conseils. J\'aurais aimé les avoir en première année !',$id1,4,'approuve')");
}
if(mysqli_num_rows($req_a2)>0){
    $id2=mysqli_fetch_assoc($req_a2)['id'];
    mysqli_query($conn,"INSERT IGNORE INTO commentaires (contenu,article_id,auteur_id,statut) VALUES ('Très bien structuré. La partie sur la revue de littérature est particulièrement claire.',$id2,2,'approuve')");
    mysqli_query($conn,"INSERT IGNORE INTO commentaires (contenu,article_id,auteur_id,statut) VALUES ('Cet article devrait être lu par tous les étudiants en master.',$id2,5,'approuve')");
}
if(mysqli_num_rows($req_a3)>0){
    $id3=mysqli_fetch_assoc($req_a3)['id'];
    mysqli_query($conn,"INSERT IGNORE INTO commentaires (contenu,article_id,auteur_id,statut) VALUES ('Bravo pour cette initiative ! L\'agriculture durable est l\'avenir du Bénin.',$id3,3,'approuve')");
}
$succes[] = "✅ Commentaires de démonstration insérés.";

// Abonnés newsletter test
mysqli_query($conn,"INSERT IGNORE INTO newsletter_abonnes (email,nom) VALUES ('test@univ-parakou.bj','Étudiant Test')");
$succes[] = "✅ Tables newsletter et notifications prêtes.";

// Dossier uploads
$upload_dir = __DIR__ . '/uploads/articles/';
if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
$succes[] = "✅ Dossier uploads/articles/ vérifié.";

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Blog UP</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:Arial,sans-serif;background:#f0f2f5;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .box{background:white;border-radius:12px;padding:40px;max-width:680px;width:100%;box-shadow:0 4px 20px rgba(0,0,0,.1)}
        .logo-cercle{width:70px;height:70px;background:#1a4731;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:1.4rem;font-weight:bold;margin:0 auto 12px;border:3px solid #f0a500}
        h1{color:#1a4731;text-align:center;font-size:1.4rem;margin-bottom:5px}
        .sub{text-align:center;color:#777;font-size:.9rem;margin-bottom:30px}
        h2{color:#1a4731;margin-bottom:15px;font-size:1.05rem;border-bottom:2px solid #1a4731;padding-bottom:8px}
        .msg{padding:10px 15px;border-radius:6px;margin-bottom:8px;font-size:.88rem}
        .ok{background:#d4edda;color:#155724;border-left:4px solid #28a745}
        .err{background:#f8d7da;color:#721c24;border-left:4px solid #dc3545}
        .comptes{background:#f8f9fa;border:1px solid #dee2e6;border-radius:8px;padding:20px;margin:20px 0}
        .comptes h3{color:#1a4731;margin-bottom:12px}
        .ligne{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #eee;font-size:.88rem}
        .ligne:last-child{border-bottom:none}
        .val{font-weight:bold;color:#1a4731}
        .btn{display:block;text-align:center;padding:15px;border-radius:8px;text-decoration:none;font-weight:bold;margin-top:12px;font-size:1rem;transition:opacity .2s}
        .btn:hover{opacity:.85}
        .btn-green{background:#1a4731;color:white}
        .btn-gold{background:#f0a500;color:#333}
        .warn{background:#fff3cd;border:1px solid #ffc107;border-radius:6px;padding:12px 15px;margin-top:15px;font-size:.83rem;color:#856404}
    </style>
</head>
<body>
<div class="box">
    <div class="logo-cercle">UP</div>
    <h1>Blog Université de Parakou</h1>
    <p class="sub">Installation automatique de la base de données</p>
    <?php if(!empty($erreurs)): ?>
    <h2>❌ Erreurs</h2>
    <?php foreach($erreurs as $e): ?><div class="msg err"><?php echo $e;?></div><?php endforeach; ?>
    <?php endif; ?>
    <h2>📋 Rapport d'installation</h2>
    <?php foreach($succes as $s): ?><div class="msg ok"><?php echo $s;?></div><?php endforeach; ?>
    <?php if(empty($erreurs)): ?>
    <div class="comptes">
        <h3>🔐 Comptes créés</h3>
        <div class="ligne"><span>Admin</span><span class="val">admin@univ-parakou.bj</span></div>
        <div class="ligne"><span>Enseignant 1</span><span class="val">akossi@univ-parakou.bj</span></div>
        <div class="ligne"><span>Enseignant 2</span><span class="val">ehoungto@univ-parakou.bj</span></div>
        <div class="ligne"><span>Étudiant</span><span class="val">adama@univ-parakou.bj</span></div>
        <div class="ligne"><span style="font-weight:bold;">Mot de passe (tous)</span><span class="val" style="font-size:1.1rem;color:#1a4731;">Admin2024</span></div>
    </div>
    <div class="warn">⚠️ Supprimez ce fichier <code>install.php</code> après installation pour la sécurité.</div>
    <a href="index.php" class="btn btn-green">🌐 Aller sur le Blog →</a>
    <a href="admin/index.php" class="btn btn-gold">⚙️ Dashboard Admin</a>
    <?php else: ?>
    <div class="warn">⚠️ Vérifiez que XAMPP est démarré (Apache + MySQL en vert).</div>
    <?php endif; ?>
</div>
</body>
</html>
