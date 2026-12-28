@extends('layouts.app')

@section('title', 'قائمة الأطباق | مطعم زيتون')

@section('content')
    <div class="container py-5">
        <h1 class="h2 fw-bold mb-4">{{ $current ? $categories[$current] : 'قائمة الأطباق' }}</h1>

        {{-- روابط الفلترة حسب التصنيف --}}
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('dishes.index') }}"
               @class(['btn btn-sm', 'btn-olive' => ! $current, 'btn-outline-olive' => $current])>الكل</a>
            @foreach ($categories as $key => $label)
                <a href="{{ route('dishes.category', $key) }}"
                   @class(['btn btn-sm', 'btn-olive' => $current === $key, 'btn-outline-olive' => $current !== $key])>{{ $label }}</a>
            @endforeach
        </div>

        <div class="row g-4">
            @forelse ($dishes as $dish)
                <div class="col-md-6 col-lg-4">
                    {{-- أول عنصر في القائمة يتميّز بإطار ملوّن وعبارة "اختيار الشيف" --}}
                    <div @class(['card dish-card h-100', 'dish-first' => $loop->first])>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="dish-number">{{ $loop->iteration }}</span>
                                @if ($loop->first)
                                    <span class="badge badge-olive">اختيار الشيف</span>
                                @endif
                                @if ($dish['price'] < 20)
                                    <span class="badge badge-sumac">عرض خاص</span>
                                @endif
                            </div>

                            <h2 class="h5 fw-bold">{{ $dish['name'] }}</h2>
                            <p class="text-secondary">{{ $dish['description'] }}</p>

                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fs-5 fw-bold">{{ $dish['price'] }} شيكل</span>
                                <a href="{{ route('dishes.show', $dish['id']) }}" class="btn btn-olive">التفاصيل</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary text-center mb-0">لا يوجد عناصر حالياً</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
