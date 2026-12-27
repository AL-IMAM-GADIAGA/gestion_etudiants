<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
  <a href="index.php">Étudiants</a>
  <a href="filieres.php">Filières</a>
  <a href="niveaux.php">Niveaux</a>
</nav>
<main>
<h1><?= e($titre) ?></h1>
<?php if (!empty($erreur)): ?><p class="erreur"><?= e($erreur) ?></p><?php endif; ?>
