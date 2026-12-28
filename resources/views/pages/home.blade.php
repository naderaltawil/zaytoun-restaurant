@extends('layouts.app')

@section('title', 'الرئيسية | مطعم زيتون')

@section('content')
    <section class="hero">
        <div class="container">
            <h1 class="fw-bold">أكل فلسطيني على أصوله</h1>
            <p class="lead">مسخّن ومقلوبة ومشاوي على الفحم، بزيت زيتون بلدي وخبز طابون ساخن.</p>
            <a href="{{ route('dishes.index') }}" class="btn btn-light btn-lg">تصفّح قائمة الأطباق</a>
        </div>
    </section>

    <section class="container py-5">
        <h2 class="h3 fw-bold mb-4">ابدأ من هنا</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <h3 class="h5 fw-bold">المشاوي</h3>
                <p>أسياخ طازجة تُشوى على الفحم عند الطلب.</p>
                <a href="{{ route('dishes.category', 'grills') }}">شاهد المشاوي</a>
            </div>
            <div class="col-md-4">
                <h3 class="h5 fw-bold">أوقات الدوام</h3>
                <p>نستقبلكم طوال أيام الأسبوع.</p>
                <a href="{{ route('hours') }}">اعرف المواعيد</a>
            </div>
            <div class="col-md-4">
                <h3 class="h5 fw-bold">الحجز</h3>
                <p>احجز طاولتك بمكالمة أو برسالة.</p>
                <a href="{{ route('contact') }}">تواصل معنا</a>
            </div>
        </div>
    </section>
@endsection
