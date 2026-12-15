
# Fase 1: compilazione frontend
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm install

COPY . .
RUN npm run build


# Fase 2: ambiente PHP
FROM php:8.3-fpm-bookworm

# Installazione delle dipendenze di sistema
RUN apt-get update && apt-get install -y \
    nginx \
    libpq-dev \
    libzip-dev \
    libxml2-dev \
    libcurl4-openssl-dev \
    unzip \
    git \
    && docker-php-ext-install \
    pdo_pgsql \
    mbstring \
    bcmath \
    opcache \
    zip \
    dom \
    && rm -rf /var/lib/apt/lists/*

# Installazione Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copia progetto
COPY . .

# Installazione dipendenze Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Copia frontend compilato
COPY --from=frontend /app/public/build ./public/build

# Configurazione Nginx
COPY docker/nginx.conf /etc/nginx/sites-available/default

# Permessi Laravel
RUN chown -R www-data:www-data storage bootstrap/cache

# Avvio
COPY docker/start.sh /start.sh
RUN chmod +x /start.sh

EXPOSE 10000

CMD ["/start.sh"]
