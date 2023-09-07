echo "Copying .env.example to .env"
cp .env.example .env

echo "Installing composer dependencies in Docker Container"
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v $(pwd):/var/www/html \
    -w /var/www/html \
    laravelsail/php82-composer:latest \
    composer install --ignore-platform-reqs

echo "Creating and starting containers in background just for generate key"
./vendor/bin/sail up -d

echo "Generating laravel application key"
./vendor/bin/sail artisan key:generate

echo "Generating an jwt secret"
./vendor/bin/sail artisan jwt:secret

echo "Creating database"
./vendor/bin/sail artisan migrate

echo "Running seeders"
./vendor/bin/sail artisan db:seed --class=ProductionSeeder

echo "Stopping the background containers. To start again use 'sail up' command"
./vendor/bin/sail down

echo "Creating alias to sail"
alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'
