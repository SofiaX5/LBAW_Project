#!/bin/bash
set -e

cd /var/www
env >> /var/www/.env
php artisan clear-compiled
php artisan config:clear

php artisan storage:link

# Cria o cronjob com o caminho dinâmico
echo "* * * * * cd /var/www && php artisan schedule:run >> /dev/null 2>&1" >> cronfile

#PROJECT_DIR=$(pwd)
#echo "* * * * * php $PROJECT_DIR/artisan schedule:run >> /dev/null 2>&1" >> cronfile


# Install cron job
crontab cronfile

# Remove temporary file
rm cronfile

# Start cron
cron

php-fpm8.3 -D
nginx -g "daemon off;"
