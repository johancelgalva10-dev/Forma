FROM php:8.2-apache

# Habilita el módulo rewrite de Apache (opcional, útil si usas .htaccess)
RUN a2enmod rewrite

# Establece la zona horaria (opcional, recomendado para evitar warnings de PHP)
RUN echo "date.timezone=UTC" > /usr/local/etc/php/conf.d/timezone.ini

# Da permisos de escritura en el directorio donde se guardan los datos
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html

# Copia todos los archivos del proyecto al contenedor
COPY . /var/www/html/

# Asegura permisos para escritura de archivos dentro del contenedor (como payment_data.txt)
RUN touch /var/www/html/payment_data.txt && \
    chown www-data:www-data /var/www/html/payment_data.txt && \
    chmod 664 /var/www/html/payment_data.txt
