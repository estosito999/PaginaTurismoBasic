<?php
require __DIR__.'/../config/db.php';
require __DIR__.'/../middleware/auth.php';
require_editor_or_admin();

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("DELETE FROM plazas WHERE id_p=?");
$st->execute([$id]);
require_once __DIR__.'/../config/url.php';
header("Location: " . url('plazas/?m=deleted'));
