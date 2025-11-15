<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__.'/../config/url.php';   // calcula la base según la URL
$BASE = base_url();                           // ej: "" o "/protecto25_full"
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>La Paz — Plazas y Miradores</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="<?= url('assets/css/app.css?v=9') ?>">
</head>
<body>
<header class="topbar">
  <nav class="nav">
  <a href="<?= url('index.php') ?>">Inicio</a>
    <?php if (!empty($_SESSION['user'])): ?>
  <a href="<?= url('dashboard.php') ?>">Panel</a>
  <a href="<?= url('plazas/') ?>">Plazas</a>
  <a href="<?= url('miradores/') ?>">Miradores</a>
      <span class="nav-user">Hola, <?php echo htmlspecialchars($_SESSION['user']['usuario']); ?></span>
  <a class="btn-outline" href="<?= url('logout.php') ?>">Salir</a>
    <?php else: ?>
  <a class="btn" href="<?= url('login.php') ?>">Entrar</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
