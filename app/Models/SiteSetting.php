<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Все тексты и контакты сайта: одна строка, JSON в колонке data.
 */
class SiteSetting extends Model
{
    protected $fillable = ['data'];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], ['data' => static::defaults()]);
    }

    /** Значение с подстановкой из умолчаний. */
    public static function get(): array
    {
        return Cache::rememberForever('site_settings', fn () => array_replace(static::defaults(), static::current()->data ?? []));
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site_settings'));
    }

    public static function defaults(): array
    {
        return [
            'brand' => 'IronLink',
            'meta_title' => 'IronLink — спрямовані антени власного виробництва',
            'meta_description' => 'Спрямовані антени Яґі, логоперіодичні та всеспрямовані антени під вашу частоту. Налаштування під замовлення, протокол вимірювань, відправка Новою Поштою.',
            'phone' => '+380 00 000 00 00',
            'email' => '',
            'telegram' => '',
            'schedule' => 'Пн–Пт: 09:00–18:00',
            'address' => 'Україна',
            'seller' => 'ФОП … (вкажіть дані продавця)',
            'hero_title' => 'Зв’язок, що тримається',
            'hero_text' => 'Спрямовані антени під вашу частоту. Кожну налаштовуємо під замовлення, перевіряємо на векторному аналізаторі та відправляємо з протоколом вимірювань.',
            'hero_button' => 'Перейти до каталогу',
            'benefits' => [
                ['icon' => 'factory', 'text' => 'Власне виробництво в Україні'],
                ['icon' => 'gauge', 'text' => 'Кожна антена перевірена на аналізаторі'],
                ['icon' => 'tune', 'text' => 'Під вашу частоту та роз’єм'],
                ['icon' => 'truck', 'text' => 'Відправка за 1–2 робочі дні'],
                ['icon' => 'shield', 'text' => 'Гарантія виробника'],
            ],
            'about_title' => 'IronLink — виробник спрямованих антен',
            'about_text' => 'Ми проєктуємо, збираємо та налаштовуємо антени самі. Кожен виріб проходить вимірювання перед відправкою, тому характеристики в картці відповідають тому, що ви отримаєте.',
            'about_cards' => [
                ['title' => 'Для FPV, ретрансляції та зв’язку', 'text' => 'Антени Яґі різної кількості елементів, логоперіодичні та всеспрямовані — під потрібний діапазон і тип роз’єму.'],
                ['title' => 'Вимірювання кожної антени', 'text' => 'Знімаємо КСХ на робочій частоті й додаємо протокол до замовлення.'],
                ['title' => 'Гарантія та підтримка', 'text' => 'Допомагаємо підібрати модель і відповідаємо за кожен виріб під власним ім’ям.'],
            ],
            'catalog_title' => 'Антени',
            'catalog_seo' => "## Як обрати антену\n\n**Частота** — та, на якій працює ваше обладнання. Антена налаштовується саме на неї.\n\n**Роз’єм** — SMA або RP-SMA, як на вашому пристрої. Зовні схожі, але несумісні.\n\n**Кабель** — RG316D з подвійним екраном варто брати для роботи поруч із джерелами завад.",
            'order_success' => 'Дякуємо! Замовлення прийнято, ми зв’яжемося з вами для підтвердження.',
            'footer_text' => 'Спрямовані антени власного виробництва.',
        ];
    }
}
