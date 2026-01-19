### 1) Backend (Laravel)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate

# SQLite
mkdir -p database
type nul > database/database.sqlite

php artisan migrate:fresh --seed
php artisan serve --host=localhost --port=8000
