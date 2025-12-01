# ✅ CHECKLIST DE DESPLIEGUE - MenuHub

## 🔴 CRÍTICO - HACER ANTES DE DESPLEGAR

### 1. Seguridad - Credenciales Hardcodeadas

#### ❌ Problemas encontrados:
- **EmailService.php** (línea 22-23): Contraseña de email hardcodeada
- **Email.php** (línea 36, 41): Usuario y contraseña de email hardcodeadas
- **Vistas** (login.php, signup.php): Google Client ID hardcodeado
- **docker-compose.yml**: Credenciales de MySQL expuestas

#### ✅ Solución:
```php
// Cambiar esto:
$this->mailer->Password = 'nkaylahmcetcjmqw';

// Por esto:
$this->mailer->Password = getenv('EMAIL_SMTP_PASSWORD') ?: '';
```

### 2. Archivo .env

- [ ] Copiar `env.example` a `.env`
- [ ] Configurar todas las variables
- [ ] **NUNCA** subir `.env` al repositorio (ya está en .gitignore ✓)

### 3. Configuración de Producción

#### app/Config/App.php
- [ ] Cambiar `baseURL` de `http://localhost:8080/` a tu dominio con HTTPS
- [ ] Cambiar `forceGlobalSecureRequests` a `true` para forzar HTTPS
- [ ] Configurar `allowedHostnames` con tu dominio

```php
public string $baseURL = 'https://tu-dominio.com/';
public bool $forceGlobalSecureRequests = true;
public array $allowedHostnames = ['tu-dominio.com'];
```

### 4. CSRF Protection

#### app/Config/Filters.php
- [ ] Descomentar línea 75 para habilitar CSRF

```php
'before' => [
    'csrf' => ['except' => ['api/*']], // Descomentar esta línea
],
```

### 5. Encryption Key

- [ ] Generar nueva clave de encriptación:
```bash
php spark key:generate
```
- [ ] Copiar la clave generada a `.env` como `encryption.key`

---

## 🟡 IMPORTANTE - RECOMENDADO

### 6. Variables de Entorno

#### Archivos a modificar:

**EmailService.php** (líneas 20-28):
```php
$this->mailer->Host = getenv('EMAIL_SMTP_HOST') ?: 'smtp.gmail.com';
$this->mailer->Username = getenv('EMAIL_SMTP_USER') ?: '';
$this->mailer->Password = getenv('EMAIL_SMTP_PASSWORD') ?: '';
$this->mailer->Port = (int)(getenv('EMAIL_SMTP_PORT') ?: 587);
$this->mailer->setFrom(
    getenv('EMAIL_FROM') ?: '', 
    getenv('EMAIL_FROM_NAME') ?: 'MenuHub'
);
```

**Email.php** (actualizar propiedades):
```php
public string $SMTPUser = '';
public string $SMTPPass = '';
// Leer desde .env en el constructor
```

**Vistas con Google Client ID**:
- Crear variable global o leer desde config
- O usar variable de entorno en JavaScript

### 7. Docker para Producción

- [ ] Crear `docker-compose.prod.yml` separado
- [ ] Remover puertos expuestos innecesarios
- [ ] Usar variables de entorno en lugar de valores hardcodeados
- [ ] No exponer phpMyAdmin en producción (o protegerlo)

### 8. Base de Datos

- [ ] Usar contraseñas seguras
- [ ] Crear usuario dedicado (no usar root)
- [ ] Configurar backups automáticos
- [ ] Ejecutar migraciones en producción

### 9. Logs y Errores

#### app/Config/Logger.php
- ✅ Ya está configurado (nivel 4 en producción)
- [ ] Verificar que los logs funcionan
- [ ] Configurar rotación de logs

#### app/Config/Boot/production.php
- ✅ Ya está configurado (ocultar errores)
- [ ] Verificar que `display_errors = 0`

### 10. Permisos de Archivos

```bash
chmod -R 755 writable/
chown -R www-data:www-data writable/
```

---

## 🟢 RECOMENDADO - MEJORAS ADICIONALES

### 11. Rate Limiting
- [ ] Implementar límite de peticiones por IP
- [ ] Proteger endpoints de login contra fuerza bruta

### 12. CORS Configuration
- [ ] Configurar dominios permitidos en `app/Config/Cors.php`
- [ ] No usar `*` en producción

### 13. Backup de Base de Datos
- [ ] Crear script de backup automático
- [ ] Configurar cron job para backups diarios

### 14. Monitoreo
- [ ] Configurar alertas de errores
- [ ] Monitorear uso de recursos
- [ ] Configurar uptime monitoring

### 15. Optimización
- [ ] Habilitar OPcache
- [ ] Configurar cache de páginas
- [ ] Optimizar imágenes
- [ ] Minificar CSS/JS

### 16. SSL/HTTPS
- [ ] Obtener certificado SSL (Let's Encrypt)
- [ ] Configurar redirección HTTP → HTTPS
- [ ] Verificar que HTTPS funciona en todas las rutas

---

## 📋 RESUMEN POR PRIORIDAD

### 🔴 DEBE HACERSE (Crítico):
1. ✅ Crear `.env` desde `env.example`
2. ✅ Mover credenciales hardcodeadas a variables de entorno
3. ✅ Configurar `baseURL` para producción
4. ✅ Habilitar HTTPS
5. ✅ Habilitar CSRF protection
6. ✅ Generar encryption key

### 🟡 DEBERÍA HACERSE (Importante):
7. Actualizar código para usar variables de entorno
8. Separar docker-compose para producción
9. Configurar permisos de archivos
10. Configurar backups de base de datos

### 🟢 PODRÍA HACERSE (Mejoras):
11. Rate limiting
12. CORS configurado
13. Monitoreo
14. Optimizaciones

---

## 🚨 ARCHIVOS QUE REQUIEREN MODIFICACIÓN

1. **app/Services/EmailService.php** - Mover credenciales a .env
2. **app/Config/Email.php** - Mover credenciales a .env
3. **app/Config/App.php** - Configurar baseURL y HTTPS
4. **app/Config/Filters.php** - Habilitar CSRF
5. **app/Views/Perfil/login.php** - Google Client ID
6. **app/Views/Perfil/signup.php** - Google Client ID
7. **docker-compose.yml** - Separar para producción
8. **app/Services/GoogleAuthService.php** - Ya lee de .env ✓

---

## 📝 NOTAS FINALES

- El proyecto ya tiene algunas buenas prácticas implementadas:
  - ✅ .gitignore configurado
  - ✅ Logger configurado para producción
  - ✅ Error display desactivado en producción
  - ✅ Database ya lee de variables de entorno

- Lo más crítico es **mover las credenciales hardcodeadas** antes de desplegar.

- Revisa el archivo `DEPLOYMENT.md` para instrucciones detalladas de despliegue.




