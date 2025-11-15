<?php
require __DIR__.'/../config/db.php';
require __DIR__.'/../middleware/auth.php';
require __DIR__.'/../middleware/csrf.php';
require __DIR__.'/../config/url.php';

require_admin(); // <<< SOLO ADMIN

$errors = [];
if ($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_verify();
  $nombre = trim($_POST['nombre'] ?? '');
  $ubic   = trim($_POST['ubicacion'] ?? '');
  $info   = trim($_POST['informacion'] ?? '');

  // Validación básica + subida
  $imgName = null;
  if (!$errors) {
    $destDir = __DIR__ . "/imagenes/"; 
    if (!is_dir($destDir)) mkdir($destDir, 0777, true);

    
    $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
    $allow = ['jpg','jpeg','png','webp','gif'];
    if (!in_array($ext, $allow, true)) {
      $errors[] = "Formato no permitido. Usa: ".implode(', ', $allow);
    } elseif ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
      $errors[] = "Error al subir la imagen (código ".$_FILES['imagen']['error'].")";
    } else {
      $imgName = uniqid('plaza_').'.'.$ext;
      if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $destDir.$imgName)) {
        $errors[] = "No se pudo guardar la imagen en el servidor (directorio /plazas/imagenes). Revisa permisos.";
      }
    }
  }

  // --- Preparar posible QR (no se mueve todavía, lo haremos tras insertar para usar el id)
  $qrPending = false;
  $qrTmp = null;
  $qrExt = '';
  if (isset($_FILES['qr_file']) && $_FILES['qr_file']['error'] !== UPLOAD_ERR_NO_FILE) {
    $qrExt = strtolower(pathinfo($_FILES['qr_file']['name'], PATHINFO_EXTENSION));
    $allowQr = ['png','jpg','jpeg','gif','webp','svg'];
    if (!in_array($qrExt, $allowQr, true)) {
      $errors[] = "Formato de QR no permitido. Usa: " . implode(', ', $allowQr);
    } elseif ($_FILES['qr_file']['error'] !== UPLOAD_ERR_OK) {
      $errors[] = "Error al subir el QR (código " . $_FILES['qr_file']['error'] . ")";
    } else {
      $qrPending = true;
      $qrTmp = $_FILES['qr_file']['tmp_name'];
    }
  }

  if (!$errors) {
    $st = $pdo->prepare("INSERT INTO plazas (nombre, ubicacion, informacion, imagen) VALUES (?,?,?,?)");
    $st->execute([$nombre, $ubic, $info, $imgName]);

    // Si se subió un QR, moverlo a /plazas/qr/ con prefijo id (ej: 12_qr.png)
    if ($qrPending) {
      $id = (int)$pdo->lastInsertId();
      $qrDir = __DIR__ . '/qr/';
      if (!is_dir($qrDir)) mkdir($qrDir, 0777, true);
      // eliminar previos con prefijo id
      foreach (glob($qrDir . $id . '*') as $f) @unlink($f);
      $qrName = $id . '_qr.' . $qrExt;
      if (!@move_uploaded_file($qrTmp, $qrDir . $qrName)) {
        error_log("[plazas/crear] No se pudo mover QR a: " . $qrDir . $qrName);
      }
    }

    header("Location: " . url('plazas/?m=created'));
    exit;
  }
}

$base = '..';
require __DIR__.'/../partials/header.php';
?>
<h1>Nueva plaza</h1>

<?php foreach ($errors as $e): ?>
  <div class="alert error"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="form-card">
  <?php csrf_field(); ?>
  <label>Nombre <input name="nombre" required></label>
  <label>Ubicación <input name="ubicacion" required></label>
  <label>Información <textarea name="informacion" rows="5"></textarea></label>
  <label>
    <img src="<?= isset($item['imagen']) ? url('plazas/imagenes/' . htmlspecialchars($item['imagen'])) : '' ?>" alt="Imagen plaza">
    <input type="file" name="imagen" accept="image/*" required>
  </label>
  <label>
    <div style="font-size:.95rem; color:var(--muted); margin-top:6px">Subir QR (opcional, PNG preferido)</div>
    <input type="file" name="qr_file" accept="image/*">
  </label>
  <div class="actions">
    <button class="btn">Guardar</button>
    <a class="btn-outline" href="<?= url('plazas/') ?>">Cancelar</a>
  </div>
</form>
<?php require __DIR__.'/../partials/footer.php'; ?>
