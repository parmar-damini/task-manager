## 🚀 Quick Start

```bash
# 1. Clone the repository
$ git clone <your-repo-url>
$ cd task-manager

# 2. Install dependencies
$ composer install
$ npm install && npm run build

# 3. Copy .env and configure
$ cp .env.example .env

# 5. Generate app key if needed
$ php artisan key:generate

# 6. Run migrations and seeders
$ php artisan migrate --seed

# 7. Start the server
$ php artisan serve
```

- Laravel Version : 12
- PHP Version : 8.2
- Get Postman collection from public folder for Rest Api testing