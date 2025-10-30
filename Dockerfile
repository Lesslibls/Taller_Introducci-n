# Usamos la imagen oficial de PHP 8.2 con Apache
FROM php:8.2-apache

# Instalamos la extensión de PHP para conectarnos a MySQL (PDO)
RUN docker-php-ext-install pdo pdo_mysql