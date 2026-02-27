<?php
require_once __DIR__ . '/../config.php';
if (!estAdmin()) { rediriger(SITE_URL.'/connexion.php'); }
$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$back = isset($_GET['back']) ? nettoyer($_GET['back']) : 'index';
if (!in_array($back, ['index','articles'])) $back = 'index';
if ($id > 0) {
    // Récupérer l'article pour notifier l'auteur
    $req_art = mysqli_query($connexion, "SELECT titre, auteur_id FROM articles WHERE id=$id");
    $art_data = mysqli_fetch_assoc($req_art);

    if ($action == 'valider') {
        mysqli_query($connexion, "UPDATE articles SET statut='publie' WHERE id=$id");
        if ($art_data) {
            $msg = "Votre article a été publié : " . mysqli_real_escape_string($connexion, $art_data['titre']);
            mysqli_query($connexion, "INSERT INTO notifications (utilisateur_id, type, message, article_id) VALUES ({$art_data['auteur_id']}, 'validation', '$msg', $id)");
        }
    } elseif ($action == 'refuser') {
        mysqli_query($connexion, "UPDATE articles SET statut='refuse' WHERE id=$id");
        if ($art_data) {
            $msg = "Votre article a été refusé : " . mysqli_real_escape_string($connexion, $art_data['titre']);
            mysqli_query($connexion, "INSERT INTO notifications (utilisateur_id, type, message, article_id) VALUES ({$art_data['auteur_id']}, 'refus', '$msg', $id)");
        }
    } elseif ($action == 'supprimer') {
        $req = mysqli_query($connexion, "SELECT image FROM articles WHERE id=$id");
        $art = mysqli_fetch_assoc($req);
        if ($art && $art['image']) { @unlink(__DIR__ . '/../uploads/articles/' . $art['image']); }
        mysqli_query($connexion, "DELETE FROM articles WHERE id=$id");
    }
}
rediriger(SITE_URL . '/admin/' . $back . '.php');
