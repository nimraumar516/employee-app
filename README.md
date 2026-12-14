# Employee Manager (PHP + MySQL)

CSC418 DevOps for Cloud Computing – Assignment 3
Nimra Umar (FA23-BCT-031)

A simple employee records web app: list, search, add, edit and delete employees.
Data is stored in a **MySQL 8** database. Both services run in Docker containers via Docker Compose.

- `web/` – PHP 8.2 + Apache (mysqli, prepared statements, input validation, CSRF tokens, output escaping)
- `db/init.sql` – schema + seed data
- `docker-compose.yml` – `db` (MySQL) and `web` (PHP) services on network `empapp_net`, app on port **8200**
- `Jenkinsfile` – CI pipeline: GitHub push → deploy → Selenium tests in Docker → email results to the commit author

Selenium tests live in a separate repo: https://github.com/nimraumar516/employee-app-tests

## Run locally

```bash
export DB_ROOT_PASSWORD=... DB_PASSWORD=...
docker compose up -d --build
# open http://localhost:8200
```

In Jenkins the passwords come from Credentials (`empapp-db-root-password`, `empapp-db-password`).
