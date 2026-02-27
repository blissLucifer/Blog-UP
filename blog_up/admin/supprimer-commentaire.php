<?php
require_once __DIR__.'/../config.php';
if (!estAdmin()) { rediriger(SITE_URL.'/connexion.php'); }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article_slug = isset($_GET['article']) ? nettoyer($_GET['article']) : '';
if ($id > 0) { mysqli_query($connexion, "DELETE FROM commentaires WHERE id=$id"); }
if ($article_slug) { rediriger(SITE_URL.'/article.php?slug='.$article_slug); }
else { rediriger(SITE_URL.'/admin/commentaires.php'); }
