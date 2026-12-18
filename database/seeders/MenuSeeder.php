<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'پیش‌غذا', 'description' => 'شروعی سبک و خوش‌طعم برای وعده شما', 'sort_order' => 1],
            ['name' => 'غذای اصلی', 'description' => 'غذاهای اصیل ایرانی با مواد اولیه تازه', 'sort_order' => 2],
            ['name' => 'نوشیدنی', 'description' => 'نوشیدنی‌های سنتی و خنک دست‌ساز', 'sort_order' => 3],
            ['name' => 'دسر', 'description' => 'پایانی شیرین با طعم زعفران و هل', 'sort_order' => 4],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $record = MenuCategory::firstOrCreate(['name' => $cat['name']], $cat);
            $categoryMap[$cat['name']] = $record->id;
        }

        $items = [
            [
                'category_id' => $categoryMap['غذای اصلی'],
                'name' => 'چلوکباب مخصوص سرآشپز',
                'description' => 'کباب تازه و خوش‌طعم گوسفندی همراه با برنج ایرانی اعلا و گوجه کبابی.',
                'price' => 540000,
                'is_available' => true,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => $categoryMap['غذای اصلی'],
                'name' => 'قرمه‌سبزی جاافتاده',
                'description' => 'خورشت اصیل ایرانی با سبزی معطر تازه و عطر لیموعمانی به همراه برنج زعفرانی.',
                'price' => 365000,
                'is_available' => true,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => $categoryMap['غذای اصلی'],
                'name' => 'زرشک‌پلو با مرغ زعفرانی',
                'description' => 'ترکیبی خوش‌طعم از برنج ایرانی، زرشک تازه و ران مرغ مزه‌دار شده با زعفران.',
                'price' => 390000,
                'is_available' => true,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'category_id' => $categoryMap['پیش‌غذا'],
                'name' => 'کشک بادمجان سنتی',
                'description' => 'بادمجان کبابی با کشک محلی، نعناداغ و گردوی تازه به همراه نان سنگک گرم.',
                'price' => 185000,
                'is_available' => true,
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'category_id' => $categoryMap['پیش‌غذا'],
                'name' => 'سوپ جو خامه‌ای',
                'description' => 'سوپ گرم و مقوی تهیه شده با جو پوست‌کنده، هویج و جعفری تازه.',
                'price' => 140000,
                'is_available' => false,
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'category_id' => $categoryMap['نوشیدنی'],
                'name' => 'شربت سکنجبین و خیار',
                'description' => 'نوشیدنی خنک و سنتی ایرانی با عطر نعنای تازه و یخ.',
                'price' => 95000,
                'is_available' => true,
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'category_id' => $categoryMap['دسر'],
                'name' => 'شله‌زرد زعفرانی',
                'description' => 'دسر سنتی ایرانی تزئین‌شده با خلال بادام، پسته و دارچین.',
                'price' => 125000,
                'is_available' => true,
                'is_featured' => false,
                'sort_order' => 1,
            ],
        ];

        foreach ($items as $item) {
            MenuItem::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}