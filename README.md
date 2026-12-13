# REST API «Инвентаризация»

Серверное приложение для учёта медикаментов, партий, ящиков хранения и операций
(приёмка, выдача по FEFO, списание). Разработано на Yii2 (PHP 8.2+) и MariaDB.

- Production: <https://k-ababkova.xn--80ahdri7a.site>
- Репозиторий: <https://github.com/forPKGH/kurs.git>
- Техническое задание: [`docs/Техническое задание.docx`](docs/Техническое%20задание.docx)
- Пояснительная записка: [`docs/Пояснительная записка.docx`](docs/Пояснительная%20записка.docx)
- Руководство администратора: [`docs/Руководство администратора.docx`](docs/Руководство%20администратора.docx)
- Postman-коллекция: [`kurs-collection.postman_collection.json`](kurs-collection.postman_collection.json)
- Дамп базы данных: [`ababkova_k.sql`](ababkova_k.sql)

## Стек

- PHP 8.2+, Yii2 Basic
- MariaDB / MySQL
- Composer
- Postman / Newman

## Роли

| Роль | Возможности |
|---|---|
| `guest` | регистрация, вход, публичный список сотрудников, CORS preflight |
| `doctor` | просмотр категорий, медикаментов, ящиков; выдача препарата по FEFO; свой журнал операций |
| `pharmacist` | справочники и карточки медикаментов, приёмка и списание партий, полный журнал операций |
| `admin` | пользователи, подтверждение заявок и роли, управление ящиками |

Новая учётная запись создаётся с ролью `doctor` и `is_active = 0`. Вход возможен
только после подтверждения администратором.

## Развёртывание

1. Установить зависимости:

   ```bash
   composer install
   ```

2. Создать базу данных и импортировать дамп:

   ```bash
   mysql -u <user> -p <database> < ababkova_k.sql
   ```

3. Настроить подключение к БД. Скопировать пример и указать параметры:

   ```bash
   cp config/db.local.php.example config/db.local.php
   ```

   Файл `config/db.local.php` исключён из Git. Если его нет, используются
   переменные окружения `DB_DSN`, `DB_USERNAME`, `DB_PASSWORD`.

4. Направить Document Root на каталог `web`.

5. Проверить права на запись в `assets/upload/` (загрузка аватарок и фотографий).

6. Применить миграции (для чистой БД):

   ```bash
   php yii migrate
   ```

## Тестовые учётные записи (seed)

| ID | Роль | Пароль | Статус |
|---|---|---|---|
| 1 | admin | `Test111!` | активен |
| 2 | pharmacist | `Test222!` | активен |
| 3 | doctor | `Test333!` | не подтверждён |
| 4 | doctor | `Test444!` | активен |

## Формат ответов

Успешный ответ:

```json
{ "data": { } }
```

Ошибка:

```json
{
  "error": {
    "code": 422,
    "message": "Validation error",
    "errors": { "field": ["Текст ошибки"] }
  }
}
```

Коды: `200`, `201`, `204`, `401`, `403`, `404`, `422`.

CORS: `Access-Control-Allow-Origin: *`, preflight `OPTIONS /api/*` возвращает `204`.

## Эндпоинты

