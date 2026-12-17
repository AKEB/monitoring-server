# Monitoring Server

![Logo](https://monitoring.akeb.ru/images/apple-icon-180x180.png)

[![As seen on Open Source Alternatives](https://www.opensourcealternatives.to/badge-osa.svg)](https://www.opensourcealternatives.to)

- Server
![Docker Pulls](https://img.shields.io/docker/pulls/akeb/monitoring) ![Docker Image Size](https://img.shields.io/docker/image-size/akeb/monitoring/latest) ![Docker Version](https://img.shields.io/docker/v/akeb/monitoring) ![Docker Stars](https://img.shields.io/docker/stars/akeb/monitoring) ![License](https://img.shields.io/badge/license-AGPLv3-blue)

- Worker
![Docker Pulls](https://img.shields.io/docker/pulls/akeb/monitoring-worker-go) ![Docker Image Size](https://img.shields.io/docker/image-size/akeb/monitoring-worker-go/latest) ![Docker Version](https://img.shields.io/docker/v/akeb/monitoring-worker-go) ![Docker Stars](https://img.shields.io/docker/stars/akeb/monitoring-worker-go) ![License](https://img.shields.io/badge/license-AGPLv3-blue)

- Agent
![Docker Pulls](https://img.shields.io/docker/pulls/akeb/monitoring-agent) ![Docker Image Size](https://img.shields.io/docker/image-size/akeb/monitoring-agent/latest) ![Docker Version](https://img.shields.io/docker/v/akeb/monitoring-agent) ![Docker Stars](https://img.shields.io/docker/stars/akeb/monitoring-agent) ![License](https://img.shields.io/badge/license-AGPLv3-blue)

Monitoring is a powerful distributed monitoring system with a web interface, built on a Server / Worker / Agent architecture. Monitor websites, services, Docker containers and host metrics from geographically distributed points.

- [Website](https://akeb.github.io/monitoring/)

Docker images:
- [akeb/monitoring:latest](https://hub.docker.com/r/akeb/monitoring)
- [akeb/monitoring-worker-go:latest](https://hub.docker.com/r/akeb/monitoring-worker-go)
- [akeb/monitoring-agent:latest](https://hub.docker.com/r/akeb/monitoring-agent)

Default User Email: `admin@admin.com` and Password `Admin@123`

## Worker API (Go)

Monitoring workers use **protocol 2.0+** only (`monitoring-worker-go` v2.1+). See [docs/WORKER_API.md](docs/WORKER_API.md).

User status API: [docs/USER_API.md](docs/USER_API.md).
Management API + MCP: [docs/MANAGEMENT_API.md](docs/MANAGEMENT_API.md).
Swagger UI on the server: `/api/docs/` (OpenAPI: `/api/docs/openapi.json`; MCP tool `api_docs`).
After upgrade, run DB migrations.

## Features

- [x] Create/edit workers
- [x] List of workers
- [x] Create/edit monitors
- [x] List of monitors
- [x] Access rights to monitors, inherited from folders
- [x] Displaying the list of monitors on the main page
- [x] Filtering monitors by name
- [x] Displaying the selected monitor on the main page
- [x] Updating the list of monitors in the background
- [x] Updating the selected monitor in the background
- [x] Consider ClickHouse as a data storage
- [x] Aggregate data into a separate table
- [x] Delete logs older than 24 hours
- [x] Deploy a production instance
- [x] Events in the database
- [x] Displaying events on the main page
- [x] Displaying events in the selected monitor
- [x] Event notifications (Telegram, Mattermost, Gotify, MAX, Webhook, Email, Discord, Slack, ntfy)
- [x] New monitor type: TCP
- [x] New monitor type: UDP Port
- [x] New monitor type: PING
- [x] New monitor type: Docker API
- [x] Filtering monitors by status
- [x] Subscribing to notifications in the web interface
- [x] Notification about expiring SSL certificate
- [x] Figure out memory leaks in Javascript
- [x] Maintenance work
- [x] New monitor type: node-exporter
- [x] Investigate bugs with the Docker API (why requests are hanging)
- [x] Double-check all pages on a mobile device
- [x] Double-check the light theme
- [x] HTTP request parity: body, encoding, Basic/Bearer/OAuth2-CC/mTLS, cache bust
- [x] New monitor type: HTTP Keyword
- [x] New monitor type: SMTP
- [x] New monitor type: NTP
- [x] New monitor type: Websocket Upgrade
- [x] New monitor type: MySQL
- [x] New monitor type: PostgreSQL
- [x] New monitor type: Redis
- [x] New monitor type: MongoDB
- [x] New monitor type: SFTP
- [x] New monitor type: SNMP
- [x] New monitor type: RADIUS
- [x] New monitor type: gRPC Keyword
- [x] New monitor type: MQTT
- [x] New monitor type: RabbitMQ
- [x] New monitor type: Kafka Producer
- [x] Public status pages (`/status/{slug}/`) with admin UI, incidents, API/MCP — membership independent of `api_enabled`
- [x] Monitor tags (Bootstrap color pills) + public SVG badges (`/badge/{hash}.svg`)

## Issues

- [x] New monitor type: MySQL
- [x] New monitor type: PostgreSQL

## PHP extensions

pdo
pdo_mysql
json
curl
mbstring
openssl
ctype
iconv
zip
yaml
xml
mysqli
memcached

## Environments

| Environment                  |  Default             |   Type   | Description                   |
|------------------------------|:--------------------:|:--------:|-------------------------------|
| ---------------------------- | -------------------- | -------- | ----------------------------- |
| TZ                           | UTC                  | string   | Timezone                      |
| PASSWORD_SALT                |                      | string   | Password Salt                 |
| ---------------------------- | -------------------- | -------- | ----------------------------- |
| MYSQL_DEBUG                  | false                | boolean  | MySQL Debug logs              |
| MYSQL_HOST                   | localhost            | string   | MySQL Host                    |
| MYSQL_PORT                   | 3306                 | integer  | MySQL Port                    |
| MYSQL_USERNAME               | root                 | string   | MySQL User                    |
| MYSQL_PASSWORD               |                      | string   | MySQL Password                |
| MYSQL_DB_NAME                | monitoring           | string   | MySQL DB Name                 |
| MYSQL_DONT_USE_SLAVE         | true                 | boolean  | MySQL Dont Use Slave          |
| MYSQL_SLAVE_HOST             | MYSQL_HOST           | string   | MySQL Slave Host              |
| MYSQL_SLAVE_PORT             | MYSQL_PORT           | string   | MySQL Slave Port              |
| MYSQL_SLAVE_USERNAME         | MYSQL_USERNAME       | string   | MySQL Slave User              |
| MYSQL_SLAVE_PASSWORD         | MYSQL_PASSWORD       | string   | MySQL Slave Password          |
| MYSQL_SLAVE_DB_NAME          | MYSQL_DB_NAME        | string   | MySQL Slave DB Name           |
| ---------------------------- | -------------------- | -------- | ----------------------------- |
| APP_SIGNIN_ACTIVE            | true                 | boolean  | App Sign In Active            |
| APP_SIGNUP_ACTIVE            | true                 | boolean  | App Sign Up Active            |
| APP_DEBUG                    | false                | boolean  | App Debug                     |
| ---------------------------- | -------------------- | -------- | ----------------------------- |
| SMTP_HOST                    |                      | string   | SMTP Host                     |
| SMTP_PORT                    | 25                   | integer  | SMTP Port                     |
| SMTP_USERNAME                |                      | string   | SMTP User                     |
| SMTP_PASSWORD                |                      | string   | SMTP Password                 |
| SMTP_TLS                     | false                | boolean  | SMTP TLS                      |
| SMTP_SSL                     | false                | boolean  | SMTP SSL                      |
| ---------------------------- | -------------------- | -------- | ----------------------------- |
| OPENIDCONNECT_PROVIDER       |                      | string   | OpenID Connect Provider URL   |
| OPENIDCONNECT_CLIENT_ID      |                      | string   | OpenID Connect Client Id      |
| OPENIDCONNECT_CLIENT_SECRET  |                      | string   | OpenID Connect Client Secret  |
| OPENIDCONNECT_BUTTON         |                      | string   | OpenID Connect Button Title   |
| OPENIDCONNECT_SCOPE          | email profile openid | string   | OpenID Connect Scope          |
| OPENIDCONNECT_REGISTER       | true                 | boolean  | OpenID Connect Register Allow |
| ---------------------------- | -------------------- | -------- | ----------------------------- |
| OAUTH_CLIENT_ID              |                      | string   | OAuth Client Id               |
| OAUTH_CLIENT_SECRET          |                      | string   | OAuth Client Secret           |
| OAUTH_AUTHORIZATION_ENDPOINT |                      | string   | OAuth Authorization Endpoint  |
| OAUTH_TOKEN_ENDPOINT         |                      | string   | OAuth Token Endpoint          |
| OAUTH_USERINFO_ENDPOINT      |                      | string   | OAuth Userinfo Endpoint       |
| OAUTH_BUTTON                 |                      | string   | OAuth Button Title            |
| OAUTH_SCOPE                  | self_profile         | string   | OAuth Scope                   |
| OAUTH_REGISTER               | true                 | boolean  | OAuth Register Allow          |
| ---------------------------- | -------------------- | -------- | ----------------------------- |
| MEMCACHED_HOST               |                      | string   | Memcached Host                |
| MEMCACHED_PORT               | 11211                | integer  | Memcached Port                |
| ---------------------------- | -------------------- | -------- | ----------------------------- |
| TELEGRAM_BOT_TOKEN           |                      | string   | Telegram Bot Token            |
| TELEGRAM_PROXY_SOCKS5        | true                 | boolean  | Telegram Proxy Use Socks5     |
| TELEGRAM_PROXY_HOST          |                      | string   | Telegram Proxy Host           |
| TELEGRAM_PROXY_PORT          | 8080                 | integer  | Telegram Proxy Port           |
| TELEGRAM_PROXY_USERNAME      |                      | string   | Telegram Proxy Username       |
| TELEGRAM_PROXY_PASSWORD      |                      | string   | Telegram Proxy Password       |


### .env file

```ini
NGINX_PORT=80

MYSQL_ROOT_PASSWORD=RootPassword

MYSQL_HOST=mysql
MYSQL_PASSWORD=${MYSQL_ROOT_PASSWORD}

PASSWORD_SALT=bHchLzC3B99Ss1213127fdw876EDghc2gkDdtg

# Memcached
MEMCACHED_HOST=memcached

```

## Docker compose

```yml
---
services:
  mysql:
    container_name: monitoring-mysql
    image: mysql:latest
    restart: always
    environment:
      TZ: ${TZ:-UTC}
      MYSQL_ROOT_PASSWORD: ${MYSQL_ROOT_PASSWORD}
    volumes:
      - ./mysql_data:/var/lib/mysql
    healthcheck:
      test: ["CMD", "mysql", "-h", "127.0.0.1", "-u", "root", "--password=${MYSQL_ROOT_PASSWORD}", "-e", "show databases;"]
      start_period: 10s
      interval: 5s
      timeout: 5s
      retries: 55
    
  memcached:
    container_name: "monitoring-memcached"
    image: memcached
    restart: always
    environment:
      TZ: ${TZ:-UTC}
    command:
      - --conn-limit=1024
      - --memory-limit=32
      - --threads=4
    
  server:
    container_name: "monitoring-server"
    image: "akeb/monitoring:latest"
    restart: always
    env_file:
      - ./.env
    volumes:
      - ./logs/php/:/var/log/php/:rw
      - ./logs/nginx/:/var/log/nginx/:rw
    ports:
      - "${NGINX_PORT:-80}:80"
    depends_on:
      mysql:
        condition: service_healthy
      memcached:
        condition: service_started

```
