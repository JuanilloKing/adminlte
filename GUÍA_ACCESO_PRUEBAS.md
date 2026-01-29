# 🚀 GUÍA DE ACCESO Y PRUEBAS - MÓDULO DE TICKETS

## 📱 URLs de Acceso

### Gestión de Tickets
- **Listar Tickets**: `http://localhost/adminlte/ticket`
- **Crear Ticket**: `http://localhost/adminlte/ticket/create`
- **Ver Detalle**: `http://localhost/adminlte/ticket/{id}`
- **Editar Ticket**: `http://localhost/adminlte/ticket/{id}/edit`

### Otros Módulos (Con Estética Actualizada)
- **Gestión de Clientes**: `http://localhost/adminlte/clientes`
- **Gestión de Productos**: `http://localhost/adminlte/producto`
- **Gestión de Empleados**: `http://localhost/adminlte/empleado`
- **Gestión de Pedidos**: `http://localhost/adminlte/pedido`

---

## 🧪 Casos de Prueba Recomendados

### Prueba 1: Crear un Ticket
1. Acceder a `http://localhost/adminlte/ticket/create`
2. Seleccionar un cliente de la lista
3. Ingresar número de factura (ej: FACT-12345)
4. Seleccionar fecha actual
5. Ingresar un total (ej: 150.50)
6. Seleccionar estado "Pendiente"
7. Hacer clic en "Guardar Ticket"
8. Verificar que aparece mensaje de éxito

### Prueba 2: Listar Tickets
1. Acceder a `http://localhost/adminlte/ticket`
2. Verificar que se muestran todos los tickets
3. Observar los estados con sus respectivos colores:
   - 🟢 Verde para "Pagada"
   - 🟡 Naranja para "Pendiente"
   - 🔴 Rojo para "Cancelada"
4. Ver que cada fila tiene 3 botones de acción

### Prueba 3: Editar Ticket
1. Desde la lista de tickets, hacer clic en el botón editar (ícono lápiz)
2. Modificar el estado a "Pagada"
3. Cambiar el total
4. Hacer clic en "Actualizar"
5. Verificar que los cambios se reflejan en la lista

### Prueba 4: Ver Detalle del Ticket
1. Desde la lista de tickets, hacer clic en el botón ver (ícono ojo)
2. Verificar que se muestran todos los datos:
   - Número de factura
   - Nombre del cliente
   - Fecha
   - Total
   - Estado actual
3. Ver botones de "Editar" y "Eliminar" al pie

### Prueba 5: Eliminar Ticket
1. Desde el detalle del ticket o lista, hacer clic en eliminar (ícono papelera)
2. Confirmar la eliminación
3. Verificar que desaparece de la lista
4. Nota: Usa soft deletes, no elimina permanentemente de BD

### Prueba 6: Validación de Datos
1. Intentar crear un ticket sin seleccionar cliente → Error
2. Intentar crear dos tickets con el mismo número de factura → Error
3. Intentar guardar un ticket sin total → Error
4. Intentar guardar total negativo → Error
5. Seleccionar estado inválido (directamente en DB) → Error

### Prueba 7: Relación con Cliente
1. Crear un ticket vinculado a un cliente
2. Editar el cliente (cambiar nombre)
3. Verificar que el nombre se actualiza en el ticket
4. Eliminar un cliente
5. Verificar que sus tickets también se eliminan (cascada)

### Prueba 8: Interfaz Futurista
1. Verificar gradientes en headers
2. Pasar mouse sobre filas de tabla → cambio de color
3. Pasar mouse sobre botones → efecto de sombra
4. Verificar que los iconos se muestren correctamente
5. Verificar que los formularios sean responsivos en móvil

---

## 🗂️ Estructura de Carpetas Importante

```
adminlte/
├── app/
│   ├── Models/
│   │   ├── Ticket.php                  ← Modelo de tickets
│   │   └── Cliente.php                 ← Actualizado con relaciones
│   └── Http/Controllers/
│       └── TicketController.php        ← Controlador CRUD
├── database/
│   ├── migrations/
│   │   └── 2026_01_29_200000_create_tickets_table.php
│   ├── factories/
│   │   ├── TicketFactory.php
│   │   └── ClienteFactory.php          ← Actualizado
│   └── seeders/
│       ├── TicketSeeder.php
│       └── DatabaseSeeder.php          ← Actualizado
├── routes/
│   └── web.php                         ← Rutas de tickets añadidas
└── resources/
    └── views/
        ├── tickets/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   ├── edit.blade.php
        │   └── show.blade.php
        ├── clientes/                   ← Estética actualizada
        ├── productos/                  ← Estética actualizada
        ├── empleados/                  ← Estética actualizada
        └── pedidos/                    ← Estética actualizada
```

