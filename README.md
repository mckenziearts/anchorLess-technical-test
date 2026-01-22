<p>
    <a href="https://anchorless.io" target="_blank">
        <img src="https://anchorless.io/builder-assets/api/v1/image/assets%2F1961e426a4c24256b0bf32de6a12ec6e%2F2f2f0c2e63604d9e9d75d2d24e07d8ef" width="400" alt="AnchorLess">
    </a>
</p>

# AnchorLess Technical Test
Monorepo containing a Laravel backend and a React Router frontend.

## Prerequisites
- Docker & Docker Compose
- Make

## Installation

### 1. Clone the project

```bash
git clone git@github.com:mckenziearts/anchorLess-technical-test.git
cd anchorLess-technical-test
```

### 2. Configure backend environment

```bash
cp backend/.env.example backend/.env
```

Update `backend/.env` with database settings:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
```

### 3. Start Docker containers

```bash
make up
```

### 4. Install dependencies

```bash
make composer install
make npm install
```

### 5. Initialize the backend

```bash
make artisan key:generate
make artisan migrate
```

## URLs

| Service                 | URL                   |
|-------------------------|-----------------------|
| Frontend (React Router) | http://localhost:5173 |
| Backend (Laravel API)   | http://localhost:8000 |

## Available commands

### Docker

| Command      | Description      |
|--------------|------------------|
| `make up`    | Start containers |
| `make down`  | Stop containers  |
| `make build` | Rebuild images   |
| `make logs`  | View logs        |

### Backend (Laravel)

| Command               | Description                            |
|-----------------------|----------------------------------------|
| `make backend <cmd>`  | Run a command in the backend container |
| `make artisan <cmd>`  | Run an Artisan command                 |
| `make composer <cmd>` | Run a Composer command                 |

Examples:

```bash
make artisan migrate
make artisan make:model Post -m
make composer require laravel/sanctum
```

### Frontend (React Router)

| Command               | Description                             |
|-----------------------|-----------------------------------------|
| `make frontend <cmd>` | Run a command in the frontend container |
| `make npm <cmd>`      | Run an npm command                      |

Examples:

```bash
make npm install axios
make npm run build
```

## Project structure

```
.
├── backend/          # Laravel API
├── frontend/         # React Router application
├── docker/
│   └── nginx/        # Nginx configuration
├── .github/
│   └── workflows/    # GitHub Actions CI
├── docker-compose.yml
├── Makefile
└── README.md
```
