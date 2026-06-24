<?php

use App\Models\Settings;
use Carbon\Carbon;


if (!function_exists('allowedImagesMimeTypes')) {
    function allowedImagesMimeTypes()
    {
        return [
            'image/gif',
            'image/jpeg',
            'image/png',
            'image/swf',
            'image/psd',
            'image/bmp',
            'image/tiff',
            'image/tiff',
            'image/jpc',
            'image/jp2',
            'image/jpf',
            'image/jb2',
            'image/swc',
            'image/aiff',
            'image/wbmp',
            'image/xbm',
            'image/webp',
            'application/octet-stream'
        ];
    }
}

if (!function_exists('allowedMimeTypesVideo')) {
    function allowedMimeTypesVideo()
    {
        return [
            'mp4',
            'avi',
            'mov',
            'wmv'
        ];
    }
}

if (!function_exists('allowedMimeTypesPdf')) {
    function allowedMimeTypesPdf()
    {
        return  [
            'application/pdf',
        ];
    }
}

if (!function_exists('deleteImage')) {
    function deleteImage($image)
    {
        // Handle array of images
        if (is_array($image)) {
            foreach ($image as $img) {
                if (is_string($img) && \File::exists($img)) {
                    unlink($img);
                }
            }
            return;
        }
        
        // Handle single image string
        if (is_string($image) && \File::exists($image)) {
            unlink($image);
        }
    }
}

if (!function_exists('generateRandomCode')) {
    function generateRandomCode()
    {
        return '1234';
        return rand(1111, 4444);
    }
}

if (!function_exists('languages')) {
    function languages()
    {
        return ['ar', 'en', 'ja'];
    }
}

if (!function_exists('translatableFieldRules')) {
    function translatableFieldRules(string $field, bool $nameField = true): array
    {
        if ($nameField) {
            return [
                "{$field}.ar" => 'required|string|max:255',
                "{$field}.en" => 'nullable|string|max:255',
                "{$field}.ja" => 'nullable|string|max:255',
            ];
        }

        return [
            "{$field}.ar" => 'nullable|string',
            "{$field}.en" => 'nullable|string',
            "{$field}.ja" => 'nullable|string',
        ];
    }
}

if (!function_exists('translatedDisplay')) {
    function translatedDisplay($model, string $field, ?string $locale = null): ?string
    {
        if (!method_exists($model, 'getTranslation')) {
            return $model->{$field} ?? null;
        }

        return $model->getDisplayTranslation($field, $locale);
    }
}

if (!function_exists('generalStatusRule')) {
    function generalStatusRule(): string
    {
        return 'required|integer|in:' . implode(',', \App\Enums\GeneralStatusEnum::values());
    }
}

if (!function_exists('messageStatusRule')) {
    function messageStatusRule(): string
    {
        return 'required|integer|in:' . implode(',', \App\Enums\MessageStatusEnum::values());
    }
}

if (!function_exists('dashboard_module_key')) {
    function dashboard_module_key(?string $routeOrFolder): string
    {
        return \App\Helpers\DashboardLang::moduleKey($routeOrFolder);
    }
}

if (!function_exists('dashboard_trans')) {
    function dashboard_trans(?string $routeOrFolder, string $suffix): string
    {
        return \App\Helpers\DashboardLang::trans($routeOrFolder, $suffix);
    }
}

if (!function_exists('defaultLang')) {
    function defaultLang()
    {
        $current = app()->getLocale();
        $all = ['en', 'ja', 'ar'];
        $index = array_search($current, $all);
        return $index !== false && isset($all[$index + 1]) ? $all[$index + 1] : $all[0];
    }
}

if (!function_exists('getLanguageName')) {
    function getLanguageName($lang)
    {
        $names = [
            'en' => 'English',
            'ja' => '日本語',
            'ar' => 'العربية'
        ];
        return $names[$lang] ?? $lang;
    }
}

if (!function_exists('getLanguageFlag')) {
    function getLanguageFlag($lang)
    {
        $flags = [
            'en' => 'us',
            'ja' => 'jp',
            'ar' => 'ae'
        ];
        return $flags[$lang] ?? 'us';
    }
}

if (!function_exists('numFormat')) {
    function numFormat($number): string
    {
        return number_format($number, 2, '.', '');
    }
}

if (!function_exists('mimesImage')) {
    function mimesImage()
    {
        $extension = [
            'gif',
            'jpeg',
            'png',
            'swf',
            'psd',
            'bmp',
            'tiff',
            'tiff',
            'jpc',
            'jp2',
            'jpf',
            'jb2',
            'swc',
            'aiff',
            'wbmp',
            'xbm',
            'webp'
        ];

        return implode(',', $extension);
    }
}

if (!function_exists('convert2english')) {
    function convert2english($string)
    {
        $newNumbers = range(0, 9);
        $arabic     = array('٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩');
        $string     = str_replace($arabic, $newNumbers, $string);
        return $string;
    }
}

