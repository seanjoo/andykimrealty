#!/bin/bash
set -e

mysql -u root -e "CREATE DATABASE IF NOT EXISTS andykimrealty;"
mysql -u root -e "CREATE DATABASE IF NOT EXISTS dmvshortsale;"
mysql -u root -e "CREATE USER IF NOT EXISTS 'akr_user'@'%' IDENTIFIED BY 'AKR!test2026#db';"
mysql -u root -e "GRANT ALL ON andykimrealty.* TO 'akr_user'@'%';"
mysql -u root -e "GRANT ALL ON dmvshortsale.* TO 'akr_user'@'%';"
mysql -u root -e "FLUSH PRIVILEGES;"

echo "Databases and user initialized."
