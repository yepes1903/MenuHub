# Imagen base con PHP + Apache
FROM php:8.2-apache

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Instalar extensiones necesarias de PHP
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    mysqli \
    pdo_mysql \
    intl \
    zip \
    gd \
    opcache

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Activar mod_rewrite (necesario para CodeIgniter)
RUN a2enmod rewrite
RUN a2enmod headers

# Permitir .htaccess
RUN sed -i 's|AllowOverride None|AllowOverride All|g' /etc/apache2/apache2.conf

# Configurar Apache para usar el directorio public
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

# Establecer directorio de trabajo
WORKDIR /var/www/html

# Copiar archivos de Composer primero (para optimizar cache de Docker)
COPY composer.json composer.lock ./

# Instalar dependencias de Composer
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Copiar el resto del proyecto al contenedor (excluyendo lo que ya copiamos)
COPY . ./

# Establecer permisos correctos
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 775 /var/www/html/writable

# Configurar PHP para producción (optimizado al máximo)
RUN echo "memory_limit = 512M" >> /usr/local/etc/php/conf.d/docker-php-memory.ini \
    && echo "upload_max_filesize = 20M" >> /usr/local/etc/php/conf.d/docker-php-uploads.ini \
    && echo "post_max_size = 20M" >> /usr/local/etc/php/conf.d/docker-php-uploads.ini \
    && echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/docker-php-timeout.ini \
    && echo "max_input_time = 300" >> /usr/local/etc/php/conf.d/docker-php-timeout.ini \
    && echo "realpath_cache_size = 16384K" >> /usr/local/etc/php/conf.d/docker-php-performance.ini \
    && echo "realpath_cache_ttl = 3600" >> /usr/local/etc/php/conf.d/docker-php-performance.ini \
    && echo "expose_php = Off" >> /usr/local/etc/php/conf.d/docker-php-security.ini \
    && echo "default_socket_timeout = 60" >> /usr/local/etc/php/conf.d/docker-php-performance.ini \
    && echo "max_input_vars = 5000" >> /usr/local/etc/php/conf.d/docker-php-performance.ini \
    && echo "zend.enable_gc = 1" >> /usr/local/etc/php/conf.d/docker-php-performance.ini

# Configurar OPcache para producción (optimizado para rendimiento máximo)
RUN echo "opcache.enable=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.memory_consumption=512" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.interned_strings_buffer=32" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.max_accelerated_files=20000" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.revalidate_freq=0" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.fast_shutdown=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.validate_timestamps=0" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.save_comments=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.enable_cli=0" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.optimization_level=0x7FFFBFFF" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.max_wasted_percentage=10" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.use_cwd=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.file_cache=/tmp/opcache" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.file_cache_only=0" >> /usr/local/etc/php/conf.d/opcache.ini \
    && mkdir -p /tmp/opcache && chmod 777 /tmp/opcache

# Optimizar Apache para mejor rendimiento (más workers, mejor configuración)
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf \
    && sed -i 's/StartServers.*/StartServers 5/' /etc/apache2/mods-available/mpm_prefork.conf \
    && sed -i 's/MinSpareServers.*/MinSpareServers 5/' /etc/apache2/mods-available/mpm_prefork.conf \
    && sed -i 's/MaxSpareServers.*/MaxSpareServers 10/' /etc/apache2/mods-available/mpm_prefork.conf \
    && sed -i 's/MaxRequestWorkers.*/MaxRequestWorkers 150/' /etc/apache2/mods-available/mpm_prefork.conf \
    && sed -i 's/MaxConnectionsPerChild.*/MaxConnectionsPerChild 0/' /etc/apache2/mods-available/mpm_prefork.conf \
    && echo "<IfModule mod_deflate.c>" >> /etc/apache2/conf-available/deflate.conf \
    && echo "    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json" >> /etc/apache2/conf-available/deflate.conf \
    && echo "    DeflateCompressionLevel 6" >> /etc/apache2/conf-available/deflate.conf \
    && echo "</IfModule>" >> /etc/apache2/conf-available/deflate.conf \
    && a2enconf deflate \
    && a2enmod expires \
    && a2enmod headers \
    && echo "<IfModule mod_expires.c>" >> /etc/apache2/conf-available/expires.conf \
    && echo "    ExpiresActive On" >> /etc/apache2/conf-available/expires.conf \
    && echo "    ExpiresByType image/jpg \"access plus 1 year\"" >> /etc/apache2/conf-available/expires.conf \
    && echo "    ExpiresByType image/jpeg \"access plus 1 year\"" >> /etc/apache2/conf-available/expires.conf \
    && echo "    ExpiresByType image/gif \"access plus 1 year\"" >> /etc/apache2/conf-available/expires.conf \
    && echo "    ExpiresByType image/png \"access plus 1 year\"" >> /etc/apache2/conf-available/expires.conf \
    && echo "    ExpiresByType image/webp \"access plus 1 year\"" >> /etc/apache2/conf-available/expires.conf \
    && echo "    ExpiresByType text/css \"access plus 1 month\"" >> /etc/apache2/conf-available/expires.conf \
    && echo "    ExpiresByType application/javascript \"access plus 1 month\"" >> /etc/apache2/conf-available/expires.conf \
    && echo "    ExpiresByType application/json \"access plus 0 seconds\"" >> /etc/apache2/conf-available/expires.conf \
    && echo "</IfModule>" >> /etc/apache2/conf-available/expires.conf \
    && a2enconf expires \
    && echo "HostnameLookups Off" >> /etc/apache2/apache2.conf \
    && echo "KeepAlive On" >> /etc/apache2/apache2.conf \
    && echo "KeepAliveTimeout 5" >> /etc/apache2/apache2.conf \
    && echo "MaxKeepAliveRequests 100" >> /etc/apache2/apache2.conf

WORKDIR /var/www/html

# Exponer puerto 80
EXPOSE 80
