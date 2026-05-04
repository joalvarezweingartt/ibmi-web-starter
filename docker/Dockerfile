FROM php:8.3-apache
RUN docker-php-ext-install pdo odbc
COPY . /var/www/html
RUN chown -R www-data:www-data /var/www/html
