<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $defaults = [
        'hero_eyebrow' => [
            'en' => 'Your Career, Your Future',
            'bn' => 'আপনার ক্যারিয়ার, আপনার ভবিষ্যৎ',
        ],
        'hero_title' => [
            'en' => 'Find your dream job',
            'bn' => 'আপনার স্বপ্নের চাকরি খুঁজুন',
        ],
        'hero_subtitle' => [
            'en' => 'The latest job circulars in Bangladesh, all in one place',
            'bn' => 'বাংলাদেশের সর্বশেষ চাকরির বিজ্ঞপ্তি এক জায়গায়',
        ],
        'featured_jobs_heading' => [
            'en' => 'Featured Jobs',
            'bn' => 'বিশেষ চাকরি',
        ],
        'latest_jobs_heading' => [
            'en' => 'Latest job circulars',
            'bn' => 'সর্বশেষ চাকরির বিজ্ঞপ্তি',
        ],
    ];

    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach (array_keys($this->defaults) as $field) {
                $table->string($field.'_en', $field === 'hero_title' ? 180 : ($field === 'hero_subtitle' ? 250 : 120))->nullable();
                $table->string($field.'_bn', $field === 'hero_title' ? 180 : ($field === 'hero_subtitle' ? 250 : 120))->nullable();
            }
        });

        foreach (DB::table('site_settings')->get() as $settings) {
            $values = [];

            foreach ($this->defaults as $field => $defaults) {
                $legacyValue = (string) $settings->{$field};
                $isBangla = preg_match('/[\x{0980}-\x{09FF}]/u', $legacyValue) === 1;
                $values[$field.'_en'] = $isBangla ? $defaults['en'] : $legacyValue;
                $values[$field.'_bn'] = $isBangla ? $legacyValue : $defaults['bn'];
            }

            DB::table('site_settings')->where('id', $settings->id)->update($values);
        }
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach (array_keys($this->defaults) as $field) {
                $table->dropColumn([$field.'_en', $field.'_bn']);
            }
        });
    }
};