if (!function_exists('fixPhone')) {
    function fixPhone($string = null)
    {
        if (!$string) {
            return null;
        }

        $result = convert2english($string);
        $result = ltrim($result, '00');
        $result = ltrim($result, '0');
        $result = ltrim($result, '+');
        return $result;
    }
}

if (!function_exists('fixKey')) {
    function fixKey($string = null)
    {
        if (!$string) {
            return null;
        }

        $result = convert2english($string);
        $result = ltrim($result, '00');
        $result = ltrim($result, '0');
        $result = ltrim($result, '+');
        return '+' . $result;
    }
}

if (!function_exists('uploadFile')) {
    function uploadFile($path, $request_file)
    {
        $fileName = time() . '.' . $request_file->getClientOriginalExtension();
        $request_file->move(public_path('uploads/' . $path), $fileName);
        return $fileName;
    }
}
if (!function_exists('getSettingImageLink')) {
    function getSettingImageLink($key, $lang = false, $default = null)
    {
        if ($lang) {
            $key = $key . '_' . app()->getLocale();
        }
        $setting = Settings::where('key', $key)->first();
        if ($setting != '' && $setting['value'] != '') {
            $imagePath = 'uploads/settings/' . $setting['value'];

            if (file_exists(public_path($imagePath))) {
                $link = asset($imagePath);
            } else {
                $link = $default ? asset($default) : '';
            }
        } else {
            $link = $default ? asset($default) : '';
        }
        return $link;
    }
}

if (!function_exists('getSettingValue')) {
    function getSettingValue($key)
    {
        $value = '';
        $setting = Settings::where('key', $key)->first();
        if ($setting != '') {
            $value = $setting['value'];
        }
        return $value;
    }
}

if (!function_exists('attachmentStorageUrl')) {
    function attachmentStorageUrl($attachment, string $folder): ?string
    {
        if (!$attachment || empty($attachment->file_name)) {
            return null;
        }

        return asset('storage/attachments/' . $folder . '/' . $attachment->file_name);
    }
}

if (!function_exists('productImageUrl')) {
    function productImageUrl($product): ?string
    {
        $image = $product->attachments
            ?->first(fn ($att) => str_starts_with((string) $att->mime, 'image/'));

        return attachmentStorageUrl($image, 'products');
    }
}

if (!function_exists('sliderMediaUrl')) {
    function sliderMediaUrl($slider): ?array
    {
        $media = $slider->attachments?->first();

        if (!$media) {
            return null;
        }

        return [
            'url' => attachmentStorageUrl($media, 'sliders'),
            'mime' => $media->mime,
            'is_video' => str_starts_with((string) $media->mime, 'video/'),
        ];
    }
}

if (!function_exists('websiteBackgroundImage')) {
    function websiteBackgroundImage(): ?string
    {
        $image = getSettingImageLink('background_image');

        return $image ?: null;
    }
}

if (!function_exists('settingBackgroundImageUrl')) {
    function settingBackgroundImageUrl(string $key): ?string
    {
        $image = getSettingImageLink($key);

        return $image ?: null;
    }
}

if (!function_exists('settingFileUrl')) {
    function settingFileUrl(string $key): ?string
    {
        $filename = getSettingValue($key);

        if (empty($filename)) {
            return null;
        }

        $path = 'uploads/settings/' . $filename;

        return file_exists(public_path($path)) ? asset($path) : null;
    }
}

if (!function_exists('isCurrentRoute')) {
    function isCurrentRoute(string $pattern): bool
    {
        return request()->routeIs($pattern);
    }
}

if (!function_exists('uploadImage')) {
    function uploadImage($path, $image)
    {
        $imageName  = \Str::random(45) . '.' . $image->extension();
        $image->move(public_path('uploads/' . $path), $imageName);
        return $imageName;
    }
}

if (!function_exists('logError')) {
    function logError($exception = null)
    {
        deleteLogFile();
        $trace = debug_backtrace();
        $class = $trace[1]['class'];
        $function = $trace[1]['function'];
        info('there is error at class ===> ' . $class . ' , function ===> ' . $function . ' //// the exception ===========> ', [
            'message' => $exception->getMessage(),
            'file' => [
                'file' => $exception?->getFile(),
                'line' => $exception?->getLine(),
            ],
        ]);
        return response()->json([
            'key' => 'fail',
            'msg' => __('apis.server_error'),
        ]);
    }
}

if (!function_exists('deleteLogFile')) {
    function deleteLogFile($max_size = 10)
    {
        $logFilePath = storage_path('logs/laravel.log');

        if (file_exists($logFilePath)) {
            $fileSize = filesize($logFilePath);

            $base = log($fileSize, 1024);
            $size = round(pow(1024, $base - floor($base)), 2);

            if ($size > $max_size) {
                unlink($logFilePath);
            }
        }
    }
}
