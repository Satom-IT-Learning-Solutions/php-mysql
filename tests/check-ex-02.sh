#!/usr/bin/env sh

set -eu

php -l starters/ex-02/catalogue.php
php tests/check-ex-02.php
