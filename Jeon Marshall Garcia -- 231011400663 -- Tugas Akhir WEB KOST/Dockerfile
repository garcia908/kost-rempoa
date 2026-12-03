FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
RUN install-php-extensions mysqli

COPY . /app
COPY Caddyfile /etc/caddy/Caddyfile

ENV PORT=80
ENV APP_ENV=production

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
