# Used only for hosting on Render (or any Docker-based cloud)
FROM php:8.2-apache
COPY . /var/www/html/
EXPOSE 80
