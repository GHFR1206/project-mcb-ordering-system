# Gunakan PHP 8.2 dengan Apache
FROM php:8.2-apache

# 1. Install dependensi sistem & Node.js (untuk Vite/NPM)
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    # Tambahkan Node.js 20.x (Opsional, tapi disarankan buat Laravel modern)
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# 2. Bersihkan cache agar image ringan
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# 3. Install ekstensi PHP yang WAJIB buat Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# 4. Aktifkan mod_rewrite Apache (Supaya routing Laravel jalan)
RUN a2enmod rewrite

# 5. KUNCI PENTING: Ubah DocumentRoot ke folder /public
# Laravel menyimpan file index.php di folder public, bukan di root.
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 6. Install Composer (ambil dari image official)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN useradd -G www-data,root -u 1000 -d /home/dockeruser dockeruser
RUN mkdir -p /home/dockeruser/.composer && \
    chown -R dockeruser:dockeruser /home/dockeruser

# Set folder kerja
WORKDIR /var/www/html