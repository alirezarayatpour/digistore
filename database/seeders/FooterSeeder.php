<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FooterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::connection('mysql-settings')->table('footers')->insert([
            'upLabel' => 'بازگشت به بالا',
            'phoneLabel' => 'تلفن پشتیبانی',
            'supportLabel' => '۷ روز هفته، ۲۴ ساعته پاسخگوی شما هستیم.',
            'widgetLabel1' => 'ویجت اول',
            'widgetLabel2' => 'ویجت دوم',
            'widgetLabel3' => 'ویجت سوم',
            'socialLabel' => 'همراه ما باشید!',
            'rssLabel' => 'با ثبت ایمیل، از جدید‌ترین تخفیف‌ها با‌خبر شوید',
            'aboutHeadLabel' => 'فروشگاه اینترنتی دیجی‌کالا، بررسی، انتخاب و خرید آنلاین',
            'aboutBodyLabel' => 'یک خرید اینترنتی مطمئن، نیازمند فروشگاهی است که بتواند کالاهایی متنوع، باکیفیت و دارای قیمت مناسب را در مدت زمانی کوتاه به دست مشتریان خود برساند و ضمانت بازگشت کالا هم داشته باشد؛ ویژگی‌هایی که فروشگاه اینترنتی دیجی‌کالا سال‌هاست بر روی آن‌ها کار کرده و توانسته از این طریق مشتریان ثابت خود را داشته باشد.',
            'copyright' => 'برای استفاده از مطالب دیجی‌کالا، داشتن «هدف غیرتجاری» و ذکر «منبع» کافیست. تمام حقوق اين وب‌سايت نیز برای شرکت نوآوران فن آوازه (فروشگاه آنلاین دیجی‌کالا) است.',
            'created_at' => now(),
            'updated_at' => now(),

            'phone' => '۶۱۹۳۰۰۰۰ - ۰۲۱',
            'socialIcon1' => 'bi bi-instagram',
            'socialIcon2' => 'bi bi-twitter',
            'socialIcon3' => 'bi bi-linkedin',
            'socialIcon4' => '',
            'socialIcon5' => '',
            'socialIcon6' => '',
            'socialLink1' => '#',
            'socialLink2' => '#',
            'socialLink3' => '#',
            'socialLink4' => '#',
            'socialLink5' => '#',
            'socialLink6' => '#',
        ]);
    }
}
