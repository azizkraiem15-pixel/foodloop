<?php
require_once __DIR__ . '/../../controllers/RestaurantController.php';
require_once __DIR__ . '/../../controllers/AssociationController.php';
require_once __DIR__ . '/../../controllers/DonController.php';
$titre = 'Accueil';
include __DIR__ . '/../includes/front_header.php';
$dc = new DonController();
?>
<header class="bg-dark py-5">
  <div class="container px-5">
    <div class="row gx-5 justify-content-center">
      <div class="col-lg-8 text-center">
        <h1 class="display-5 fw-bolder text-white mb-3">FoodLoop</h1>
        <p class="lead text-white-50 mb-4">Les restaurants donnent leurs surplus alimentaires, les associations les redistribuent.</p>
        <a class="btn btn-primary btn-lg px-4 me-sm-3" href="dons.php">Voir les dons</a>
        <a class="btn btn-outline-light btn-lg px-4" href="restaurants.php">Nos restaurants</a>
      </div>
    </div>
  </div>
</header>
<section class="py-5">
  <div class="container px-5">
    <div class="row gx-5 text-center">
      <div class="col-md-4 mb-4"><h2 class="fw-bolder"><?= (new RestaurantController())->compter() ?></h2><p>Restaurants partenaires</p></div>
      <div class="col-md-4 mb-4"><h2 class="fw-bolder"><?= (new AssociationController())->compter() ?></h2><p>Associations</p></div>
      <div class="col-md-4 mb-4"><h2 class="fw-bolder"><?= $dc->totalQuantite() ?></h2><p>Repas / unités donnés</p></div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/front_footer.php'; ?>
