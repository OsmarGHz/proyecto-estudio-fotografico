<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$servicios = [];
$serviciosPorId = [];
$errores = [];

try{
    $servicios = db()->query('SELECT id, nombre, duracion_texto, fotos_incluidas, precio FROM servicios WHERE activo = 1 ORDER BY precio')->fetchAll();
    foreach ($servicios as $s){
        $serviciosPorId[(int) $s['id']] = $s;
    }
} catch (PDOException $ex){
    $errores[] = 'Lo sentimos, no se pudieron cargar los servicios disponibles.';
}

// v = valores
$v = [
    'servicio_id' => '',
    'fecha' => '',
    'hora' => '',
    'num_personas' => 1,
    'notas' => '',
];

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v['servicio_id'] = trim($_POST['servicio_id'] ?? '');
    $v['fecha'] = trim($_POST['fecha'] ?? '');
    $v['hora'] = trim($_POST['hora'] ?? '');
    $v['num_personas'] = trim($_POST['num_personas'] ?? '1');
    $v['notas'] = trim($_POST['notas'] ?? '');

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $errores[] = 'Lo sentimos, Sesión inválida, recarga la página.';
    }

    $servicioId = (int) $v['servicio_id'];
    if (!isset($serviciosPorId[$servicioId])) {
        $errores[] = 'Por favor, selecciona un servicio válido.';
    }

    $fechaObj = DateTime::createFromFormat('Y-m-d', $v['fecha']);
    if(!$fechaObj || $fechaObj->format('Y-m-d') !== $v['fecha']) {
        $errores[] = 'Por favor, selecciona una fecha válida.';
    } elseif ($v['fecha'] < date('Y-m-d')) {
        $errores[] = 'La fecha no puede ser menor al dia de hoy.';
    }elseif ((int) $fechaObj->format('N') === 7) {
        $errores[] = 'Lo sentimos, no hay servicio los domingos.';
    }

    if (!preg_match('/^\d{2}:\d{2}$/', $v['hora']) || $v['hora'] < '10:00' || $v['hora'] > '19:00') {
        $errores[] = 'Selecciona una hora dentro del horario del estudio (10:00 a 19:00).';
    }

    $personas = (int) $v['num_personas'];
    if ($personas < 1 || $personas > 50) {
        $errores[] = 'Indica un número de personas entre 1 y 50.';
    }

    if (!$errores) {
        try {
            $horaSql = $v['hora'] . ':00';
            $check = db()->prepare(
                "SELECT id FROM reservas WHERE fecha = ? AND hora = ? AND estado <> 'cancelada'"
            );
            $check->execute([$v['fecha'], $horaSql]);

            if ($check->fetch()) {
                $errores[] = 'Ese horario ya está ocupado. Elige otra fecha u hora.';
            } else {
                $insert = db()->prepare(
                    'INSERT INTO reservas (usuario_id, servicio_id, fecha, hora, num_personas, notas, estado)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $insert->execute([
                    (int) $_SESSION['usuario_id'],
                    $servicioId,
                    $v['fecha'],
                    $horaSql,
                    $personas,
                    $v['notas'] !== '' ? $v['notas'] : null,
                    'pendiente',
                ]);

                setFlash('ok', '¡Reserva registrada correctamente! Pronto la confirmaremos.');
                header('Location: mis_reservas.php');
                exit;
            }
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo guardar tu reserva. Intenta más tarde.';
        }
    }
}

$titulo = 'Reservar sesión';
$extraJs = 'assets/js/reservas.js';
require __DIR__ . '/includes/header.php';
?>
<h1>Reservar sesión</h1>

<div id="errores" class="alerta error" <?= $errores ? '' : 'hidden' ?>>
    <?php foreach ($errores as $m): ?>
        <p><?= e($m) ?></p>
    <?php endforeach; ?>
</div>

<div class="dos-col">
    <section>
        <form class="formulario tarjeta" action="reservar.php" method="post">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">

            <label>Servicio
                <select id="servicio" name="servicio_id" required>
                    <option value="">Selecciona un servicio...</option>
                    <?php foreach ($servicios as $s): ?>
                        <option
                            value="<?= (int) $s['id'] ?>"
                            data-precio="<?= e($s['precio']) ?>"
                            <?= (string) $s['id'] === $v['servicio_id'] ? 'selected' : '' ?>
                        >
                            <?= e($s['nombre']) ?> ($<?= number_format($s['precio']) ?> MXN · <?= e($s['duracion_texto']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <p id="total" class="precio"></p>

            <label>Fecha
                <input type="date" id="fecha" name="fecha" value="<?= e($v['fecha']) ?>" required>
            </label>

            <label>Hora (10:00 a 19:00)
                <input type="time" id="hora" name="hora" value="<?= e($v['hora']) ?>" required>
            </label>

            <label>Número de personas
                <input type="number" id="personas" name="num_personas" min="1" max="50" value="<?= e($v['num_personas']) ?>" required>
            </label>

            <label>Notas (opcional)
                <textarea id="notas" name="notas" rows="4"><?= e($v['notas']) ?></textarea>
            </label>

            <p><button class="btn" type="submit">Confirmar reserva</button></p>
        </form>
    </section>

    <aside class="tarjeta">
        <h3>Antes de reservar</h3>
        <ul>
            <li>Horario: lunes a sábado, 10:00 a 19:00.</li>
            <li>Llega 10 minutos antes de tu cita.</li>
            <li>Anticipo del 50% para confirmar tu sesión.</li>
            <li>Reprograma o cancela con al menos 48 horas de anticipación.</li>
        </ul>
    </aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>