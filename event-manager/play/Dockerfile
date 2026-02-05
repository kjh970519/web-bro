FROM php:7.4-apache

RUN docker-php-ext-install mysqli pdo pdo_mysql

RUN pecl install redis \
    && docker-php-ext-enable redis

RUN a2enmod rewrite

# CORS 처리를 위해 headers 모듈 활성화
RUN a2enmod headers

# remoteip 모듈 활성화
RUN a2enmod remoteip

# remoteip 설정 추가
RUN echo "RemoteIPHeader X-Forwarded-For" >> /etc/apache2/conf-available/remoteip.conf \
    && echo "RemoteIPTrustedProxy 172.16.0.0/12" >> /etc/apache2/conf-available/remoteip.conf \
    && a2enconf remoteip

# CORS 전체 허용 설정 추가
RUN echo "Header set Access-Control-Allow-Origin \"*\"" >> /etc/apache2/conf-enabled/000-default.conf

# OPCache 완전히 끄기
RUN echo "opcache.enable=0" >> /usr/local/etc/php/conf.d/docker-php-opcache.ini

WORKDIR /var/www/html
