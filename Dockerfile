FROM php:8.2-apache

# Habilitar mod_rewrite por si acaso, aunque no es estrictamente necesario aquí
RUN a2enmod rewrite

# Copiar el código fuente al directorio web de Apache
COPY src/ /var/www/html/

# Dar permisos de escritura para que procesar.php pueda crear registro_simulacion.txt
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80