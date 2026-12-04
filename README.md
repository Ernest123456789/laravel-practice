# Практические работы по Laravel

Учебное приложение на Laravel 12. В истории Git сохранены исходный каркас, изменение приветственной страницы, добавление маршрутов через замыкания и перенос обработчиков в `PageController`.

[Скачать отчёт со скриншотами (REPORT.docx)](REPORT.docx)

## Локальный запуск

Требуются PHP 8.2 или новее с расширениями Laravel и Composer 2. Маршруты демонстрируют работу Blade и не обращаются к базе данных. Сборка фронтенда для этих страниц не нужна.

```bash
composer install
```

Создайте файл `.env` из `.env.example`. В PowerShell используйте `Copy-Item .env.example .env`, в Bash — `cp .env.example .env`.

```bash
php artisan key:generate
php artisan serve
```

Откройте [http://127.0.0.1:8000](http://127.0.0.1:8000). Для проверки маршрутов запустите в другом терминале:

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
