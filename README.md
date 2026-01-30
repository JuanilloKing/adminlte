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