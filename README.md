# WordPress Docker Deploy

Docker Compose setup for WordPress + Nginx + MySQL with reverse proxy support.

## Architecture

```
Nginx (TLS) → WordPress (PHP-FPM) → MySQL
               ↕ SSH Tunnel
          Tokyo Lightsail (Jump Server)
```

## Usage

```bash
cp .env.example .env
# Edit .env with your passwords
docker compose up -d
```

## Features

- WordPress 6.7 + PHP 8.3-FPM
- MySQL 8.0 with health checks
- Nginx with security headers
- Non-root container execution
- Localhost-only port binding

## Security

- Change all passwords in `.env` before deployment
- Nginx blocks: `wp-config.php`, `readme.html`, `license.txt`
- Security headers: X-Frame-Options, X-Content-Type-Options, X-XSS-Protection
