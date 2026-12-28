@extends('layouts.app')

@section('title', 'الصفحة غير موجودة | مطعم زيتون')

@section('content')
    <div class="container py-5 text-center">
        <p class="error-code mb-0">404</p>
        <h1 class="h2 fw-bold">الصفحة غير موجودة</h1>
        <p class="text-secondary">الرابط غير صحيح، أو أن الطبق لم يعد في القائمة.</p>
        <a href="{{ route('home') }}" class="btn btn-olive">العودة إلى الرئيسية</a>
        <a href="{{ route('dishes.index') }}" class="btn btn-outline-olive">قائمة الأطباق</a>
    </div>
@endsection
