@extends('layouts.app')

@section('title', $dish['name'] . ' | مطعم زيتون')

@section('content')
    <div class="container py-5 page-text">
        <h1 class="h2 fw-bold mb-3">{{ $dish['name'] }}</h1>
        <p class="lead">{{ $dish['description'] }}</p>

        <table class="table mt-4">
            <tbody>
                <tr>
                    <th scope="row">رقم الطبق</th>
                    <td>{{ $dish['id'] }}</td>
                </tr>
                <tr>
                    <th scope="row">التصنيف</th>
                    <td><a href="{{ route('dishes.category', $dish['category']) }}">{{ $categories[$dish['category']] }}</a></td>
                </tr>
                <tr>
                    <th scope="row">السعر</th>
                    <td>{{ $dish['price'] }} شيكل</td>
                </tr>
                <tr>
                    <th scope="row">وقت التحضير</th>
                    <td>{{ $dish['prep_time'] }} دقيقة</td>
                </tr>
                <tr>
                    <th scope="row">المكوّنات</th>
                    <td>{{ $dish['ingredients'] }}</td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('dishes.index') }}" class="btn btn-olive mt-3">رجوع إلى قائمة الأطباق</a>
    </div>
@endsection
