<?php
require __DIR__.'/config/db.php';
require __DIR__.'/middleware/csrf.php';
require __DIR__.'/config/url.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Manejo de login
/* ---------- LOGIN ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    csrf_verify();
    $usuario = trim($_POST['usuario'] ?? '');
    $pass    = $_POST['contrasena'] ?? '';

    $st = $pdo->prepare("SELECT * FROM usuario WHERE usuario = ? LIMIT 1");
    $st->execute([$usuario]);
    $u = $st->fetch();

    $ok = false;
    if ($u) {
        $stored = $u['contrasena'];

        // Caso 1: contraseña ya está con password_hash (bcrypt)
        if (password_verify($pass, $stored)) {
            $ok = true;

            // Rehash si el coste/algoritmo cambió
            if (password_needs_rehash($stored, PASSWORD_BCRYPT)) {
                $newHash = password_hash($pass, PASSWORD_BCRYPT);
                $upd = $pdo->prepare("UPDATE usuario SET contrasena=? WHERE id_usuario=?");
                $upd->execute([$newHash, $u['id_usuariosuario']]);
                $u['contrasena'] = $newHash;
            }
        }
        // Caso 2 (legado): guardado en texto plano
        elseif (hash_equals($stored, $pass)) {
            $ok = true;
            // Migrar a bcrypt
            $newHash = password_hash($pass, PASSWORD_BCRYPT);
            $upd = $pdo->prepare("UPDATE usuario SET contrasena=? WHERE id_usuario=?");
            $upd->execute([$newHash, $u['id_usuario']]);
            $u['contrasena'] = $newHash;
        }
        // Caso 3 (legado): guardado en MD5 de la época
        elseif (preg_match('/^[a-f0-9]{32}$/i', $stored) && hash_equals($stored, md5($pass))) {
            $ok = true;
            // Migrar a bcrypt
            $newHash = password_hash($pass, PASSWORD_BCRYPT);
            $upd = $pdo->prepare("UPDATE usuario SET contrasena=? WHERE id_usuario=?");
            $upd->execute([$newHash, $u['id_usuario']]);
            $u['contrasena'] = $newHash;
        }
    }

    if ($ok) {
        unset($u['contrasena']);       // no llevar el hash a la sesión
  $_SESSION['user'] = $u;
  header("Location: " . url('dashboard.php'));
        exit;
    }
    else {
        $login_error = "Usuario o contraseña incorrectos.";
    }
}

// Manejo de registro (rol fijo = lector id 1)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'register') {
    csrf_verify();
    $nombre = trim($_POST['nombre'] ?? '');
    $ap_p = trim($_POST['ap_p'] ?? '');
    $ap_m = trim($_POST['ap_m'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $mail = trim($_POST['correo'] ?? '');
    $p1 = $_POST['contrasena'] ?? '';
    $p2 = $_POST['contrasena2'] ?? '';

    if ($p1 !== $p2) {
        $reg_error = "Las contraseñas no coinciden.";
    } else {
        try {
            $hash = password_hash($p1, PASSWORD_BCRYPT);
            $st = $pdo->prepare("INSERT INTO usuario (nombre, ap_p, ap_m, usuario, contrasena, correo, id_r) VALUES (?,?,?,?,?,?,1)");
            $st->execute([$nombre,$ap_p,$ap_m,$usuario,$hash,$mail]);
            $ok = "¡Cuenta creada! Ya puedes iniciar sesión.";
        } catch (PDOException $e) {
            $reg_error = "No se pudo registrar: " . ($e->errorInfo[1] === 1062 ? "usuario o correo ya existen" : $e->getMessage());
        }
    }
}
?>
<?php require __DIR__.'/partials/header.php'; ?>

<h1>Explora Plazas y Miradores</h1>
<p>Macrodistrito La Paz — inicia sesión o crea tu cuenta.</p>

<div class="grid-2">
  <section>
    <h2>Iniciar sesión</h2>
    <?php if (!empty($login_error)): ?><div class="alert error"><?=$login_error?></div><?php endif; ?>
    <form method="post">
      <?php csrf_field(); ?>
      <input type="hidden" name="action" value="login">
      <label>Usuario
        <input name="usuario" required>
      </label>
      <label>Contraseña
        <input type="password" name="contrasena" required>
      </label>
      <button class="btn">Entrar</button>
    </form>
  </section>

  <section>
    <h2>Crear cuenta</h2>
    <?php if (!empty($reg_error)): ?><div class="alert error"><?=$reg_error?></div><?php endif; ?>
    <?php if (!empty($ok)): ?><div class="alert success"><?=$ok?></div><?php endif; ?>
    <form method="post" autocomplete="off">
      <?php csrf_field(); ?>
      <input type="hidden" name="action" value="register">
      <div class="grid-2">
        <label>Nombre <input name="nombre" required></label>
        <label>Apellido paterno <input name="ap_p" required></label>
        <label>Apellido materno <input name="ap_m" required></label>
        <label>Usuario <input name="usuario" required></label>
        <label>Contraseña <input type="password" name="contrasena" required></label>
        <label>Repite la contraseña <input type="password" name="contrasena2" required></label>
        <label class="full">Correo <input type="email" name="correo" required></label>
      </div>
      <!-- SIN selector de rol: el backend fija id_r = 1 (lector) -->
      <button class="btn">Registrarme</button>
    </form>
  </section>
</div>

<?php require __DIR__.'/partials/footer.php'; ?>
