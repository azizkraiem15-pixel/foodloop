<?php
require_once __DIR__ . '/../../controllers/RestaurantController.php';
$ctrl = new RestaurantController();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$r = $id ? $ctrl->trouver($id) : new Restaurant();
if (!$r) { header('Location: restaurants.php'); exit; }

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $r->setNom($_POST['nom'] ?? '');
    $r->setAdresse($_POST['adresse'] ?? '');
    $r->setTelephone($_POST['telephone'] ?? '');
    $r->setType($_POST['type'] ?? '');
    $r->setStatut($_POST['statut'] ?? '');
    $erreurs = $r->valider();
    if (!$erreurs) {
        $id ? $ctrl->modifier($r) : $ctrl->ajouter($r);
        header('Location: restaurants.php?msg=ok');
        exit;
    }
}

$page = 'restaurants';
$titre = $id ? 'Modifier un restaurant' : 'Ajouter un restaurant';
include __DIR__ . '/../includes/back_header.php';
$types = ['Restaurant', 'Boulangerie', 'Café', 'Supermarché', 'Traiteur'];
?>
<div class="card shadow mb-4">
  <div class="card-body">
    <form id="formRestaurant" method="post" novalidate>
      <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>" value="<?= e($r->getNom()) ?>">
        <div class="invalid-feedback" data-err="nom"><?= e($erreurs['nom'] ?? '') ?></div>
      </div>
      <div class="form-group">
        <label>Adresse</label>
        <input type="text" name="adresse" class="form-control <?= isset($erreurs['adresse']) ? 'is-invalid' : '' ?>" value="<?= e($r->getAdresse()) ?>">
        <div class="invalid-feedback" data-err="adresse"><?= e($erreurs['adresse'] ?? '') ?></div>
      </div>
      <div class="form-group">
        <label>Téléphone</label>
        <input type="text" name="telephone" class="form-control <?= isset($erreurs['telephone']) ? 'is-invalid' : '' ?>" value="<?= e($r->getTelephone()) ?>">
        <div class="invalid-feedback" data-err="telephone"><?= e($erreurs['telephone'] ?? '') ?></div>
      </div>
      <div class="form-group">
        <label>Type</label>
        <select name="type" class="form-control <?= isset($erreurs['type']) ? 'is-invalid' : '' ?>">
          <option value="">-- Choisir --</option>
          <?php foreach ($types as $t): ?>
            <option value="<?= e($t) ?>" <?= $r->getType() === $t ? 'selected' : '' ?>><?= e($t) ?></option>
          <?php endforeach; ?>
        </select>
        <div class="invalid-feedback" data-err="type"><?= e($erreurs['type'] ?? '') ?></div>
      </div>
      <div class="form-group">
        <label>Statut</label>
        <select name="statut" class="form-control <?= isset($erreurs['statut']) ? 'is-invalid' : '' ?>">
          <option value="actif" <?= $r->getStatut() === 'actif' ? 'selected' : '' ?>>actif</option>
          <option value="inactif" <?= $r->getStatut() === 'inactif' ? 'selected' : '' ?>>inactif</option>
        </select>
        <div class="invalid-feedback" data-err="statut"><?= e($erreurs['statut'] ?? '') ?></div>
      </div>
      <button type="submit" class="btn btn-primary">Enregistrer</button>
      <a href="restaurants.php" class="btn btn-secondary">Annuler</a>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/back_footer.php'; ?>
