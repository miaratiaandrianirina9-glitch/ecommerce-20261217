<footer class="pied" id="contact">
  <div class="section grille">
    <div class="colonne">
      <span class="logo">Hexashop</span>
      <p>16501 Collins Ave, Sunny Isles Beach, FL 33160, United States</p>
      <p>hexashop@company.com<br>010-020-0340</p>
    </div>
    <div class="colonne"><b>Boutique</b>
      <?php foreach ($categories as $c) { ?>
      <a href="/categorie/<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a>
      <?php } ?>
    </div>
    <div class="colonne"><b>Liens utiles</b>
      <a href="/">Accueil</a><a href="#">À propos</a><a href="#">Aide</a><a href="#contact">Contact</a>
    </div>
    <div class="colonne"><b>Horaires</b>
      <span>Tous les jours<br>07:30 - 21:30</span><span>North Miami Beach</span>
    </div>
  </div>
  <div class="copyright">Copyright © 2022 HexaShop Co., Ltd. Tous droits réservés. Design d'origine : TemplateMo.</div>
</footer>