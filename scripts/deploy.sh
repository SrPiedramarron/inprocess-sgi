#!/usr/bin/env bash
# Despliega el último commit de main en el VPS de Inprocess (labs.quantumcalibraciones.com).
# El servidor no tiene acceso al repo privado, así que se envía con `git archive` por SSH.
# Uso: SSH_KEY=~/.ssh/rlabs-vps/claude_deploy scripts/deploy.sh
set -euo pipefail

HOST=${HOST:-root@161.132.48.16}
KEY=${SSH_KEY:-$HOME/.ssh/rlabs-vps/claude_deploy}
SSH="ssh -i $KEY -o IdentitiesOnly=yes -o BatchMode=yes $HOST"
APP=/var/www/quantum-lab
PHP=/usr/local/php83/bin/php

git diff --quiet && git diff --cached --quiet || { echo "Hay cambios sin commit: se desplegaría solo el último commit." >&2; }

# .env, storage y vendor del servidor no se tocan: git archive solo trae lo versionado.
git archive HEAD | $SSH "tar -x -C $APP"
$SSH "cd $APP \
  && $PHP /usr/local/bin/composer install --no-dev --optimize-autoloader --no-interaction \
  && $PHP artisan migrate --force \
  && chown -R www-data:www-data $APP \
  && $PHP artisan config:cache && $PHP artisan route:cache && $PHP artisan view:cache"
echo "Desplegado $(git rev-parse --short HEAD)"
