# PHP + MySQL Application Using Docker Compose

## Project Overview

This project demonstrates how to containerize a PHP application with Apache and a MySQL database using Docker and Docker Compose.

The application runs in two separate containers:

- **Web Container:** Runs PHP 8.3 with Apache.
- **Database Container:** Runs MySQL 8.4.

The PHP application connects to the MySQL database using Docker Compose service networking.

## Technologies Used

- Docker
- Docker Compose
- PHP 8.3
- Apache
- MySQL 8.4
- Linux-based Docker containers

## Project Architecture

```text
            Browser
               |
               | http://localhost:8081
               |
         Web Container
         PHP + Apache
               |
               | MySQL Connection
               |
        Database Container
            MySQL 8.4
               |
               |
          Docker Volume
         (Persistent Data)
```

## Project Structure

```text
lamp-lab/
├── Dockerfile
├── compose.yaml
├── README.md
└── web/
    └── index.php
```

## How It Works

1. Docker Compose reads the `compose.yaml` file.
2. It builds the web image using the Dockerfile.
3. The Dockerfile uses PHP 8.3 with Apache and installs the MySQLi extension.
4. Docker Compose creates the PHP-Apache web container and MySQL database container.
5. MySQL initializes the database and user using environment variables defined in the Compose file.
6. The PHP application connects to MySQL using the database service name `db`.
7. A Docker volume stores MySQL data persistently.
8. A MySQL health check ensures the database is ready before the web service starts.

## How to Run the Project

### Prerequisites

- Docker Desktop installed and running.
- Git installed.

### Step 1: Clone the Repository

```bash
git clone https://github.com/ritik2021/lamp-php-mysql-docker.git
```

### Step 2: Navigate to the Project Directory

```bash
cd lamp-php-mysql-docker
```

### Step 3: Build and Start Containers

```bash
docker compose up -d --build
```

### Step 4: Check Running Containers

```bash
docker compose ps
```

### Step 5: Access the Application

Open your browser and visit:

```text
http://localhost:8081
```

Expected output:

**PHP + MySQL Docker Project**

**Database Connected Successfully!**

## Docker Commands Used

| Command | Purpose |
|---|---|
| `docker compose up -d --build` | Build and start services |
| `docker compose ps` | Check running containers |
| `docker compose logs` | View container logs |
| `docker compose down` | Stop and remove containers |
| `docker compose down -v` | Remove containers and database volume |

**Note:** `docker compose down -v` deletes the persistent database volume and its stored data.

## Project Screenshots

### Running Docker Containers

Both PHP-Apache and MySQL containers running successfully.

![Running Containers](screenshots/docker-compose-ps.png)

### Application Output

Successful database connectivity between PHP and MySQL.

![Application Output](screenshots/application-output.png)

## Key Learnings

- Creating Docker images using Dockerfile.
- Running multiple containers using Docker Compose.
- Container-to-container communication.
- Connecting PHP applications with MySQL.
- Using environment variables for database configuration.
- Implementing Docker health checks.
- Managing persistent database storage using Docker volumes.

## Author

**Ritik Manav**

GitHub: https://github.com/ritik2021
