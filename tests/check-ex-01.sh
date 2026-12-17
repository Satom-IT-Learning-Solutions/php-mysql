#!/usr/bin/env sh

set -eu

php -l starters/ex-01/index.php
php tests/check-ex-01.php
