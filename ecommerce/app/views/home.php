<section class="section hero">
  <div class="colonne">
    <span class="surtitre">Boutique en ligne · Mode femme, homme, enfant</span>
    <h1>Les détails font <em>toute la différence.</em></h1>
    <p class="intro">Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
    <a class="btn" href="/produits">Découvrir la collection</a>
    <a class="lien" href="#nouveautes">Voir les nouveautés</a>
  </div>
  <div class="hero-images">
    <img class="img-grande" src="/assets/images/left-banner-image.jpg" alt="Femme en robe bordeaux">
    <img class="img-ronde" src="/assets/images/baner-right-image-01.jpg" alt="Femme avec lunettes et sac">
    <img class="img-petite" src="/assets/images/explore-image-01.jpg" alt="Sac et accessoires">
    <div class="badge">Nouvelle collection</div>
  </div>
</section>

<div class="bande"><div>
  <?php foreach ($categories as $c) { ?>
  <span><?= htmlspecialchars($c['nom']) ?></span>
  <?php } ?>
</div></div>

<section class="section">
  <div class="titre-ligne">
    <h2>Quatre façons<br>de s'habiller.</h2>
    <p class="intro">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
  </div>
  <div class="grille">
    <?php foreach ($categories as $i => $c) { ?>
    <a class="categorie" href="/categorie/<?= (int) $c['id'] ?>"><img src="/assets/images/<?= htmlspecialchars($c['image']) ?>" alt="<?= htmlspecialchars($c['nom']) ?>"><span><?= htmlspecialchars($c['nom']) ?> <small><?= sprintf('%02d', $i + 1) ?></small></span></a>
    <?php } ?>
  </div>
</section>

<section class="section" id="nouveautes">
  <div class="titre-ligne"><h2>Les nouveautés</h2></div>

  <?php foreach ($categories as $c) { ?>
  <div class="grille rayon">
    <div class="colonne"><h3><?= htmlspecialchars($c['nom']) ?></h3><p class="intro"><?= htmlspecialchars($c['description']) ?></p><a class="lien" href="/categorie/<?= (int) $c['id'] ?>">Tout voir</a></div>
    <?php foreach ($nouveautes[$c['id']] as $p) { ?>
    <a class="carte" href="/produit/<?= (int) $p['id'] ?>"><img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>"><span><?= htmlspecialchars($p['nom']) ?> <b>$<?= number_format($p['prix'], 2, '.', '') ?></b></span></a>
    <?php } ?>
    <?php if (empty($nouveautes[$c['id']])) { ?>
    <p class="intro">Aucun produit pour le moment.</p>
    <?php } ?>
  </div>
  <?php } ?>
</section>

<section class="section">
  <div class="maroquinerie">
    <div class="colonne">
      <span class="surtitre">Maroquinerie</span>
      <h2>Sacs en cuir, <em>nouvelle collection.</em></h2>
      <p>Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.</p>
      <a class="btn btn-clair" href="#">Découvrir</a>
    </div>
    <div class="duo">
      <img src="/assets/images/explore-image-01.jpg" alt="Sac noir et accessoires">
      <img src="/assets/images/explore-image-02.jpg" alt="Femme en combinaison bleue">
    </div>
  </div>
</section>

<section class="section lettre">
  <h2>Abonnez-vous et recevez <em>30 % de réduction.</em></h2>
  <p class="intro">Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.</p>
  <form>
    <input type="email" placeholder="votre@email.com" aria-label="Adresse e-mail">
    <button type="button" class="btn btn-sombre">Je m'abonne</button>
  </form>
</section>