FROM php:8.1-apache

# OS deps first, then build PHP extensions
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
    sqlite3 \
    libsqlite3-dev \
    && docker-php-ext-install -j"$(nproc)" pdo pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Working directory
WORKDIR /var/www/html

# Copy application
COPY . /var/www/html/

# Dev-friendly permissions (tighten for prod)
RUN chown -R www-data:www-data /var/www/html/ \
    && chmod -R 755 /var/www/html/ \
    && mkdir -p /var/www/html/database /var/www/html/tickets \
    && chmod -R 777 /var/www/html/database/ /var/www/html/tickets/

# Configure Apache document root (use "=")
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

EXPOSE 80
CMD ["apache2-foreground"]
