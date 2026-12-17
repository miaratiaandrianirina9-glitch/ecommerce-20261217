<section class="section entete-page">
  <div class="fil-ariane">
    <a href="/">Accueil</a> &nbsp;/&nbsp;
    <?php if ($categorie) { ?>
    <a href="/produits">Produits</a> &nbsp;/&nbsp; <span><?= htmlspecialchars($categorie['nom']) ?></span>
    <?php } else { ?>
    <span>Produits</span>
    <?php } ?>
  </div>

  <div class="entete-liste">
    <?php if ($categorie) { ?>
    <h1>Collection <em><?= htmlspecialchars($categorie['nom']) ?>.</em></h1>
    <p><?= htmlspecialchars($categorie['description']) ?></p>
    <?php } else { ?>
    <h1>Tous nos <em>produits.</em></h1>
    <p>Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p>
    <?php } ?>
  </div>

  <div class="onglets">
    <a href="/produits"<?= $active === null ? ' class="actif"' : '' ?>>Tout</a>
    <?php foreach ($categories as $c) { ?>
    <a href="/categorie/<?= (int) $c['id'] ?>"<?= $active === (int) $c['id'] ? ' class="actif"' : '' ?>><?= htmlspecialchars($c['nom']) ?></a>
    <?php } ?>
  </div>
</section>

<section class="section liste-produits">
  <?php if (empty($produits)) { ?>
  <p class="intro">Aucun produit pour le moment.</p>
  <?php } else { ?>
  <div class="grille-produits">
    <?php foreach ($produits as $p) { ?>
    <a class="carte" href="/produit/<?= (int) $p['id'] ?>"><img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>"><span><?= htmlspecialchars($p['nom']) ?> <b>$<?= number_format($p['prix'], 2, '.', '') ?></b></span></a>
    <?php } ?>
  </div>
  <?php } ?>
</section>

