# Pure PHP Server Template

## Clone repo này

```bash
git clone https://github.com/Jye-a-dev/template_VanillaPhpBaseLavarel_server
```

Template khởi tạo cho backend REST API bằng PHP thuần theo hướng module rõ ràng, dùng:

- PHP thuần, không Composer
- PHP built-in server cho dev nhanh
- Routing thủ công kiểu Express
- Controller, service, model tách riêng
- Middleware CORS
- Helper response/request dùng chung
- PDO database connection
- Cấu hình database qua `.env`
- Hỗ trợ cấu hình nhiều loại database: MySQL, PostgreSQL, SQLite, SQL Server và custom DSN
- Placeholder cho config, controllers, models, routes, middlewares, services, helpers và public
- File `.md` song ngữ trong từng folder chính để giải thích vai trò thư mục

Template này phù hợp khi bạn muốn bắt đầu nhanh với một REST API server PHP thuần, rõ cấu trúc, dễ học, dễ copy module và không muốn phụ thuộc framework lớn như Laravel.

## 1. Project này đang setup theo kiểu nào?

Repo hiện tại là kiểu:

```text
PHP thuần + REST API + manual routing + controller/service/model + PDO config
```

Đây là setup phù hợp cho:

- REST API backend nhỏ hoặc vừa
- Backend cho React, Vue, Next hoặc mobile app
- Dự án học backend căn bản
- Dự án cần hiểu rõ luồng request đi qua từng file
- API đơn giản không cần framework lớn
- Prototype nhanh trước khi chuyển sang Laravel, Symfony hoặc framework khác
- Team muốn code PHP rõ tầng controller/service/model
- Project muốn tự kiểm soát routing, response và database connection

Hiện tại repo có module `Users` làm ví dụ thật. Module này đã có route, controller, service, model và endpoint đọc dữ liệu cơ bản.

## 2. Khi nào nên dùng từng kiểu setup PHP backend?

### PHP thuần kiểu controller/service/model

Đây là kiểu setup của repo này.

Dùng khi:

- muốn học rõ bản chất backend PHP
- muốn REST API nhỏ, ít dependency
- muốn chạy nhanh bằng `php -S`
- muốn hiểu route, controller, service, model hoạt động như thế nào
- không muốn cài Composer hoặc framework lớn
- muốn template dễ copy và dễ chỉnh

### Laravel

Dùng khi:

- dự án lớn hơn
- cần authentication, queue, mail, validation, migration, ORM đầy đủ
- cần ecosystem mạnh và nhiều package
- team đã quen Laravel
- cần cấu trúc production đầy đủ hơn

Laravel mạnh hơn template này rất nhiều, nhưng cũng nặng hơn và có nhiều quy ước hơn.

### Symfony

Dùng khi:

- cần backend enterprise
- muốn component architecture rõ ràng
- cần framework rất linh hoạt
- team quen PHP nâng cao

### Slim PHP hoặc FastRoute

Dùng khi:

- vẫn muốn PHP nhẹ
- muốn router tốt hơn tự viết
- muốn middleware pipeline rõ hơn
- muốn ít dependency hơn Laravel

### Node.js Express hoặc NestJS

Nên dùng Node.js backend khi:

- team quen JavaScript hoặc TypeScript hơn PHP
- cần realtime nhiều
- frontend và backend muốn dùng cùng ngôn ngữ
- cần ecosystem npm

Nên dùng PHP khi:

- hosting PHP có sẵn
- team quen PHP
- API đơn giản
- muốn deploy dễ trên shared hosting hoặc server PHP truyền thống

## 3. Cài và chạy project

### Yêu cầu

- PHP 8.1 trở lên
- Extension PDO nếu muốn kết nối database
- Extension database tương ứng nếu dùng DB thật, ví dụ `pdo_mysql`, `pdo_pgsql`, `pdo_sqlite`, `pdo_sqlsrv`

Kiểm tra PHP:

```bash
php -v
```

Kiểm tra extension:

```bash
php -m
```

### Chạy môi trường dev

Tại folder `server`:

```bash
php -S localhost:8000 -t public
```

Sau đó mở:

```text
http://localhost:8000
```

### Không cần Composer

Project này không dùng Composer, vì vậy không cần:

```bash
composer install
```

Các file được load bằng `require_once`.

## 4. URL mặc định

Sau khi chạy server, app mặc định chạy tại:

```text
http://localhost:8000
```

Các API hiện có:

```text
GET http://localhost:8000/
GET http://localhost:8000/api/users
GET http://localhost:8000/api/users/{id}
GET http://localhost:8000/api/database
```

Ví dụ response root:

```json
{
  "message": "Pure PHP API is running",
  "status": "ok"
}
```

Ví dụ response users:

