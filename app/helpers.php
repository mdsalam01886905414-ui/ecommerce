<?php

if (! function_exists('bn')) {
    /**
     * ল্যাটিন সংখ্যা বাংলা অঙ্কে বদলাই — যেমন 123 → ১২৩
     */
    function bn(string|int|float|null $value): string
    {
        $map = ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'];

        return strtr((string) $value, $map);
    }
}

if (! function_exists('bn_num')) {
    /**
     * দাম/সংখ্যা ফরম্যাট করে বাংলা অঙ্কে — যেমন 1450 → ১,৪৫০
     */
    function bn_num(string|int|float|null $value, int $decimals = 0): string
    {
        return bn(number_format((float) $value, $decimals));
    }
}
