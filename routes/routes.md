# routes

## English

This folder contains route definitions. Routes map HTTP methods and URI paths to controller actions.

In this project, `api.php` receives the request method and URI, then decides which controller method should handle the request.

Routes should be easy to scan. They should describe the API surface, such as `GET /api/users` or `GET /api/users/{id}`.

Do not put heavy business logic or database queries in route files. A route should dispatch work to controllers, not perform the work itself.

## Tiếng Việt

Thư mục này chứa định nghĩa route. Route ánh xạ HTTP method và URI path tới action trong controller.

Trong project này, `api.php` nhận request method và URI, sau đó quyết định method controller nào sẽ xử lý request.

Route nên dễ đọc và dễ quét nhanh. Nó nên mô tả bề mặt API, ví dụ `GET /api/users` hoặc `GET /api/users/{id}`.

Không nên đặt business logic nặng hoặc database query trong file route. Route chỉ nên điều phối công việc tới controller, không nên tự xử lý nghiệp vụ.
