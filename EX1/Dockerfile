# Используем старую стабильную версию PHP с Apache
FROM php:7.4-apache

FROM mirror.gcr.io/library/php:8.2-apache

# Копируем файлы приложения в контейнер
COPY . /var/www/html/

# Устанавливаем правильные права доступа
RUN chown -R www-data:www-data /var/www/html/ && \
    chmod -R 755 /var/www/html/

# Открываем порт 80
EXPOSE 80

# Запускаем Apache в foreground режиме
CMD ["apache2-foreground"]