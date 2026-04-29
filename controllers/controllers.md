# controllers

## English

This folder contains controller classes. Controllers receive requests from routes, call services to perform work, and return HTTP responses to the client.

Controllers should stay thin. They should validate or read request data, call the correct service method, and format the response. Complex business logic should live in the `services` folder.

In this project, `UserController.php` handles user-related API actions such as listing users or showing one user by ID.

Do not put raw SQL queries or long business workflows directly inside controllers. That would make the API harder to test and maintain.

## Tiếng Việt

Thư mục này chứa các class controller. Controller nhận request từ route, gọi service để xử lý công việc, sau đó trả HTTP response về cho client.

Controller nên được giữ mỏng. Nó chỉ nên đọc hoặc validate dữ liệu request, gọi đúng method trong service, rồi định dạng response. Business logic phức tạp nên nằm trong thư mục `services`.

Trong project này, `UserController.php` xử lý các API liên quan đến user, ví dụ lấy danh sách user hoặc lấy một user theo ID.

Không nên đặt raw SQL query hoặc luồng nghiệp vụ dài trực tiếp trong controller. Làm vậy sẽ khiến API khó test và khó bảo trì hơn.
