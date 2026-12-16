<?php

namespace App\Support;

/** Регіон продажу за країною доставки. */
class Region
{
    /** @return array{key:string, currency:string}|null  null — у цю країну зараз не продаємо */
    public static function forCountry(string $country): ?array
    {
        $country = strtoupper($country);
        foreach (config('shop.enabled_regions') as $key) {
            $r = config("shop.regions.$key");
            if ($r && in_array($country, $r['countries'], true)) {
                return ['key' => $key, 'currency' => $r['currency']];
            }
        }

        return null;
    }
}
