# مُينو كاندل — موقع المتجر

موقع متجر شموع "مُينو كاندل": عرض منتجات، سلة تسوق، طلبات (الدفع عند الاستلام)، ولوحة تحكم بسيطة للطلبات.

## المتطلبات (نفس اللي عندك)

- XAMPP فيه PHP 8.2
- Composer

## خطوات التشغيل (أول مرة)

افتح Terminal في VS Code جوه فولدر المشروع ونفّذ بالترتيب:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

وبعدين افتح المتصفح على:

- المتجر: http://localhost:8000
- لوحة التحكم: http://localhost:8000/admin
  - كلمة المرور الافتراضية: mino1234
  - غيّرها من ملف `.env` في سطر `ADMIN_PASSWORD`

## بعد كده (كل مرة تشتغل فيها)

```bash
php artisan serve
```

## تعديل المنتجات

المنتجات مكتوبة في ملف `database/seeders/ProductSeeder.php` (الاسم، السعر، الرائحة، الوصف، الصورة).
بعد ما تعدّل، نفّذ:

```bash
php artisan migrate:fresh --seed
```

(ده بيمسح البيانات القديمة كلها ويعمل المنتجات من جديد)

## تغيير صور المنتجات

حط صورك في فولدر `public/images/products` واكتب اسم الصورة في `ProductSeeder.php` في خانة `image` زي:
`'image' => 'images/products/اسم-الصورة.jpg'`

## الشحن

- شحن مجاني للطلبات فوق 500 جنيه، وغير كده 50 جنيه.
- الأرقام دي في أول ملف `app/Http/Controllers/CartController.php` (FREE_SHIPPING_FROM و SHIPPING_COST).

## أرقام التواصل في الفوتر

غيّر رقم الموبايل والواتساب والإيميل من ملف `resources/views/layouts/app.blade.php` في آخر الملف (قسم footer).
