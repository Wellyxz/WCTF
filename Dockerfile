# Gunakan base image yang sudah memiliki PHP dan NGINX
FROM php:8.2-fpm-alpine

# Instal NGINX
RUN apk add --no-cache nginx

# Hapus konfigurasi NGINX bawaan
RUN rm /etc/nginx/conf.d/default.conf

# Salin file konfigurasi NGINX kustom dari proyek Anda
COPY nginx.conf /etc/nginx/conf.d/default.conf

# Salin semua file proyek Anda ke direktori web root NGINX
COPY . /var/www/html

# Atur izin kepemilikan file
RUN chown -R nginx:nginx /var/www/html

# Expose port 80 untuk NGINX
EXPOSE 80

# Jalankan NGINX dan PHP-FPM secara bersamaan
CMD php-fpm -D && nginx -g "daemon off;"