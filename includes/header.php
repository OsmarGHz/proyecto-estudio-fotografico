<?php
require_once __DIR__ . '/auth.php';

$flash = getFlash();
$paginaActual = basename($_SERVER['PHP_SELF'] ?? 'index.php');

$navItems = [
    'index.php' => 'Inicio',
    'servicios.php' => 'Servicios',
    'portafolio.php' => 'Portafolio',
    'ejemplos.php' => 'Ejemplos',
    'nosotros.php' => 'Nosotros',
    'contacto.php' => 'Contacto',
    'reservar.php' => 'Reservar',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Inicio') ?> | Estudio Fotográfico</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header class="site-header">
    <nav class="navbar container" aria-label="Navegación principal">
        <a class="brand" href="index.php">Estudio Fotográfico</a>
        <button type="button" id="menuToggle" class="menu-toggle" aria-expanded="false" aria-controls="navLinks" aria-label="Abrir menú">☰</button>
        <ul id="navLinks" class="nav-links">
            <?php foreach ($navItems as $archivo => $etiqueta): ?>
                <li>
                    <a href="<?= e($archivo) ?>"<?= $paginaActual === $archivo ? ' class="activo"' : '' ?>><?= e($etiqueta) ?></a>
                </li>
            <?php endforeach; ?>
            <?php if (estaLogueado()): ?>
                <li>
                    <a href="mis_reservas.php"<?= $paginaActual === 'mis_reservas.php' ? ' class="activo"' : '' ?>>Mis reservas</a>
                </li>
                <?php if (esAdmin()): ?>
                    <li>
                        <a href="admin.php"<?= $paginaActual === 'admin.php' ? ' class="activo"' : '' ?>>Admin</a>
                    </li>
                <?php endif; ?>
                <li class="nav-user">Hola, <?= e(nombreUsuario()) ?></li>
                <li><a class="btn btn-sec" href="logout.php">Cerrar sesión</a></li>
            <?php else: ?>
                <li><a class="btn btn-sec" href="login.php">Iniciar sesión</a></li>
                <li><a class="btn" href="registro.php">Registrarse</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main class="container">
    <?php if ($flash): ?>
        <p class="alerta <?= e($flash['tipo']) ?>"><?= e($flash['mensaje']) ?></p>
    <?php endif; ?>
