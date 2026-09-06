FROM php:8.2-fpm

# Install system dependencies & PHP extensions (Ditambah library untuk GD / QR Code)
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpq-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    nodejs \
    npm \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql zip bcmath gd

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

RUN composer install --no-dev --optimize-autoloader

RUN npm install

# Sisipkan ARG dan ENV untuk Vite Pusher (Agar JS bisa dicompile dengan API Key Anda)
ARG VITE_PUSHER_APP_KEY
ARG VITE_PUSHER_APP_CLUSTER
ENV VITE_PUSHER_APP_KEY=$VITE_PUSHER_APP_KEY
ENV VITE_PUSHER_APP_CLUSTER=$VITE_PUSHER_APP_CLUSTER

# Build frontend (CSS/JS)
RUN npm run build

# Atur perizinan folder Laravel
RUN chown -R www-data:www-data /var/www
RUN chmod -R 775 storage bootstrap/cache

CMD ["php-fpm"]