# 📊 Microservicio de Estadísticas

## ¿Qué es?

Un microservicio REST simple que proporciona estadísticas básicas de la aplicación MenuHub en formato JSON.

## Endpoints Disponibles

### 1. **Estadísticas Generales**
```
GET /api/stats
```

Retorna estadísticas generales de la aplicación:
- Total de usuarios
- Total de tiendas
- Total de productos
- Total de pedidos
- Información del sistema

**Ejemplo de respuesta:**
```json
{
    "status": "success",
    "timestamp": "2025-01-28 10:30:00",
    "data": {
        "users": {
            "total": 150,
            "active_today": 0
        },
        "stores": {
            "total": 25,
            "active": 20
        },
        "products": {
            "total": 500,
            "available": 450
        },
        "orders": {
            "total": 1200,
            "today": 15
        }
    },
    "system": {
        "php_version": "8.2.0",
        "environment": "development",
        "server_time": "2025-01-28 10:30:00"
    }
}
```

### 2. **Health Check**
```
GET /api/stats/health
```

Verifica el estado del microservicio y la conexión a la base de datos.

**Ejemplo de respuesta:**
```json
{
    "status": "healthy",
    "timestamp": "2025-01-28 10:30:00",
    "service": "Stats Microservice",
    "version": "1.0.0",
    "checks": {
        "database": "connected",
        "memory": {
            "usage": "2.5 MB",
            "peak": "3.2 MB",
            "limit": "128M"
        }
    }
}
```

### 3. **Estadísticas de Usuarios**
```
GET /api/stats/users
```

Estadísticas detalladas de usuarios.

**Ejemplo de respuesta:**
```json
{
    "status": "success",
    "data": {
        "total": 150,
        "by_role": {
            "user": 120,
            "tienda": 25,
            "admin": 5
        },
        "active_today": 0,
        "new_this_week": 0
    }
}
```

### 4. **Estadísticas de Tiendas**
```
GET /api/stats/stores
```

Estadísticas detalladas de tiendas.

**Ejemplo de respuesta:**
```json
{
    "status": "success",
    "data": {
        "total": 25,
        "active": 20,
        "pending": 3,
        "by_category": {
            "restaurante": 10,
            "cafeteria": 5,
            "supermercado": 10
        }
    }
}
```

## Uso

### Desde JavaScript:
```javascript
fetch('/api/stats')
    .then(response => response.json())
    .then(data => {
        console.log('Total usuarios:', data.data.users.total);
        console.log('Total tiendas:', data.data.stores.total);
    });
```

### Desde cURL:
```bash
curl http://localhost:8080/api/stats
```

### Desde PHP:
```php
$client = \Config\Services::curlrequest();
$response = $client->get('http://localhost:8080/api/stats');
$stats = json_decode($response->getBody(), true);
```

## Características

- ✅ Respuestas en JSON
- ✅ Manejo de errores
- ✅ Health check
- ✅ Estadísticas por categoría
- ✅ Información del sistema

## Mejoras Futuras

- [ ] Autenticación API (API keys)
- [ ] Caché de estadísticas
- [ ] Más métricas (ventas, productos más vendidos, etc.)
- [ ] Filtros por fecha
- [ ] Exportación a CSV

## Notas

- Este es un microservicio básico como ejemplo
- Las estadísticas son en tiempo real (pueden ser lentas con muchos datos)
- Para producción, considera agregar caché y autenticación




