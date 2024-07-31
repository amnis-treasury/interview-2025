# Tasks for the interview
....

# Installation and usage

## Requirements on your local machine (without dockerization)
 
1. At least PHP 8.2   
2. Composer 

## Install dependencies 

1. Install symfony CLI: https://symfony.com/download
2. Use composer to install packages: `composer install`

## Prepare the database 

Creating an empty database 

> composer init-database

OR creating a database with fixtures 
 
> composer init-database-with-fixtures

## Start local server for the project

`symfony server:start`

> You can reach the symfony application here: http://127.0.0.1:8000/

# API endpoints

You can check the existing API Platform endpoints here: http://127.0.0.1:8000/api/docs

> It is an automatically generated documentations by API Platform, if you change something this will be regenerated automatically.

# Tests

## Behat tests

> composer behat
