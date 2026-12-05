<?php

// تحويل الأرقام للأرقام العربية (١٢٣)
function ar_num($n): string
{
    return strtr((string) $n, [
        '0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤',
        '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩',
    ]);
}

// سعر بالجنيه المصري: ar_price(320) => ٣٢٠ ج.م
function ar_price($n): string
{
    return ar_num(number_format((float) $n, 0, '.', '٬')) . ' ج.م';
}

// تاريخ بالعربي: ٣ ديسمبر ٣:٤٠ م
function ar_date($dt): string
{
    $months = [
        1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
        5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
        9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
    ];
    $ampm = $dt->format('A') === 'AM' ? 'ص' : 'م';

    return ar_num($dt->format('j')) . ' ' . $months[(int) $dt->format('n')]
        . ' ' . ar_num($dt->format('g:i')) . ' ' . $ampm;
}
