<?php

namespace Database\Seeders;

use App\Models\RestaurantSetting;
use Illuminate\Database\Seeder;

class RestaurantSettingSeeder extends Seeder
{
    public function run(): void
    {
        RestaurantSetting::query()->firstOrCreate(
            ['id' => 1],
            [
                'restaurant_name' => 'رستوران بهارنارنج',
                'tagline' => 'طعمی اصیل در فضایی گرم و صمیمی',
                'phone' => '021-88442211',
                'email' => 'info@baharnarenj.ir',
                'address' => 'تهران، خیابان ولیعصر، بالاتر از پارک ساعی، پلاک ۲۴۸',
                'opening_hours' => 'همه‌روزه از ساعت ۱۲:۰۰ تا ۲۳:۳۰',
                'map_url' => 'https://maps.google.com',
                'social_links' => [
                    'instagram' => 'https://instagram.com',
                    'telegram' => 'https://t.me',
                ],
                'primary_color' => '#293D2F',
                'secondary_color' => '#C87955',
                'background_color' => '#F7F5EF',
                'hero_title' => 'طعم اصیل، تجربه‌ای تازه',
                'hero_description' => 'در بهارنارنج، طعم غذاهای ایرانی را با نگاهی تازه تجربه کنید. کیفیت، تازگی و عشق به غذا، در هر بشقاب.',
                'about_title' => 'داستانی از طعم و اصالت',
                'about_description' => 'ما باور داریم یک تجربه غذایی خوب، فراتر از یک وعده غذاست. از انتخاب مواد اولیه تازه تا آماده‌سازی و سرو غذا، تلاش می‌کنیم هر لحظه برای شما خاطره‌انگیز باشد.',
            ]
        );
    }
}