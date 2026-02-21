### Требования:
- Таблица **Authors**: `id`, `name`, `email`, таймстампы.
- Таблица **Books**: `id`, `title`, `description`, `author_id` (внешний ключ), таймстампы.
- База данных заполнена через сидеры: 3 автора, у каждого минимум по 2 книги.

## Как запустить проект

### 1. Требования
- PHP 8.2+
- Composer
- PostgreSQL

### 2. Установка
Клонируйте проект или перейдите в его папку и выполните:
```bash
composer install
```

### 3. Настройка базы данных
Убедитесь, что у вас создан экземпляр PostgreSQL. В файле `.env` уже прописаны настройки:
- **DB_CONNECTION**: pgsql
- **DB_DATABASE**: laravel_assignment

Если база данных еще не создана, создайте её:
```bash
psql -U postgres -c "CREATE DATABASE laravel_assignment;"
```

### 4. Миграции и Сидеры
Выполните миграции вместе с заполнением данных:
```bash
php artisan migrate --seed
```

### 5. Запуск сервера
```bash
php artisan serve
```
Проект будет доступен по адресу: [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Как проверить работоспособность

Проверить наличие данных и корректность связей можно через Tinker:
```bash
php artisan tinker
```
Вставьте следующий код в консоль Tinker:
```php
foreach(App\Models\Author::with('books')->get() as $author) {
    echo "Автор: {$author->name} ({$author->email})\n";
    foreach($author->books as $book) {
        echo "  - Книга: {$book->title}\n";
    }
}
```

Вы должны увидеть список из 3 авторов и по 2 книги у каждого.
# php-4assignment
