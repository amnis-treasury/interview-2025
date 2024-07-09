# Installation and usage

## Requirements on your local machine (without dockerization)
 
1. At least PHP 8.2   
2. Composer 

## Install dependencies 

1. Install symfony CLI: https://symfony.com/download
2. Use composer to install packages: `composer install`

## Prepare the database 

1. `php bin/console doctrine:database:create`
2. `php bin/console doctrine:migrations:migrate`

## Start local server for the project

`symfony server:start`

> You can reach the symfony application here: http://127.0.0.1:8000/