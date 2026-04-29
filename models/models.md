# models

## English

This folder contains model classes. Models represent application data and are responsible for reading from or writing to the data source.

In this project, `User.php` currently returns sample user data from an array. When a real database is added, this model is the correct place to call `databaseConnection()` and run PDO queries for user data.

Models should focus on data access and data shape. They can contain methods such as `all`, `find`, `create`, `update`, and `delete`.

Do not put HTTP response code, route logic, or request parsing inside models. Models should not know how the API response is formatted.

## Tiếng Việt

Thư mục này chứa các class model. Model đại diện cho dữ liệu của ứng dụng và chịu trách nhiệm đọc hoặc ghi dữ liệu từ nguồn dữ liệu.

Trong project này, `User.php` hiện đang trả dữ liệu user mẫu từ một mảng. Khi thêm database thật, đây là nơi phù hợp để gọi `databaseConnection()` và chạy query PDO cho dữ liệu user.

Model nên tập trung vào truy cập dữ liệu và cấu trúc dữ liệu. Nó có thể chứa các method như `all`, `find`, `create`, `update` và `delete`.

Không nên đặt HTTP response code, logic route hoặc parse request trong model. Model không nên biết API response được format như thế nào.
