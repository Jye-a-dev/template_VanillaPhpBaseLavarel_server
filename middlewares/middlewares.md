# middlewares

## English

This folder contains middleware functions. Middleware runs before the main route handler and is used to apply cross-cutting HTTP behavior.

In this project, `CorsMiddleware.php` handles CORS headers and preflight `OPTIONS` requests so frontend apps can call this API from different origins.

Good middleware examples include CORS, authentication checks, request logging, rate limiting, maintenance mode, and security headers.

Do not put endpoint-specific business logic here. Middleware should prepare, protect, or filter requests before they reach controllers.

## Tiếng Việt

Thư mục này chứa các middleware function. Middleware chạy trước route handler chính và dùng để áp dụng các xử lý HTTP dùng chung.

Trong project này, `CorsMiddleware.php` xử lý CORS header và request preflight `OPTIONS`, giúp frontend từ origin khác có thể gọi API.

Các middleware phù hợp gồm CORS, kiểm tra authentication, log request, rate limiting, maintenance mode và security header.

Không nên đặt business logic riêng của từng endpoint trong folder này. Middleware nên chuẩn bị, bảo vệ hoặc lọc request trước khi request đi tới controller.
