# AdminLTE - Entrega Laravel

## 📝 Descripción del Proyecto
Este proyecto es un **CRM** básico desarrollado como parte de la asignatura de acceso a datos de 2ºDAM. La aplicación permite gestionar las operaciones fundamentales básicas de una empresa a través de una interfaz navegable, coherente y funcional, utilizando el framework **Laravel 12**.

El sistema se compone de **5 módulos CRUD completos**:
1.  **Clientes (Obligatorio):** Gestión de contactos comerciales (Nombre, Email, Teléfono, Dirección).
2.  **Productos:** Productos existentes en la empresa.
3.  **Empleados:** Personal que trabaja en la empresa.
4.  **Pedidos:** Pedidos que se registran, junto conm su estado actual (pendiente, cancelado, pagado).
5.  **Tickets:** Gestión de tickets de soporte y reportes vinculados a clientes.

---

## 💻 Requisitos para ejecutarlo
Para el correcto funcionamiento de este proyecto, es necesario disponer de:
* **Servidor Local:** XAMPP (servicios de Apache y MySQL activos).
* **Lenguaje:** PHP 8.2 o superior.
* **Gestor de dependencias:** Composer.
* **Base de Datos:** MySQL.

---

## 🚀 Pasos básicos de instalación

1. ##### Clonar el repositorio:
~~~
   git clone [https://github.com/JuanilloKing/adminlte](https://github.com/JuanilloKing/adminlte)
   cd adminLTE
~~~

2. ##### Instalar dependencias de PHP:
~~~
    composer install
~~~
3. ##### Configurar el archivo de entorno:
* Copia el archivo de ejemplo:
* cp .env.example .env

4. ##### Crea una base de datos en phpMyAdmin (ej: adminLTE).
    Configura las credenciales en el archivo .env:
~~~
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=adminLTE
DB_USERNAME=root
DB_PASSWORD=
~~~

5. ##### Generar la clave de la aplicación:

~~~
php artisan key:generate
~~~
6. ##### Ejecutar las migraciones: Este paso creará todas las tablas necesarias (clientes, empleados, pedidos, etc.) en tu base de datos.

~~~
php artisan migrate
~~~
7. ##### Iniciar el servidor local:

~~~
php artisan serve
~~~
La aplicación estará disponible en: http://127.0.0.1:8000

## 🔑 Acceso al Sistema
Para acceder a las funcionalidades de gestión:
Usuario: admin@admin.com
Contraseña: adminadmin

## 🛠️ Tecnologías utilizadas
Framework: Laravel 12
Base de datos: MySQL (XAMPP)
Frontend: Blade Templates + Bootstrap / AdminLTE
Control de versiones: GitHub

---

## Rama entrega-2
Cambios principales realizados en esta entrega:
- Uso de plugins externos (DataTables): se integro DataTables por CDN y se aplico a los listados principales para busqueda, ordenacion y mejor visualizacion, junto con arreglos de pequeños fallos visuales por incopatibilidad de estilos.

- Uso de paginacion al mostrar datos en los index: los listados ahora tienen paginacion automatica y selector de cantidad de registros desde DataTables (5, 10, 15, todas)

- Subida de imagenes (foto del cliente): se agrego campo de imagen en crear/editar cliente, se almacena en storage y se muestra en el index.

- Subida y gestion de archivos (PDF del producto): se permite adjuntar un PDF en crear/editar producto, se muestra un enlace en index/detalle y se puede eliminar el PDF sin borrar el producto.

- Creacion y uso de roles (Admin, Usuario): se incorporo un campo de rol en usuarios y un helper para identificar administradores.

- Control de permisos en vistas: solo Admin puede borrar y eliminar PDF, los usuarios normales solo crean y editan; en empleados los no admin solo ven el index.


### Asignar rol admin
Para convertir el usuario admin@admin.com en administrador:
~~~
php artisan tinker
~~~
~~~
\App\Models\User::where('email', 'admin@admin.com')->update(['role' => 'admin']);
~~~