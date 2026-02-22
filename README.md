# Каток — билеты и бронирование коньков

Лендинг катка с покупкой билета (300₽), бронированием коньков (150₽/час) и оплатой через ЮKassa. Админ-панель Moonshine.

## Требования

- PHP 8.2+
- Composer
- Node.js / npm (для Vite)

## Установка

```bash
composer update
cp .env.example .env
php artisan key:generate
```

### База данных

```bash
php artisan migrate
php artisan db:seed
```

### ЮKassa

В `.env` заданы тестовые данные:

- `YOOKASSA_SHOP_ID=1224152`
- `YOOKASSA_SECRET_KEY=test_TQmJq6_24Ty0Z46F7Y6kejxPCZ7VnhHrJ8l8i0VO508`

В личном кабинете ЮKassa укажите URL уведомлений: `https://ваш-домен/order/webhook`

### Moonshine (админ-панель)

```bash
php artisan moonshine:install -Q
php artisan moonshine:user
```

Создайте администратора (email, имя, пароль). Админка: `/admin`.

После установки Moonshine добавьте ресурсы в меню. В файле `app/MoonShine/Layouts/MoonShineLayout.php` (или аналог) в метод `menu()` добавьте:

```php
use App\MoonShine\Resources\SkateModelResource;
use App\MoonShine\Resources\SkateResource;
use App\MoonShine\Resources\OrderResource;
use MoonShine\MenuManager\MenuItem;
use MoonShine\MenuManager\MenuGroup;

// В return массиве menu():
MenuGroup::make('Каток', [
    MenuItem::make('Модели коньков', SkateModelResource::class),
    MenuItem::make('Коньки', SkateResource::class),
    MenuItem::make('Бронирования и билеты', OrderResource::class),
]),
```

Если используется `autoload()` в провайдере Moonshine, ресурсы из `App\MoonShine\Resources` подхватываются автоматически; остаётся только добавить пункты меню в Layout.

### Frontend

```bash
npm install
npm run build
```

## Запуск

```bash
php artisan serve
```

Откройте http://localhost:8000

- Главная — лендинг, кнопка «Купить билет»
- `/order` — форма бронирования (ФИО, телефон +7 (___) ___-__-__, часы, коньки по желанию)
- После отправки — редирект на оплату ЮKassa, затем `/order/success`

## Структура

- **Модели:** `Order`, `Skate`, `SkateModel`
- **Контроллеры:** `HomeController`, `OrderController`
- **Валидация:** форма заказа (ФИО, телефон, часы 1–4, опционально коньки)
- **Оплата:** ЮKassa (тестовый магазин), webhook обновляет статус заказа

## Git

Рекомендуется не менее 10 осмысленных коммитов. Загружайте проект на GitHub репозиторием, не архивом.