```json
{
  "message": "Users fetched successfully",
  "data": [
    {
      "id": 1,
      "name": "Admin",
      "email": "admin@example.com"
    },
    {
      "id": 2,
      "name": "User",
      "email": "user@example.com"
    }
  ]
}
```

## 5. Cấu trúc thư mục hiện tại

```text
server/
├─ server.md
├─ README.md
├─ .env
├─ config/
│  ├─ config.md
│  └─ database.php
├─ controllers/
│  ├─ controllers.md
│  └─ UserController.php
├─ helpers/
│  ├─ helpers.md
│  └─ response.php
├─ middlewares/
│  ├─ middlewares.md
│  └─ CorsMiddleware.php
├─ models/
│  ├─ models.md
│  └─ User.php
├─ public/
│  ├─ public.md
│  └─ index.php
├─ routes/
│  ├─ routes.md
│  └─ api.php
└─ services/
   ├─ services.md
   └─ UserService.php
```

Ý nghĩa chính:

- `config/`: cấu hình app, database và service bên ngoài
- `controllers/`: nhận HTTP request và trả response
- `helpers/`: helper dùng chung như JSON response hoặc đọc request body
- `middlewares/`: xử lý request trước khi vào route chính
- `models/`: đại diện dữ liệu và truy xuất dữ liệu
- `public/`: document root, chứa entry point `index.php`
- `routes/`: định nghĩa route API
- `services/`: xử lý business logic
- `.env`: biến môi trường và cấu hình database
- `README.md`: tài liệu tổng quan của project
- `*.md`: tài liệu mô tả vai trò từng folder bằng English và tiếng Việt

## 6. Luồng chạy hiện tại của app

Luồng cơ bản:

1. Request đi vào `public/index.php`.
2. `index.php` load helper response, CORS middleware và route file.
3. `handleCors()` gắn CORS header và xử lý request `OPTIONS`.
4. App đọc HTTP method và URI hiện tại.
5. `handleApiRoutes()` trong `routes/api.php` match route.
6. Route gọi method tương ứng trong `UserController`.
7. Controller gọi `UserService`.
8. Service gọi `User` model.
9. Model trả dữ liệu.
10. Controller trả JSON bằng `jsonResponse()`.

Tóm tắt:

```text
public/index.php
-> CorsMiddleware
-> routes/api.php
-> UserController
-> UserService
-> User
-> jsonResponse
```

## 7. Cách tạo một module mới theo style của repo này

Với cấu trúc hiện tại, mỗi entity nhỏ có thể thêm file theo các tầng sẵn có:

```text
controllers/ProductController.php
services/ProductService.php
models/Product.php
```

Sau đó thêm route vào:

```text
routes/api.php
```

Ví dụ module products:

```text
controllers/
└─ ProductController.php
services/
└─ ProductService.php
models/
└─ Product.php
routes/
└─ api.php
```

Ý nghĩa từng phần:

- `Controller`: nhận HTTP request, gọi service, trả response
- `Service`: xử lý business logic chính
- `Model`: đọc/ghi dữ liệu hoặc mô phỏng dữ liệu
- `Route`: ánh xạ HTTP method và path tới controller

Nếu project lớn hơn, có thể chuyển sang feature-based structure:

```text
modules/
└─ Products/
   ├─ Controllers/
   ├─ Services/
   ├─ Models/
   ├─ DTOs/
   └─ Repositories/
```

Nhưng với template nhỏ này, cấu trúc theo tầng hiện tại dễ học và dễ đọc hơn.

## 8. Quy tắc đặt tên đang dùng

### Folder

Folder dùng chữ thường số nhiều:

```text
controllers
services
models
routes
middlewares
helpers
config
public
```

### Class

Class dùng PascalCase:

```text
UserController
UserService
User
```

### File PHP

File class nên trùng tên class:

```text
UserController.php
UserService.php
User.php
```

### Function helper

Function helper dùng camelCase:

```php
jsonResponse()
requestBody()
databaseConnection()
databaseStatus()
```

### Endpoint

Endpoint nên dùng plural noun:

```text
/api/users
/api/products
/api/orders
```

## 9. Response format trong repo này

Response JSON được trả qua helper:

```php
jsonResponse([
    'message' => 'Users fetched successfully',
    'data' => $users,
]);
```

Helper nằm ở:

```text
helpers/response.php
```

Mục tiêu:

- response thống nhất
- luôn set `Content-Type: application/json`
- hỗ trợ tiếng Việt qua `JSON_UNESCAPED_UNICODE`
- tự set HTTP status code
- tự `exit` sau khi response xong

Ví dụ lỗi route:

```json
{
  "message": "Route not found"
}
```

## 10. Database trong repo này

Repo đã có database config bằng PDO:

