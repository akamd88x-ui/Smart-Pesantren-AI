#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
umask 077
docker compose version
if [[ ! -f .env ]]; then
  secret=$(openssl rand -hex 24)
  printf 'DB_PASSWORD=%s\nSCHOOL_NAME="Pondok Pesantren"\nHTTPS_ONLY=0\nOLLAMA_URL=\nOLLAMA_MODEL=qwen2.5:3b\n' "$secret" > .env
fi
docker compose up -d --build --wait web
if [[ "$(docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -upondok -N pesantren -e "SELECT COUNT(*) FROM users"')" == 0 ]]; then
  read -rsp 'Kata sandi admin (12–72 byte): ' pass
  echo
  printf '%s\n' "$pass" | docker compose exec -T web php bin/user.php admin Admin
  unset pass
fi
echo 'Buka http://localhost:8080'
