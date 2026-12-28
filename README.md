# مطعم زيتون

موقع صغير بإطار Laravel يعرض قائمة أطباق مطعم. البيانات من مصفوفة داخل `DishController`، ولا يحتاج قاعدة بيانات.

## التشغيل

يحتاج PHP 8.3 أو أحدث و Composer.

```
composer install
php -r "copy('.env.example', '.env');"
php artisan key:generate
php artisan serve
```

ثم افتح http://localhost:8000

## الروابط

| الرابط | الاسم | الصفحة |
|---|---|---|
| `/` | `home` | الرئيسية |
| `/about` | `about` | من نحن |
| `/contact` | `contact` | تواصل معنا |
| `/hours` | `hours` | أوقات الدوام (`Route::view`) |
| `/dishes` | `dishes.index` | قائمة الأطباق |
| `/dishes/{dish}` | `dishes.show` | تفاصيل طبق |
| `/dishes/category/{name}` | `dishes.category` | المطلب الإضافي: فلترة حسب التصنيف (`main`, `grills`, `appetizers`, `desserts`) |
| أي رابط آخر | | صفحة 404 |
