<?php

use App\Http\Controllers\DishController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// 1) الصفحات الثابتة: مجموعة روابط تشترك في PageController
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

// صفحة رابعة بدون Controller
Route::view('/hours', 'pages.hours')->name('hours');

// 6) المطلب الإضافي: فلترة الأطباق حسب التصنيف، والقيد whereIn يرفض أي تصنيف آخر
Route::get('/dishes/category/{name}', [DishController::class, 'category'])
    ->whereIn('name', ['main', 'grills', 'appetizers', 'desserts'])
    ->name('dishes.category');

// 2) العنصر الرئيسي: ينشئ dishes.index و dishes.show فقط
Route::resource('dishes', DishController::class)->only(['index', 'show']);

// 5) أي رابط غير معرّف يعرض صفحة الخطأ برمز الحالة 404
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
