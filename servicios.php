<?php
$titulo = 'Servicios y paquetes';
require 'includes/header.php';
try {
    $servicios = db()->query("SELECT nombre, descripcion, duracion_texto, fotos_incluidas, precio FROM servicios WHERE activo = 1 ORDER BY precio")->fetchAll();
} catch (PDOException $ex) { $servicios = []; $error = 'No se pudo cargar el catálogo.'; }
?>
<h1>Servicios y paquetes</h1>
<section>
<h2>Nuestros servicios</h2>
<?php if (!empty($error)): ?><p class="alerta error"><?= e($error) ?></p><?php endif; ?>
<div class="grid">
<?php foreach ($servicios as $s): ?>
<article class="tarjeta"><h3><?= e($s['nombre']) ?></h3><p><?= e($s['descripcion']) ?></p><p class="precio">$<?= number_format($s['precio']) ?> MXN</p></article>
<?php endforeach; ?>
</div>
</section>
<section>
<h2>Paquetes y precios</h2>
<div class="tabla-wrap">
<table>
<thead><tr><th>Servicio</th><th>Fotos incluidas</th><th>Duración</th><th>Precio</th></tr></thead>
<tbody>
<?php foreach ($servicios as $s): ?>
<tr><td><?= e($s['nombre']) ?></td><td><?= (int)$s['fotos_incluidas'] ?></td><td><?= e($s['duracion_texto']) ?></td><td>$<?= number_format($s['precio']) ?></td></tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<p class="mt"><a class="btn" href="reservar.php">Reservar</a></p>
</section>
<?php require 'includes/footer.php'; ?>
