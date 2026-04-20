cd d:\Projects\Panorama-Project
composer install
php artisan migrate --force
php artisan optimize:clear
php artisan storage:link
