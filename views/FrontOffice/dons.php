<?php
require_once __DIR__ . '/../../controllers/DonController.php';
$titre = 'Dons';
include __DIR__ . '/../includes/front_header.php';
$liste = (new DonController())->lister();
?>
<section class="py-5">
  <div class="container px-5">
    <h1 class="fw-bolder mb-4">Derniers dons</h1>
    <div class="table-responsive">
      <table class="table table-striped">
        <thead><tr><th>Date</th><th>Description</th><th>Quantité</th><th>Restaurant</th><th>Association</th></tr></thead>
        <tbody>
        <?php foreach ($liste as $d): ?>
          <tr>
            <td><?= e($d['date_don']) ?></td>
            <td><?= e($d['description']) ?></td>
            <td><?= (int) $d['quantite'] ?></td>
            <td><?= e($d['restaurant']) ?></td>
            <td><?= e($d['association']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/front_footer.php'; ?>
