<?php
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }

    require_once __DIR__ . '/../config/db.php';

    function estaLogueado(): bool {
        return isset($_SESSION['usuario_id']);
    }

    function esAdmin(): bool {
        return estaLogueado() && (($_SESSION['usuario_rol'] ?? '') === 'admin');
    }

    function nombreUsuario(): string {
        return $_SESSION['usuario_nombre'] ?? '';
    }

    function requireLogin(): void {
        if(!estaLogueado()) {
            setFlash('info', 'Inicia sesión o crea una cuenta para reservar tu sesión.');
            header('Location: login.php');
            exit;
        }
    }

    function requireAdmin(): void {
        if(!estaLogueado()) {
            header('Location: login.php');
            exit;
        }
        if(!esAdmin()) {
            header('Location: index.php');
            exit;
        }
    }

    function e(?string $texto): string {
        return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
    }

    function setFlash(string $tipo, string $mensaje): void {
        $_SESSION['flash'] = [
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        ];
    }

    function getFlash(): ?array {
        if(!isset($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

