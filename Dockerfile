# Simple Dockerfile for running a PHP (Apache) app on Render/Docker
# Uses official PHP + Apache image
FROM php:8.1-apache

# Copy app files to the Apache document root
COPY . /var/www/html/

# Ensure permissions (www-data user)
RUN chown -R www-data:www-data /var/www/html && \
    a2enmod rewrite

# Expose port 80
EXPOSE 80

# Default command is provided by the base image (apache in foreground)