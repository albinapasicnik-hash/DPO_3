# Используем образ PHP с Apache через зеркало
FROM mirror.gcr.io/library/php:8.2-apache

# Меняем зеркала Debian на российские (для apt-get)
RUN sed -i 's/deb.debian.org/mirror.yandex.ru/g' /etc/apt/sources.list.d/debian.sources || \
    sed -i 's/deb.debian.org/mirror.yandex.ru/g' /etc/apt/sources.list

# Устанавливаем необходимые расширения
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libonig-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install \
    pdo \
    pdo_pgsql \
    pgsql \
    mbstring \
    zip \
    && a2enmod rewrite

# Скачиваем PHPMailer вручную (без Composer)
RUN apt-get install -y wget && \
    wget https://github.com/PHPMailer/PHPMailer/archive/refs/tags/v6.8.0.zip && \
    unzip v6.8.0.zip -d /usr/local/lib/ && \
    rm v6.8.0.zip && \
    apt-get remove -y wget

# Копируем файлы приложения
COPY . /var/www/html/

# Устанавливаем права доступа
RUN chown -R www-data:www-data /var/www/html/ && \
    chmod -R 755 /var/www/html/

EXPOSE 80

CMD ["apache2-foreground"]