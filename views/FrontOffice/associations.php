<?php
require_once __DIR__ . '/../../controllers/AssociationController.php';
$titre = 'Associations';
include __DIR__ . '/../includes/front_header.php';
$liste = (new AssociationController())->lister();
?>
<section class="py-5">
  <div class="container px-5">
    <h1 class="fw-bolder mb-4">Associations</h1>
    <div class="row gx-5">
      <?php foreach ($liste as $a): ?>
        <div class="col-lg-4 mb-5">
          <div class="card h-100 shadow border-0">
            <div class="card-body p-4">
              <h5 class="card-title"><?= e($a->getNom()) ?></h5>
              <p class="card-text mb-1">Responsable : <?= e($a->getResponsable()) ?></p>
              <p class="card-text mb-1"><?= e($a->getAdresse()) ?></p>
              <p class="card-text text-muted"><?= e($a->getEmail()) ?> - <?= e($a->getTelephone()) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/front_footer.php'; ?>
