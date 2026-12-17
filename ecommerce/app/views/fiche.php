<section class="section fiche-page">
  <div class="fil-ariane">
    <a href="/">Accueil</a> &nbsp;/&nbsp; <a href="/produits">Produits</a> &nbsp;/&nbsp;
    <span><?= htmlspecialchars($produit['nom']) ?></span>
  </div>

  <div class="fiche">
    <img class="fiche-photo" src="/<?= htmlspecialchars($produit['photo']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">

    <div class="fiche-infos">
      <a class="surtitre" href="/categorie/<?= (int) $produit['categorie_id'] ?>"><?= htmlspecialchars($produit['categorie_nom']) ?></a>
      <h1><?= htmlspecialchars($produit['nom']) ?></h1>
      <span class="fiche-prix">$<?= number_format($produit['prix'], 2, '.', '') ?></span>
      <p class="intro"><?= htmlspecialchars($produit['description']) ?></p>

      <div class="achat">
        <div class="quantite">
          <b>Quantité</b>
          <button type="button" id="dec" aria-label="Diminuer la quantité">−</button>
          <span id="qty">1</span>
          <button type="button" id="inc" aria-label="Augmenter la quantité">+</button>
        </div>
        <div class="total"><span>Total</span><b id="total">$<?= number_format($produit['prix'], 2, '.', '') ?></b></div>
        <button type="button" class="btn">Ajouter au panier</button>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="titre-ligne">
    <h2>Vous aimerez <em>aussi.</em></h2>
    <a class="lien" href="/produits">Tous les produits</a>
  </div>
  <div class="grille">
    <?php foreach ($autres as $p) { ?>
    <a class="carte" href="/produit/<?= (int) $p['id'] ?>"><img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>"><span><?= htmlspecialchars($p['nom']) ?> <b>$<?= number_format($p['prix'], 2, '.', '') ?></b></span></a>
    <?php } ?>
  </div>
</section>

<script>
(function () {
  var q = 1, price = <?= (float) $produit['prix'] ?>;
  var qty = document.getElementById('qty'), total = document.getElementById('total');
  function maj() { qty.textContent = q; total.textContent = '$' + (price * q).toFixed(2); }
  document.getElementById('dec').addEventListener('click', function () { q = Math.max(1, q - 1); maj(); });
  document.getElementById('inc').addEventListener('click', function () { q = Math.min(99, q + 1); maj(); });
})();
</script>