# PRNEST Laravel

Ứng dụng Laravel 13 với PHP 8.3+, Vite và Tailwind CSS 4. MySQL là cơ sở dữ liệu mặc định.

## Yêu cầu

- PHP 8.3 trở lên và Composer 2
- Node.js và npm
- Docker Desktop (để chạy MySQL bằng Compose) hoặc một MySQL 8.4 tương thích

## Cài đặt

```powershell
composer install
Copy-Item .env.example .env
docker compose up -d db
php artisan key:generate
php artisan migrate
npm install
npm run build
```

Nếu bạn đã có MySQL riêng, cập nhật `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` và `DB_PASSWORD` trong `.env` thay cho Docker Compose.

Chạy môi trường phát triển:

```powershell
composer run dev
```

Ứng dụng Laravel mặc định phục vụ tại `http://localhost:8000`; Vite theo dõi thay đổi CSS/JS. Tailwind CSS được nạp trong `resources/css/app.css` và cấu hình qua `vite.config.ts`.

## MySQL bằng Docker Compose

```powershell
docker compose up -d db
docker compose down
```

Thông tin phát triển mặc định: database `prnest`, user `prnest`, password `prnest_local_password`, port `3306`. Hãy thay mật khẩu này trước khi dùng môi trường chia sẻ hoặc production.
