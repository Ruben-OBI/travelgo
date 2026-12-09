
#!/bin/sh
set -e

# Utiliser le port fourni par Render
PORT="${PORT:-10000}"

# Configurer Apache avec ce port
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Optimiser Laravel au démarrage
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Démarrer Apache
exec apache2-foreground
