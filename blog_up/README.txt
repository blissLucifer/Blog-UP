============================================================
  BLOG UNIVERSITÉ DE PARAKOU — Guide d'installation
============================================================

INSTALLATION EN 3 ÉTAPES
--------------------------
1. Copiez le dossier "blog_up_final" dans C:\xampp\htdocs\
   et renommez-le en "blog_up"

2. Démarrez XAMPP : Apache (vert) + MySQL (vert)

3. Ouvrez : http://localhost/blog_up/install.php
   → L'installation est automatique (base de données + données)

C'EST TOUT ! Accédez ensuite à http://localhost/blog_up/

COMPTES CRÉÉS PAR DÉFAUT
--------------------------
| Rôle            | Email                       | Mot de passe |
|-----------------|-----------------------------| -------------|
| Administrateur  | admin@univ-parakou.bj       | Admin2024    |
| Enseignant 1    | akossi@univ-parakou.bj      | Admin2024    |
| Enseignant 2    | ehoungto@univ-parakou.bj    | Admin2024    |
| Enseignant 3    | nzinsou@univ-parakou.bj     | Admin2024    |
| Étudiant        | adama@univ-parakou.bj       | Admin2024    |

FONCTIONNALITÉS INCLUSES
--------------------------
✅ Gestion des utilisateurs (étudiant/enseignant/administration)
✅ Connexion / Déconnexion sécurisées
✅ Rôles : Admin, Rédacteur, Lecteur
✅ Modification de profil (nom, bio, type de compte, mot de passe)
✅ Création / Modification / Suppression d'articles
✅ Upload d'image principale + vidéo YouTube intégrée
✅ Système de tags avec filtrage
✅ Catégories (5 par défaut)
✅ Liste paginée avec filtre par catégorie
✅ Page détail article
✅ Recherche (titre, contenu, catégorie, tags)
✅ Commentaires avec modération (en attente → admin approuve)
✅ Likes avec notifications à l'auteur
✅ Tableau de bord admin complet
✅ Statistiques (vues, likes, articles populaires, activité auteurs)
✅ Newsletter avec page d'abonnement
✅ Notifications (cloche dans le header)
✅ Partage Facebook, WhatsApp, LinkedIn
✅ 8 images de démonstration dans uploads/articles/

SÉCURITÉ (après validation)
-----------------------------
- Supprimez install.php après l'installation
- Changez les mots de passe des comptes par défaut

STRUCTURE DES FICHIERS
-----------------------
blog_up/
├── install.php          ← Lancez EN PREMIER
├── config.php           ← Configuration BDD
├── index.php            ← Accueil
├── article.php          ← Détail article
├── categorie.php        ← Articles par catégorie
├── recherche.php        ← Recherche
├── newsletter.php       ← Abonnement newsletter
├── notifications.php    ← Mes notifications
├── connexion.php        ← Connexion
├── inscription.php      ← Inscription
├── profil.php           ← Mon profil
├── nouvel-article.php   ← Créer un article
├── modifier-article.php ← Modifier un article
├── mes-articles.php     ← Mes articles
├── admin/               ← Tableau de bord admin
│   ├── index.php        ← Dashboard stats
│   ├── articles.php     ← Gestion articles
│   ├── commentaires.php ← Modération commentaires
│   ├── utilisateurs.php ← Gestion utilisateurs
│   └── categories.php   ← Gestion catégories
├── assets/css/          ← Styles CSS
└── uploads/articles/    ← Images uploadées (8 démo incluses)

============================================================
