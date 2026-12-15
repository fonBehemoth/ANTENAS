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
            'meta_title' => 'IronLink — направленные антенны',
            'meta_description' => 'Направленные антенны под вашу частоту. Настройка под заказ, протокол измерений, отправка Новой Почтой.',
            'hero_title' => 'Связь, которая держится',
            'hero_text' => 'Направленные антенны под вашу частоту. Каждую настраиваем под заказ, проверяем на анализаторе и отправляем с протоколом измерений.',
            'hero_button' => 'Собрать антенну',
            'facts' => [
                ['value' => '1–2 дня', 'label' => 'отправка'],
                ['value' => '12 мес', 'label' => 'гарантия'],
                ['value' => 'под заказ', 'label' => 'ваша частота'],
            ],
            'catalog_title' => 'Каталог',
            'catalog_note' => '',
            'config_title' => 'Конфигуратор',
            'config_note' => 'RG316D доступен только с разъёмом SMA.',
            'steps_title' => 'Как проходит заказ',
            'steps' => [
                ['title' => 'Конфигурация', 'text' => 'Собираете антенну в конфигураторе или пишете нам параметры оборудования.'],
                ['title' => 'Настройка', 'text' => 'Изготавливаем и настраиваем под выбранную частоту, снимаем КСВ.'],
                ['title' => 'Оплата', 'text' => 'Оплата картой после подтверждения заказа.'],
                ['title' => 'Отправка', 'text' => 'Новой Почтой за 1–2 рабочих дня, с протоколом измерений.'],
            ],
            'order_success' => 'Спасибо! Заказ принят, мы свяжемся с вами для подтверждения.',
            'phone' => '',
            'email' => '',
            'telegram' => '',
            'footer_text' => '© IronLink',
        ];
    }
}
