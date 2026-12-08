<?php
require_once __DIR__ . '/../../controllers/DonController.php';
require_once __DIR__ . '/../../controllers/RestaurantController.php';
require_once __DIR__ . '/../../controllers/AssociationController.php';

$ctrl = new DonController();
$restaurants = (new RestaurantController())->lister();
$associations = (new AssociationController())->lister();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$d = $id ? $ctrl->trouver($id) : new Don(0, '', date('Y-m-d'));
if (!$d) { header('Location: dons.php'); exit; }

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d->setDescription($_POST['description'] ?? '');
    $d->setDateDon($_POST['date_don'] ?? '');
    $d->setQuantite((int) ($_POST['quantite'] ?? 0));
    $d->setIdRestaurant((int) ($_POST['id_restaurant'] ?? 0));
    $d->setIdAssociation((int) ($_POST['id_association'] ?? 0));
    $erreurs = $d->valider();
    if (!$erreurs) {
        $id ? $ctrl->modifier($d) : $ctrl->ajouter($d);
        header('Location: dons.php?msg=ok');
        exit;
    }
}

$page = 'dons';
$titre = $id ? 'Modifier un don' : 'Ajouter un don';
include __DIR__ . '/../includes/back_header.php';
?>
<div class="card shadow mb-4">
  <div class="card-body">
    <form id="formDon" method="post" novalidate>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="3" class="form-control <?= isset($erreurs['description']) ? 'is-invalid' : '' ?>"><?= e($d->getDescription()) ?></textarea>
        <div class="invalid-feedback" data-err="description"><?= e($erreurs['description'] ?? '') ?></div>
      </div>
      <div class="form-group">
        <label>Date du don</label>
        <input type="date" name="date_don" class="form-control <?= isset($erreurs['date_don']) ? 'is-invalid' : '' ?>" value="<?= e($d->getDateDon()) ?>">
        <div class="invalid-feedback" data-err="date_don"><?= e($erreurs['date_don'] ?? '') ?></div>
      </div>
      <div class="form-group">
        <label>Quantité</label>
        <input type="text" name="quantite" class="form-control <?= isset($erreurs['quantite']) ? 'is-invalid' : '' ?>" value="<?= $d->getQuantite() ?: '' ?>">
        <div class="invalid-feedback" data-err="quantite"><?= e($erreurs['quantite'] ?? '') ?></div>
      </div>
      <div class="form-group">
        <label>Restaurant</label>
        <select name="id_restaurant" class="form-control <?= isset($erreurs['id_restaurant']) ? 'is-invalid' : '' ?>">
          <option value="">-- Choisir --</option>
          <?php foreach ($restaurants as $r): ?>
            <option value="<?= $r->getId() ?>" <?= $d->getIdRestaurant() === $r->getId() ? 'selected' : '' ?>><?= e($r->getNom()) ?></option>
          <?php endforeach; ?>
        </select>
        <div class="invalid-feedback" data-err="id_restaurant"><?= e($erreurs['id_restaurant'] ?? '') ?></div>
      </div>
      <div class="form-group">
        <label>Association</label>
        <select name="id_association" class="form-control <?= isset($erreurs['id_association']) ? 'is-invalid' : '' ?>">
          <option value="">-- Choisir --</option>
          <?php foreach ($associations as $a): ?>
            <option value="<?= $a->getId() ?>" <?= $d->getIdAssociation() === $a->getId() ? 'selected' : '' ?>><?= e($a->getNom()) ?></option>
          <?php endforeach; ?>
        </select>
        <div class="invalid-feedback" data-err="id_association"><?= e($erreurs['id_association'] ?? '') ?></div>
      </div>
      <button type="submit" class="btn btn-primary">Enregistrer</button>
      <a href="dons.php" class="btn btn-secondary">Annuler</a>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/back_footer.php'; ?>
