#!/bin/bash

# Installs PHP 8 and PHPUnit with Homebrew (macOS).
# On Ubuntu or Debian, use: sudo apt install php-cli php-pgsql phpunit postgresql

brew install php phpunit postgresql@14
brew services start postgresql@14
php --version
phpunit --version
