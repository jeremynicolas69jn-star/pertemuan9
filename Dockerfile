# Gunakan image PHP dengan Apache
FROM php:8.2-apache

# Salin semua file proyek ke direktori root Apache di dalam container
COPY . /var/www/html/

# Atur hak akses yang sesuai untuk Apache
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Ekspos port 80 agar bisa diakses dari host
EXPOSE 80