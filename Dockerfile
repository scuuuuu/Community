# syntax=docker/dockerfile:1

# Immagine di base con PHP 8.3 e Apache
FROM php:8.3-apache

# Installazione del driver PDO per MySQL (essenziale per far funzionare la connessione al database)
RUN docker-php-ext-install pdo pdo_mysql

# Usa la configurazione di produzione predefinita per PHP
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Copia i file dell'applicazione nella cartella del server web
COPY . /var/www/html

# Passa a un utente non privilegiato per motivi di sicurezza
USER www-data