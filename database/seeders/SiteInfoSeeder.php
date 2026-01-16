<?php

namespace Database\Seeders;

use App\Models\Info;
use App\Models\ImageSlider;
use App\Constants\Constants;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SiteInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cache::flush();
        
        //todo add real values
        
        ImageSlider::truncate() ;
        ImageSlider::create([
            'file' => 'SiteFiles/hi1.jpg' ,
            'type' => Constants::IMAGE_SLIDER_TYPES[0] ,
        ]);
        ImageSlider::create([
            'file' => 'SiteFiles/hi2.jpg' ,
            'type' => Constants::IMAGE_SLIDER_TYPES[0] ,
        ]);
        ImageSlider::create([
            'file' => 'SiteFiles/hi.jpg' ,
            'type' => Constants::IMAGE_SLIDER_TYPES[1] ,
        ]);


        Info::truncate() ;
        
        $siteInfo =
            [
                'logo' => [
                    'image' => 'SiteFiles/logo.png',
                ],
                'home' => [
                    'image' => 'SiteFiles/sliderImage1.png',
                    'search' => [
                        'ar' => 'مهما كان نوع بحثك أو عرضك أو طلبك فيما يخص نطاق الأجهزة والإلكترونيات اللازمة للمنزل والمكتب؛ هُنا ستجد الفرصة الأمثل للقيام بالتسويق الإلكتروني',
                        'en' => 'Whatever your search, offer or request regarding the range of appliances and electronics needed for home and office; Here you will find the best opportunity to do electronic marketing'
                    ],

                ],

                'about' => [
                    'description' => [
                        'ar' => 'في بعض الأحيان ، يكون من الصعب معرفة ما إذا كُنتَ تحصل بالفعل على صفقة جيدة لشيء ما. هناك عدد كبير جدًا من مواقع الويب للتحقق منها ؛ لن تعرف أبدًا إذا كُنت قد فوت سعرًا أقل. إذا كنت تبحث عن أفضل الصفقات على الإلكترونيات ، فإن TechBargains هو الجواب. حيث ينتقل من خلال مئات المتاجر الإلكترونية ، ومواقع الخصومات ، وتجار التجزئة من الأطراف الثالثة ليقدم لك بعضًا من أرخص الصفقات التي ستجدها. قسم الحوسبة شامل. يُقدم موقع الويب أجهزة الكمبيوتر المحمولة والمكتبية والطابعات وأجهزة التوجيه والمزيد. ستجد أيضًا الأجهزة القابلة للارتداء وأجهزة المنزل الذكي وأجهزة الألعاب وأجهزة الصوت. بعيدًا عن التكنولوجيا ، يُقدم موقع الويب بعض الفئات الأصغر الأخرى مثل المنزل والحديقة ، لكن الصفقات ليست ملفتة للنظر. للحصول على صفقات أفضل ، اشترك في النشرة الإخبارية لـ TechBargains.الإلكترونية ، ومواقع الخصومات ، وتجار التجزئة من الأطراف الثالثة ليقدم لك بعضًا من أرخص الصفقات التي ستجدها. قسم الحوسبة شامل. يُقدم موقع الويب أجهزة الكمبيوتر المحمولة والمكتبية والطابعات وأجهزة التوجيه والمزيد. ستجد أيضًا بعيدًا عن التكنولوجيا ، يُقدم موقع الويب بعض الفئات الأصغر الأخرى مثل المنزل والحديقة ، لكن الصفقات ليست ملفتة للنظر. للحصول على صفقات أفضل ، اشترك في النشرة الإخبارية لـ TechBargains',
                        'en' => 'Sometimes, it is hard to know if you are actually getting a good deal on something. There are too many websites to check out; You will never know if you have missed out on a lower price. If you are looking for the best deals on electronics, TechBargains is the answer. It combs through hundreds of online stores, discount sites, and third-party retailers to bring you some of the cheapest deals you will find. Comprehensive computing department. The website offers laptops, desktops, printers, routers, and more. You will also find wearables, smart home devices, gaming consoles, and audio devices. Beyond technology, the website does offer some other smaller categories like home and garden, but the deals are not as eye-catching. For even better deals, sign up for TechBargains newsletter, discount sites, and third-party retailers to offer you some of the cheapest deals you will find. Comprehensive computing department. The website offers laptops, desktops, printers, routers, and more. You will also find beyond technology, the website offers some other smaller categories like home and garden, but the deals are not as eye-catching. For even better deals, sign up for the TechBargains newsletter'
                    ],
                    'video' => 'hi.mp4' ,
                ],

                'footer' => [
                    'whatsapp' => 'IdeaCodeReality.ICR@gmail.com',
                    'youtube' => 'IdeaCodeReality.ICR@gmail.com',
                    'telegram' => 'IdeaCodeReality.ICR@gmail.com',
                    'facebook' => 'IdeaCodeReality.ICR@gmail.com',
                    'instagram' => 'IdeaCodeReality.ICR@gmail.com',
                    'rights' => [
                        'ar' => 'icr جميع الحقوق محفوظة لموقع بهج الضياء ©2023 تم التطوير بواسطة فريق ',
                        'en' => 'All rights reserved to Bahj Al-Diaa website ©2023 Developed by icr team'
                    ],
                    'about' => [
                        'ar' => 'هم روّاد المواقع الإلكترونية المتخصصة في مجال الإعلانات المبوبة والتي تمكّن المستخدمين سواء كانوا بائعين أم مشترين من بيع وشراء مختلف السلع والمنتجات',
                        'en' => 'They are the pioneers of websites specialized in the field of classified ads, which enable users, whether sellers or buyers, to buy and sell various goods and products.'
                    ],
                ] ,
                'contact_us' => [
                    
                    'headline' => [
                        'ar' => 'لا تتردد في التواصل معنا و الاستفسار عن ما تريد نحن هنا لخدمتك',
                        'en' => 'Do not hesitate to contact us and inquire about what you want. We are here to serve you'
                    ],
                    'phone1' => '+963912345678',
                    'phone2' => '+963912345678',
                    'email' => 'IdeaCodeReality.ICR@gmail.com',
                ],
            ];

        $dataToSeed = [];
        foreach ($siteInfo as $superKey => $datum) {
            foreach ($datum as $key => $item) {
                $dataToSeed[] = [
                    'super_key' => $superKey,
                    'key' => $key,
                    'value' => is_array($item) ? json_encode($item, JSON_UNESCAPED_UNICODE) : $item,
                ];
            }
        }
        Info::insert($dataToSeed);

    }
}
