FROM php:8.4-cli-alpine

ARG PHP_IDE_CONFIG="serverName=mapper-review"
ENV PHP_IDE_CONFIG=$PHP_IDE_CONFIG

ARG DEV_XDEBUG_AUTOSTART="yes"
ENV DEV_XDEBUG_AUTOSTART=$DEV_XDEBUG_AUTOSTART

ARG DEV_XDEBUG_IDE_KEY
ENV DEV_XDEBUG_IDE_KEY=$DEV_XDEBUG_IDE_KEY

RUN apk update
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS rabbitmq-c-dev;
RUN apk add --update linux-headers;
RUN pecl install xdebug;
RUN docker-php-ext-enable xdebug;
RUN docker-php-ext-install bcmath;
RUN echo "xdebug.mode=debug,coverage" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini;
RUN echo "xdebug.start_with_request=$DEV_XDEBUG_AUTOSTART" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini;
RUN echo "xdebug.client_host=$DEV_HOST_IP" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini;
RUN echo "xdebug.client_port=9003" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini;
RUN echo "xdebug.log=/var/log/xdebug.log" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini;
RUN echo "xdebug.idekey=$DEV_XDEBUG_IDE_KEY" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini;
RUN touch /var/log/xdebug.log && chmod 0666 /var/log/xdebug.log;

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/app

CMD ["tail","-f","/dev/null"]