| Метод | Путь | Доступ | Назначение |
|---|---|---|---|
| POST | `/api/register` | guest | регистрация сотрудника (multipart, avatar) |
| POST | `/api/login` | guest | вход, выдача Bearer-токена |
| POST | `/api/logout` | auth | выход, аннулирование текущего токена |
| GET | `/api/doctors` | guest | публичный список активных сотрудников |
| GET | `/api/me` | auth | профиль текущего пользователя |
| GET | `/api/users` | admin | список пользователей |
| PATCH | `/api/users/{id}/approve` | admin | подтверждение заявки и смена роли |
| POST | `/api/users/{id}/update` | admin | редактирование пользователя (multipart) |
| DELETE | `/api/users/{id}` | admin | удаление пользователя и аватара |
| GET | `/api/categories` | doctor, pharmacist | список категорий |
| POST | `/api/categories` | pharmacist | создание категории |
| PATCH | `/api/categories/{id}` | pharmacist | редактирование категории |
| DELETE | `/api/categories/{id}` | pharmacist | удаление категории (запрещено при наличии препаратов) |
| GET | `/api/medicines` | doctor, pharmacist | список с остатками, фильтры `category_id`, `search` |
| GET | `/api/medicines/{id}` | doctor, pharmacist | карточка с партиями |
| POST | `/api/medicines` | pharmacist | создание карточки (multipart, photo) |
| POST | `/api/medicines/{id}/update` | pharmacist | редактирование и замена фото |
| DELETE | `/api/medicines/{id}` | pharmacist | удаление карточки и файла фото |
| GET | `/api/batches` | pharmacist | список партий, фильтр `status=expired` |
| POST | `/api/batches` | pharmacist | приёмка партии |
| POST | `/api/batches/{id}/write-off` | pharmacist | списание партии |
| POST | `/api/operations/take` | doctor | выдача по FEFO, возвращает `boxes_to_open` с `box_number` |
| GET | `/api/operations` | doctor, pharmacist | журнал операций (врач — только свои) |
| GET | `/api/boxes` | auth | список ящиков |
| POST | `/api/boxes` | admin | создание ящика |
| PATCH | `/api/boxes/{id}` | admin | редактирование ящика |
| DELETE | `/api/boxes/{id}` | admin | удаление пустого ящика (запрещено при наличии партий) |

## FEFO

При выдаче партии выбираются по возрастанию срока годности (`expiration_date ASC, id ASC`).
В ответе `boxes_to_open` содержит `box_id`, `box_number` и `take_from_box`.
Флаг `low_stock_warning` устанавливается, когда остаток становится ниже `min_quantity`.

## Тестирование Postman

Коллекция содержит 103 запроса и 214 проверок: успешные сценарии, ошибки
валидации (422), ошибки прав доступа (401/403), проверки выхода из системы,
аннулирования токена при смене пароля и удаления файлов.

Запуск через Newman:

```bash
npx newman run kurs-collection.postman_collection.json \
  --env-var base=https://k-ababkova.xn--80ahdri7a.site
```

Коллекция создаёт тестовые сущности с уникальными именами и удаляет их в конце.
Ящики определяются по номеру динамически, поэтому коллекция не зависит от
автоинкремента `id` в конкретной базе.

Файлы для загрузки лежат в [`postman/test-data/`](postman/test-data/):
`avatar.png`, `photo.png` и `invalid.txt`. В коллекции указаны относительные
пути, поэтому Newman нужно запускать из корня репозитория (как в команде выше).
При запуске из другой папки используйте `--working-dir` с путём к репозиторию.
В Postman Desktop при необходимости выберите эти файлы вручную в полях
`avatar`/`photo`: приложение может хранить абсолютные пути.

## Документация

Комплект документов по ТЗ:

- техническое задание (ГОСТ 34.602–2020) — [`docs/Техническое задание.docx`](docs/Техническое%20задание.docx);
- пояснительная записка (ГОСТ 34.201–2020, ГОСТ 19.106–78, включая текст программы по ГОСТ 19.401–78) — [`docs/Пояснительная записка.docx`](docs/Пояснительная%20записка.docx);
- руководство администратора (ГОСТ 34.201–2020) — [`docs/Руководство администратора.docx`](docs/Руководство%20администратора.docx).

Пояснительная записка содержит описание проектируемых функций, постановку задач,
информационное обеспечение, организацию информационной базы, классификацию и
кодирование, технические средства, программное обеспечение, алгоритмы, отчёт по
тестированию и текст программы. Руководство администратора описывает назначение,
подготовку к работе, операции, аварийные ситуации и порядок освоения системы.

## Безопасность

Ранее реальный пароль БД попадал в `config/db.php` и историю Git. Пароль БД
следует сменить в панели Hestia. В текущей версии credentials вынесены в
`config/db.local.php` (исключён из Git). Не публикуйте `.vscode/sftp.json`.
