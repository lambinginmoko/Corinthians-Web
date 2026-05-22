#!/bin/bash

echo "Setting up Laravel Property Management System..."
echo

echo "Creating storage symbolic link..."
php artisan storage:link

echo
echo "Generating application key..."
php artisan key:generate

echo
echo "Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo
echo "Running migrations..."
php artisan migrate

echo
echo "Seeding database..."
php artisan db:seed

echo
echo "Building assets..."
npm install
npm run build

echo
echo "Setup complete! You can now run: php artisan serve"
echo
