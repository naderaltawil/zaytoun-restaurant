<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DishController extends Controller
{
    /**
     * أسماء التصنيفات: المفتاح يظهر في الرابط والقيمة تظهر للزائر.
     */
    private function categories(): array
    {
        return [
            'main' => 'أطباق رئيسية',
            'grills' => 'مشاوي',
            'appetizers' => 'مقبلات',
            'desserts' => 'حلويات',
        ];
    }

    /**
     * بيانات الأطباق (بدل قاعدة البيانات). مفتاح كل عنصر هو رقمه.
     */
    private function dishes(): array
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'مسخّن بالدجاج',
                'category' => 'main',
                'price' => 55,
                'prep_time' => 35,
                'ingredients' => 'خبز طابون، دجاج، بصل، سمّاق، زيت زيتون',
                'description' => 'نصف دجاجة محمّرة على خبز الطابون مع البصل المطبوخ بزيت الزيتون والسمّاق.',
            ],
            2 => [
                'id' => 2,
                'name' => 'مقلوبة باذنجان',
                'category' => 'main',
                'price' => 60,
                'prep_time' => 40,
                'ingredients' => 'أرز، باذنجان، لحم، لوز، بهارات',
                'description' => 'طبقات من الأرز والباذنجان المقلي واللحم، تُقلب على الصينية وتُقدَّم مع اللبن.',
            ],
            3 => [
                'id' => 3,
                'name' => 'مشاوي مشكّلة',
                'category' => 'grills',
                'price' => 85,
                'prep_time' => 30,
                'ingredients' => 'كباب، شيش طاووق، شقف لحم، بندورة، بصل',
                'description' => 'أسياخ كباب وشيش طاووق وشقف على الفحم، مع خضار مشوية وخبز ساخن.',
            ],
            4 => [
                'id' => 4,
                'name' => 'شيش طاووق',
                'category' => 'grills',
                'price' => 48,
                'prep_time' => 25,
                'ingredients' => 'صدر دجاج، لبن، ثوم، ليمون، بابريكا',
                'description' => 'مكعبات دجاج متبّلة باللبن والثوم، مشوية على الفحم وتُقدَّم مع صلصة الثوم.',
            ],
            5 => [
                'id' => 5,
                'name' => 'حمص بالطحينة',
                'category' => 'appetizers',
                'price' => 15,
                'prep_time' => 10,
                'ingredients' => 'حمص، طحينة، ليمون، ثوم، زيت زيتون',
                'description' => 'حمص ناعم بالطحينة والليمون، مع زيت زيتون بلدي على الوجه.',
            ],
            6 => [
                'id' => 6,
                'name' => 'تبولة',
                'category' => 'appetizers',
                'price' => 18,
                'prep_time' => 15,
                'ingredients' => 'بقدونس، برغل، بندورة، نعنع، ليمون',
                'description' => 'بقدونس مفروم طازج مع البرغل والبندورة، بتتبيلة الليمون وزيت الزيتون.',
            ],
            7 => [
                'id' => 7,
                'name' => 'كنافة نابلسية',
                'category' => 'desserts',
                'price' => 20,
                'prep_time' => 20,
                'ingredients' => 'جبنة نابلسية، عجينة كنافة، سمن، قطر، فستق',
                'description' => 'كنافة ساخنة بالجبنة النابلسية، مغطاة بالقطر ومزيّنة بالفستق الحلبي.',
            ],
            8 => [
                'id' => 8,
                'name' => 'أرز بحليب',
                'category' => 'desserts',
                'price' => 12,
                'prep_time' => 10,
                'ingredients' => 'حليب، أرز، سكر، ماء زهر، قرفة',
                'description' => 'أرز مطبوخ بالحليب وماء الزهر، يُقدَّم بارداً مع رشة قرفة.',
            ],
        ];
    }

    /**
     * عرض كل الأطباق.
     */
    public function index()
    {
        return view('dishes.index', [
            'dishes' => $this->dishes(),
            'categories' => $this->categories(),
            'current' => null,
        ]);
    }

    /**
     * عرض أطباق تصنيف واحد (المطلب الإضافي).
     */
    public function category(string $name)
    {
        $dishes = array_filter($this->dishes(), fn ($dish) => $dish['category'] === $name);

        return view('dishes.index', [
            'dishes' => $dishes,
            'categories' => $this->categories(),
            'current' => $name,
        ]);
    }

    /**
     * عرض طبق واحد حسب رقمه، أو خطأ 404 إذا لم يكن موجوداً.
     */
    public function show(string $id)
    {
        $dishes = $this->dishes();

        if (! isset($dishes[$id])) {
            abort(404);
        }

        return view('dishes.show', [
            'dish' => $dishes[$id],
            'categories' => $this->categories(),
        ]);
    }

    // الدوال التالية أنشأها الخيار --resource، وهي غير مربوطة لأن الواجب يطلب index و show فقط.

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
