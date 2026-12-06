# Sistema Web para la Gestión de Servicios de un Estudio Fotográfico

Aplicación web desarrollada para la materia **Desarrollo de Aplicaciones Web** que permite consultar el catálogo de servicios y portafolio de un estudio fotográfico, enviar mensajes de contacto, crear cuentas de cliente, reservar y cancelar sesiones en línea, y gestionar reservas y mensajes desde un panel de administración.

## Integrantes

- **Osmar Javier Hernandez Prado**
- **Angel Ulises Palacios Campos**

---

## Características principales

- **11 páginas navegables** (+ cierre de sesión), con plantilla compartida (`includes/header.php` y `includes/footer.php`).
- **Diseño editorial y responsivo (CSS3 puro):** variables CSS, tipografía `Playfair Display` + `Inter`, Grid/Flexbox adaptable, tablas con desplazamiento horizontal y 3 breakpoints (`900px`, `768px`, `480px`).
- **Interactividad en JavaScript:** menú hamburguesa en móvil, filtro de galería por categoría (con soporte para `?cat=...`), visor *lightbox*, validación de formularios, cálculo en vivo del total estimado, límites de fecha/horario y confirmación al cancelar reservas.
- **Backend en PHP + MySQL (PDO):** sentencias preparadas contra SQL Injection, escape de salida `e()` contra XSS, tokens CSRF (`hash_equals`), patrón PRG (*Post-Redirect-Get*) y contraseñas cifradas con `password_hash()` / `password_verify()`.
- **Manejo de sesiones y roles:** control de acceso con `requireLogin()` y `requireAdmin()`, menú dinámico según sesión, mensajes flash (`setFlash`/`getFlash`) y cierre completo de sesión y cookie en `logout.php`.
- **Base de datos relacional (InnoDB / `utf8mb4`):** 4 tablas relacionadas (`usuarios`, `servicios`, `reservas`, `mensajes_contacto`) con llaves foráneas (`ON DELETE CASCADE` / `ON DELETE RESTRICT`) y prevención de empalme de horarios.

---

## Tecnologías utilizadas

- **Frontend:** HTML5 semántico, CSS3, JavaScript (ES6+)
- **Backend:** PHP 8+ (PDO, sesiones nativas)
- **Base de datos:** MySQL 8+ / MariaDB (`utf8mb4`)

---

## Estructura del proyecto

```text
proyecto-estudio-fotografico/
├── .gitignore
├── README.md
├── assets/
│   ├── css/
│   │   └── styles.css
│   ├── img/
│   │   └── ejemplo1.jpg ... ejemplo12.jpg
│   └── js/
│       ├── main.js
│       └── reservas.js
├── config/
│   ├── db.example.php        # Plantilla de conexión PDO (versionada)
│   └── db.php                # Credenciales locales (ignorada en Git)
├── database/
│   ├── schema.sql            # Creación de BDD y tablas
│   └── seed.sql              # Datos iniciales y cuentas de prueba
├── includes/
│   ├── auth.php              # Sesiones, roles, CSRF/XSS y flashes
│   ├── header.php            # Cabecera HTML y navbar dinámico
│   └── footer.php            # Pie de página y carga de scripts
├── index.php                 # Inicio y servicios destacados
├── servicios.php             # Catálogo y tabla dinámica de precios
├── portafolio.php            # Categorías de portafolio
├── ejemplos.php              # Galería filtrable con visor lightbox
├── nosotros.php              # Historia, misión, visión y equipo
├── contacto.php              # Formulario de contacto (guarda en BDD)
├── registro.php              # Alta de clientes
├── login.php                 # Inicio de sesión
├── logout.php                # Cierre de sesión
├── reservar.php              # Formulario de reserva (requiere sesión)
├── mis_reservas.php          # Historial y cancelación del cliente
└── admin.php                 # Panel de administración (solo rol admin)
```

---

## Instalación y ejecución local

### Requisitos previos
- PHP 8.1 o superior con extensión `pdo_mysql` habilitada
- MySQL 8+ (o XAMPP / Laragon / MAMP)

### 1. Clonar el repositorio
```bash
git clone git@github.com:OsmarGHz/proyecto-estudio-fotografico.git
cd proyecto-estudio-fotografico
```

### 2. Crear y poblar la base de datos
Asegúrate de tener MySQL iniciado (en macOS con Homebrew: `brew services start mysql`) e importa los scripts SQL:

```bash
mysql -u root < database/schema.sql
mysql -u root < database/seed.sql
```
*(Si tu usuario `root` tiene contraseña, agrega `-p`: `mysql -u root -p < database/schema.sql`.)*

### 3. Configurar la conexión local
Copia la plantilla de conexión y ajusta tus credenciales locales si es necesario:

```bash
cp config/db.example.php config/db.php
```
*(El archivo `config/db.php` está listado en `.gitignore` para no subir credenciales personales al repositorio.)*

### 4. Levantar el servidor local
- **Con el servidor integrado de PHP (macOS / Linux / Windows CLI):**
  ```bash
  php -S localhost:8000
  ```
  Abre `http://localhost:8000/` en tu navegador.
- **Con XAMPP / MAMP:** coloca la carpeta dentro de `htdocs/` y abre `http://localhost/proyecto-estudio-fotografico/`.

---

## Cuentas de prueba (`database/seed.sql`)

| Rol | Correo | Contraseña | Acceso |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@estudio.com` | `admin123` | Panel completo (`admin.php`), gestión de reservas y mensajes de contacto |
| **Cliente** | `cliente@estudio.com` | `cliente123` | Reservar sesiones (`reservar.php`) y consultar/cancelar citas (`mis_reservas.php`) |
