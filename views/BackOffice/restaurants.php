<?php
require_once __DIR__ . '/../../controllers/RestaurantController.php';
$ctrl = new RestaurantController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $ctrl->supprimer((int) $_POST['supprimer']);
    header('Location: restaurants.php?msg=supprime');
    exit;
}
$liste = $ctrl->lister();

$page = 'restaurants';
$titre = 'Restaurants';
include __DIR__ . '/../includes/back_header.php';
?>
<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success">Opération effectuée avec succès.</div>
<?php endif; ?>
<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Liste des restaurants</h6>
    <a href="restaurant-form.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered">
      <thead><tr><th>ID</th><th>Nom</th><th>Adresse</th><th>Téléphone</th><th>Type</th><th>Statut</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($liste as $r): ?>
        <tr>
          <td><?= $r->getId() ?></td>
          <td><?= e($r->getNom()) ?></td>
          <td><?= e($r->getAdresse()) ?></td>
          <td><?= e($r->getTelephone()) ?></td>
          <td><?= e($r->getType()) ?></td>
          <td><span class="badge badge-<?= $r->getStatut() === 'actif' ? 'success' : 'secondary' ?>"><?= e($r->getStatut()) ?></span></td>
          <td>
            <a href="restaurant-form.php?id=<?= $r->getId() ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
            <form method="post" class="d-inline form-suppr">
              <button type="submit" name="supprimer" value="<?= $r->getId() ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$liste): ?><tr><td colspan="7" class="text-center">Aucun restaurant.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../includes/back_footer.php'; ?>
