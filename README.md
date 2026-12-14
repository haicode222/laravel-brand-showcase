# HVL99 — Hệ thống Website Quảng Bá Thương Hiệu & CMS Quản Trị

[![CI-CD Pipeline](https://github.com/haicode222/laravel-brand-showcase/actions/workflows/ci.yml/badge.svg)](https://github.com/haicode222/laravel-brand-showcase/actions/workflows/ci.yml)

Website giới thiệu sản phẩm thương hiệu **HVL99** (quần áo, trang sức, đồng hồ, phụ kiện thời trang) phát triển trên nền tảng **Laravel 13**, **Tailwind CSS v4**, **Sanctum API** và mô hình phân quyền **RBAC**.

## Tính năng chính

### Phân hệ Khách hàng (Guest Showcase)
- Trang chủ (`/`) với Hero Slider theo từng danh mục và nút lọc sản phẩm tương ứng, sản phẩm nổi bật, danh mục trực quan và câu chuyện thương hiệu (`/about`).
- Danh sách sản phẩm (`/products`, `/category/{slug}`, `/search`) hỗ trợ lọc nhiều danh mục, khoảng giá, sắp xếp (`newest`, `price_asc`, `price_desc`) và phân trang giữ tham số lọc.
- Trang chi tiết sản phẩm (`/products/{slug}`) đổi ảnh gallery và hiển thị **thông số kỹ thuật động** theo mẫu của từng danh mục (`spec_templates`).
- Danh sách yêu thích (`/wishlist`) lưu cục bộ bằng `LocalStorage` và đồng bộ qua `POST /api/v1/products/batch`.

### Phân hệ Quản trị (Admin CMS)
- Xác thực phiên bảo mật (`/admin/login`), chống brute-force (5 lần/phút) và quản lý phiên đăng nhập theo thiết bị trên `/admin/profile` (liệt kê phiên, thu hồi từng phiên, đăng xuất hàng loạt kèm xoay `remember_token` & thu hồi Sanctum tokens).
- Quản lý Danh mục (`/admin/categories`): CRUD, bật/tắt hiển thị, cấu hình mẫu thông số động và bảo vệ khóa ngoại `RESTRICT`.
- Quản lý Sản phẩm (`/admin/products`): tìm kiếm, lọc danh mục, sắp xếp theo giá, upload ảnh đại diện + album kéo-thả, nhập thông số động và ghim nổi bật trang chủ.
- Quản lý Phân quyền RBAC (`/admin/access`): cấp mới tài khoản CMS, phân công vai trò, tùy biến động ma trận quyền hạn theo từng vai trò và theo dõi nhật ký phân quyền (`rbac_audit_logs`).

### Phân quyền theo vai trò (RBAC)
Hệ thống áp dụng kiểm soát truy cập theo mô hình **Users ↔ Roles ↔ Permissions** (`roles`, `permissions`, `role_permissions`, `user_roles`, `rbac_audit_logs`) kết hợp Middleware `permission:*`, Policies (`CategoryPolicy`, `ProductPolicy`) và Laravel Gates trên cả Web & REST API:

| Vai trò (`UserRole`) | Tài khoản mẫu | Phạm vi quyền hạn |
| --- | --- | --- |
| **Quản trị viên (`admin`)** | `admin@hvl99.vn` / `Admin@123` | Toàn quyền (`14` permissions: CRUD & xóa danh mục/sản phẩm, ẩn/hiện, ghim nổi bật, hồ sơ, quản lý user CMS & ma trận quyền RBAC) |
| **Biên tập viên (`editor`)** | `editor@hvl99.vn` / `Editor@123` | `8` permissions: xem & sửa danh mục; xem, tạo, sửa & ghim sản phẩm; hồ sơ cá nhân. Bị chặn `403 Forbidden` ở các hành động quản trị & phân quyền |

## Tài liệu & Kiểm thử API (OpenAPI, Swagger, Postman, k6)
- **Swagger UI tương tác**: [`/docs/api`](http://brand-showcase.test/docs/api) (đọc đặc tả tại [`public/docs/openapi.yaml`](public/docs/openapi.yaml)).
- **Postman Collection & Environment**: [`postman/HVL99-Brand-Showcase.postman_collection.json`](postman/HVL99-Brand-Showcase.postman_collection.json) và [`postman/HVL99-Local.postman_environment.json`](postman/HVL99-Local.postman_environment.json) tích hợp `pm.test` và tự động lưu Bearer Token sau khi gọi `/api/v1/auth/login`.
- **Kiểm thử tải k6**: [`tests/Performance/k6-load-test.js`](tests/Performance/k6-load-test.js) (`k6 run tests/Performance/k6-load-test.js`).

## Đóng gói & Chạy bằng Docker Compose
Hệ thống cung cấp cấu hình multi-stage [`Dockerfile`](Dockerfile) (`node:22-alpine` + `php:8.5-fpm-alpine`), Nginx ([`docker/nginx/default.conf`](docker/nginx/default.conf)) và MySQL `8.4` ([`docker-compose.yml`](docker-compose.yml)), mặc định ánh xạ cổng `8080:80` (Web) và `3307:3306` (MySQL) để tránh xung đột với Laragon:

```bash
# Chạy trực tiếp với cấu hình mặc định (không ghi đè .env của Laragon)
docker compose up -d --build

# Hoặc tùy biến cổng / mật khẩu riêng qua .env.docker:
cp .env.docker.example .env.docker
docker compose --env-file .env.docker up -d --build
```

Sau khi khởi động, truy cập:
- Guest Showcase: `http://localhost:8080`
- Admin CMS: `http://localhost:8080/admin/login`
- Swagger UI: `http://localhost:8080/docs/api`

## Quy trình CI/CD với GitHub Actions
- [`.github/workflows/ci.yml`](.github/workflows/ci.yml): Chạy tự động khi `push` hoặc `pull_request` vào `main`:
  1. **Lint**: Kiểm tra cú pháp PHP & chuẩn format với `vendor/bin/pint --test`.
  2. **Build & Test Matrix + Coverage**: Chạy song song trên PHP `8.4` và `8.5`, build Vite (`npm run build`), chạy toàn bộ Unit Test (bao gồm Mockery [`ServiceMockTest`](tests/Unit/ServiceMockTest.php)), Feature Test, API Test & RBAC Test, đồng thời sinh báo cáo **PCOV Coverage (`clover.xml`)** trên PHP `8.5`.
  3. **Docker Build Verification**: Tự động kiểm chứng build multi-stage `Dockerfile` trên `ubuntu-latest` (hỗ trợ push lên Docker Hub khi cấu hình Repository Variable `DOCKERHUB_ENABLED=true` và Secrets `DOCKERHUB_USERNAME`, `DOCKERHUB_TOKEN`).
  4. **CD Packaging**: Khi `push` lên `main` vượt qua CI, job `package` đóng gói production artifact (`brand-showcase-release`).
- [`.github/workflows/deploy.yml`](.github/workflows/deploy.yml): Workflow triển khai qua SSH kích hoạt thủ công (`workflow_dispatch`) với GitHub Secrets (`SERVER_HOST`, `SERVER_USER`, `SERVER_SSH_KEY`, `SERVER_APP_DIR`).

## Cài đặt & Kiểm thử cục bộ (Laragon / PHP CLI)

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

Chạy kiểm thử & kiểm tra code style:

```bash
php artisan test --compact
php vendor/bin/pint --test
```
