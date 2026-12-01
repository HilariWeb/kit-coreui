# Starter Kit Laravel & CoreUI Admin Boilerplate

![PHP Version](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![CoreUI](https://img.shields.io/badge/CoreUI-5.x-321FDB?style=for-the-badge&logo=coreui&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green.style=for-the-badge)

Un **Starter Kit / Boilerplate profesional, moderno y listo para producción** que integra el framework **Laravel** con la plantilla administrativa **CoreUI (Bootstrap 5)**. Diseñado con altos estándares de arquitectura limpia, experiencia de usuario (UX), soporte multi-tema nativo (Light & Dark Mode), localización completa al español y cero dependencias obligatorias de compilación frontend.

---

## 📸 Capturas de Pantalla (Modo Claro vs Modo Oscuro)

| Modo Claro (Light Mode) | Modo Oscuro (Dark Mode) |
| :---: | :---: |
| ![Modo Claro](public/assets/img/screenshot-light.svg) | ![Modo Oscuro](public/assets/img/screenshot-dark.svg) |
| *Diseño limpio con realce azul primario en navegación y botones de acción* | *Contraste optimizado, preservación de colores y alertas SweetAlert2 adaptadas* |

---

## ✨ Características Principales

- **Laravel 13 & PHP 8.3+:** Arquitectura moderna utilizando tipado estricto, atributos Eloquent y prácticas PSR-12.
- **100% en Español:** Configuración nativa `'locale' => 'es'` con traducciones completas en `lang/es/` para autenticación, validación, paginación y contraseñas.
- **Soporte Multi-Tema (Claro / Oscuro / Sistema):** Detección automática y conmutador visual en tiempo real con persistencia en `localStorage`. El elemento activo del sidebar se resalta en **Azul Primario (`#0d6efd`)** con texto e iconos en blanco en ambos temas.
- **Sin necesidad de NPM/Vite obligatorio:** Los assets estáticos (CoreUI, Bootstrap Icons, SweetAlert2) se incluyen precompilados y optimizados en `public/assets/`, permitiendo clonar y ejecutar inmediatamente con PHP.
- **Módulo CRUD de Usuarios Completo:**
  - Buscador en tiempo real por nombre y correo con persistencia de query string (`$users->appends(request()->query())`).
  - Paginación personalizada en Bootstrap 5 con contador alineado a la izquierda (*"Mostrando X a Y de Z resultados"*) y controles de página a la derecha.
  - Numeración correlativa continua en tabla mediante `$users->firstItem() + $loop->index`.
  - Paleta de color funcional: **Azul Primario** (Listado/Crear), **Verde Éxito** (Edición), **Rojo Peligro** (Eliminación).
  - Edición inteligente de contraseñas: campo opcional que conserva la clave actual si se deja en blanco.
  - **Protección contra auto-eliminación:** El usuario autenticado no puede eliminarse a sí mismo (bloqueado visualmente en la interfaz y validado con error HTTP 403 en el backend).
- **Notificaciones SweetAlert2:** Toasts animados para operaciones exitosas y modal de confirmación interactivo antes de enviar cualquier formulario de eliminación (`DELETE`).
- **Pruebas Automatizadas:** Suite completa con PHPUnit (`tests/Feature/UserControllerTest.php` y `tests/Feature/AuthTest.php`) que validan todas las reglas de negocio.

---

## 🛠️ Requisitos del Sistema

- **PHP:** `>= 8.3` (Extensiones recomendadas: `pdo_sqlite`, `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `curl`).
- **Composer:** `>= 2.x`.
- **Base de Datos:** SQLite (configurada por defecto para desarrollo instantáneo), MySQL, MariaDB o PostgreSQL.
- **Servidor Web / Entorno Local:** WampServer, Laragon, XAMPP, Docker o el servidor embebido `php artisan serve`.

---

## 🚀 Guía Rápida de Instalación en 4 Pasos

### Paso 1: Descargar el Proyecto
Descarga el paquete comprimido directamente desde el siguiente enlace y descomprímelo en tu equipo (o consulta más recursos en [hilariplay.com/larastack](https://hilariplay.com/larastack)):

- **Descarga directa:** [StarterKitCoreUI.zip](https://hilariweb.com/files/StarterKitCoreUI.zip)

```bash
curl -LO https://hilariweb.com/files/StarterKitCoreUI.zip
cd StarterKitCoreUI
```

### Paso 2: Instalar Dependencias de PHP
Ejecuta Composer para instalar las dependencias del backend:

```bash
composer install
```

### Paso 3: Configurar Variables de Entorno y Clave de App
Copia el archivo `.env.example` a `.env` (si aún no existe), configura los datos de conexión a tu base de datos y genera la clave criptográfica:

```bash
cp .env.example .env
```

Configura los datos de conexión en `.env` (o mantén `DB_CONNECTION=sqlite` por defecto):

```env
APP_NAME="CoreUI Starter Kit"
APP_LOCALE=es
APP_FALLBACK_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kit_coreui
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan key:generate
```

### Paso 4: Ejecutar Migraciones con Datos de Prueba y Servir
Ejecuta la migración con semillero para crear la base de datos y los usuarios de prueba:

```bash
php artisan migrate --seed
php artisan serve
```

¡Listo! Abre tu navegador en **`http://localhost:8000`**.

---

## 🔑 Credenciales de Acceso Inicial

El semillero `DatabaseSeeder` crea automáticamente una cuenta de administrador y 10 usuarios de prueba para explorar la paginación y búsqueda:

| Rol | Correo Electrónico | Contraseña |
| :--- | :--- | :--- |
| **Administrador** | `admin@admin.com` | `12345678` |

---

## 🧪 Ejecución de Pruebas Automatizadas y Calidad de Código

Para verificar la integridad del sistema y las reglas de negocio:

```bash
# Ejecutar todas las pruebas con salida compacta
php artisan test --compact

# Verificar formato y estándares PSR-12 con Laravel Pint
vendor/bin/pint --test
```

---

## 🌐 Portafolio y Recursos

Este Starter Kit forma parte de la colección de arquitecturas y plantillas de **LaraStack**:
👉 **Visita nuestro portafolio:** [https://hilariplay.com/larastack](https://hilariplay.com/larastack)
