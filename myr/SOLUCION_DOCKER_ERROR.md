# 🔧 Solución al Error de Docker

## ❌ Error que estás viendo:
```
unable to get image 'myr-app': error during connect: Get "http://%2F%2F.%2Fpipe%2FdockerDesktopLinuxEngine/v1.51/images/myr-app/json": open //./pipe/dockerDesktopLinuxEngine: El sistema no puede encontrar el archivo especificado.
```

## ✅ Soluciones:

### 1. Verificar que Docker Desktop esté corriendo
- Abre **Docker Desktop** desde el menú de inicio
- Espera a que aparezca el ícono de Docker en la bandeja del sistema (abajo a la derecha)
- Verifica que diga "Docker Desktop is running"

### 2. Limpiar cache y reconstruir

Abre PowerShell o CMD en el directorio `myr` y ejecuta:

```powershell
# Detener contenedores existentes
docker-compose down

# Limpiar imágenes y contenedores huérfanos
docker system prune -f

# Reconstruir desde cero
docker-compose build --no-cache

# Levantar los servicios
docker-compose up -d
```

### 3. Si el error persiste - Verificar directorio

Asegúrate de estar en el directorio correcto:

```powershell
cd C:\Users\USER\Desktop\MenuHub-master\MenuHub-master\myr
docker-compose up -d --build
```

### 4. Verificar que los puertos estén libres

```powershell
# Verificar puerto 8080
netstat -ano | findstr :8080

# Verificar puerto 3306
netstat -ano | findstr :3306

# Verificar puerto 8081
netstat -ano | findstr :8081
```

Si algún puerto está en uso, cambia el puerto en `docker-compose.yml`

### 5. Reiniciar Docker Desktop

1. Cierra Docker Desktop completamente
2. Abre el Administrador de Tareas (Ctrl + Shift + Esc)
3. Busca procesos de Docker y termínalos
4. Vuelve a abrir Docker Desktop
5. Espera a que inicie completamente
6. Intenta de nuevo: `docker-compose up -d --build`

### 6. Verificar permisos

Ejecuta PowerShell como Administrador y luego:

```powershell
cd C:\Users\USER\Desktop\MenuHub-master\MenuHub-master\myr
docker-compose up -d --build
```

## 🔍 Verificar que funciona

Después de ejecutar los comandos, verifica:

```powershell
# Ver contenedores corriendo
docker ps

# Ver logs de la aplicación
docker-compose logs app

# Ver logs de la base de datos
docker-compose logs db
```

## 📝 Comando completo recomendado

```powershell
# Navegar al directorio
cd C:\Users\USER\Desktop\MenuHub-master\MenuHub-master\myr

# Limpiar todo
docker-compose down -v
docker system prune -f

# Reconstruir y levantar
docker-compose up -d --build

# Ver estado
docker-compose ps
```

## ⚠️ Si nada funciona

1. **Reinstalar Docker Desktop**: Descarga la última versión desde docker.com
2. **Verificar WSL2**: Si usas WSL2, asegúrate de que esté actualizado
3. **Verificar Hyper-V**: Asegúrate de que Hyper-V esté habilitado en Windows

