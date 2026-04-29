# server

## English

This is the root folder of the pure PHP backend API. It contains the full application structure, including routing, controllers, services, models, middleware, helpers, configuration, environment variables, and the public entry point.

This project follows a lightweight Laravel/Express-inspired structure without Composer. The goal is to keep the code easy to understand while still separating responsibilities clearly.

Put project-level files here, such as `.env`, `README.md`, and other documentation or setup files.

Do not put request handling logic, business logic, or database queries directly in this root folder. Keep those concerns inside their dedicated folders.

## Tiếng Việt

Đây là thư mục gốc của backend API viết bằng PHP thuần. Nó chứa toàn bộ cấu trúc ứng dụng, bao gồm route, controller, service, model, middleware, helper, cấu hình, biến môi trường và entry point trong thư mục public.

Project này đi theo phong cách nhẹ giống Laravel/Express nhưng không dùng Composer. Mục tiêu là giữ code dễ hiểu, đồng thời vẫn tách rõ trách nhiệm giữa các phần.

Các file cấp project như `.env`, `README.md`, tài liệu hoặc file cấu hình tổng quan nên đặt ở đây.

Không nên đặt logic xử lý request, business logic hoặc query database trực tiếp trong thư mục gốc. Hãy đưa chúng vào đúng folder chuyên trách.
