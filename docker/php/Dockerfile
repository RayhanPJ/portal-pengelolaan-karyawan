FROM php:5.6-apache

# 1. Fix archived Debian repositories for EOL Stretch version
RUN echo "deb http://archive.debian.org/debian stretch main" > /etc/apt/sources.list \
    && echo "deb http://archive.debian.org/debian-security stretch/updates main" >> /etc/apt/sources.list \
    && apt-get -o Acquire::Check-Valid-Until=false update \
    && apt-get install -y --force-yes \
        libpq-dev \
    && docker-php-ext-install pdo_pgsql pgsql \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 2. Enable Apache mod_rewrite
RUN a2enmod rewrite

# 3. Copy custom PHP configuration
COPY docker/custom-php.ini /usr/local/etc/php/conf.d/custom-php.ini

# 4. Change Apache Document Root to public/
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/apache2.conf

# 5. Set working directory
WORKDIR /var/www/html

# 6. Copy codebase
COPY . /var/www/html

# 7. Copy entrypoint script
COPY docker/entrypoint.sh /entrypoint.sh
RUN sed -i 's/\r$//' /entrypoint.sh && chmod +x /entrypoint.sh

# 8. Adjust permissions
RUN chown -R www-data:www-data /var/www/html

# Set entrypoint and default command (Apache)
ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]

# Expose port 80
EXPOSE 80
