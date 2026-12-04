# Практические работы по Laravel

Учебное приложение на Laravel 12. В истории Git сохранены исходный каркас, изменение приветственной страницы, добавление маршрутов через замыкания и перенос обработчиков в `PageController`.

[Отчёт со скриншотами (REPORT.docx)](REPORT.docx)

## Локальный запуск

Требуются PHP 8.2 или новее с расширениями Laravel и Composer 2. Для демонстрационных маршрутов достаточно PHP и Composer. Сессии и кэш хранятся в файлах.

```bash
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php artisan serve --no-reload
```

Приложение доступно по адресу [http://127.0.0.1:8000](http://127.0.0.1:8000).

## Проверка

```bash
php artisan route:list --except-vendor
php artisan test
```

## Маршруты

| Адрес | Пример | Обработчик | Имя |
| --- | --- | --- | --- |
| `/` | `/` | `home` | `home` |
| `/about` | `/about` | `about` | |
| `/user/{id}` | `/user/7` | `user` | |
| `/hello/{name?}` | `/hello/Анна` или `/hello` | `hello` | `hello` |
| `/posts/{post}/comments/{comment}` | `/posts/3/comments/12` | `comment` | |
| `/posts/{id}` | `/posts/5` | `post` | `posts.show` |

`/hello` выводит приветствие для гостя. Идентификаторы ограничены цифрами, поэтому `/user/abc` возвращает HTTP 404.

Веб-маршруты объявлены в [routes/web.php](routes/web.php), обработчики находятся в [PageController.php](app/Http/Controllers/PageController.php), а Blade-шаблоны — в [resources/views](resources/views).
