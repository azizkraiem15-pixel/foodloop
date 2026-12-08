<?php
require_once __DIR__ . '/../../controllers/DonController.php';
$ctrl = new DonController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $ctrl->supprimer((int) $_POST['supprimer']);
    header('Location: dons.php?msg=supprime');
    exit;
}
$liste = $ctrl->lister();

$page = 'dons';
$titre = 'Dons';
include __DIR__ . '/../includes/back_header.php';
?>
<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success">Opération effectuée avec succès.</div>
<?php endif; ?>
<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Liste des dons</h6>
    <a href="don-form.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered">
      <thead><tr><th>ID</th><th>Description</th><th>Date</th><th>Quantité</th><th>Restaurant</th><th>Association</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($liste as $d): ?>
        <tr>
          <td><?= (int) $d['id_don'] ?></td>
          <td><?= e($d['description']) ?></td>
          <td><?= e($d['date_don']) ?></td>
          <td><?= (int) $d['quantite'] ?></td>
          <td><?= e($d['restaurant']) ?></td>
          <td><?= e($d['association']) ?></td>
          <td>
            <a href="don-form.php?id=<?= (int) $d['id_don'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
            <form method="post" class="d-inline form-suppr">
              <button type="submit" name="supprimer" value="<?= (int) $d['id_don'] ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$liste): ?><tr><td colspan="7" class="text-center">Aucun don.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../includes/back_footer.php'; ?>
