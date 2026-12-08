<?php
require_once __DIR__ . '/../../controllers/RestaurantController.php';
require_once __DIR__ . '/../../controllers/AssociationController.php';
require_once __DIR__ . '/../../controllers/DonController.php';

$rc = new RestaurantController();
$ac = new AssociationController();
$dc = new DonController();

$page = 'dashboard';
$titre = 'Tableau de bord';
include __DIR__ . '/../includes/back_header.php';
?>
<div class="row">
  <?php
  $cartes = [
      ['Restaurants', $rc->compter(), 'fa-utensils', 'primary', 'restaurants.php'],
      ['Associations', $ac->compter(), 'fa-hands-helping', 'success', 'associations.php'],
      ['Dons', $dc->compter(), 'fa-gift', 'info', 'dons.php'],
      ['Quantité totale donnée', $dc->totalQuantite(), 'fa-box', 'warning', 'dons.php'],
  ];
  foreach ($cartes as [$label, $val, $icone, $couleur, $lien]): ?>
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-<?= $couleur ?> shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-<?= $couleur ?> text-uppercase mb-1"><?= e($label) ?></div>
              <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $val ?></div>
            </div>
            <div class="col-auto"><a href="<?= $lien ?>"><i class="fas <?= $icone ?> fa-2x text-gray-300"></i></a></div>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/../includes/back_footer.php'; ?>
