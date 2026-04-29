# services

## English

This folder contains service classes. Services hold business logic and coordinate work between controllers, models, and other utilities.

In this project, `UserService.php` provides user-related operations and calls the `User` model to retrieve data.

Services are useful when logic becomes more than a simple model call. Examples include validation workflows, permissions, calculations, multiple model operations, or calling external APIs.

Do not put HTTP headers, JSON response formatting, or route matching in services. Services should return plain PHP values that controllers can turn into HTTP responses.

## Tiếng Việt

Thư mục này chứa các class service. Service giữ business logic và điều phối công việc giữa controller, model và các utility khác.

Trong project này, `UserService.php` cung cấp các thao tác liên quan đến user và gọi model `User` để lấy dữ liệu.

Service hữu ích khi logic nhiều hơn một lệnh gọi model đơn giản. Ví dụ gồm workflow validate, phân quyền, tính toán, thao tác nhiều model hoặc gọi API bên ngoài.

Không nên đặt HTTP header, format JSON response hoặc logic match route trong service. Service nên trả về giá trị PHP thuần để controller chuyển thành HTTP response.
