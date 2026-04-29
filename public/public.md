# public

## English

This folder is the public document root of the application. The PHP built-in server should point to this folder using `php -S localhost:8000 -t public`.

In this project, `index.php` is the front controller. Every HTTP request enters through this file, then it loads helpers, middleware, routes, and dispatches the request.

Only files that must be directly accessible from the browser should be placed here, such as `index.php`, public assets, uploaded public files, or static files.

Do not place `.env`, database config, private application code, or secrets in this folder. Keeping private files outside `public` helps avoid accidental exposure.

## Tiếng Việt

Thư mục này là document root public của ứng dụng. PHP built-in server nên trỏ vào folder này bằng lệnh `php -S localhost:8000 -t public`.

Trong project này, `index.php` là front controller. Mọi HTTP request đi vào qua file này, sau đó file này load helper, middleware, route và điều phối request.

Chỉ nên đặt những file cần được browser truy cập trực tiếp ở đây, ví dụ `index.php`, public asset, file upload công khai hoặc static file.

Không nên đặt `.env`, config database, code private hoặc secret trong folder này. Giữ file private bên ngoài `public` giúp tránh bị lộ ngoài ý muốn.
