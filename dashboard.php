<?php
require __DIR__ . '/middleware/auth.php';
require_login();
require __DIR__ . '/partials/header.php';
require_once __DIR__ . '/config/url.php';

$role = (int) ($_SESSION['user']['id_r'] ?? 1);
$isAdmin = ($role === 3);
?>

<h1>Panel de control</h1>
<p>
  Bienvenido, <strong><?= htmlspecialchars($_SESSION['user']['usuario']); ?></strong>.<br>
  Rol actual:
  <?= $isAdmin ? 'Administrador 👑' : 'Lector 📘'; ?>
</p>

<div class="cards">
  <article class="card">
    <h3>Plazas</h3>
    <p>Explora las plazas registradas del macrodistrito.</p>
  <a class="btn" href="<?= url('plazas/') ?>">Ver plazas</a>
    <?php if ($isAdmin): ?>
  <a class="btn-outline" href="<?= url('plazas/crear.php') ?>">➕ Agregar plaza</a>
    <?php endif; ?>
  </article>

  <article class="card">
    <h3>Miradores</h3>
    <p>Descubre y gestiona los miradores de La Paz.</p>
  <a class="btn" href="<?= url('miradores/') ?>">Ver miradores</a>
    <?php if ($isAdmin): ?>
  <a class="btn-outline" href="<?= url('miradores/crear.php') ?>">➕ Agregar mirador</a>
    <?php endif; ?>
  </article>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
