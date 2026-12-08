<?php
require_once __DIR__ . '/../../controllers/AssociationController.php';
$ctrl = new AssociationController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $ctrl->supprimer((int) $_POST['supprimer']);
    header('Location: associations.php?msg=supprime');
    exit;
}
$liste = $ctrl->lister();

$page = 'associations';
$titre = 'Associations';
include __DIR__ . '/../includes/back_header.php';
?>
<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success">Opération effectuée avec succès.</div>
<?php endif; ?>
<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Liste des associations</h6>
    <a href="association-form.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered">
      <thead><tr><th>ID</th><th>Nom</th><th>Responsable</th><th>Adresse</th><th>Email</th><th>Téléphone</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($liste as $a): ?>
        <tr>
          <td><?= $a->getId() ?></td>
          <td><?= e($a->getNom()) ?></td>
          <td><?= e($a->getResponsable()) ?></td>
          <td><?= e($a->getAdresse()) ?></td>
          <td><?= e($a->getEmail()) ?></td>
          <td><?= e($a->getTelephone()) ?></td>
          <td>
            <a href="association-form.php?id=<?= $a->getId() ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
            <form method="post" class="d-inline form-suppr">
              <button type="submit" name="supprimer" value="<?= $a->getId() ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$liste): ?><tr><td colspan="7" class="text-center">Aucune association.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../includes/back_footer.php'; ?>
