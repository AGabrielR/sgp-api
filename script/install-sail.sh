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

export $(grep -v '^#' .env | xargs)

echo "Aguardando MySQL iniciar..."
until ./vendor/bin/sail exec -T mysql mysqladmin ping -h"127.0.0.1" -u"$DB_USERNAME" -p"$DB_PASSWORD" --silent; do
    sleep 2
done
echo "MySQL está pronto!"

SQL_DIR="./docker/mysql"
if ls "$SQL_DIR"/*.sql >/dev/null 2>&1; then
    echo "Arquivos .sql encontrados, importando..."
    for sql_file in "$SQL_DIR"/*.sql; do
        echo "Importando $sql_file ..."

        ./vendor/bin/sail cp "$sql_file" mysql:/tmp/dump.sql

        ./vendor/bin/sail exec -T mysql bash -c "export MYSQL_PWD='$DB_PASSWORD'; mysql -u'$DB_USERNAME' '$DB_DATABASE' < /tmp/dump.sql"

        ./vendor/bin/sail exec -T mysql rm /tmp/dump.sql
    done
    echo "Importação concluída."
else
    echo "Nenhum arquivo .sql encontrado"
fi


echo "Rodando migrations"
./vendor/bin/sail artisan migrate --force

echo "Rodando seeders"
./vendor/bin/sail artisan db:seed --class=ProductionSeeder --force
