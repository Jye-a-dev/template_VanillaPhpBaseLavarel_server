# helpers

## English

This folder contains small reusable helper functions. Helpers are shared utility functions that do not belong to one specific controller, service, or model.

In this project, `response.php` provides helper functions for JSON responses and reading JSON request bodies.

Helpers should be simple, predictable, and framework-like. Good examples include response formatting, request parsing, string formatting, date helpers, or common validation utilities.

Do not put business logic, database access, or route definitions in this folder. If a helper grows too large or too specific, it should probably become a service.

## Tiếng Việt

Thư mục này chứa các hàm helper nhỏ có thể dùng lại. Helper là các utility function dùng chung, không thuộc riêng một controller, service hoặc model cụ thể nào.

Trong project này, `response.php` cung cấp helper để trả JSON response và đọc JSON body từ request.

Helper nên đơn giản, dễ đoán và có cảm giác giống các tiện ích framework. Ví dụ phù hợp gồm format response, parse request, format chuỗi, xử lý ngày tháng hoặc các hàm validate dùng chung.

Không nên đặt business logic, truy cập database hoặc định nghĩa route trong folder này. Nếu một helper trở nên quá lớn hoặc quá đặc thù, nó có thể nên được tách thành service.
