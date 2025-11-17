<h2>Список composer-пакетов после установки</h2>
<p>fakerphp/faker       1.24.1  Faker is a PHP library that generates fake data for you.
laravel/framework    12.38.1 The Laravel Framework.ядро фреймворка
laravel/pail         1.2.3   Easily delve into your Laravel application's log files directly from the command line. логи в консоли
laravel/pint         1.25.1  An opinionated code formatter for PHP.форматтер PHP-кода (PSR-12)
laravel/sail         1.48.0  Docker files for running a basic Laravel application.локальная Docker-среда
laravel/tinker       2.10.1  Powerful REPL for the Laravel framework.
mockery/mockery      1.6.12  Mockery is a simple yet flexible PHP mock object framework моки в тестах
nunomaduro/collision 8.8.2   Cli error handling for console/command-line PHP applications. дружелюбные ошибки в CLI
phpunit/phpunit      11.5.44 The PHP Unit Testing framework.тестирование</p>
<h2>Что в директории config</h2>
<p>app.php — общее: имя приложения, тайм-зона, провайдеры.
auth.php — аутентификация пользователей.
broadcasting.php — трансляция событий.
cache.php — драйверы/сторанжи кэша.
database.php — подключения к базам (mysql, sqlite и т. д.).
filesystems.php — диски: local/public/s3 и т. п.
logging.php — каналы логирования 
mail.php — почта 
queue.php — очереди и соединения .
services.php — ключи внешних сервисов.
session.php — хранение сессий 
view.php — пути и кэш шаблонов Blade.</p>
<h2>Где хранится бизнес-логика?</h2>
<p> Если мы говорим именно о бизнес-логике (не доменной, не программной), то это app/Http. Именно контроллеры определяют где/что выполнять.</p>
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
