# config

## English

This folder stores application configuration files. Configuration files define how the app connects to external systems and how core infrastructure should behave.

In this project, `database.php` contains database configuration helpers and the PDO connection factory. It reads values from `.env`, supports multiple database drivers, and exposes reusable database connection functions.

Put configuration for database, app settings, mail, storage, cache, or external services here when the project grows.

Do not place controller logic, route definitions, or business rules in this folder. Configuration should describe how the app is wired, not what the app does.

## Tiếng Việt

Thư mục này dùng để lưu các file cấu hình của ứng dụng. Các file cấu hình xác định cách ứng dụng kết nối với hệ thống bên ngoài và cách các phần hạ tầng chính hoạt động.

Trong project này, `database.php` chứa helper cấu hình database và hàm tạo kết nối PDO. File này đọc giá trị từ `.env`, hỗ trợ nhiều loại database driver và cung cấp hàm kết nối database dùng lại được.

Khi project lớn hơn, có thể đặt cấu hình database, app setting, mail, storage, cache hoặc service bên ngoài tại đây.

Không nên đặt logic controller, định nghĩa route hoặc business rule trong folder này. Config chỉ nên mô tả cách ứng dụng được cấu hình, không phải nghiệp vụ của ứng dụng.
