# Dockerfile for deploying the PHP registration form on Render
# Render has no built-in PHP runtime, so we use the official PHP + Apache image.

FROM php:8.2-apache

# Set Indian time zone (used for "Submitted on" time)
RUN echo "date.timezone=Asia/Kolkata" > /usr/local/etc/php/conf.d/timezone.ini

# Copy all project files into Apache's web folder
COPY . /var/www/html/

# Render tells the app which port to use through the PORT variable (default 10000).
# Make Apache listen on that port instead of 80.
ENV PORT=10000
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/:80>/:${PORT}>/' /etc/apache2/sites-available/000-default.conf

# Correct file permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000

CMD ["apache2-foreground"]
