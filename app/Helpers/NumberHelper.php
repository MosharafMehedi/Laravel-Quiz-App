<?php

if (!function_exists('bn_number')) {

    function bn_number($value, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale !== 'bn') {
            return (string) $value;
        }

        $en = ['0','1','2','3','4','5','6','7','8','9'];
        $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];

        return str_replace($en, $bn, (string) $value);
    }
}