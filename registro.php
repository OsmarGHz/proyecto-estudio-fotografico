<?php
require_once __DIR__ . '/includes/auth.php';

if(estaLogueado()){
    header('Location: mis_reservas.php');
    exit;
}

if(empty($_SESSION['csrf'])){
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$errores = [];
$v = [
    'nombre' => '',
    'correo' => '',
    'telefono' => '',
];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $v['nombre'] = trim($_POST['nombre'] ?? '');
    $v['correo'] = trim($_POST['correo'] ?? '');
    $v['telefono'] = trim($_POST['telefono'] ?? '');
    $pass = $_POST['pass'] ?? '';
    $pass2 = $_POST['pass2'] ?? '';

    if(!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')){
        $errores[] = 'Lo sentimos, Sesion invalida, recarga la pagina';
    }

    if (mb_strlen($v['nombre']) < 3) {
        $errores[] = 'El nombre debe tener al menos 3 caracteres';
    }

    if (!filter_var($v['correo'], FILTER_VALIDATE_EMAIL)){
        $errores[] = 'Lo sentimos, el correo no es valido';
    }

    if (!preg_match('/^[0-9 +()-]{7,20}$/', $v['telefono'])){
        $errores[] = 'Lo sentimos, el telefono no es valido';
    }

    if(strlen($pass) < 6){
        $errores[] = 'La contraseña debe tener al menos 6 caracteres';
    }

    if ($pass !== $pass2) {
        $errores[] = 'Las contraseñas no coinciden';
    }

    if (!$errores) {
        try {
            $stmt = db()->prepare('SELECT id FROM usuarios WHERE correo = ?');
            $stmt -> execute([$v['correo']]);
            
            if ($stmt->fetch()) {
                $errores[] = 'El correo ya esta registrado en una cuenta existente';
            } else{
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $insert = db()->prepare('INSERT INTO usuarios (nombre, correo, telefono, password_hash, rol) VALUES (?, ?, ?, ?, ?)');
                $insert->execute([$v['nombre'], $v['correo'], $v['telefono'], $hash, 'cliente']);
                setFlash('ok', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
                header('Location: login.php');
                exit;
            }
        } catch (PDOException $ex) {
            $errores[] = 'Lo sentimos, No se pudo completar el registro. Intenta mas tarde';
        }
    }
}

$titulo = 'Registrarse';
$extraJs =  'assets/js/reservas.js';
require __DIR__ . '/includes/header.php';
?>
<h1>Crea tu cuenta!</h1>
<div id="errores" class="alerta error" <?= $errores ? '' : 'hidden' ?>>
    <?php foreach ($errores as $m): ?> 
        <p><?= e($m) ?></p>
    <?php endforeach; ?>
</div>

<form class="formulario tarjeta" action="registro.php" method="post" data-validar-registro>
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">

    <label>Nombre Completo
        <input type="text" name="nombre" value="<?= e($v['nombre']) ?>" required minlength="3">
    </label>

    <label>Correo Electrónico
        <input type="email" name="correo" value="<?= e($v['correo']) ?>" required>
    </label>  
    
    <label>Teléfono
        <input type="tel" name="telefono" value="<?= e($v['telefono']) ?>" required>
    </label>

    <label>Contraseña
        <input type="password" name="pass" required minlength="6">
    </label>

    <label>Repetir contraseña
        <input type="password" name="pass2" required minlength="6">
    </label>

    <p><button class="btn" type="submit">Registrarme</button></p>
</form>

<p>¿Ya tienes cuenta? <a href="login.php">Inicia Sesión</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>