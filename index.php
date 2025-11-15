<?php
$base = '.';                      // estás en la raíz
require __DIR__.'/partials/header.php';
?>

<section class="welcome">
    
  <div class="welcome-text">
    <h1>Bienvenido a <span>La Paz Turística </span> 🌄</h1>
    <p>
      Explora los <strong>miradores</strong> más impresionantes y las <strong>plazas</strong> más icónicas del macrodistrito de La Paz.
    </p>
    
    <p class="slogan">Un viaje entre cultura, historia y panoramas inolvidables.</p>
    <a href="<?= $base ?>/login.php" class="btn">Comenzar recorrido</a>
  </div>
</section>

<?php require __DIR__.'/partials/footer.php'; ?>