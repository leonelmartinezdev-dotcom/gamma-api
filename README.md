# Iniciar proyecto

1. Copiar el archivo de entorno:

```bash
cp .env.example .env
```

2. Configurar las variables de entorno:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=gamma-api
DB_USERNAME=laravel
DB_PASSWORD=password
```

3. Levantar los contenedores:

```bash
docker compose -f docker-compose.dev.yml up -d --build
```

4. Instalar dependencias y configurar Laravel:

```bash
docker exec -it gamma_app bash
composer install
php artisan key:generate
php artisan migrate --seed
```

Listo.

---

# Iniciar sesión

```bash
curl --location 'http://localhost:8080/api/account/login' \
--header 'Content-Type: application/json' \
--data-raw '{
    "email": "gamma@user.com",
    "password": "password"
}'
```

# Crear una orden

- Si el costo de los ítems supera los $500.000, se genera una `OrderApproval` asignada al usuario admin. Este posteriormente debería aprobarla para que la orden pueda ser aprobada.
- Se puede vincular la orden a otra pasando el id en `parent_order_id`

```bash
curl --location 'http://localhost:8080/api/orders' \
--header 'Content-Type: application/json' \
--header 'Authorization: Bearer TOKEN' \
--data '{
    "description": "Reparación de aire acondicionado",
    "priority": "high",
    "sector_id": 2,
    "order_type_id": 1,
    "items": [
        {
            "description": "Servicio técnico",
            "quantity": 1,
            "unit_price": 25000.00
        }
    ]
}'
```

# Obtener ordenes

Obtener ordenes filtrando por `estado` (pendiente, aprobado, rechazado), `sector_id` y `tipo` (mantenimiento, compra).

```bash
curl --location 'http://localhost:8080/api/orders?status=pendiente&sector_id=2&type=mantenimiento' \
--header 'Authorization: Bearer TOKEN'
```

# Aprobar una orden

**Validaciones:**

- Una orden en estado APROBADO o RECHAZADO no puede cambiar de estado.
- Una orden cuyo valor de ítems supere los $500.000 no puede ser aprobada sin una segunda validación del usuario admin.
- Las ordenes de COMPRA no se pueden aprobar si tienen una orden padre de MANTENIMIENTO en estado PENDIENTE.
- No se puede aprobar una orden si ya existe una en estado PENDIENTE para el mismo sector, tipo y descripción, creada en los últimos 7 días.

```bash
curl --location 'http://localhost:8080/api/orders/{ID}/approve' \
--header 'Content-Type: application/json' \
--header 'Authorization: Bearer TOKEN' \
--data '{
    "status_change_reason": "Todo OK"
}'
```

# Rechazar una orden

```bash
curl --location 'http://localhost:8080/api/orders/{ID}/reject' \
--header 'Content-Type: application/json' \
--header 'Authorization: Bearer TOKEN' \
--data '{
    "status_change_reason": "Falta de argumentos"
}'
```

# Validaciones extras

Para evitar condiciones de carrera al momento de cambiar el estado de una orden, se aplica el método `lockForUpdate()` de Laravel para evitar que dos usuarios actualicen simultáneamente una misma orden. Además, la operación se encapsula en una misma transacción para asegurar la consistencia de los datos hasta finalizar la operación.

# Mejoras

Para mejorar el rendimiento cuando la aplicación escale y reciba miles de solicitudes:

- Agregar índices a las tablas. Por ejemplo, a las columnas `description`, `sector` y `type` de las ordenes.
- Guardar en caché los datos de las tablas que no se actualizan con frecuencia, como los estados, tipos y sectores. Usaría una estrategia para revocar la caché desde los Observers de Laravel.
- Limitar la cantidad de solicitudes por intervalo de tiempo, por usuario y por IP usando Rate Limiting.
- Optimización de las consultas Eloquent.
- Scope global por sector.
