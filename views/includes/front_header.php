<?php
require_once __DIR__ . '/../../config/helpers.php';
$titre = $titre ?? 'Accueil';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FoodLoop - <?= e($titre) ?></title>
  <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">
  <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body class="d-flex flex-column h-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container px-5">
    <a class="navbar-brand" href="index.php">FoodLoop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Afficher le menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="restaurants.php">Restaurants</a></li>
        <li class="nav-item"><a class="nav-link" href="dons.php">Dons</a></li>
        <li class="nav-item"><a class="nav-link" href="associations.php">Associations</a></li>
        <li class="nav-item"><a class="nav-link" href="../BackOffice/dashboard.php">Administration</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="flex-shrink-0">
