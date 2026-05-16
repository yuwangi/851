FROM alpine:latest
WORKDIR /app
COPY . .
CMD ["php-fpm"]
