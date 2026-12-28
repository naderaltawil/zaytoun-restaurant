@extends('layouts.app')

@section('title', 'تواصل معنا | مطعم زيتون')

@section('content')
    <div class="container py-5 page-text">
        <h1 class="h2 fw-bold mb-4">تواصل معنا</h1>
        <p>للحجز أو الاستفسار، اتصل بنا أو أرسل لنا رسالة.</p>

        <dl class="row mt-4">
            <dt class="col-sm-3">الهاتف</dt>
            <dd class="col-sm-9"><a href="tel:020000000" dir="ltr">02-000-0000</a></dd>

            <dt class="col-sm-3">البريد الإلكتروني</dt>
            <dd class="col-sm-9"><a href="mailto:info@example.com" dir="ltr">info@example.com</a></dd>

            <dt class="col-sm-3">العنوان</dt>
            <dd class="col-sm-9">شارع الزيتون، وسط البلد</dd>
        </dl>

        <p>قبل زيارتنا، اطّلع على <a href="{{ route('hours') }}">أوقات الدوام</a>.</p>
    </div>
@endsection
