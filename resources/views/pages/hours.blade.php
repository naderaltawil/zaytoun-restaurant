@extends('layouts.app')

@section('title', 'أوقات الدوام | مطعم زيتون')

@section('content')
    <div class="container py-5 page-text">
        <h1 class="h2 fw-bold mb-4">أوقات الدوام</h1>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">اليوم</th>
                    <th scope="col">من</th>
                    <th scope="col">إلى</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>السبت إلى الأربعاء</td>
                    <td>11:00 صباحاً</td>
                    <td>10:00 مساءً</td>
                </tr>
                <tr>
                    <td>الخميس</td>
                    <td>11:00 صباحاً</td>
                    <td>11:30 مساءً</td>
                </tr>
                <tr>
                    <td>الجمعة</td>
                    <td>1:30 ظهراً</td>
                    <td>11:30 مساءً</td>
                </tr>
            </tbody>
        </table>
        <p>آخر طلب قبل الإغلاق بنصف ساعة.</p>
    </div>
@endsection
