#!/bin/bash
# Directory containing initial files in the image

# Directory mapped to the volume
TARGET_DIR="/var/www/html"


cd $TARGET_DIR


echo "Laravel initializing..."
chown -R nginx:nginx bootstrap/ storage/ storage/logs/ 
chmod -R g+w bootstrap/ storage/ storage/logs/
composer dump-autoload
php artisan config:cache
php artisan cache:clear
php artisan event:cache
php artisan migrate --force

# Run the original CMD
exec "$@"
