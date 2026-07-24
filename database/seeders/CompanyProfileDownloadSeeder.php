<?php

namespace Database\Seeders;

use App\Enums\FixedPageSlugEnum;
use App\Enums\GeneralStatusEnum;
use App\Models\FixedPage;
use App\Models\Settings;
use Illuminate\Database\Seeder;

class CompanyProfileDownloadSeeder extends Seeder
{
    public function run(): void
    {
        $slug = FixedPageSlugEnum::COMPANY_INFORMATION->value;

        $data = [
            'name' => [
                'ar' => 'تحميل الملف التعريفي لشركة MIRAJAWA',
                'en' => 'Download MIRAJAWA Company Profile',
                'ja' => 'MIRAJAWA会社概要をダウンロード',
            ],
            'sub_title' => [
                'ar' => 'الملف التعريفي الرسمي للشركة',
                'en' => 'Official company profile document',
                'ja' => '公式会社概要資料',
            ],
            'description' => [
                'ar' => '<p>يمكنك تحميل الملف التعريفي الرسمي للتعرف على رؤية MIRAJAWA ونشاطها التجاري وشراكاتها بين مصر واليابان.</p>',
                'en' => '<p>Download the official company profile to learn more about MIRAJAWA’s vision, business activities, and partnerships between Egypt and Japan.</p>',
                'ja' => '<p>MIRAJAWAのビジョン、事業内容、日本とエジプトをつなぐ取り組みについて、公式会社概要をご覧いただけます。</p>',
            ],
        ];

        $page = FixedPage::withTrashed()->where('slug', $slug)->first();

        if ($page) {
            if ($page->trashed()) {
                $page->restore();
            }

            $page->name = $data['name'];
            $page->sub_title = $data['sub_title'];
            $page->description = $data['description'];
            $page->status = GeneralStatusEnum::ACTIVE->value;
            $page->save();
        } else {
            FixedPage::create([
                'slug' => $slug,
                'name' => $data['name'],
                'sub_title' => $data['sub_title'],
                'description' => $data['description'],
                'image' => null,
                'status' => GeneralStatusEnum::ACTIVE->value,
            ]);
        }

        Settings::firstOrCreate(
            ['key' => 'company_profile_file'],
            ['value' => null]
        );
    }
}
