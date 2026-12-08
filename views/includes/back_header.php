<?php
require_once __DIR__ . '/../../config/helpers.php';
$page  = $page ?? '';
$titre = $titre ?? 'Administration';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>FoodLoop - <?= e($titre) ?></title>
  <link href="../assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="../assets/sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">
  <?php include __DIR__ . '/back_sidebar.php'; ?>
  <div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
      <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
        <h1 class="h4 mb-0 text-gray-800"><?= e($titre) ?></h1>
      </nav>
      <div class="container-fluid">
