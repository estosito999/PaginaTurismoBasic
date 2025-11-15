<?php
require __DIR__.'/../config/db.php';
require __DIR__.'/../middleware/auth.php';
require_once __DIR__.'/../config/url.php';
require_login();

$role = (int)($_SESSION['user']['id_r'] ?? 1);
$isAdmin = ($role === 3);

/* 1) Intentar leer plazas desde BD (no falla si la tabla no existe) */
$rows = [];
try { $rows = $pdo->query("SELECT * FROM plazas ORDER BY id_p DESC")->fetchAll(); } catch (Throwable $e) {}
/* 2) Si no hay filas, dejamos el array vacío — los contenidos vendrán de la BD */
if (!$rows) {
  $rows = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Plazas - La Paz</title>
<style>
/* ===== Reset suave ===== */
*{box-sizing:border-box}
html,body{margin:0;padding:0}
img{max-width:100%;display:block;border-radius:10px}
:root{
  --bg:#0b1e3a;--bg-2:#0f2648;--card:#132c52;--ink:#e8eef9;
  --muted:#a9b6cf;--brand:#ffd038;--brand-ink:#2b2b2b;
  --ok:#28c76f;--error:#ef5b5b;--ring:rgba(255,208,56,.35);
  --radius:16px;--shadow:0 8px 24px rgba(0,0,0,.25);
}
/* ===== Base ===== */
body{
  font:16px/1.45 system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,"Helvetica Neue",sans-serif;
  color:var(--ink);
  background:radial-gradient(1200px 800px at 20% -10%,#173868 0%,var(--bg) 55%) fixed;
}
h1{font-size:clamp(26px,4vw,36px);margin:20px auto;text-align:center}
.container{max-width:1100px;margin:0 auto;padding:0 20px}

/* ===== Cards ===== */
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px}
.card{background:var(--card);border-radius:var(--radius);overflow:hidden;
      box-shadow:var(--shadow);display:flex;flex-direction:column;padding:16px}
.card h3{color:var(--brand);margin-top:0}
.card p{margin:6px 0;color:var(--ink)}
.card .ficha{display:grid;gap:6px;margin-top:8px}
.card .ficha span{display:block;font-size:.95rem}
.flabel{color:var(--muted);font-weight:600}
.fval{color:var(--ink);opacity:.95}
.foto{margin-top:10px}
.foto img{width:100%;max-height:180px;object-fit:cover;box-shadow:0 0 15px rgba(0,0,0,.4)}

/* ===== Botones ===== */
.btn,.btn-outline,.btn-danger{
  display:inline-block;cursor:pointer;border-radius:12px;padding:10px 16px;
  font-weight:600;text-decoration:none;margin-top:10px;transition:.2s ease;text-align:center;
}
.btn{background:var(--brand);color:var(--brand-ink);border:none;box-shadow:0 8px 18px var(--ring)}
.btn:hover{transform:translateY(-1px);box-shadow:0 10px 22px var(--ring)}
.btn-outline{border:1px solid rgba(255,255,255,.25);color:var(--ink)}
.btn-outline:hover{background:rgba(255,255,255,.07)}
.btn-danger{background:#ff6b6b;color:#2b2b2b}
.btn-danger:hover{filter:brightness(1.05)}

/* ===== Navbar simple ===== */
.topbar{background:linear-gradient(90deg,rgba(19,44,82,.8),rgba(11,30,58,.8));
        border-bottom:1px solid rgba(255,255,255,.06);padding:12px 24px;
        display:flex;justify-content:space-between;align-items:center}
.topbar a{color:var(--ink);text-decoration:none;margin-right:14px}
.topbar a:hover{color:var(--brand)}
.nav-user{color:var(--muted)}

/* ===== Footer ===== */
.footer{max-width:1100px;margin:40px auto;padding:20px;color:var(--muted);
        text-align:center;opacity:.85;font-size:.9rem}

/* ===== Botón/Panel de ubicación (sin JS) ===== */
.ubicacion{margin-top:10px}
.ubicacion > summary{
  list-style:none; cursor:pointer; display:inline-block;
  border:1px solid rgba(255,255,255,.25); color:var(--ink);
  border-radius:12px; padding:10px 16px; font-weight:600;
  transition:.2s ease; user-select:none; background:transparent;
}
.ubicacion > summary:hover{ background:rgba(255,255,255,.07) }
.ubicacion[open] > summary{ box-shadow:0 0 0 3px var(--ring); border-color:var(--brand) }
.ubicacion .ubic-body{
  margin-top:10px; background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.18);
  border-radius:12px; padding:12px;
}
.ubic-body .maps-url{ word-break:break-all; color:var(--brand); text-decoration:none; font-weight:600; }
.ubic-body .qr{ margin-top:10px; display:flex; gap:12px; align-items:center; flex-wrap:wrap; }
.ubic-body .qr img{ width:120px; height:120px; object-fit:cover; border-radius:12px; box-shadow:0 4px 18px rgba(0,0,0,.35); }
</style>
</head>
<body>

<header class="topbar">
  <div>
    <a href="<?= url('dashboard.php') ?>">Panel</a>
    <a href="<?= url('plazas/') ?>">Plazas</a>
    <a href="<?= url('miradores/') ?>">Miradores</a>
  </div>
  <div class="nav-user">
    Hola, <?= htmlspecialchars($_SESSION['user']['usuario']); ?> |
    <a href="<?= url('logout.php') ?>" style="color:var(--brand)">Salir</a>
  </div>
</header>

<main class="container">
  <h1>Plazas</h1>
  <?php if ($isAdmin): ?>
    <a class="btn" href="<?= url('plazas/crear.php') ?>">➕ Nueva plaza</a>
  <?php endif; ?>

  <div class="cards">
    <?php foreach ($rows as $r):
      $nombre = trim($r['nombre'] ?? 'Plaza sin nombre');
      // Campos tomados desde la BD (si existen)
      $descripcion = trim($r['informacion'] ?? 'Descripción no disponible.');
      $como_llegar = trim($r['como_llegar'] ?? '');
      $historia = trim($r['historia'] ?? '');
      $foto = !empty($r['imagen']) ? url('plazas/imagenes/' . htmlspecialchars($r['imagen'])) : null;
      $maps = trim($r['maps'] ?? '');
      // QR: preferir archivo en carpeta /plazas/qr/ (convención en código)
      $qr = '';
      $qrDir = __DIR__ . '/qr/';
      $idp = (int)($r['id_p'] ?? 0);
      $imgBase = pathinfo($r['imagen'] ?? '', PATHINFO_FILENAME);
      if (is_dir($qrDir)) {
        // Buscar por id (ej: 12_qr.png) o por nombre base de la imagen (ej: murillo_qr.png)
        $found = null;
        foreach (glob($qrDir . $idp . '*') as $f) { $found = basename($f); break; }
        if (!$found && $imgBase) {
          foreach (glob($qrDir . $imgBase . '*') as $f) { $found = basename($f); break; }
        }
        if ($found) $qr = url('plazas/qr/' . $found);
      }
    ?>
    <article class="card">
      <h3><?= htmlspecialchars($nombre) ?></h3>
        <?php
          $ubic_raw = trim($r['ubicacion'] ?? '');
          $ubic_is_url = $ubic_raw && preg_match('#^https?://#i', $ubic_raw);
        ?>
        <p><strong>Ubicación:</strong>
          <?php if ($ubic_is_url): ?>
            <a class="maps-url" href="<?= htmlspecialchars($ubic_raw) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($ubic_raw) ?></a>
          <?php elseif ($maps && preg_match('#^https?://#i', $maps)): ?>
            <a class="maps-url" href="<?= htmlspecialchars($maps) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($ubic_raw ?: 'Ver en Google Maps') ?></a>
          <?php else: ?>
            <?= htmlspecialchars($ubic_raw ?: '—') ?>
          <?php endif; ?>
        </p>

      <?php if ($foto): ?>
        <div class="foto"><img src="<?= $foto ?>" alt="<?= htmlspecialchars($nombre) ?>"></div>
      <?php endif; ?>

      <div class="ficha">
        <span class="flabel">Descripción:</span>
        <span class="fval"><?= htmlspecialchars($descripcion) ?></span>

        <?php if ($como_llegar): ?>
          <span class="flabel">Cómo llegar:</span>
          <span class="fval"><?= htmlspecialchars($como_llegar) ?></span>
        <?php endif; ?>

        <?php if ($historia): ?>
          <span class="flabel">Historia:</span>
          <span class="fval"><?= htmlspecialchars($historia) ?></span>
        <?php endif; ?>
      </div>

      <!-- Botón que despliega EN EL MISMO LUGAR el enlace y el QR -->
      <details class="ubicacion">
        <summary>📍 Lugar de ubicación</summary>
        <div class="ubic-body">
          <?php if ($maps): ?>
            <div><strong>Google Maps:</strong></div>
            <a class="maps-url" href="<?= htmlspecialchars($maps) ?>"><?= htmlspecialchars($maps) ?></a>
          <?php else: ?>
          <?php endif; ?>
          <?php if ($qr): ?>
            <div class="qr"><div><strong>QR del lugar:</strong></div>
              <img src="<?= htmlspecialchars($qr) ?>" alt="QR ubicación"></div>
          <?php endif; ?>
        </div>
      </details>

      <div style="margin-top:10px">
        <?php if ($isAdmin): ?>
          <a class="btn-outline" href="<?= url('plazas/editar.php?id=' . (int)$r['id_p']) ?>">Editar</a>
          <a class="btn-danger" href="<?= url('plazas/eliminar.php?id=' . (int)$r['id_p']) ?>" onclick="return confirm('¿Eliminar plaza?')">Eliminar</a>
        <?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</main>

<footer class="footer">
  © 2025 La Paz — Proyecto promocional de plazas y miradores - Don Bosco.
</footer>

</body>
</html>
