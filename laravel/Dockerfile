# Build-time parameters
ARG PHP_VERSION=7.4.22

# Download Oracle Instant Client and Node.js
FROM docker.io/alpine:3.14.1 AS downloader

ARG ORACLE_INSTANTCLIENT_VERSION="12.1.0.2.0"
ARG NODE_VERSION="14.17.5"

RUN apk add --no-cache wget \
    && wget -q "https://s3.amazonaws.com/simonetti-tests/oci8/instantclient-basic-linux.x64-${ORACLE_INSTANTCLIENT_VERSION}.zip" -O "/tmp/instantclient-basic-linux.x64-${ORACLE_INSTANTCLIENT_VERSION}.zip" \
    && wget -q "https://s3.amazonaws.com/simonetti-tests/oci8/instantclient-sdk-linux.x64-${ORACLE_INSTANTCLIENT_VERSION}.zip" -O "/tmp/instantclient-sdk-linux.x64-${ORACLE_INSTANTCLIENT_VERSION}.zip" \
    && unzip "/tmp/instantclient-basic-linux.x64-${ORACLE_INSTANTCLIENT_VERSION}.zip" -d /opt/oracle/ \
    && unzip "/tmp/instantclient-sdk-linux.x64-${ORACLE_INSTANTCLIENT_VERSION}.zip" -d /opt/oracle/ \
    && rm /tmp/* \
    && mv /opt/oracle/* /opt/oracle/instantclient \
    && ln -s /opt/oracle/instantclient/libclntsh.so.12.1 /opt/oracle/instantclient/libclntsh.so \
    && ln -s /opt/oracle/instantclient/libocci.so.12.1 /opt/oracle/instantclient/libocci.so \
    && wget -q "https://nodejs.org/dist/v${NODE_VERSION}/node-v${NODE_VERSION}-linux-x64.tar.xz" \
    && wget -q "https://nodejs.org/dist/v${NODE_VERSION}/SHASUMS256.txt" \
    && grep "node-v${NODE_VERSION}-linux-x64.tar.xz" SHASUMS256.txt | sha256sum -c - \
    && tar -C /tmp -xf ./*.tar.xz \
    && rm ./*.tar.xz ./SHASUMS256.txt \
    && mv /tmp/* /opt/nodejs

# Prepare PHP container image
FROM docker.io/php:${PHP_VERSION}-apache-buster AS main

ARG COMPOSER_COMMIT_SHA="11a3bc677c1e6f2b120578d61b780aed7bfdff58"
ARG XDEBUG_VERSION="3.0.4"
ARG RDKAFKA_VERSION="5.0.0"
ARG ORACLE_INSTANTCLIENT_HOME="/opt/oracle/instantclient"
ARG NODE_HOME="/opt/nodejs"

# Set environment variables
ENV PATH="${NODE_HOME}/bin:${PATH}"
ENV LD_LIBRARY_PATH="/usr/local/lib:${ORACLE_INSTANTCLIENT_HOME}:${LD_LIBRARY_PATH}"

# Install Composer and system packages
RUN apt-get update && apt-get -y --no-install-recommends install \
        libaio1 \
        libgd-dev \
        librdkafka-dev \
        libzip-dev \
        unzip \
        zlib1g-dev \
    && curl -s "https://raw.githubusercontent.com/composer/getcomposer.org/${COMPOSER_COMMIT_SHA}/web/installer" | php \
    && mv ./composer.phar /usr/local/bin/composer \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions & Oracle Instant Client
COPY --from=downloader /opt/oracle/instantclient "${ORACLE_INSTANTCLIENT_HOME}"
RUN docker-php-ext-configure oci8 "--with-oci8=instantclient,${ORACLE_INSTANTCLIENT_HOME}" \
    && docker-php-ext-configure pdo_oci "--with-pdo-oci=instantclient,${ORACLE_INSTANTCLIENT_HOME}" \
    && docker-php-ext-install gd pcntl pdo pdo_oci oci8 zip \
    && pecl install "rdkafka-${RDKAFKA_VERSION}" "xdebug-${XDEBUG_VERSION}" \
    && echo "extension=rdkafka.so" >> /usr/local/etc/php/conf.d/98-rdkafka.ini \
    && echo "zend_extension=xdebug" >> /usr/local/etc/php/conf.d/99-xdebug.ini \
    && echo "xdebug.mode=off" >> /usr/local/etc/php/conf.d/99-xdebug.ini \
    && echo "xdebug.client_port=9003" >> /usr/local/etc/php/conf.d/99-xdebug.ini

# Install Node.js
COPY --from=downloader /opt/nodejs "${NODE_HOME}"

# Expose custom Apache listening port
EXPOSE 8080
