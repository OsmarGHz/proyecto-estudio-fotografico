USE estudio_fotografico;

INSERT INTO servicios (nombre, descripcion, duracion_texto, fotos_incluidas, precio, destacado, activo) VALUES
('Retrato de estudio', 'Sesión individual o de pareja, 1 hora, 15 fotos editadas.', '1 hora', 15, 800.00, 1, 1),
('Sesión familiar', 'Hasta 6 personas, 1.5 horas, 25 fotos editadas.', '1.5 horas', 25, 1500.00, 1, 1),
('Boda / evento', 'Cobertura de 6 horas y galería digital.', '6 horas', 100, 6000.00, 1, 1),
('Fotografía de producto', 'Fondo blanco o ambientado, 20 fotos.', '1 hora', 20, 1200.00, 0, 1),
('XV años', 'Sesión previa y cobertura del evento.', '5 horas', 80, 3500.00, 0, 1);

-- Contraseñas de prueba: admin123 (admin) y cliente123 (cliente)
INSERT INTO usuarios (nombre, correo, telefono, password_hash, rol) VALUES
('Administrador Estudio', 'admin@estudio.com', '2220000001', '$2y$12$ysMTTzTC8yeHuyHcx.Dn5eyb/xxvJ2D5qDgqteQKkD4kl8607ZQua', 'admin'),
('Cliente Prueba', 'cliente@estudio.com', '2220000002', '$2y$12$fVo.ilPlw61sldg4BHKIWexsPE/QpyEpDNbxGVifLCD1UHC2FIpN6', 'cliente');

INSERT INTO reservas (usuario_id, servicio_id, fecha, hora, num_personas, notas, estado) VALUES
(2, 1, '2026-12-05', '11:00:00', 2, 'Sesión en estudio con fondo neutro.', 'confirmada'),
(2, 2, '2026-12-12', '16:00:00', 5, NULL, 'pendiente');