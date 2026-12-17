<div class="annonce">Livraison offerte dès 100 $ · Nouvelle collection de printemps</div>
<header class="entete">
  <a class="logo" href="/">Hexashop</a>
  <nav class="menu">
    <a href="/">Accueil</a>
    <?php foreach ($categories as $c) { ?>
    <a href="/categorie/<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a>
    <?php } ?>
    <a href="/produits"<?= (isset($menu) && $menu == 'produits') ? ' class="actif"' : '' ?>>Produits</a>
    <a href="#contact">À propos</a>
    <a href="#contact">Contact</a>
  </nav>
  <a class="panier" href="#">Panier (0)</a>
</header>