```text
config/database.php
```

Database được cấu hình qua:

```text
.env
```

Endpoint test kết nối:

```text
GET http://localhost:8000/api/database
```

Hiện tại `User` model vẫn dùng dữ liệu mẫu trong mảng:

```text
models/User.php
```

Khi muốn dùng database thật, gọi:

```php
$pdo = databaseConnection();
```

Sau đó query bằng PDO trong model hoặc repository nếu bạn thêm tầng repository.

## 11. Database không cần XAMPP

XAMPP không bắt buộc. XAMPP chỉ là một cách chạy MySQL/MariaDB local.

Project này có thể kết nối database theo các kiểu sau:

- MySQL/MariaDB local hoặc remote
- PostgreSQL local hoặc remote
- SQLite file local
- SQL Server local hoặc remote
- Custom PDO DSN cho database cloud

### MySQL hoặc MariaDB remote

```env
DB_CONNECTION=mysql
DB_HOST=your-host.com
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password
DB_CHARSET=utf8mb4
```

### PostgreSQL remote

```env
DB_CONNECTION=pgsql
DB_HOST=your-host.com
DB_PORT=5432
DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

### SQLite file local

SQLite không cần database server riêng. Đây là lựa chọn nhẹ nhất nếu bạn không muốn bật XAMPP.

```env
DB_CONNECTION=sqlite
DB_SQLITE_PATH=database.sqlite
```

### SQL Server

```env
DB_CONNECTION=sqlsrv
DB_HOST=your-host.com
DB_PORT=1433
DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

### Custom DSN

Nếu database cloud cung cấp DSN riêng:

