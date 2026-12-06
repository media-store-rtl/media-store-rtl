# Media Publisher — Prototype 0.1.0

A standalone PHP prototype for managing content and publishing text posts to Telegram channels. It is isolated in this repository while the product is being validated.

## Included in this prototype

- Standalone PHP application; no Laravel runtime or Media Store models required.
- Web installer for an existing MySQL/MariaDB database and first administrator.
- Administrator login with password hashing and CSRF protection.
- Content draft creation and listing.
- Telegram bot account registration.
- Telegram text publishing through the official Bot API.
- Telegram bot tokens encrypted at rest using OpenSSL AES-256-GCM.
- Basic delivery log and publication status.

## Requirements

- PHP 8.2+
- MySQL 8+ or MariaDB 10.5+
- PDO MySQL, cURL, OpenSSL and mbstring extensions
- HTTPS strongly recommended

## Installation

1. Copy this directory to a PHP-enabled web host.
2. Create a dedicated MySQL database and user.
3. Open \`install.php\` in the browser and complete the database and administrator form.
4. After installation, delete \`install.php\`; keep \`config.php\` protected from web access.
5. Sign in through \`index.php\`.
6. Create a Telegram bot with BotFather, add it to the target channel as an administrator with permission to post, then add its token and channel username/ID under Accounts.

## Known limitations

This is an early proof of concept, not a production-ready commercial release. It supports text-only Telegram publishing. Media attachments, scheduling, automated retries, Instagram, WhatsApp Channels, multi-tenant licensing, roles, update management, and CMS adapters are not implemented yet. The installer assumes the database already exists.

Before production use, move secrets and writable files outside the public web root, enforce HTTPS, add rate limiting and audit logging, strengthen session lifecycle controls, and test backup/restore and failure recovery.

## Product direction

Keep the publishing core independent from any CMS. Site integrations should use a versioned API or a small adapter rather than coupling the core to a site's database schema.