---

## 💾 Comandos Útiles para Testing

### Ver Tickets en Base de Datos
```bash
php artisan tinker
>>> App\Models\Ticket::all()
>>> App\Models\Ticket::with('cliente')->get()
```

### Crear Ticket desde Terminal
```bash
php artisan tinker
>>> App\Models\Ticket::create([
...   'numero_factura' => 'FACT-TEST-001',
...   'cliente_id' => 1,
...   'fecha' => now(),
...   'total' => 500.00,
...   'estado' => 'Pendiente'
... ])
```

### Verificar Relación Cliente-Ticket
```bash
php artisan tinker
>>> $cliente = App\Models\Cliente::first()
>>> $cliente->tickets
>>> $ticket = App\Models\Ticket::first()
>>> $ticket->cliente
```

### Resetear Base de Datos
```bash
php artisan migrate:fresh --seed
```

---

## 🎨 Paleta de Colores por Módulo

### Encabezados (Gradientes)
- **Clientes**: `linear-gradient(135deg, #667eea 0%, #764ba2 100%)` - Púrpura
- **Productos**: `linear-gradient(135deg, #f093fb 0%, #f5576c 100%)` - Rosa
- **Empleados**: `linear-gradient(135deg, #fa709a 0%, #fee140 100%)` - Naranja
- **Pedidos**: `linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)` - Cyan
- **Tickets**: `linear-gradient(135deg, #667eea 0%, #764ba2 100%)` - Púrpura

### Estados (Badges)
- **Éxito/Pagada**: `linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%)` - Verde
- **Pendiente**: `linear-gradient(135deg, #fa709a 0%, #fee140 100%)` - Naranja
- **Error/Cancelada**: `linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%)` - Rojo

---

## 🔐 Validaciones Implementadas

### Campo: numero_factura
- ✅ Requerido
- ✅ Único en la tabla
- ✅ Tipo string
- ✅ Máximo 255 caracteres

### Campo: cliente_id
- ✅ Requerido
- ✅ Debe existir en tabla clientes
- ✅ Tipo BigInteger unsigned
- ✅ Foreign key con cascada

### Campo: fecha
- ✅ Requerido
- ✅ Tipo date
- ✅ Formato válido (YYYY-MM-DD)

### Campo: total
- ✅ Requerido
- ✅ Tipo numérico
- ✅ Mínimo 0
- ✅ 2 decimales

### Campo: estado
- ✅ Requerido
- ✅ Solo: 'Pagada', 'Pendiente', 'Cancelada'
- ✅ Enum en la base de datos

---

## 🐛 Troubleshooting

### Problema: "Field 'cliente' doesn't have a default value"
**Solución**: Asegúrate de que siempre selecciones un cliente al crear un ticket.

### Problema: "SQLSTATE[23000]: Integrity constraint violation"
**Solución**: El número de factura ya existe. Usa un número único.

### Problema: Los colores no se ven correctamente
**Solución**: Limpiar caché del navegador (Ctrl+Shift+Delete) y recargar.

### Problema: La tabla no se ve responsive
**Solución**: Verificar que Bootstrap 5 está cargado en el layout master.

---

## 📊 Datos de Prueba Disponibles

Al ejecutar `php artisan migrate:fresh --seed`, se crean automáticamente:
- **Clientes**: 10 registros
- **Productos**: 10 registros
- **Empleados**: 10 registros
- **Pedidos**: Varios registros
- **Tickets**: 15 registros

Todos con datos fake realistas generados por Faker.

---

## ✅ Checklist de Verificación Final

- [ ] CRUD de tickets completamente funcional
- [ ] Foreign key cliente_id funcionando correctamente
- [ ] Soft deletes eliminando sin borrar permanentemente
- [ ] Estética futurista en todas las vistas
- [ ] Botones con gradientes y animaciones
- [ ] Estados de ticket con colores diferenciados
- [ ] Validación de datos funcionando
- [ ] Mensajes de éxito y error apareciendo
- [ ] Responsive en móvil
- [ ] Relaciones de modelos establecidas
- [ ] Base de datos poblada con datos de prueba

---

**Documento actualizado**: 29 de Enero de 2026  
**Estado**: Listo para pruebas ✅
