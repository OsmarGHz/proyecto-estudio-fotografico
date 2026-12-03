<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
$uid = (int) $_SESSION['usuario_id'];

// Cancelar una cita propia (POST → redirect → GET)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        setFlash('error', 'Sesión inválida, intenta de nuevo.');
    } else {
        try {
            $st = db()->prepare("UPDATE reservas SET estado = 'cancelada' WHERE id = ? AND usuario_id = ? AND estado <> 'cancelada'");
            $st->execute([(int) ($_POST['reserva_id'] ?? 0), $uid]);
            if ($st->rowCount() > 0) setFlash('ok', 'Reserva cancelada correctamente.');
            else setFlash('error', 'No se pudo cancelar la reserva.');
        } catch (PDOException $ex) { setFlash('error', 'Error al cancelar la reserva.'); }
    }
    header('Location: mis_reservas.php');
    exit;
}

$reservas = [];
try {
    $st = db()->prepare("SELECT r.id, s.nombre, s.precio, r.fecha, r.hora, r.num_personas, r.notas, r.estado
        FROM reservas r JOIN servicios s ON s.id = r.servicio_id
        WHERE r.usuario_id = ? ORDER BY r.fecha DESC, r.hora DESC");
    $st->execute([$uid]);
    $reservas = $st->fetchAll();
} catch (PDOException $ex) { $error = 'No se pudieron cargar tus reservas.'; }

$titulo = 'Mis reservas';
$extraJs = 'assets/js/reservas.js';
require __DIR__ . '/includes/header.php';
?>
<h1>Mis reservas</h1>
<?php if (!empty($error)): ?><p class="alerta error"><?= e($error) ?></p><?php endif; ?>
<?php if (!$reservas && empty($error)): ?>
<p class="alerta info">Aún no tienes reservas registradas.</p>
<?php elseif ($reservas): ?>
<div class="tabla-wrap">
<table>
<thead><tr><th>Servicio</th><th>Precio</th><th>Fecha</th><th>Hora</th><th>Personas</th><th>Estado</th><th>Acción</th></tr></thead>
<tbody>
<?php foreach ($reservas as $r): ?>
<tr>
<td><?= e($r['nombre']) ?><?php if ($r['notas']): ?><br><small><?= e($r['notas']) ?></small><?php endif; ?></td>
<td>$<?= number_format($r['precio']) ?></td>
<td><?= e(date('d/m/Y', strtotime($r['fecha']))) ?></td>
<td><?= e(substr($r['hora'], 0, 5)) ?></td>
<td><?= (int) $r['num_personas'] ?></td>
<td><span class="estado estado-<?= e($r['estado']) ?>"><?= e(ucfirst($r['estado'])) ?></span></td>
<td>
<?php if ($r['estado'] !== 'cancelada'): ?>
<form method="post" action="mis_reservas.php" data-confirmar-cancelar>
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<input type="hidden" name="reserva_id" value="<?= (int) $r['id'] ?>">
<button class="btn btn-sec" type="submit">Cancelar</button>
</form>
<?php else: ?>—<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
<p class="mt"><a class="btn" href="reservar.php">Nueva reserva</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
