# Debian系 (コメントアウト)
# FROM php:8.3-fpm-bookworm
FROM rockylinux:9
SHELL ["/bin/bash", "-oeux", "pipefail", "-c"]

ENV COMPOSER_ALLOW_SUPERUSER=1 \
  COMPOSER_HOME=/composer

COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# Debian系 (コメントアウト)
# RUN apt-get update && \
#   apt-get -y install --no-install-recommends git unzip libzip-dev libicu-dev libonig-dev \
#   libfreetype6-dev libjpeg62-turbo-dev libpng-dev curl && \
#   apt-get clean && \
#   rm -rf /var/lib/apt/lists/* && \
#   docker-php-ext-configure gd --with-freetype --with-jpeg && \
#   docker-php-ext-install intl pdo_mysql zip bcmath gd

# RedHat系
RUN dnf install -y epel-release && \
    dnf install -y https://rpms.remirepo.net/enterprise/remi-release-9.rpm && \
    dnf module enable -y php:remi-8.3 && \
    dnf install -y --allowerasing \
        php \
        php-fpm \
        php-intl \
        php-pdo \
        php-mysqlnd \
        php-zip \
        php-bcmath \
        php-gd \
        php-mbstring \
        php-xml \
        git \
        unzip \
        curl && \
    dnf clean all && \
    sed -i 's|^listen = .*|listen = 0.0.0.0:9000|' /etc/php-fpm.d/www.conf && \
    sed -i 's|^listen.allowed_clients.*|;listen.allowed_clients = 127.0.0.1|' /etc/php-fpm.d/www.conf

# Node.jsとnpmをインストール
# Debian系 (コメントアウト)
# RUN curl -fsSL https://deb.nodesource.com/setup_24.x | bash - && \
#     apt-get install -y nodejs && \
#     apt-get clean && \
#     rm -rf /var/lib/apt/lists/*

# RedHat系
RUN curl -fsSL https://rpm.nodesource.com/setup_24.x | bash - && \
    dnf install -y nodejs && \
    dnf clean all

# Debian系 (コメントアウト)
# COPY ./php.ini /usr/local/etc/php/php.ini
COPY ./php.ini /etc/php.ini

# アプリケーション用ユーザーを作成（UID/GIDを1000に設定）
RUN groupadd -g 1000 appuser && \
    useradd -u 1000 -g appuser -m appuser && \
    mkdir -p /data && \
    chown -R appuser:appuser /data && \
    mkdir -p /var/log/php-fpm /run/php-fpm && \
    chown -R appuser:appuser /var/log/php-fpm /run/php-fpm

USER appuser
WORKDIR /data

CMD ["/usr/sbin/php-fpm", "--nodaemonize"]
