echo "Copying .env.example to .env"
cp .env.example .env

DEPENDENCIES="./vendor"

if [ -d "$DEPENDENCIES" ]; then
  echo "Sail already installed"
else
  echo "Installing composer dependencies in Docker Container"
  docker run --rm \
      -u "$(id -u):$(id -g)" \
      -v $(pwd):/var/www/html \
      -w /var/www/html \
      laravelsail/php82-composer:latest \
      composer install --ignore-platform-reqs
fi

echo "Creating alias to sail"
alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'

echo "Creating and starting containers in background just for setup"
./vendor/bin/sail up -d

echo "Creating database"
./vendor/bin/sail artisan migrate

echo "Running seeders"
./vendor/bin/sail artisan db:seed --class=ProductionSeeder

echo "Stopping the background containers. To start again use 'sail up' command"
./vendor/bin/sail down

./vendor/bin/sail up