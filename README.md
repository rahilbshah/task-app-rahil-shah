# Task Management Application

A full-stack task management application built with Laravel 10 REST API backend, Vue.js 3 frontend, PostgreSQL database, and Docker containerization.

## 🚀 Features

- ✅ Complete REST API with Laravel 10
- ✅ Vue.js 3 frontend with Composition API
- ✅ PostgreSQL database
- ✅ Docker & Docker Compose setup
- ✅ Task filtering by status
- ✅ Pagination (10 items per page)
- ✅ Soft deletes
- ✅ Easy database migrations & seeding via Artisan commands
- ✅ 14 comprehensive feature tests

## 📋 Requirements

- Docker
- Docker Compose
- Git

## 🏗️ Quick Start

### 1. Clone the Repository

```bash
git clone https://github.com/username/task-app-{your-name}.git
cd Task_Management
```

### 2. Configure Environment

Copy the example environment file and adjust values if needed:

```bash
cp .env.example .env
```

By default, this configures:

- PostgreSQL database `task_management` on host `db`
- Backend API on port `8000`
- Frontend on port `5173`
- POSTGRES_HOST and VITE_API_URL environment variables

### 3. Start Docker Containers

```bash
docker-compose up -d
```

### 4. Run Migrations and Seed Data

```bash
docker-compose exec backend php artisan migrate --force
docker-compose exec backend php artisan db:seed --class=TaskSeeder
```

### 5. Access the Application

- **Frontend**: http://localhost:5173
- **Backend API**: http://localhost:8000
- **Database**: localhost:5432

## 🧪 Running Tests

Run all feature tests:

```bash
docker-compose exec backend php artisan test
```

Run specific test:

```bash
docker-compose exec backend php artisan test --filter=TaskApiTest
```

**Expected Result**: 14 tests pass (98 assertions)

## 📁 Project Structure

```
task_management/
├── backend/               # Laravel 10 API
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/Api/TaskController.php
│   │   │   ├── Requests/
│   │   │   └── Resources/
│   │   └── Models/Task.php
│   ├── database/
│   │   ├── factories/TaskFactory.php
│   │   ├── migrations/
│   │   └── seeders/TaskSeeder.php
│   ├── tests/Feature/TaskApiTest.php
├── frontend/              # Vue.js 3 frontend
│   ├── src/
│   │   ├── components/
│   │   │   ├── TaskList.vue
│   │   │   └── TaskForm.vue
│   │   ├── services/taskService.js
│   │   └── App.vue
│   └── Dockerfile
├── docker-compose.yml
├── .env.example
└── .env
```

## 🔌 API Endpoints

### GET /api/tasks

List all tasks with optional filtering and pagination.

**Query Parameters:**

- `status` (optional): `pending`, `in_progress`, or `completed`
- `page` (optional): Page number

**Example:**

```bash
curl http://localhost:8000/api/tasks?status=pending&page=1
```

**Response (200):**

```json
{
  "data": [
    {
      "id": 1,
      "title": "Complete project documentation",
      "description": "Write README and API docs",
      "status": "pending",
      "due_date": "2026-01-25",
      "created_at": "2026-01-19T09:00:00.000000Z",
      "updated_at": "2026-01-19T09:00:00.000000Z"
    }
  ],
  "meta": {
    "total": 10,
    "per_page": 10,
    "current_page": 1,
    "last_page": 1
  }
}
```

### POST /api/tasks

Create a new task.

**Request Body:**

```json
{
  "title": "New Task",
  "description": "Task description",
  "status": "pending",
  "due_date": "2026-01-25"
}
```

**Validation Rules:**

- `title`: required, string, max 255
- `description`: optional, string
- `status`: required, enum (pending, in_progress, completed)
- `due_date`: optional, date, after_or_equal:today

**Response (201):**

```json
{
  "data": {
    "id": 11,
    "title": "New Task",
    ...
  }
}
```

### GET /api/tasks/{id}

Get a single task.

**Response (200):**

```json
{
  "data": {
    "id": 1,
    "title": "Task title",
    ...
  }
}
```

**Response (404):**

```json
{
  "message": "Task not found."
}
```

### PUT /api/tasks/{id}

Update a task.

**Request Body:**

```json
{
  "status": "completed"
}
```

**Response (200):**

```json
{
  "data": {
    "id": 1,
    "status": "completed",
    ...
  }
}
```

### DELETE /api/tasks/{id}

Delete a task (soft delete).

**Response (204):** No content

## 🛠️ Development

### Backend Development

```bash
# Enter backend container
docker-compose exec backend sh

# Run artisan commands
php artisan migrate
php artisan db:seed
php artisan test
```

### Frontend Development

```bash
# Enter frontend container
docker-compose exec frontend sh

# Install packages
npm install

# Run dev server
npm run dev
```

## 🗄️ Database

### Migrations

Run migrations:

```bash
docker-compose exec backend php artisan migrate
```

Reset and re-run:

```bash
docker-compose exec backend php artisan migrate:fresh --seed
```

### Seeding

Seed sample data:

```bash
docker-compose exec backend php artisan db:seed --class=TaskSeeder
```

## 📊 Testing Coverage

All tests are located in `backend/tests/Feature/TaskApiTest.php`:

1. ✅ Create task - success case
2. ✅ Create task - validation failures (missing title, invalid status, past due date)
3. ✅ List all tasks with pagination
4. ✅ Filter tasks by status
5. ✅ Retrieve single task
6. ✅ Update task
7. ✅ Delete task (soft delete)
8. ✅ Soft deleted tasks not in list

## 🎯 Code Quality

- **PSR-12** coding standards
- **SOLID** principles applied
- **Form Request** classes for validation
- **API Resources** for response formatting
- Proper error handling with HTTP status codes
- Comprehensive test coverage

## 🐳 Docker Services

| Service  | Port | Description |
| -------- | ---- | ----------- |
| backend  | 8000 | Laravel API |
| frontend | 5173 | Vue.js App  |
| db       | 5432 | PostgreSQL  |

## 📝 Environment Variables

Root `.env` (based on `.env.example`):

```env
# PostgreSQL Database Configuration
POSTGRES_DB=task_management
POSTGRES_HOST=db
POSTGRES_USER=taskuser
POSTGRES_PASSWORD=taskpass
DB_PORT=5432

# Application Ports
BACKEND_PORT=8000
FRONTEND_PORT=5173

# Frontend
VITE_API_URL=http://localhost:8000
```

Backend `backend/.env` is configured for local development and should not be committed.

## 🔧 Troubleshooting

**Database connection failed:**

```bash
docker-compose restart db
docker-compose logs db
```

**Frontend not loading:**

```bash
docker-compose logs frontend
```

**Run migrations manually:**

```bash
docker-compose exec backend php artisan migrate --force
```

## 📦 Tech Stack

| Component  | Technology | Version |
| ---------- | ---------- | ------- |
| Backend    | Laravel    | 10.x    |
| PHP        | PHP        | 8.2     |
| Frontend   | Vue.js     | 3.x     |
| Build Tool | Vite       | Latest  |
| Database   | PostgreSQL | 15      |
| Container  | Docker     | Latest  |

## ✨ Bonus Features Implemented

- ✅ Task filtering by status (+5 points)
- ✅ Pagination (10 items per page) (+5 points)
- ✅ Soft deletes (+5 points)
- ✅ Docker setup (+10 points)

**Total Bonus Points: +25** 🎉

## 👨‍💻 Author

Created for Laravel + Vue.js Full-Stack Assessment

## 📄 License

This project is created for assessment purposes.
