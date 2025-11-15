<?php
require __DIR__.'/../config/db.php';
require __DIR__.'/../middleware/auth.php';
require __DIR__.'/../middleware/csrf.php';
require_once __DIR__.'/../config/url.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT * FROM miradores WHERE id_m=?");
$st->execute([$id]);
$item = $st->fetch();
if (!$item) { http_response_code(404); die('No encontrado'); }

$role = (int)($_SESSION['user']['id_r'] ?? 1);
$editable = in_array($role,[2,3],true);

if ($editable && $_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $nombre = trim($_POST['nombre'] ?? '');
    $ubic = trim($_POST['ubicacion'] ?? '');
    $info = trim($_POST['informacion'] ?? '');
    $imgName = $item['imagen'];

  if (!empty($_FILES['imagen']['name'])) {
    $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
    $imgName = uniqid('mirador_').'.'.$ext;
    $destDir = __DIR__ . "/imagenes/";
    if (!is_dir($destDir)) mkdir($destDir, 0777, true);
    if (!@move_uploaded_file($_FILES['imagen']['tmp_name'], $destDir.$imgName)) {
      error_log("[miradores/editar] No se pudo mover imagen a: " . $destDir . $imgName);
    }
  }

  // Manejar QR (si se sube, reemplazar archivo con prefijo id)
  if (!empty($_FILES['qr_file']['name'])) {
    $qrExt = strtolower(pathinfo($_FILES['qr_file']['name'], PATHINFO_EXTENSION));
    $allowQr = ['png','jpg','jpeg','gif','webp','svg'];
    if (in_array($qrExt, $allowQr, true) && $_FILES['qr_file']['error']===UPLOAD_ERR_OK) {
      $qrDir = __DIR__ . '/qr/';
      if (!is_dir($qrDir)) mkdir($qrDir, 0777, true);
      foreach (glob($qrDir . $id . '*') as $f) @unlink($f);
      $qrName = $id . '_qr.' . $qrExt;
      if (!@move_uploaded_file($_FILES['qr_file']['tmp_name'], $qrDir . $qrName)) {
        error_log("[miradores/editar] No se pudo mover QR a: " . $qrDir . $qrName);
      }
    } else {
      error_log("[miradores/editar] Formato o error al subir QR para id $id");
    }
  }

    $st = $pdo->prepare("UPDATE miradores SET nombre=?, ubicacion=?, informacion=?, imagen=? WHERE id_m=?");
  $st->execute([$nombre,$ubic,$info,$imgName,$id]);
  header("Location: " . url('miradores/?m=updated'));
    exit;
}

require __DIR__.'/../partials/header.php';
?>
<h1>Mirador #<?=$item['id_m']?></h1>
<?php
// buscar QR existente (si hay) para mostrar en el formulario
$qrUrl = '';
$qrDir = __DIR__ . '/qr/';
if (is_dir($qrDir)) {
  foreach (glob($qrDir . $item['id_m'] . '*') as $f) { $qrUrl = url('miradores/qr/' . basename($f)); break; }
}
?>

<form method="post" enctype="multipart/form-data" class="form-card">
  <?php csrf_field(); ?>
  <label>Nombre
    <input name="nombre" value="<?=htmlspecialchars($item['nombre'])?>" <?=$editable?'':'readonly'?>>
  </label>

  <label>Ubicación
    <input name="ubicacion" value="<?=htmlspecialchars($item['ubicacion'])?>" <?=$editable?'':'readonly'?>>
  </label>

  <label>Información
    <textarea name="informacion" rows="5" <?=$editable?'':'readonly'?>><?=htmlspecialchars($item['informacion'])?></textarea>
  </label>

  <div class="thumb">
    <?php if ($item['imagen']): ?>
      <img src="<?= url('uploads/' . htmlspecialchars($item['imagen'])) ?>" alt="Imagen" />
    <?php endif; ?>
  </div>

  <?php if ($editable): ?>
    <label>Reemplazar imagen
      <input type="file" name="imagen" accept="image/*">
    </label>
    <?php if ($qrUrl): ?>
      <div style="margin-top:8px">
        <div class="flabel">QR actual:</div>
        <img src="<?= htmlspecialchars($qrUrl) ?>" alt="QR" style="width:120px;height:120px;object-fit:cover;border-radius:8px;margin-top:6px">
      </div>
    <?php endif; ?>
    <label style="margin-top:8px">Subir/Actualizar QR
      <input type="file" name="qr_file" accept="image/*">
    </label>
    <div class="actions">
      <button class="btn">Guardar cambios</button>
  <a class="btn-outline" href="<?= url('miradores/') ?>">Volver</a>
    </div>
  <?php else: ?>
    <div class="actions">
  <a class="btn-outline" href="<?= url('miradores/') ?>">Volver</a>
    </div>
  <?php endif; ?>
</form>

<?php require __DIR__.'/../partials/footer.php'; ?>
