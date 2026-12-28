@extends('layouts.app')

@section('title', 'من نحن | مطعم زيتون')

@section('content')
    <div class="container py-5 page-text">
        <h1 class="h2 fw-bold mb-4">من نحن</h1>
        <p>مطعم زيتون مطعم عائلي يقدّم الأطباق الفلسطينية كما تُطبخ في البيوت: مكوّنات قليلة، وطبخ على مهل، وزيت زيتون بلدي في كل صحن.</p>
        <p>نشتري الخضار من السوق كل صباح، ونخبز الطابون في المطعم، ونشوي اللحم على الفحم عند الطلب.</p>

        <h2 class="h4 fw-bold mt-5 mb-3">ما نلتزم به</h2>
        <ul>
            <li>مكوّنات طازجة من مزارعين محليين.</li>
            <li>أسعار واضحة ومكتوبة لكل طبق.</li>
            <li>وقت تحضير معروف قبل أن تطلب.</li>
        </ul>

        <a href="{{ route('dishes.index') }}" class="btn btn-olive mt-3">شاهد أطباقنا</a>
    </div>
@endsection
