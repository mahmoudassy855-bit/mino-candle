<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'slug' => 'amber-warm', 'name' => 'شمعة العنبر الدافئ', 'scent' => 'عنبر وخشب الصندل',
                'price' => 320, 'burn_time' => '٤٥ ساعة', 'image' => 'images/products/amber.jpg', 'badge' => 'الأكثر مبيعًا', 'sort' => 1,
                'description' => 'شمعة دافئة برائحة العنبر وخشب الصندل، مصنوعة من شمع الصويا الطبيعي وفتيل قطني. مناسبة للسهرات الهادئة ولمسة دافية في أي أوضة.',
            ],
            [
                'slug' => 'vanilla-ribbed', 'name' => 'شمعة الفانيليا المضلّعة', 'scent' => 'فانيليا وكراميل',
                'price' => 250, 'burn_time' => '٣٥ ساعة', 'image' => 'images/products/pillar.jpg', 'badge' => 'الأكثر مبيعًا', 'sort' => 2,
                'description' => 'شمعة بيلار مضلّعة بشكل أنيق ورائحة الفانيليا مع لمسة كراميل. شكلها يكفي كقطعة ديكور حتى قبل ما تولّعها.',
            ],
            [
                'slug' => 'gift-trio', 'name' => 'طقم الهدايا الثلاثي', 'scent' => '٣ روائح مختارة',
                'price' => 650, 'burn_time' => '٣ × ٢٥ ساعة', 'image' => 'images/products/gift.jpg', 'badge' => 'الأكثر مبيعًا', 'sort' => 3,
                'description' => 'علبة هدايا فيها ٣ شموع صغيرة بروائح مختلفة مختارة بعناية. جاهزة للتغليف والإهداء مباشرة.',
            ],
            [
                'slug' => 'travel-gold', 'name' => 'شمعة السفر الذهبية', 'scent' => 'لافندر مهدّئ',
                'price' => 180, 'burn_time' => '٢٠ ساعة', 'image' => 'images/products/tin.jpg', 'badge' => 'الأكثر مبيعًا', 'sort' => 4,
                'description' => 'شمعة صغيرة في علبة معدنية ذهبية بغطاء، عملية للسفر والشنطة. رائحة اللافندر المهدّئة معاك في أي مكان.',
            ],
            [
                'slug' => 'lavender-french', 'name' => 'شمعة اللافندر الفرنسي', 'scent' => 'لافندر فرنسي',
                'price' => 240, 'burn_time' => '٣٠ ساعة', 'image' => 'images/products/lavender.jpg', 'badge' => null, 'sort' => 5,
                'description' => 'رائحة اللافندر الفرنسي الهادية، مثالية قبل النوم أو وقت الاسترخاء. شمع صويا طبيعي وفتيل قطني.',
            ],
            [
                'slug' => 'royal-oud', 'name' => 'شمعة العود الملكي', 'scent' => 'عود ومسك',
                'price' => 380, 'burn_time' => '٥٠ ساعة', 'image' => 'images/products/oud.jpg', 'badge' => null, 'sort' => 6,
                'description' => 'رائحة شرقية فاخرة من العود والمسك في برطمان بني غامق أنيق. اختيار مثالي للمجالس والمناسبات.',
            ],
            [
                'slug' => 'damask-rose', 'name' => 'شمعة الورد الدمشقي', 'scent' => 'ورد دمشقي',
                'price' => 260, 'burn_time' => '٣٠ ساعة', 'image' => 'images/products/rose.jpg', 'badge' => null, 'sort' => 7,
                'description' => 'رائحة الورد الدمشقي الناعمة في شمعة وردية رقيقة. مزاج هادي ورومانسي لأي أوضة.',
            ],
            [
                'slug' => 'cinnamon-orange', 'name' => 'شمعة القرفة والبرتقال', 'scent' => 'قرفة وبرتقال',
                'price' => 220, 'burn_time' => '٢٥ ساعة', 'image' => 'images/products/cinnamon.jpg', 'badge' => null, 'sort' => 8,
                'description' => 'من تشكيلة الشتاء: قرفة دافية مع لمسة برتقال منعشة. رائحة بتملي البيت دفء في الأيام الباردة.',
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['slug' => $p['slug']], $p);
        }
    }
}
