# Recetas Curiosas — Aplicación Web Transaccional MVC (PHP 8 + MariaDB)

**Evidencia de Desempeño Unidad 3: Desarrollo del Back-end**  
- **Institución:** Universidad Politécnica del Estado de Morelos (UPEMOR)  
- **Carrera:** Ingeniería en Tecnologías de la Información e Innovación Digital (ITIID)  
- **Asignatura:** Aplicaciones Web  
- **Docente:** Nancy Zuñiga E.  
- **Integrantes del equipo:**
  - Tovar Cortez Luisa Anael
  - de la Peña Hernandez Emmanuel
- **Repositorio público:** https://github.com/Emmanuel280706/RecetasCuriosas

---

## Arquitectura y Patrones Implementados

El proyecto sigue el patrón arquitectónico **MVC (Modelo–Vista–Controlador)** bajo Programación Orientada a Objetos (PHP 8+) con los siguientes patrones de diseño:

1. **Front Controller** (`public/index.php`, `src/FrontController.php`, `.htaccess` y `public/.htaccess`): Centraliza todas las peticiones HTTP y resuelve dinámicamente las rutas hacia las vistas y controladores.
2. **Singleton**: Implementado en `MyConnection` (conexión PDO), `SimpleLogger` (registro de eventos en `logs/app.log`) y en los controladores (`ControllerUser`, `ControllerCategory`, `ControllerRecipe`).
3. **Entidad (Entity)** (`src/persistence/entity/`): Clases `User`, `Category` y `Recipe`.
4. **Repositorio (Repository)** (`src/persistence/repository/`): Clase abstracta `Repository` con operaciones CRUD genéricas usando **exclusivamente consultas preparadas PDO**, heredada por `RepositoryUser`, `RepositoryCategory` y `RepositoryRecipe`.
5. **Controlador (Controller)** (`src/controller/`): Clase abstracta `Controller` con validación, manejo de sesión (`requireAuth()`), mensajes flash y redirecciones seguras.
6. **Logger** (`src/utils/SimpleLogger.php`): Registra eventos `INFO`, `WARNING` y `ERROR` en `logs/app.log`.

---

## Módulos y Control de Acceso

- **Portada Digital (`/`)**: Datos académicos, integrantes, enlace al repositorio de GitHub, propósito del sistema, estadísticas en tiempo real y accesos rápidos.
- **Recetas de Cocina (`/recipe/main`, `/recipe/detail`, `/recipe/new`, `/recipe/edit`, `/recipe/delete`)**: Catálogo público con búsqueda y filtros dinámicos (texto, categoría y dificultad) más vista de detalle con checklist interactivo. Las operaciones de creación, edición y eliminación requieren autenticación.
- **Categorías Culinarias (`/category/main`, `/category/new`, `/category/edit`, `/category/delete`)**: **Sección 100% restringida bajo autenticación (`$_SESSION`)** con CRUD completo e integridad referencial con las recetas.
- **Usuarios y Autenticación (`/user/login`, `/user/register`, `/user/logout`, `/user/main`)**: Inicio de sesión con `password_hash()` y `password_verify()`, registro público de nuevos usuarios, cierre de sesión seguro y CRUD administrativo protegido.

---

## Configuración de Base de Datos en DBeaver (MariaDB)

1. Inicia **Apache** y **MariaDB/MySQL** en XAMPP (o tu servicio local).
2. Abre **DBeaver** y conéctate a tu servidor MariaDB (`127.0.0.1`, puerto `3306`, usuario `root`, contraseña vacía por defecto).
3. Abre un nuevo Script SQL en DBeaver y ejecuta el archivo [`sql/database.sql`](sql/database.sql).
   - Esto crea automáticamente la base de datos `recetas_curiosas`, las tablas `user`, `category`, `recipe` y datos de prueba.
4. Si tus credenciales locales de MariaDB son distintas a `root` sin contraseña, puedes ajustarlas en `src/persistence/MyConnection.php` o mediante variables de entorno (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_PORT`).

### Credenciales de Prueba Pre-cargadas
- **Cuenta 1:** `admin@recetascuriosas.com` / `Admin123*`
- **Cuenta 2:** `chef@recetascuriosas.com` / `Chef123*`  
*(También puedes crear nuevas cuentas desde la opción **Registrarse** en la aplicación).*

---

## Ejecución Local (Apache / XAMPP)

1. Copia o enlaza la carpeta `RecetasCuriosas` dentro de `/opt/lampp/htdocs/` (o `C:\xampp\htdocs\` en Windows).
2. Abre en tu navegador:
   - `http://localhost/RecetasCuriosas/`  
   *(El `.htaccess` raíz redirige automáticamente hacia `public/index.php` manteniendo las URLs limpias).*
3. Opcionalmente, también puedes probarlo con el servidor embebido de PHP 8:
   ```bash
   php -S localhost:8000 -t public
   ```

---

## Subir Cambios a GitHub

El repositorio local ya cuenta con commits atómicos por cada módulo de la arquitectura MVC y tiene configurado el remoto `origin`. Para subirlo a GitHub:

```bash
git push -u origin main
```
