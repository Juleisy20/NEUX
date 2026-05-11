FROM php:8.2-apache

# Instala extensiones necesarias
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Habilita el módulo de reescritura de Apache 
RUN a2enmod rewrite

# Copia los archivos
COPY . /var/www/html/

# DA PERMISOS a la carpeta para evitar el error "Forbidden"
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80