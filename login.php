<?php
require_once __DIR__ . '/includes/auth.php';

if (estaLogueado()){
    header('Location: ' . ( esAdmin() ? 'admin.php' : 'mis_reservas.php'));
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$errores = [];
$correo = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $correo = trim($_POST['correo'] ?? '');
    $pass = $_POST['pass'] ?? '';

    if(!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')){
        $errores[] = 'Lo sentimos, sesión inválida, recarga la página.';
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Escribe un correo electrónico válido.';
    }
    if ($pass === '') {
        $errores[] = 'Escribe tu contraseña.';
    }

    if(!$errores) {
        try {
            $stmt = db()->prepare('SELECT id, nombre, password_hash, rol FROM usuarios WHERE correo = ?');
            $stmt->execute([$correo]);
            $usuario = $stmt->fetch();

            if($usuario && password_verify($pass, $usuario['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = (int) $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_rol'] = $usuario['rol'];

                setFlash('ok', 'Bienvenido, ' . $usuario['nombre'] . '.');
                header('Location: ' . (esAdmin() ? 'admin.php' : 'mis_reservas.php'));
                exit;
            }else{
                $errores[] = 'Lo sentimos, Correo o contraseña incorrectos.';
            }
        }catch (PDOException $ex) {
            $errores[] = 'Lo sentimos, no se pudo iniciar sesión. Intenta más tarde.';
        }
    }
}

$titulo = 'Iniciar sesión';
require __DIR__ . '/includes/header.php';
?>
<h1>Iniciar Sesión</h1>

<div id="errores" class="alerta error" <?= $errores ? '' : 'hidden' ?>>
    <?php foreach ($errores as $m): ?>
        <p><?= e($m) ?></p>
    <?php endforeach; ?>
</div>

<form action="login.php" class="formulario tarjeta" method="post">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">

    <label>Correo electrónico
        <input type="email" name="correo" value="<?= e($correo) ?>" required>
    </label>

    <label>Contraseña
        <input type="password" name="pass" required>
    </label>

    <p><button class="btn" type="submit">Entrar</button></p>
</form>

<p class="mt">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>