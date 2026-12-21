# PRNEST Laravel

Ứng dụng Laravel 13 với PHP 8.3+, Vite và Tailwind CSS 4. MySQL là cơ sở dữ liệu mặc định.

## Ngôn ngữ và công nghệ

- **PHP 8.3+** — ngôn ngữ phía máy chủ
- **Laravel 13** — framework web PHP
- **Blade** — template giao diện mặc định của Laravel
- **JavaScript (ES modules)** — mã phía trình duyệt và cấu hình build
- **Tailwind CSS 4** — CSS utility-first, tích hợp qua Vite
- **Vite Plus / Vite** — build tài nguyên frontend
- **MySQL 8.4** — cơ sở dữ liệu; có thể chạy local bằng Docker Compose
- **Composer 2** — quản lý thư viện PHP
- **Node.js và npm** — quản lý gói và build frontend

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

## Git

Repo hiện dùng `main` làm nhánh chính. Nếu làm một mình, bạn có thể tiếp tục commit trực tiếp lên `main` để quy trình gọn. Tạo nhánh riêng như `feature/ten-tinh-nang` khi muốn thử thay đổi lớn, giữ `main` luôn ổn định, hoặc cần một điểm dễ quay lại; sau đó merge nhánh đó về `main` khi hoàn tất.
