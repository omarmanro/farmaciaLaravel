# Prototipo de Sistema de Solicitud de Medicamentos

**Prototipo simple** desarrollado con Laravel para demostrar la funcionalidad core de solicitud de medicamentos y persistencia de datos usando el patrón MVC.

## Objetivo del Prototipo

Este es un **prototipo funcional** que se enfoca únicamente en:
- ✅ Mostrar catálogo de medicamentos
- ✅ Solicitar medicamentos con verificación de stock
- ✅ Persistir datos automáticamente
- ✅ Demostrar el patrón MVC en acción

## Funcionalidades Implementadas

### 🏗️ Arquitectura MVC
- **Modelos**: Medicamento, Pedido, LineaPedido (persistencia de datos)
- **Vistas**: Interfaz simple con Bootstrap 5
- **Controladores**: MedicamentoController, PedidoController
- **Servicios**: PedidoService y MedicamentoService (lógica de negocio)

### 💊 Catálogo de Medicamentos
- Lista de medicamentos disponibles
- Búsqueda por nombre, código o laboratorio
- Visualización de stock disponible
- Información detallada (precio, laboratorio, vencimiento)

### � Solicitud de Medicamentos
- Formulario para seleccionar medicamentos
- Verificación automática de disponibilidad
- Cálculo de totales en tiempo real
- Persistencia automática en base de datos

### 💾 Persistencia de Datos
- Actualización automática de stock
- Registro completo de solicitudes
- Historial de todas las transacciones
- Relaciones entre tablas mantenidas

## Modelos y Relaciones

### Medicamento
```php
- id, nombre, descripcion, precio, stock
- codigo_medicamento, laboratorio, fecha_vencimiento
- activo (boolean)
- Relación: hasMany(LineaPedido)
```

### Pedido
```php
- id, user_id, numero_pedido, estado, total
- fecha_pedido, observaciones
- Relaciones: belongsTo(User), hasMany(LineaPedido)
```

### LineaPedido
```php
- id, pedido_id, medicamento_id, cantidad
- precio_unitario, subtotal
- Relaciones: belongsTo(Pedido), belongsTo(Medicamento)
```

## Servicios de Lógica de Negocio

### PedidoService
- `crearPedido()`: Crea pedidos con validación
- `procesarPedido()`: Verifica stock y actualiza inventario
- `cancelarPedido()`: Cancela pedidos y restaura stock
- `obtenerPedidosUsuario()`: Consulta historial de pedidos

### MedicamentoService
- `obtenerMedicamentosDisponibles()`: Lista medicamentos activos con stock
- `verificarDisponibilidad()`: Valida disponibilidad de múltiples medicamentos
- `actualizarStock()`: Gestiona inventario
- `obtenerEstadisticas()`: Genera reportes de inventario

## Instalación Rápida

1. **Las migraciones y datos ya están configurados**
```bash
# Ya ejecutado:
php artisan migrate
php artisan db:seed
```

2. **Iniciar el prototipo**
```bash
php artisan serve
```

3. **Acceder al sistema**
```
http://localhost:8000
```

¡Listo! El prototipo ya tiene datos de prueba cargados.

## Estructura de Base de Datos

### Tablas Principales
- `users`: Usuarios del sistema
- `medicamentos`: Catálogo de medicamentos
- `pedidos`: Órdenes de compra
- `lineas_pedido`: Detalle de medicamentos por pedido

### Relaciones
- Un Usuario puede tener muchos Pedidos (1:N)
- Un Pedido puede tener muchas Líneas de Pedido (1:N)
- Un Medicamento puede estar en muchas Líneas de Pedido (1:N)

## API Endpoints

### Medicamentos
- `GET /medicamentos` - Lista de medicamentos
- `GET /medicamentos/buscar` - Búsqueda de medicamentos
- `POST /medicamentos/verificar-disponibilidad` - Verificar stock
- `GET /medicamentos/estadisticas` - Estadísticas de inventario

### Pedidos
- `GET /pedidos` - Lista de pedidos del usuario
- `POST /pedidos` - Crear nuevo pedido
- `GET /pedidos/{id}` - Detalle de pedido
- `PUT /pedidos/{id}/cancelar` - Cancelar pedido
- `POST /api/pedidos/rapido` - Crear y procesar pedido

### Carrito
- `POST /carrito/agregar` - Agregar al carrito
- `DELETE /carrito/{id}` - Remover del carrito
- `DELETE /carrito` - Limpiar carrito

## Usuarios de Prueba

### Administrador
- Email: admin@farmacia.com
- Password: password

### Usuario Test
- Email: test@example.com
- Password: password

## Datos de Prueba

El sistema incluye un seeder que genera:
- 10 medicamentos comunes predefinidos
- 40 medicamentos adicionales aleatorios
- 10 medicamentos con stock bajo
- 5 medicamentos inactivos
- 12 usuarios de prueba

## Tecnologías Utilizadas

- **Backend**: Laravel 11, PHP 8.2+
- **Frontend**: Bootstrap 5, jQuery, Font Awesome
- **Base de Datos**: SQLite (configurable a MySQL/PostgreSQL)
- **Autenticación**: Laravel Breeze
- **Estilos**: Vite + CSS personalizado

## Características Técnicas

### Persistencia de Datos
- Modelos Eloquent con relaciones definidas
- Migraciones versionadas
- Seeders para datos iniciales
- Factories para pruebas

### Validaciones
- Validaciones de formulario en servidor
- Verificación de stock en tiempo real
- Validaciones AJAX para UX mejorada

### Seguridad
- Tokens CSRF en todas las operaciones
- Middleware de autenticación
- Sanitización de inputs
- Validación de permisos por rol

### Performance
- Eager loading en consultas relacionadas
- Índices de base de datos optimizados
- Paginación en listados grandes
- Cache de consultas frecuentes

## Próximas Mejoras

- [ ] Sistema de roles y permisos avanzado
- [ ] Notificaciones por email
- [ ] Dashboard de administración
- [ ] Reportes en PDF
- [ ] API REST completa
- [ ] Integración con sistemas de pago
- [ ] App móvil con React Native

## Contribuir

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## Licencia

Este proyecto está bajo la Licencia MIT. Ver `LICENSE` para más detalles.

## Contacto

- Email: contacto@farmaciaonline.com
- GitHub: [Tu perfil de GitHub]

---

**Farmacia Online** - Sistema de gestión farmacéutica desarrollado con Laravel y siguiendo las mejores prácticas de desarrollo web.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
