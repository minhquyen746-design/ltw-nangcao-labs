#!/usr/bin/env bash
set -e
sudo apt update
sudo apt install -y apache2 mysql-server php php-mysql php-mbstring php-xml php-curl composer git unzip
sudo a2enmod rewrite headers ssl
sudo systemctl restart apache2
echo "LAMP + Composer + Git da cai dat xong!"
