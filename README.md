# StoreForge - Full Stack Laravel 12 + Vue 3 Product Management System

StoreForge is a complete production-ready web application containing a decoupled Laravel 12 RESTful API backend and a responsive Vue 3 SPA (Single Page Application) frontend. The system features Sanctum token-based authentication, role-based authorization gates, full product catalog filtering/search/sorting, image uploads, database seeding, and a robust feature test suite.

---

## Project Structure

```text
workspace/
├── backend/                  # Laravel 12 API Backend
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/Api/   # Auth, Product, and Category Controllers
│   │   │   ├── Requests/          # Form validation requests
│   │   │   └── Resources/         # Consistent JSON API Resources
│   │   ├── Models/                # Eloquent Models (User, Category, Product)
│   │   └── Policies/              # Policy-based authorization (ProductPolicy)
│   ├── database/
│   │   ├── factories/             # Data factories
│   │   ├── migrations/            # DB Schema definitions
│   │   └── seeders/               # Database Seeder (Admin User, Categories, Products)
│   └── tests/                     # Feature and Unit tests
│
└── frontend/                 # Vue 3 SPA Frontend (Vite)
    ├── src/
    │   ├── components/            # Reusable UI (Toast, spin overlay)
    │   ├── composables/           # Reusable hooks
    │   ├── router/                # Navigation guards and routing mapping
    │   ├── services/              # Axios HTTP client instances
    │   ├── stores/                # Pinia state management (Auth, Toast)
    │   ├── views/                 # Page view screens (Auth, Products, Dashboard)
    │   ├── App.vue                # Main component wrapper
    │   └── style.css              # Custom Tailwind global base layout
    └── package.json           # Package version definitions (Vite 5 compatible)
```

---

## Backend Setup (Laravel 12)

### 1. Requirements
* PHP >= 8.3
* Composer
* MySQL / MariaDB

### 2. Installation
Navigate into the `backend/` directory and configure the environment:
```bash
cd backend
copy .env.example .env
```

Open the newly created `.env` file and verify your database parameters:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_vue_crud
DB_USERNAME=root
DB_PASSWORD=
```

Generate the Laravel application key:
```bash
php artisan key:generate
```

### 3. Database Initialization & Seeding
Create the database in MySQL (default name: `laravel_vue_crud`), then execute the fresh migration command alongside seeders:
```bash
php artisan migrate:fresh --seed
```
This migration will register:
* **Admin User**: Email `admin@example.com` | Password `password` | Role `admin`
* **Normal User**: Email `user@example.com` | Password `password` | Role `user`
* **10 Categories**
* **100 Products** (randomly distributed among the seeded categories)

### 4. Storage Link Creation
Link the public upload disk to the web server path to make images accessible:
```bash
php artisan storage:link
```

### 5. Running the Backend Server
Start the Laravel local server:
```bash
php artisan serve
```
By default, the server will list on `http://127.0.0.1:8000`.

### 6. Executing Tests
To run the automated backend test suite (testing login, register, profile, CRUD, validation, filters, sorting, and roles authorization) run:
```bash
php artisan test
```

---

## Frontend Setup (Vue 3 + Vite)

### 1. Requirements
* Node.js v20.18+ (tested on v20.18.0)
* npm

### 2. Installation
Navigate into the `frontend/` directory and install dependencies:
```bash
cd ../frontend
npm install --legacy-peer-deps
```

### 3. Running Development Server
Start the local Vite server:
```bash
npm run dev
```
By default, the frontend app will run on `http://localhost:5173`. Open this URL in your web browser.

### 4. Build for Production
To bundle the frontend application assets for deployment:
```bash
npm run build
```

---

## API Endpoints Documentation

### Authentication API

#### 1. Register User (`POST /api/register`)
Creates a new user account.
* **Payload**:
  ```json
  {
    "name": "Jane Doe",
    "email": "jane@example.com",
    "password": "password",
    "password_confirmation": "password",
    "role": "user" 
  }
  ```
* **Success Response (201 Created)**:
  ```json
  {
    "success": true,
    "message": "Registration successful",
    "data": {
      "user": {
        "id": 3,
        "name": "Jane Doe",
        "email": "jane@example.com",
        "role": "user",
        "created_at": "2026-07-07T16:17:19.000000Z",
        "updated_at": "2026-07-07T16:17:19.000000Z"
      },
      "token": "3|sanctum_generated_token_hash"
    }
  }
  ```

#### 2. Login User (`POST /api/login`)
Authenticates the user and returns a token.
* **Payload**:
  ```json
  {
    "email": "admin@example.com",
    "password": "password"
  }
  ```
