# 🐳 Guía de Despliegue con Docker - MenuHub

## 📋 Requisitos Previos

- Docker instalado (versión 20.10 o superior)
- Docker Compose instalado (versión 2.0 o superior)
- Al menos 2GB de RAM disponible
- Puertos disponibles: 8080, 3306, 8081

## 🚀 Despliegue Rápido

### 1. Construir y levantar los contenedores

```bash
cd myr
docker-compose up -d --build
```

### 2. Verificar que los servicios estén corriendo

```bash
docker-compose ps
```

Deberías ver 3 contenedores:
- `codeigniter_app` (aplicación)
- `mysql_db` (base de datos)
- `phpmyadmin` (gestor de base de datos)

### 3. Acceder a la aplicación

- **Aplicación**: http://localhost:8080
- **phpMyAdmin**: http://localhost:8081
- **Base de datos**: localhost:3306

## 🔧 Configuración

### Variables de Entorno

Las variables de entorno están configuradas en `docker-compose.yml`. Para producción, considera:

1. Cambiar las contraseñas por defecto
2. Configurar `CI_ENVIRONMENT=production` en el archivo `.env` o en docker-compose.yml
3. Ajustar la configuración de la base de datos según tu entorno

### Base de Datos

La base de datos se inicializa automáticamente desde `login.sql` la primera vez que se crea el contenedor.

**Credenciales por defecto:**
- Usuario: `root`
- Contraseña: `12345`
- Base de datos: `login`

⚠️ **IMPORTANTE**: Cambia estas credenciales en producción.

## 📝 Comandos Útiles

### Ver logs
```bash
docker-compose logs -f app
docker-compose logs -f db
```

### Detener servicios
```bash
docker-compose down
```

### Detener y eliminar volúmenes (⚠️ elimina datos)
```bash
docker-compose down -v
```

### Reconstruir contenedores
```bash
docker-compose up -d --build --force-recreate
```

### Acceder al contenedor de la aplicación
```bash
docker exec -it codeigniter_app bash
```

### Ejecutar comandos de CodeIgniter
```bash
docker exec -it codeigniter_app php spark migrate
docker exec -it codeigniter_app php spark db:seed
```

## 🔒 Configuración para Producción

### 1. Cambiar contraseñas

Edita `docker-compose.yml` y cambia:
- `MYSQL_ROOT_PASSWORD`
- `MYSQL_PASSWORD` (si creas un usuario específico)

### 2. Configurar baseURL

Edita `app/Config/App.php` y cambia:
```php
public string $baseURL = 'https://tudominio.com/';
```

### 3. Configurar variables de entorno

Crea un archivo `.env` en la raíz del proyecto o ajusta las variables en `docker-compose.yml`:
```yaml
environment:
  - CI_ENVIRONMENT=production
  - MYSQL_HOST=db
  - MYSQL_USER=root
  - MYSQL_PASSWORD=tu_password_seguro
  - MYSQL_DATABASE=login
```

### 4. Configurar permisos

Los permisos se configuran automáticamente en el Dockerfile, pero verifica:
```bash
docker exec -it codeigniter_app ls -la writable/
```

### 5. Optimizaciones de producción

El Dockerfile ya incluye:
- ✅ OPcache habilitado
- ✅ Composer con autoloader optimizado
- ✅ Extensiones PHP necesarias
- ✅ Configuración de memoria y timeouts

## 🐛 Solución de Problemas

### Error: Puerto ya en uso
```bash
# Cambia los puertos en docker-compose.yml
ports:
  - "8081:80"  # Cambia 8080 por otro puerto
```

### Error: Permisos denegados
```bash
# Ajusta permisos del directorio writable
docker exec -it codeigniter_app chmod -R 775 writable/
docker exec -it codeigniter_app chown -R www-data:www-data writable/
```

### Error: Base de datos no conecta
```bash
# Verifica que el contenedor de DB esté corriendo
docker-compose ps db

# Revisa los logs
docker-compose logs db
```

### Limpiar y empezar de nuevo
```bash
docker-compose down -v
docker system prune -a
docker-compose up -d --build
```

## 📦 Estructura de Volúmenes

- `mysql_data`: Datos persistentes de MySQL
- `./writable`: Archivos de logs, cache y sesiones (montado como volumen)

## 🔄 Actualizar la Aplicación

1. Detén los contenedores:
```bash
docker-compose down
```

2. Actualiza el código (git pull, etc.)

3. Reconstruye y levanta:
```bash
docker-compose up -d --build
```

4. Si hay migraciones nuevas:
```bash
docker exec -it codeigniter_app php spark migrate
```

## 📞 Soporte

Si encuentras problemas:
1. Revisa los logs: `docker-compose logs`
2. Verifica que los puertos estén disponibles
3. Asegúrate de tener suficiente espacio en disco
4. Verifica que Docker tenga permisos suficientes

---

**Nota**: Esta configuración está optimizada para desarrollo y producción. Ajusta según tus necesidades específicas.

