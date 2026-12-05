<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'hero_eyebrow',
        'hero_eyebrow_en',
        'hero_eyebrow_bn',
        'hero_title',
        'hero_title_en',
        'hero_title_bn',
        'hero_subtitle',
        'hero_subtitle_en',
        'hero_subtitle_bn',
        'featured_jobs_heading',
        'featured_jobs_heading_en',
        'featured_jobs_heading_bn',
        'latest_jobs_heading',
        'latest_jobs_heading_en',
        'latest_jobs_heading_bn',
        'show_sector_ribbon',
    ];

    protected function casts(): array
    {
        return ['show_sector_ribbon' => 'boolean'];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate(['id' => 1], [
            'hero_eyebrow' => 'Your Career, Your Future',
            'hero_title' => 'আপনার স্বপ্নের চাকরি খুঁজুন',
            'hero_subtitle' => 'বাংলাদেশের সর্বশেষ চাকরির বিজ্ঞপ্তি এক জায়গায়',
            'featured_jobs_heading' => 'Featured Jobs',
            'latest_jobs_heading' => 'সর্বশেষ চাকরির বিজ্ঞপ্তি',
            'hero_eyebrow_en' => 'Your Career, Your Future',
            'hero_eyebrow_bn' => 'আপনার ক্যারিয়ার, আপনার ভবিষ্যৎ',
            'hero_title_en' => 'Find your dream job',
            'hero_title_bn' => 'আপনার স্বপ্নের চাকরি খুঁজুন',
            'hero_subtitle_en' => 'The latest job circulars in Bangladesh, all in one place',
            'hero_subtitle_bn' => 'বাংলাদেশের সর্বশেষ চাকরির বিজ্ঞপ্তি এক জায়গায়',
            'featured_jobs_heading_en' => 'Featured Jobs',
            'featured_jobs_heading_bn' => 'বিশেষ চাকরি',
            'latest_jobs_heading_en' => 'Latest job circulars',
            'latest_jobs_heading_bn' => 'সর্বশেষ চাকরির বিজ্ঞপ্তি',
        ]);
    }

    public function localized(string $field): string
    {
        $localizedValue = $this->{$field.'_'.app()->getLocale()};

        return $localizedValue ?: $this->{$field};
    }
}