* **Success Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Login successful",
    "data": {
      "user": {
        "id": 1,
        "name": "Admin User",
        "email": "admin@example.com",
        "role": "admin",
        "created_at": "2026-07-07T16:17:19.000000Z",
        "updated_at": "2026-07-07T16:17:19.000000Z"
      },
      "token": "1|sanctum_generated_token_hash"
    }
  }
  ```

#### 3. Logged-in Profile (`GET /api/me`)
* **Headers**: `Authorization: Bearer <token>`
* **Success Response (200 OK)**:
  ```json
  {
    "success": true,
    "data": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@example.com",
      "role": "admin",
      "created_at": "2026-07-07T16:17:19.000000Z",
      "updated_at": "2026-07-07T16:17:19.000000Z"
    }
  }
  ```

#### 4. Logout User (`POST /api/logout`)
* **Headers**: `Authorization: Bearer <token>`
* **Success Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Logout successful"
  }
  ```

---

### Products API

#### 1. List Products (`GET /api/products`)
Returns a paginated, filterable grid of catalog products.
* **Query Parameters**:
  * `search`: Matches partial product name
  * `category`: Filter by category name or category ID
  * `min_price`: Filter items with price >= min_price
  * `max_price`: Filter items with price <= max_price
  * `sort`: `newest` (default), `oldest`, `lowest_price`, `highest_price`
  * `page`: Numeric pagination page index (e.g. `?page=2`)
* **Success Response (200 OK)**:
  ```json
  {
    "data": [
      {
        "id": 1,
        "category_id": 4,
        "name": "Mechanical Keyboard Pro",
        "description": "Ergonomic keyboard with RGB backlights.",
        "price": "149.99",
        "image": "http://127.0.0.1:8000/storage/products/example.webp",
        "category": {
          "id": 4,
          "name": "Electronics",
          "created_at": "2026-07-07T16:17:19.000000Z",
          "updated_at": "2026-07-07T16:17:19.000000Z"
        },
        "created_at": "2026-07-07T16:17:19.000000Z",
        "updated_at": "2026-07-07T16:17:19.000000Z"
      }
    ],
    "links": {
      "first": "http://127.0.0.1:8000/api/products?page=1",
      "last": "http://127.0.0.1:8000/api/products?page=10",
      "prev": null,
      "next": "http://127.0.0.1:8000/api/products?page=2"
    },
    "meta": {
      "current_page": 1,
      "from": 1,
      "last_page": 10,
      "links": [ ... ],
      "path": "http://127.0.0.1:8000/api/products",
      "per_page": 10,
      "to": 10,
      "total": 100
    },
    "success": true,
    "message": "Products retrieved successfully"
  }
  ```

#### 2. Get Single Product (`GET /api/products/{id}`)
* **Success Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Product retrieved successfully",
    "data": {
      "id": 1,
      "category_id": 4,
      "name": "Mechanical Keyboard Pro",
      "description": "Ergonomic keyboard with RGB backlights.",
      "price": "149.99",
      "image": "http://127.0.0.1:8000/storage/products/example.webp",
      "category": {
        "id": 4,
        "name": "Electronics"
      },
      "created_at": "2026-07-07T16:17:19.000000Z",
      "updated_at": "2026-07-07T16:17:19.000000Z"
    }
  }
  ```

#### 3. Create Product (`POST /api/products`)
* **Headers**: `Authorization: Bearer <token>` (Admin only)
* **Payload (Multipart Form-Data)**:
  * `name`: string (required)
  * `description`: string (required)
  * `price`: numeric (required)
  * `category_id`: category database ID (required)
  * `image`: Image file (jpg, jpeg, png, webp; max 2MB)
* **Success Response (201 Created)**:
  ```json
  {
    "success": true,
    "message": "Product created successfully",
    "data": {
      "id": 101,
      "category_id": 1,
      "name": "Brand New Desk Mat",
      "description": "Waterproof leather surface mat.",
      "price": "29.99",
      "image": "http://127.0.0.1:8000/storage/products/random_hash.png",
      "category": {
        "id": 1,
        "name": "Accessories"
      },
      "created_at": "2026-07-07T16:21:40.000000Z",
      "updated_at": "2026-07-07T16:21:40.000000Z"
    }
  }
  ```

#### 4. Update Product (`POST /api/products/{id}` with method field override)
* **Headers**: `Authorization: Bearer <token>` (Admin only)
* **Payload (Multipart Form-Data)**:
  * `_method`: `PUT` (Required due to PHP's parser constraints on PUT file requests)
  * `name`: string (required)
  * `description`: string (required)
  * `price`: numeric (required)
  * `category_id`: category ID (required)
  * `image`: Image file (optional)
* **Success Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Product updated successfully",
    "data": { ... }
  }
  ```

#### 5. Delete Product (`DELETE /api/products/{id}`)
* **Headers**: `Authorization: Bearer <token>` (Admin only)
* **Success Response (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Product deleted successfully"
  }
  ```

#### 6. Validation Error Example (422 Unprocessable Entity)
When inputs fail validation, a clean JSON error response is returned:
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "name": [
      "The name field is required."
    ],
    "image": [
      "The image field must be an image."
    ]
  }
}
```
