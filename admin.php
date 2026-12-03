<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
$estados = ['pendiente', 'confirmada', 'cancelada'];

// Cambiar el estado de cualquier reserva (POST → redirect → GET)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $estado = $_POST['estado'] ?? '';
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '') || !in_array($estado, $estados, true)) {
        setFlash('error', 'Solicitud inválida.');
    } else {
        try {
            db()->prepare("UPDATE reservas SET estado = ? WHERE id = ?")->execute([$estado, (int) ($_POST['reserva_id'] ?? 0)]);
            setFlash('ok', 'Estado actualizado.');
        } catch (PDOException $ex) { setFlash('error', 'No se pudo actualizar el estado.'); }
    }
    header('Location: admin.php');
    exit;
}

$reservas = $mensajes = [];
try {
    $reservas = db()->query("SELECT r.id, u.nombre AS cliente, u.correo, u.telefono, s.nombre AS servicio, s.precio,
        r.fecha, r.hora, r.num_personas, r.notas, r.estado
        FROM reservas r JOIN usuarios u ON u.id = r.usuario_id JOIN servicios s ON s.id = r.servicio_id
        ORDER BY r.fecha DESC, r.hora DESC")->fetchAll();
    $mensajes = db()->query("SELECT * FROM mensajes_contacto ORDER BY creado_en DESC")->fetchAll();
} catch (PDOException $ex) { $error = 'No se pudieron cargar los datos del panel.'; }
$pendientes = count(array_filter($reservas, fn($r) => $r['estado'] === 'pendiente'));

$titulo = 'Panel de administración';
$extraJs = 'assets/js/reservas.js';
require __DIR__ . '/includes/header.php';
?>
<h1>Panel de administración</h1>
<?php if (!empty($error)): ?><p class="alerta error"><?= e($error) ?></p><?php endif; ?>
<div class="grid">
<article class="tarjeta"><h3>Total de reservas</h3><p class="precio"><?= count($reservas) ?></p></article>
<article class="tarjeta"><h3>Pendientes</h3><p class="precio"><?= $pendientes ?></p></article>
<article class="tarjeta"><h3>Mensajes recibidos</h3><p class="precio"><?= count($mensajes) ?></p></article>
</div>

<section>
<h2>Reservas</h2>
<?php if (!$reservas): ?><p class="alerta info">No hay reservas registradas.</p><?php else: ?>
<div class="tabla-wrap">
<table>
<thead><tr><th>Cliente</th><th>Servicio</th><th>Fecha</th><th>Hora</th><th>Personas</th><th>Notas</th><th>Estado</th></tr></thead>
<tbody>
<?php foreach ($reservas as $r): ?>
<tr>
<td><?= e($r['cliente']) ?><br><small><?= e($r['correo']) ?> · <?= e($r['telefono']) ?></small></td>
<td><?= e($r['servicio']) ?><br><small>$<?= number_format($r['precio']) ?></small></td>
<td><?= e(date('d/m/Y', strtotime($r['fecha']))) ?></td>
<td><?= e(substr($r['hora'], 0, 5)) ?></td>
<td><?= (int) $r['num_personas'] ?></td>
<td><?= e($r['notas'] ?? '') ?></td>
<td>
<form class="form-estado" method="post" action="admin.php">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<input type="hidden" name="reserva_id" value="<?= (int) $r['id'] ?>">
<select name="estado" aria-label="Estado de la reserva">
<?php foreach ($estados as $es): ?><option value="<?= $es ?>"<?= $r['estado'] === $es ? ' selected' : '' ?>><?= e(ucfirst($es)) ?></option><?php endforeach; ?>
</select>
<button class="btn" type="submit">Guardar</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
</section>

<section>
<h2>Mensajes de contacto</h2>
<?php if (!$mensajes): ?><p class="alerta info">No hay mensajes todavía.</p><?php else: ?>
<div class="tabla-wrap">
<table>
<thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Asunto</th><th>Mensaje</th><th>Fecha</th></tr></thead>
<tbody>
<?php foreach ($mensajes as $m): ?>
<tr>
<td><?= e($m['nombre']) ?></td><td><?= e($m['correo']) ?></td><td><?= e($m['telefono'] ?? '—') ?></td>
<td><?= e($m['asunto']) ?></td><td><?= nl2br(e($m['mensaje'])) ?></td>
<td><?= e(date('d/m/Y H:i', strtotime($m['creado_en']))) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