```env
DB_DSN=mysql:host=your-host.com;port=3306;dbname=your_database;charset=utf8mb4
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

Lưu ý: PHP phải bật extension tương ứng. Ví dụ dùng PostgreSQL thì cần `pdo_pgsql`, dùng SQLite thì cần `pdo_sqlite`.

## 12. CORS trong repo này

CORS được xử lý tại:

```text
middlewares/CorsMiddleware.php
```

Middleware hiện set:

```text
Access-Control-Allow-Origin: *
Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS
Access-Control-Allow-Headers: Content-Type, Authorization
```

Trong dev, dùng `*` giúp frontend gọi API dễ hơn.

Khi lên production, nên giới hạn origin cụ thể:

```php
header('Access-Control-Allow-Origin: https://your-frontend.com');
```

## 13. Error handling trong repo này

Hiện tại error handling còn đơn giản:

- route không tồn tại trả HTTP 404
- user không tồn tại trả HTTP 404
- database test fail trả HTTP 500

Ví dụ:

```json
{
  "message": "User not found"
}
```

Khi project lớn hơn, có thể thêm:

```text
exceptions/
middlewares/GlobalExceptionMiddleware.php
```

Gợi ý exception:

```text
NotFoundException.php
BadRequestException.php
UnauthorizedException.php
ForbiddenException.php
ValidationException.php
```

## 14. Validation trong repo này

Hiện tại project chưa có validation layer riêng.

Với PHP thuần, có thể validate trong controller hoặc tách helper riêng:

```text
helpers/validation.php
```

Ví dụ khi thêm `POST /api/users`, nên kiểm tra:

- `name` bắt buộc
- `email` bắt buộc
- `email` đúng format
- dữ liệu không vượt quá độ dài cho phép

Không nên để dữ liệu request đi thẳng vào model mà chưa validate.

## 15. Auth và Security trong repo này

Project hiện chưa có auth.

Khi cần auth, có thể thêm:

- JWT access token
- refresh token
- password hashing bằng `password_hash()`
- middleware kiểm tra `Authorization` header
- current user helper/service
- role và permission

Gợi ý cấu trúc:

```text
controllers/AuthController.php
services/AuthService.php
models/User.php
middlewares/AuthMiddleware.php
```

Không nên tự lưu plain text password. Luôn dùng:

```php
password_hash()
password_verify()
```

## 16. Quy tắc tổ chức code nên giữ

- Route chỉ match URL và gọi controller
- Controller chỉ nhận request, gọi service và trả response
- Service chứa business logic
- Model xử lý dữ liệu hoặc truy vấn database
- Helper chỉ chứa utility nhỏ dùng chung
- Middleware chỉ xử lý request/response dùng chung
- Config chỉ chứa cấu hình, không chứa nghiệp vụ
- Không nhồi business logic vào `public/index.php`
- Không để controller chứa nhiều query phức tạp
- Không để `.env` trong `public`
- Không trả lỗi raw hoặc stack trace ở production
- Mỗi folder nên giữ file `.md` để giải thích vai trò folder

## 17. Cách scale project khi API lớn hơn

Khi app tăng độ phức tạp, có thể thêm:

- `repositories/`
- `dtos/`
- `validators/`
- `exceptions/`
- `modules/`
- `auth/`
- `database/migrations/`
- `logs/`
- `storage/`

Ví dụ scale theo module:

```text
modules/
├─ Auth/
├─ Users/
├─ Products/
├─ Orders/
└─ Payments/
```

Ví dụ scale theo tầng:

```text
controllers/
services/
repositories/
models/
dtos/
validators/
middlewares/
helpers/
config/
```

Với project học hoặc API nhỏ, cấu trúc hiện tại là đủ. Khi service và model bắt đầu nhiều query hơn, nên thêm repository.

## 18. Khi nào nên tách repository hoặc DTO?

Repository nên tách riêng khi:

- model bắt đầu có nhiều query database
- nhiều service cùng cần truy xuất một bảng
- muốn service không phụ thuộc trực tiếp PDO
- muốn test business logic dễ hơn
- muốn đổi database ít ảnh hưởng tầng service

DTO nên thêm riêng khi:

- request body phức tạp
- response không giống model
- cần ẩn field nhạy cảm
- cần format dữ liệu trước khi trả về client
- nhiều endpoint dùng cùng một kiểu dữ liệu

Ví dụ:

```text
dtos/
├─ CreateUserDto.php
├─ UpdateUserDto.php
└─ UserResponseDto.php
repositories/
├─ UserRepository.php
└─ IUserRepository.php
```

Không cần tạo quá nhiều abstraction nếu API vẫn rất nhỏ.

## 19. Chạy project trong VS Code

Mở folder:

```bash
code .
```

Chạy server:

```bash
php -S localhost:8000 -t public
```

Dừng server:

```text
Ctrl + C trong terminal
```

Nếu port bị chiếm trên Windows:

```powershell
netstat -ano | Select-String ':8000'
Stop-Process -Id <PID>
```

Thay `<PID>` bằng số ở cột cuối.

## 20. Test API nhanh

Dùng browser cho GET endpoint:

```text
http://localhost:8000/
http://localhost:8000/api/users
http://localhost:8000/api/users/1
http://localhost:8000/api/database
```

Dùng PowerShell:

```powershell
Invoke-RestMethod -Uri http://localhost:8000/
Invoke-RestMethod -Uri http://localhost:8000/api/users
Invoke-RestMethod -Uri http://localhost:8000/api/users/1
Invoke-RestMethod -Uri http://localhost:8000/api/database
```

Dùng curl:

```bash
curl http://localhost:8000/
curl http://localhost:8000/api/users
curl http://localhost:8000/api/users/1
curl http://localhost:8000/api/database
```

## 21. Checklist khi tạo API project mới

- clone repo
- kiểm tra PHP bằng `php -v`
- kiểm tra extension bằng `php -m`
- cấu hình `.env`
- chạy `php -S localhost:8000 -t public`
- test `GET /`
- test `GET /api/users`
- test `GET /api/database` nếu cần DB
- tạo controller mới
- tạo service mới
- tạo model mới
- thêm route mới vào `routes/api.php`
- giữ business logic trong service
- chỉ query database trong model hoặc repository
- thêm validation trước khi nhận POST/PUT/PATCH
- giới hạn CORS origin khi lên production
- không commit secret thật trong `.env`

## 22. Gợi ý hướng phát triển tiếp cho template này

Nếu muốn biến template này thành base mạnh hơn, có thể thêm:

- autoload đơn giản thay cho nhiều `require_once`
- router riêng hỗ trợ params tốt hơn
- repository layer
- DTO layer
- validation helper
- global exception handler
- JWT auth
- pagination helper
- query builder nhỏ
- migration script
- SQLite mode cho dev không cần XAMPP
- Dockerfile
- logging
- unit test bằng PHPUnit nếu sau này dùng Composer
- API documentation bằng file `.http` hoặc OpenAPI thủ công

## 23. Tóm tắt

Nếu bạn muốn một setup backend cân bằng giữa:

- dễ bắt đầu
- dễ đọc
- không cần Composer
- không cần framework lớn
- cấu trúc rõ
- dễ hiểu luồng backend
- dễ copy module
- có thể nâng cấp dần sang database thật, auth, validation và repository

thì `PHP thuần + controller/service/model + PDO` là lựa chọn rất thực dụng.

Template này đang đi theo hướng đó:

- entry rõ ở `public/index.php`
- route rõ ở `routes/api.php`
- module users mẫu rõ
- controller/service/model tách riêng
- CORS có sẵn
- JSON response helper có sẵn
- database config qua `.env`
- hỗ trợ nhiều driver PDO
- folder có tài liệu song ngữ
- dễ phát triển tiếp hoặc chuyển lên framework lớn khi cần

