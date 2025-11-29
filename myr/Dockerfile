# Imagen base con PHP + Apache
FROM php:8.2-apache

# Instalar dependencias del sistema para intl y Composer
RUN apt-get update && apt-get install -y \
    libicu-dev \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

# Instalar extensiones necesarias
RUN docker-php-ext-install mysqli pdo_mysql intl

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Activar mod_rewrite (necesario para CodeIgniter)
RUN a2enmod rewrite

# Copiar el proyecto al contenedor
COPY . /var/www/html/

# Establecer permisos
RUN chown -R www-data:www-data /var/www/html

# Permitir .htaccess
RUN sed -i 's|AllowOverride None|AllowOverride All|g' /etc/apache2/apache2.conf

# Configurar Apache para usar el directorio public
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

# Instalar dependencias de Composer (siempre se ejecuta al construir la imagen)
RUN composer install --no-dev --optimize-autoloader

# Crear script de entrada para ejecutar composer install siempre al iniciar el contenedor
RUN printf '#!/bin/bash\n\
set -e\n\
cd /var/www/html\n\
echo "Instalando dependencias de Composer..."\n\
composer install --no-dev --optimize-autoloader || true\n\
exec "$@"\n' > /usr/local/bin/docker-entrypoint.sh && \
    chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
