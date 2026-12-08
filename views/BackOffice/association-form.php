<?php
require_once __DIR__ . '/../../controllers/AssociationController.php';
$ctrl = new AssociationController();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$a = $id ? $ctrl->trouver($id) : new Association();
if (!$a) { header('Location: associations.php'); exit; }

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a->setNom($_POST['nom'] ?? '');
    $a->setResponsable($_POST['responsable'] ?? '');
    $a->setAdresse($_POST['adresse'] ?? '');
    $a->setEmail($_POST['email'] ?? '');
    $a->setTelephone($_POST['telephone'] ?? '');
    $erreurs = $a->valider();
    if (!$erreurs) {
        $id ? $ctrl->modifier($a) : $ctrl->ajouter($a);
        header('Location: associations.php?msg=ok');
        exit;
    }
}

$page = 'associations';
$titre = $id ? 'Modifier une association' : 'Ajouter une association';
include __DIR__ . '/../includes/back_header.php';

$champs = [
    'nom' => ['Nom', $a->getNom()],
    'responsable' => ['Responsable', $a->getResponsable()],
    'adresse' => ['Adresse', $a->getAdresse()],
    'email' => ['Email', $a->getEmail()],
    'telephone' => ['Téléphone', $a->getTelephone()],
];
?>
<div class="card shadow mb-4">
  <div class="card-body">
    <form id="formAssociation" method="post" novalidate>
      <?php foreach ($champs as $name => [$label, $val]): ?>
        <div class="form-group">
          <label><?= e($label) ?></label>
          <input type="text" name="<?= $name ?>" class="form-control <?= isset($erreurs[$name]) ? 'is-invalid' : '' ?>" value="<?= e($val) ?>">
          <div class="invalid-feedback" data-err="<?= $name ?>"><?= e($erreurs[$name] ?? '') ?></div>
        </div>
      <?php endforeach; ?>
      <button type="submit" class="btn btn-primary">Enregistrer</button>
      <a href="associations.php" class="btn btn-secondary">Annuler</a>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/back_footer.php'; ?>
