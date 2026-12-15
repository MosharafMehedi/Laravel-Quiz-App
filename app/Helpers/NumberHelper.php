<?php

if (!function_exists('bn_number')) {

    function bn_number($value, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale !== 'bn') {
            return (string) $value;
        }

        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

        return str_replace($en, $bn, (string) $value);
    }
}

if (!function_exists('bn_date')) {

    function bn_date($date, string $format = 'd M, Y'): string
    {
        if (!$date) {
            return '—';
        }

        if (!$date instanceof \DateTimeInterface) {
            $date = \Carbon\Carbon::parse($date);
        }

        if (app()->getLocale() !== 'bn') {
            return $date->format($format);
        }

        $months = [
            1  => 'জানুয়ারি',
            2  => 'ফেব্রুয়ারি',
            3  => 'মার্চ',
            4  => 'এপ্রিল',
            5  => 'মে',
            6  => 'জুন',
            7  => 'জুলাই',
            8  => 'আগস্ট',
            9  => 'সেপ্টেম্বর',
            10 => 'অক্টোবর',
            11 => 'নভেম্বর',
            12 => 'ডিসেম্বর',
        ];

        $replacements = [
            'd' => bn_number(str_pad((string) $date->format('d'), 2, '0', STR_PAD_LEFT)),
            'j' => bn_number((string) $date->format('j')),
            'm' => bn_number($date->format('m')),
            'n' => bn_number((string) $date->format('n')),
            'Y' => bn_number($date->format('Y')),
            'y' => bn_number($date->format('y')),
            'H' => bn_number($date->format('H')),
            'i' => bn_number($date->format('i')),
            's' => bn_number($date->format('s')),
            'M' => $months[(int) $date->format('n')],
        ];

        // শুধু নির্দিষ্ট টোকেনগুলো replace করি (strtr দিয়ে)
        return strtr($format, $replacements);
    }
}
