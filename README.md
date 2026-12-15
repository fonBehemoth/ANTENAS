# IronLink — інтернет-магазин спрямованих антен

Laravel 13 + адмінка Filament 5. Мова сайту та адмінки — українська.

**Сторінки сайту:** головна, каталог `/antenny` (фільтри, сортування, плитка/список), товар `/antenny/{slug}` (галерея, вибір частоти й параметрів, вкладки «Опис / Характеристики / Відгуки»), пошук, кошик з оформленням `/koshyk`, обране `/obrane`, блог `/blog`, інформаційні сторінки `/{slug}`.

**Адмінка `/admin`:** замовлення (зручно з телефона, сповіщення в Telegram), антени, параметри товарів, тексти сайту, сторінки, блог, відгуки з модерацією. Вхід — пароль + обов’язкова 2FA.

Встановлення на хостинг: див. [INSTALL.md](INSTALL.md).

## Розробка
```
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed && php artisan storage:link
php artisan ironlink:admin
php artisan serve
php artisan test
```
