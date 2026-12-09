#!/bin/bash

# Installs PHP 8 and PHPUnit with Homebrew (macOS).
# On Ubuntu or Debian, use: sudo apt install php-cli phpunit

brew install php phpunit
php --version
phpunit --version
