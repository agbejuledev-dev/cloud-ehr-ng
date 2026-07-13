# Security Policy

This repository is an academic healthcare system and must be handled as security-sensitive software.

## Reporting vulnerabilities

Do not publish vulnerability details in public issues. Report them privately to the project maintainer with reproduction steps, affected route/module and potential impact.

## Data handling rules

- Never use real patient information for development, tests or demonstrations.
- Never commit `.env`, database dumps, private keys, logs or uploaded medical files.
- Rotate any credential that is exposed.
- Use HTTPS and secure cookies in production.
- Apply least privilege to cloud, database and storage accounts.

## Supported branch

Security fixes are applied to the active `main` branch during project development.
