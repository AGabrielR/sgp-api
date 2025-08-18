#!/bin/bash

if [ ! -f .env ]; then
    echo "Copiando .env.example para .env"
    cp .env.example .env

    DB_PASSWORD=$(openssl rand -base64 16)
    REDIS_PASSWORD=$(openssl rand -base64 16)

    sed -i "s/^DB_PASSWORD=.*/DB_PASSWORD=${DB_PASSWORD}/" .env
    sed -i "s/^REDIS_PASSWORD=.*/REDIS_PASSWORD=${REDIS_PASSWORD}/" .env

    echo "Senhas geradas para DB e Redis"
else
    echo ".env já existe, mantendo senhas existentes"
fi

DEPENDENCIES="./vendor"

if [ -d "$DEPENDENCIES" ]; then
    echo "Sail já está instalado"
else
    echo "Instalando dependências do composer no container Docker"
    docker run --rm \
        -u "$(id -u):$(id -g)" \
        -v $(pwd):/var/www/html \
        -w /var/www/html \
        laravelsail/php82-composer:latest \
        composer install --ignore-platform-reqs
fi

echo "Criando alias para sail"
alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'

echo "Iniciando containers em segundo plano"
./vendor/bin/sail up -d

echo "Executando migrations"
./vendor/bin/sail artisan migrate

echo "Executando seeders"
./vendor/bin/sail artisan db:seed --class=ProductionSeeder

echo "Parando containers temporários"
./vendor/bin/sail down

echo "Iniciando ambiente normalmente"
./vendor/bin/sail up
