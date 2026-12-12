# WorkSync - Dockerized Task Management System

## 1. Project Overview

WorkSync is a web-based Task Management System developed using PHP and MariaDB. It allows users to manage tasks through a simple interface while demonstrating application containerization and deployment using Docker.

The application follows the Model-View-Controller (MVC) design pattern and uses Docker Compose to manage the web application and database services.

## 2. Features

- Create new tasks.
- View the list of tasks.
- Update existing tasks.
- Delete tasks.
- Set task priorities: Low, Medium, and High.
- Track task statuses: Pending, In Progress, and Completed.
- Set task due dates.
- Store task records in a MariaDB database.

## 3. Technologies Used

- PHP 8.3
- HTML
- CSS
- JavaScript
- MariaDB 11.4
- Docker
- Docker Compose
- Apache Web Server

## 4. System Architecture

WorkSync uses two Docker services:

**Web Service**
- Uses PHP 8.3 with Apache.
- Hosts and runs the WorkSync application.
- Exposes the application through port 8080.

**Database Service**
- Uses MariaDB 11.4.
- Stores task records.
- Uses a Docker named volume for persistent storage.

## 5. Project Structure

```text
WorkSync/
├── app/
│   ├── controllers/
│   │   └── TaskController.php
│   ├── models/
│   │   └── Task.php
│   └── views/
│       ├── dashboard.php
│       ├── layout.php
│       └── tasks/
│           ├── form.php
│           └── index.php
├── config/
│   └── database.php
├── database/
│   └── init.sql
├── public/
│   ├── index.php
│   └── assets/
│       ├── css/
│       │   └── style.css
│       └── js/
│           └── script.js
├── .dockerignore
├── .env.example
├── .gitignore
├── compose.yaml
├── Dockerfile
└── README.md
```

## 6. Prerequisites

Before running WorkSync, make sure the following are installed:

- Docker Desktop
- Docker Compose (included with Docker Desktop)
- A modern web browser

## 7. Installation and Deployment

### Step 1: Obtain the Project

Download or clone the WorkSync project and open its root directory in a terminal.

### Step 2: Configure Environment Variables

Create a `.env` file by copying `.env.example`.

On Windows PowerShell, run:

```powershell
Copy-Item .env.example .env
```

Open `.env` and configure the database credentials.

### Step 3: Build and Start the Containers

Run:

```powershell
docker compose up -d --build
```

This builds the web application image and starts the web and database containers.

### Step 4: Verify the Containers

Run:

```powershell
docker compose ps
```

Make sure the web container is running and the database container is healthy.

### Step 5: Access the Application

Open a web browser and visit:

```text
http://localhost:8080
```

## 8. Database Configuration

WorkSync uses MariaDB as its database management system.

- Database name: `worksync_db`
- Database service: `db`
- Database table: `tasks`
- Initialization script: `database/init.sql`

The database connection is configured through environment variables and uses PDO in PHP.

## 9. Docker Volume and Data Persistence

Docker Compose uses a named volume called `worksync_data` to store MariaDB database files.

This allows task records to remain available even when the containers are stopped, removed, and recreated.

The database volume is separate from the application containers.

**Important:** Running `docker compose down -v` removes the named database volume and its stored data. Avoid this command when you want to preserve your tasks.

## 10. Useful Docker Commands

Start the application:

```powershell
docker compose up -d
```

Build and start the application:

```powershell
docker compose up -d --build
```

Check container status:

```powershell
docker compose ps
```

View container logs:

```powershell
docker compose logs
```

Stop and remove containers:

```powershell
docker compose down
```

## 11. MVC Design Pattern

WorkSync follows the Model-View-Controller (MVC) design pattern.

- **Model:** `app/models/Task.php` handles task data and database operations.
- **View:** `app/views/` contains the user interface and presentation files.
- **Controller:** `app/controllers/TaskController.php` handles application requests and coordinates the model and views.

This separation helps organize the application and makes the code easier to maintain.

## 12. Project Purpose

This project demonstrates the application of Docker containerization concepts, Docker Compose service management, database integration, persistent storage, and deployment of a functional web-based system using containers.