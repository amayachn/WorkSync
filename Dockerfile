
# Use PHP 8.3 with Apache
FROM php:8.3-apache

# Install the PHP extension needed for MariaDB connections
RUN docker-php-ext-install pdo_mysql

# Set the application working directory
WORKDIR /var/www/html

# Copy the project files into the container
COPY . /var/www/html/

# Configure Apache to serve the public folder
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/apache2.conf

# Set appropriate ownership
RUN chown -R www-data:www-data /var/www/html

# Expose Apache's port
EXPOSE 80
