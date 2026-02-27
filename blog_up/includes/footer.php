<?php // includes/footer.php ?>
<footer class="footer">
    <div class="container footer-container">
        <div class="footer-logo">
            <div class="logo">
                <div class="logo-icon logo-icon-white">UP</div>
                <div class="logo-text">
                    <span class="logo-nom" style="color:white;">Université de Parakou</span>
                    <span class="logo-slogan" style="color:#aaa;">La Science Nous Éclaire</span>
                </div>
            </div>
            <p class="footer-desc">Espace de partage des connaissances, recherches et actualités de la communauté universitaire de Parakou.</p>
        </div>
        <div class="footer-liens">
            <h4>Navigation</h4>
            <ul>
                <li><a href="<?php echo SITE_URL; ?>/index.php">Accueil</a></li>
                <li><a href="<?php echo SITE_URL; ?>/a-propos.php">À propos</a></li>
                <?php if (estConnecte() && estRedacteur()): ?>
                <li><a href="<?php echo SITE_URL; ?>/nouvel-article.php">Publier un article</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="footer-liens">
            <h4>Catégories</h4>
            <ul>
                <?php foreach ($categories_menu as $cat): ?>
                <li><a href="<?php echo SITE_URL; ?>/categorie.php?slug=<?php echo $cat['slug']; ?>"><?php echo htmlspecialchars($cat['nom']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="footer-contact">
            <h4>Contact</h4>
            <p>Université de Parakou<br>BP 123, Parakou, Bénin</p>
            <p>contact@univ-parakou.bj</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Université de Parakou - Tous droits réservés | Blog Académique</p>
    </div>
</footer>
</body>
</html>
