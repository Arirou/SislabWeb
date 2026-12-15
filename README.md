# SislabWeb

**SislabWeb** is a PHP MVC web administration portal for monitoring and managing IoT devices and industrial machines connected to **ThingsBoard**, backed by **PostgreSQL**.

It includes a zero-setup Windows launcher (`Start-SislabWeb.bat`) that automatically downloads portable PHP 8.3 and PostgreSQL 17.4 when missing, initializes the database schema and demo account, and opens the web interface in your browser—plus a built-in ThingsBoard demo/mock mode for fast offline development.

---

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Quick Start (Windows One-Click Launcher)](#quick-start-windows-one-click-launcher)
- [Manual Setup](#manual-setup)
- [Configuration](#configuration)
- [Database Schema](#database-schema)
- [Troubleshooting](#troubleshooting)
- [License](#license)

---

## Features

- **IoT Overview Dashboard (`View/PageAccueil.php`)**: Displays total devices, active vs. inactive counts (based on recent telemetry within the last 5 minutes), and per-machine live status.
- **Machine List & Telemetry Charts (`View/PageMachines.php`, `View/PageMachineDetail.php`)**: Lists all devices, renders 30-day time-series charts with **Chart.js**, and supports exporting telemetry in **JSON**, **CSV**, and **PDF** (**jsPDF**).
- **Device Provisioning (`View/DisplayCreationDevice.php`, `Controller/ControllerCreationDevice.php`)**: Registers new devices and assigns them to ThingsBoard customers.
- **Built-in ThingsBoard Mock Mode (`Controller/thingsboard_connexion.php`)**: Enabled by default (`SISLAB_TB_MOCK=1`) with 4 sample machines, 3 sample customers, and session-persisted device creation so every page loads in milliseconds without an external ThingsBoard server.
- **Authentication & Security (`Controller/ControllerConnexion.php`, `Model/database/DatabaseSecurity.php`)**: Password-hashed login (`password_hash` / `password_verify`), IP rate-limiting / brute-force protection (`connectionattempt`, `blockip`), profile & password management, and password reset emails via **PHPMailer**.
- **Alerts & Reminders (`View/PageAlertes.php`, `Model/database/DatabaseAlert.php`)**: User and global reminder notifications with read/unread tracking.
- **Multi-Language UI (`Controller/translations.php`, `public/js/languageToggle.js`)**: Supports French, English, and Vietnamese.

---

## Tech Stack

- **Backend**: PHP 8.3 (PDO `pdo_pgsql` / `pgsql`, `curl`, `mbstring`, `openssl`)
- **Database**: PostgreSQL (tested with PostgreSQL 17 / 18)
- **Frontend**: HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Chart.js, jsPDF
- **Mail**: PHPMailer (bundled in `PHPMailer/`)
- **IoT Platform**: ThingsBoard REST API (or built-in mock store)

---

## Project Structure

```text
SislabWeb/
├── Controller/
│   ├── ControllerAccueil.php
│   ├── ControllerAlert.php
│   ├── ControllerConnexion.php
│   ├── ControllerCreationDevice.php
│   ├── ControllerMailConfig.php        # SMTP configuration for PHPMailer
│   ├── thingsboard_connexion.php       # ThingsBoard API client, timeouts & mock store
│   ├── translations.php                # FR / EN / VI UI translations
│   └── ...
├── Model/
│   ├── ClassUtilisateur.php
│   └── database/
│       ├── DatabaseGlobal.php          # PDO PostgreSQL connection factory
│       ├── DatabaseUser.php
│       ├── DatabaseAlert.php
│       ├── DatabaseSecurity.php
│       └── init_local_db.php           # Idempotent schema & demo seed CLI script
├── View/
│   ├── index.php                       # Landing page
│   ├── PageConnexion.php               # Login page
│   ├── PageAccueil.php                 # IoT summary dashboard
│   ├── PageMachines.php                # Device list
│   ├── PageMachineDetail.php           # Device details, Chart.js & exports
│   ├── DisplayCreationDevice.php       # Register a new device
│   ├── PageAlertes.php                 # Alerts & reminders
│   ├── PageProfil.php                  # User profile & settings
│   ├── PageEnvoieMail.php              # Send email
│   └── PageLayout.php                  # Shared navbar, layout & footer
├── public/
│   ├── css/
│   ├── img/
│   └── js/
├── PHPMailer/                          # Bundled PHPMailer library
├── index.php                           # Redirects root `/` to `View/index.php`
├── Start-SislabWeb.bat                 # Windows one-click setup & launcher
└── README.md
```

---

## Quick Start (Windows One-Click Launcher)

1. Clone or download this repository.
2. Double-click **`Start-SislabWeb.bat`** in the project root.
   - If **PHP 8.3** is not found on your machine, the launcher automatically downloads portable PHP 8.3 into `.runtime/php/` and enables `pdo_pgsql`, `pgsql`, `curl`, `mbstring`, and `openssl` in `php.ini`.
   - If **PostgreSQL** is not already running on port `5432`, it automatically downloads portable PostgreSQL 17.4 into `.runtime/pgsql/`, initializes `.runtime/pgdata/`, starts PostgreSQL, creates the `sislab` role and `sislab_iot` database, and seeds the schema.
   - It then starts the PHP web server at `http://127.0.0.1:8000` and opens your default browser automatically.
3. Log in using the seeded demo account:
   - **Landing Page**: `http://127.0.0.1:8000/`
   - **Login Page**: `http://127.0.0.1:8000/View/PageConnexion.php`
   - **Username**: `admin`
   - **Password**: `password`
4. To stop the server, press `Ctrl+C` or close the launcher console window.

---

## Manual Setup

### 1. Prerequisites

- **PHP 8.2+** with extensions enabled in `php.ini`:
  `pdo_pgsql`, `pgsql`, `curl`, `mbstring`, `openssl`
- **PostgreSQL 14+** running locally (default port `5432`)

### 2. Create the Database Role and Database

Connect to PostgreSQL as `postgres` (e.g., via `psql`) and run:

```sql
CREATE ROLE sislab WITH LOGIN PASSWORD 'Sislab@2025';
CREATE DATABASE sislab_iot OWNER sislab;
```

### 3. Initialize Tables and Seed Data

Run the idempotent schema initializer from the project root:

```bash
php Model/database/init_local_db.php
```

This creates all 8 required tables, seeds the 3 default roles (`Admin`, `Technicien`, `Utilisateur`), creates the demo `admin` account (`password`), and adds a sample alert.

### 4. Start the Web Server

```bash
php -S 127.0.0.1:8000
```

Then open `http://127.0.0.1:8000/` in your browser.

---

## Configuration

All database, server, and ThingsBoard settings support environment variables with local defaults:

| Variable | Default | Description |
| :--- | :--- | :--- |
| `SISLAB_HOST` | `127.0.0.1` | Host interface for `Start-SislabWeb.bat` |
| `SISLAB_PORT` | `8000` | Web server port for `Start-SislabWeb.bat` |
| `SISLAB_DB_HOST` | `127.0.0.1` | PostgreSQL host |
| `SISLAB_DB_PORT` | `5432` | PostgreSQL port |
| `SISLAB_DB_NAME` | `sislab_iot` | PostgreSQL database name |
| `SISLAB_DB_USER` | `sislab` | PostgreSQL username |
| `SISLAB_DB_PASS` | `Sislab@2025` | PostgreSQL password |
| `SISLAB_TB_MOCK` | `1` | `1` enables built-in ThingsBoard mock data; `0` connects to a live ThingsBoard server (falls back to mock if unreachable) |
| `SISLAB_TB_URL` | `http://ohw.us.to:8080` | Live ThingsBoard base URL |
| `SISLAB_TB_USER` | *(built-in default)* | ThingsBoard login email |
| `SISLAB_TB_PASS` | *(built-in default)* | ThingsBoard login password |
| `SISLAB_TB_CONNECT_TIMEOUT` | `2` | cURL connection timeout in seconds |
| `SISLAB_TB_TIMEOUT` | `3` | cURL total request timeout in seconds |
| `SISLAB_NO_BROWSER` | *(unset)* | Set to `1` to prevent `Start-SislabWeb.bat` from auto-opening a browser tab |

### Email (SMTP)

To use password reset or notification emails (`View/PageEnvoieMail.php`), configure your own SMTP server and credentials in `Controller/ControllerMailConfig.php`.

---

## Database Schema

`Model/database/init_local_db.php` creates the following PostgreSQL tables:

- `role` — User roles (`Admin`, `Technicien`, `Utilisateur`)
- `utilisateur` — User accounts, hashed passwords, and password-reset tokens
- `alert` — Alert notes and reminder timestamps
- `alertutilisateur` — Per-user alert assignments and `seen` status
- `connectionattempt` — Login attempt log used for brute-force / DDoS throttling
- `blockip` — Temporarily blocked IP addresses
- `formationsutilisateurs` — User training/formation assignments
- `userdashboard` — Dashboard-to-user associations

---

## Troubleshooting

- **Port `5432` is already used by an existing PostgreSQL installation**:
  Ensure the `sislab` role and `sislab_iot` database exist on that instance (see [Manual Setup](#2-create-the-database-role-and-database)), or launch with a custom port such as `set SISLAB_DB_PORT=5433` before running `Start-SislabWeb.bat`.
- **Connecting to a real ThingsBoard server**:
  Set `SISLAB_TB_MOCK=0` and `SISLAB_TB_URL=http://<your-thingsboard-host>:8080` (plus `SISLAB_TB_USER` / `SISLAB_TB_PASS`) before starting the server.
- **Resetting the `.runtime` portable environment**:
  Stop the server and delete the `.runtime/` folder; `Start-SislabWeb.bat` will recreate it on the next run.

---

## License

This project is intended for **Sislab** IoT administration. The bundled **PHPMailer** library in `PHPMailer/` is distributed under its own license (`PHPMailer/LICENSE`).
