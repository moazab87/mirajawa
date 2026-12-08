<?php

namespace App\Http\Requests\Admin\Settings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    private const IMAGE_KEYS = [
        'background_image',
        'logo_ja',
        'logo_en',
        'logo_ar',
        'logo_favicon',
        'home_welcome_background_image',
        'home_sliders_background_image',
        'home_about_background_image',
        'home_takara_background_image',
        'about_page_background_image',
    ];

    private const FILE_KEYS = [
        'takara_project_file',
        'company_profile_file',
    ];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'phone' => 'nullable|string|max:50',
            'since_year' => 'nullable|integer|min:1900|max:2100',
        ];

        foreach (self::IMAGE_KEYS as $key) {
            $rules[$key] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
        }

        foreach (self::FILE_KEYS as $key) {
            $rules[$key] = 'nullable|file|mimes:pdf,ppt,pptx,doc,docx|max:51200';
        }

        return $rules;
    }

    public static function imageKeys(): array
    {
        return self::IMAGE_KEYS;
    }

    public static function fileKeys(): array
    {
        return self::FILE_KEYS;
    }
}
