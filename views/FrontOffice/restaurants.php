<?php
require_once __DIR__ . '/../../controllers/RestaurantController.php';
$titre = 'Restaurants';
include __DIR__ . '/../includes/front_header.php';
$liste = (new RestaurantController())->lister();
?>
<section class="py-5">
  <div class="container px-5">
    <h1 class="fw-bolder mb-4">Restaurants partenaires</h1>
    <div class="row gx-5">
      <?php foreach ($liste as $r): if ($r->getStatut() !== 'actif') continue; ?>
        <div class="col-lg-4 mb-5">
          <div class="card h-100 shadow border-0">
            <div class="card-body p-4">
              <div class="badge bg-primary bg-gradient rounded-pill mb-2"><?= e($r->getType()) ?></div>
              <h5 class="card-title"><?= e($r->getNom()) ?></h5>
              <p class="card-text mb-1"><?= e($r->getAdresse()) ?></p>
              <p class="card-text text-muted">Tél : <?= e($r->getTelephone()) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/front_footer.php'; ?>
