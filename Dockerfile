FROM php:8.1-apache

# MySQL接続に必要な拡張をインストール
RUN docker-php-ext-install pdo pdo_mysql

