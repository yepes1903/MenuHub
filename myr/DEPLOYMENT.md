# 📦 Guía de Despliegue - MenuHub

Esta guía te ayudará a preparar tu aplicación MenuHub para producción.

## ⚠️ CHECKLIST ANTES DE DESPLEGAR

### 🔴 CRÍTICO - Debe hacerse SIEMPRE

- [ ] **Mover todas las credenciales a variables de entorno**
  - [ ] Email SMTP (contraseñas)
  - [ ] Google Client ID
  - [ ] Credenciales de base de datos
  - [ ] Encryption key

- [ ] **Crear archivo `.env` basado en `env.example`**
  ```bash
  cp env.example .env
  # Editar .env con tus valores reales
  ```

- [ ] **Configurar `baseURL` en producción**
  - Editar `app/Config/App.php` o usar variable de entorno
  - Cambiar de `http://localhost:8080/` a tu dominio con HTTPS

- [ ] **Habilitar HTTPS**
  - En `app/Config/App.php`: `forceGlobalSecureRequests = true`
  - Configurar certificado SSL en el servidor

- [ ] **Habilitar CSRF Protection**
  - Descomentar en `app/Config/Filters.php` línea 75

- [ ] **Generar Encryption Key**
  ```bash
  php spark key:generate
  ```

### 🟡 IMPORTANTE - Recomendado antes de producción

- [ ] **Configurar permisos de archivos**
  ```bash
  chmod -R 755 writable/
  chown -R www-data:www-data writable/
  ```

- [ ] **Desactivar debug mode en producción**
  - Verificar que `CI_DEBUG = false` en producción
  - Verificar `app/Config/Boot/production.php`

- [ ] **Configurar logs**
  - Los logs ya están configurados en `app/Config/Logger.php`
  - Nivel 4 (solo errores críticos) en producción

- [ ] **Actualizar configuración de base de datos**
  - Usar variables de entorno en `app/Config/Database.php`
  - Ya está implementado ✓

- [ ] **Configurar CORS si usas API**
  - Editar `app/Config/Cors.php` con tus dominios permitidos

### 🟢 RECOMENDADO - Mejoras adicionales

- [ ] **Configurar backup automático de base de datos**
- [ ] **Configurar monitoreo y alertas**
- [ ] **Optimizar imágenes y assets**
- [ ] **Configurar cache de producción**
- [ ] **Implementar rate limiting**

---

## 🚀 PASOS PARA DESPLEGAR

### 1. Preparar el servidor

```bash
# Actualizar sistema
sudo apt update && sudo apt upgrade -y

# Instalar dependencias
sudo apt install php8.2 php8.2-mysql php8.2-mbstring php8.2-intl apache2 mysql-server git
```

### 2. Clonar el proyecto

```bash
cd /var/www/
git clone <tu-repositorio> menuhub
cd menuhub/myr
```

### 3. Instalar dependencias

```bash
composer install --no-dev --optimize-autoloader
```

### 4. Configurar entorno

```bash
# Copiar archivo de ejemplo
cp env.example .env

# Editar con tus valores
nano .env
```

### 5. Generar encryption key

```bash
php spark key:generate
# Copiar la clave generada a .env
```

### 6. Configurar base de datos

```bash
# Crear base de datos
mysql -u root -p
CREATE DATABASE login CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
EXIT;

# Ejecutar migraciones
php spark migrate
```

### 7. Configurar Apache

```apache
# /etc/apache2/sites-available/menuhub.conf
<VirtualHost *:80>
    ServerName tu-dominio.com
    DocumentRoot /var/www/menuhub/myr/public
    
    <Directory /var/www/menuhub/myr/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/menuhub_error.log
    CustomLog ${APACHE_LOG_DIR}/menuhub_access.log combined
</VirtualHost>
```

```bash
# Habilitar sitio
sudo a2ensite menuhub.conf
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### 8. Configurar SSL con Let's Encrypt

```bash
sudo apt install certbot python3-certbot-apache
sudo certbot --apache -d tu-dominio.com
```

### 9. Configurar permisos

```bash
sudo chown -R www-data:www-data /var/www/menuhub
sudo chmod -R 755 /var/www/menuhub
sudo chmod -R 775 /var/www/menuhub/myr/writable
```

### 10. Verificar configuración

- [ ] Acceder a tu dominio
- [ ] Verificar que HTTPS funciona
- [ ] Probar login/registro
- [ ] Verificar envío de correos
- [ ] Verificar conexión a base de datos

---

## 🐳 DESPLIEGUE CON DOCKER

### Desarrollo

```bash
docker-compose up -d
```

### Producción

1. **Crear `docker-compose.prod.yml`** (ver ejemplo abajo)
2. **Configurar variables de entorno en archivo `.env`**
3. **Ejecutar:**

```bash
docker-compose -f docker-compose.prod.yml up -d
```

---

## 🔐 SEGURIDAD POST-DESPLIEGUE

1. **Cambiar contraseñas por defecto**
2. **Configurar firewall**
   ```bash
   sudo ufw allow 22/tcp
   sudo ufw allow 80/tcp
   sudo ufw allow 443/tcp
   sudo ufw enable
   ```
3. **Actualizar sistema regularmente**
4. **Monitorear logs de errores**
5. **Hacer backups regulares**

---

## 📝 VARIABLES DE ENTORNO NECESARIAS

Revisa `env.example` para ver todas las variables necesarias. Las más importantes:

- `CI_ENVIRONMENT` = `production`
- `app.baseURL` = `https://tu-dominio.com/`
- `MYSQL_HOST`, `MYSQL_USER`, `MYSQL_PASSWORD`, `MYSQL_DATABASE`
- `EMAIL_SMTP_USER`, `EMAIL_SMTP_PASSWORD`
- `GOOGLE_CLIENT_ID`
- `encryption.key`

---

## 🆘 SOLUCIÓN DE PROBLEMAS

### Error de permisos
```bash
sudo chown -R www-data:www-data writable/
sudo chmod -R 775 writable/
```

### Error de base de datos
- Verificar variables de entorno
- Verificar que MySQL está corriendo
- Verificar credenciales

### Error de correo
- Verificar configuración SMTP
- Para Gmail, usar "Contraseña de aplicación"
- Verificar que no esté bloqueado por firewall

### Error 404 en rutas
- Verificar que `mod_rewrite` está habilitado
- Verificar configuración de `.htaccess`
- Verificar `baseURL` en configuración

---

## 📞 SOPORTE

Para más ayuda, revisa:
- Documentación de CodeIgniter 4: https://codeigniter.com/user_guide/
- Logs de la aplicación: `writable/logs/`
- Logs de Apache: `/var/log/apache2/`




