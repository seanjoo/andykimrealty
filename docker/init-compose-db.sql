-- docker-compose MySQL init: create second database
-- (The first database 'andykimrealty' is created via MYSQL_DATABASE env var)
CREATE DATABASE IF NOT EXISTS dmvshortsale;
GRANT ALL ON dmvshortsale.* TO 'akr_user'@'%';
FLUSH PRIVILEGES;
