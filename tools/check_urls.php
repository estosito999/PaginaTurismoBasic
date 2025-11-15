<?php
require __DIR__.'/../config/url.php';
header('Content-Type: text/plain; charset=utf-8');
$tests = [
  'base_url' => base_url(),
  'url(/)' => url(''),
  'index' => url('index.php'),
  'dashboard' => url('dashboard.php'),
  'plazas' => url('plazas/'),
  'plazas_crear' => url('plazas/crear.php'),
  'plazas_editar' => url('plazas/editar.php?id=1'),
  'miradores' => url('miradores/'),
  'miradores_crear' => url('miradores/crear.php'),
  'miradores_editar' => url('miradores/editar.php?id=1'),
  'logout' => url('logout.php'),
];
foreach ($tests as $k => $v) {
    echo $k . " => " . $v . "\n";
}

// Also print resolved HTML snippet for header menu
echo "\nHeader snippet:\n";
echo '<a href="' . url('dashboard.php') . '">Panel</a>\n';
echo '<a href="' . url('plazas/') . '">Plazas</a>\n';
echo '<a href="' . url('miradores/') . '">Miradores</a>\n';

?>