# 📊 MenuHub Stats Microservice

Microservicio de estadísticas desarrollado con **Spring Boot** que proporciona APIs REST para obtener estadísticas de la aplicación MenuHub.

## 🚀 Características

- ✅ Spring Boot 3.2.0
- ✅ Java 17
- ✅ MySQL Database
- ✅ REST API
- ✅ Health Checks
- ✅ CORS habilitado

## 📋 Requisitos

- Java 17 o superior
- Maven 3.6+
- MySQL 8.0+
- Base de datos `login` corriendo (la misma que usa MenuHub)

## 🛠️ Configuración

### 1. Configurar base de datos

Edita `src/main/resources/application.properties`:

```properties
spring.datasource.url=jdbc:mysql://localhost:3306/login?useSSL=false&serverTimezone=UTC
spring.datasource.username=root
spring.datasource.password=12345
```

### 2. Ejecutar el microservicio

**Opción A: Con Docker (Recomendado - No requiere instalación de Java/Maven)**
```bash
docker-compose up
```

**Opción B: Con Maven Wrapper (Requiere Java)**
```bash
# Windows
.\mvnw.cmd spring-boot:run

# Linux/Mac
./mvnw spring-boot:run
```

**Opción C: Con Maven instalado**
```bash
mvn spring-boot:run
```

> ⚠️ **Si no tienes Java o Maven instalado**, revisa el archivo `INSTALACION.md` para instrucciones detalladas.

## 🌐 Endpoints

### 1. Estadísticas Generales
```
GET http://localhost:8082/api/stats
```

### 2. Health Check
```
GET http://localhost:8082/api/stats/health
```

### 3. Estadísticas de Usuarios
```
GET http://localhost:8082/api/stats/users
```

### 4. Estadísticas de Tiendas
```
GET http://localhost:8082/api/stats/stores
```

## 🔧 Configuración con Docker

Si usas Docker, actualiza la URL de la base de datos:

```properties
spring.datasource.url=jdbc:mysql://db:3306/login?useSSL=false&serverTimezone=UTC
```

## 📦 Estructura del Proyecto

```
micro/
├── src/
│   ├── main/
│   │   ├── java/com/menuhub/stats/
│   │   │   ├── controller/      # Controladores REST
│   │   │   ├── service/         # Lógica de negocio
│   │   │   ├── repository/      # Acceso a datos
│   │   │   ├── dto/            # Data Transfer Objects
│   │   │   └── StatsMicroserviceApplication.java
│   │   └── resources/
│   │       └── application.properties
│   └── test/
├── pom.xml
└── README.md
```

## 🧪 Probar el Microservicio

### Con cURL:
```bash
# Estadísticas generales
curl http://localhost:8082/api/stats

# Health check
curl http://localhost:8082/api/stats/health
```

### Con el navegador:
Abre: `http://localhost:8082/api/stats`

### Desde tu aplicación PHP:
```php
$client = \Config\Services::curlrequest();
$response = $client->get('http://localhost:8082/api/stats');
$stats = json_decode($response->getBody(), true);
```

## 🔐 Notas

- El microservicio corre en el puerto **8082** (no interfiere con tu app PHP en 8080)
- CORS está habilitado para permitir peticiones desde cualquier origen
- El microservicio se conecta a la misma base de datos que MenuHub

## 📝 Próximos Pasos

- [ ] Agregar autenticación (API keys)
- [ ] Implementar caché
- [ ] Agregar más métricas
- [ ] Dockerizar el microservicio
- [ ] Agregar tests unitarios

## 🆘 Solución de Problemas

**Error de conexión a BD:**
- Verifica que MySQL esté corriendo
- Verifica las credenciales en `application.properties`
- Verifica que la base de datos `login` exista

**Puerto en uso:**
- Cambia `server.port=8082` en `application.properties` a otro puerto

## 📞 Soporte

Para más información sobre Spring Boot:
- [Documentación oficial](https://spring.io/projects/spring-boot)
- [Spring Boot Reference](https://docs.spring.io/spring-boot/docs/current/reference/html/)

