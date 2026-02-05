FROM php:7.4-apache

# 시스템 의존성 설치 (Composer 및 SDK용 zip, git, libxml 등)
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libxml2-dev \
    curl \
    && rm -rf /var/lib/apt/lists/*

# PHP 익스텐션 설치
RUN docker-php-ext-install mysqli pdo pdo_mysql zip xml

# Redis 익스텐션 설치
RUN pecl install redis \
    && docker-php-ext-enable redis

# Apache 모듈 활성화
RUN a2enmod rewrite remoteip

# remoteip 설정 추가
RUN echo "RemoteIPHeader X-Forwarded-For" >> /etc/apache2/conf-available/remoteip.conf \
    && echo "RemoteIPTrustedProxy 172.16.0.0/12" >> /etc/apache2/conf-available/remoteip.conf \
    && a2enconf remoteip

# OPCache 끄기
RUN echo "opcache.enable=0" >> /usr/local/etc/php/conf.d/docker-php-opcache.ini

# [추가] Composer 설치
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Apache가 파일을 쓸 수 있도록 권한 설정 (필요시)
RUN chown -R www-data:www-data /var/www/html