

## Features
- User Registration, Login, Logout (Laravel Breeze/Sanctum)
- Each user can create multiple companies
- Users can switch active company
- Data always scoped to active company
- REST API endpoints

## Setup
```bash
git clone <your-repo>
cd project-folder
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve



API  
Auth

POST /api/register → {name, email, password}

POST /api/login → {email, password}

POST /api/logout

 for Companies api

GET /api/companies

POST /api/companies → {name, address, industry}

PUT /api/companies/{id}

DELETE /api/companies/{id}

POST /api/companies/{id}/switch

