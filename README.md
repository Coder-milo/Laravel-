# Laravel Product Management System 🚀

Este es un sistema de gestión de productos desarrollado con **Laravel 12**, **Inertia.js**, **Vue 3** y **Tailwind CSS**. Incluye funcionalidades avanzadas como gestión de roles (Admin/User), subida de imágenes y una suite completa de pruebas con Pest.

## 🛠️ Requisitos
- **Docker** y **Docker Compose**
- (Opcional) PHP 8.4 y Composer localmente

## 🚀 Instalación y Ejecución rápida (Docker)

1.  **Clonar el repositorio** e ingresar a la carpeta del proyecto.
2.  **Iniciar Docker Compose**:
    ```bash
    docker compose up -d --build
    ```
3.  **Instalar dependencias y configurar la base de datos**:
    ```bash
    # Instalar dependencias de PHP
    docker compose exec app composer install

    # Instalar dependencias de JS y compilar assets
    docker compose exec app npm install
    docker compose exec app npm run build

    # Ejecutar migraciones y seeders
    docker compose exec app php artisan migrate:fresh --seed

    # Crear enlace simbólico para imágenes
    docker compose exec app php artisan storage:link
    ```
4.  **Acceder a la aplicación**:
    [http://localhost:8001](http://localhost:8001)

---

## 👥 Usuarios de Prueba
Al ejecutar los seeders, se crean las siguientes cuentas por defecto:
-   **Administrador**:
    -   Email: `admin@example.com`
    -   Contraseña: `password`
-   **Usuario Regular**:
    -   Email: `user@example.com`
    -   Contraseña: `password`

---

## 🛠️ Cómo crear un Administrador desde Tinker
Si necesitas crear un usuario con rol de administrador manualmente sin usar los seeders, puedes usar **Artisan Tinker**:

1.  Entra a Tinker:
    ```bash
    docker compose exec app php artisan tinker
    ```
2.  Ejecuta el siguiente comando dentro de Tinker:
    ```php
    App\Models\User::create([
        'name' => 'Admin Manual',
        'email' => 'admin_nuevo@example.com',
        'password' => bcrypt('tu_contraseña_aqui'),
        'role' => 'admin'
    ]);
    ```

---

## ✨ Funcionalidades Principales
-   **Gestión de Imágenes**: Subida de imágenes de productos con vista previa, almacenamiento en el disco público y eliminación automática del archivo físico al borrar el producto.
-   **Sistema de Roles**: 
    -   **Admin**: Puede ver, editar y eliminar cualquier producto del sistema.
    -   **User**: Solo puede gestionar sus propios productos.
-   **Seguridad**: El registro público crea usuarios con el rol `user` por defecto. Los administradores deben ser designados manualmente.
-   **Tests**: Suite de 25 tests con **Pest** que cubren modelos, controladores y carga de archivos.
    ```bash
    docker compose exec app php artisan test
    ```

---

## 📦 Stack Tecnológico
-   **Backend**: Laravel 12 (PHP 8.4)
-   **Frontend**: Vue 3 + Inertia.js (Vite)
-   **Base de Datos**: MySQL 8.0
-   **Estilos**: Tailwind CSS
-   **Pruebas**: Pest Framework
