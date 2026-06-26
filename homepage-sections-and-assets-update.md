# Homepage Sections & Assets Update

## Overview

This update reorders the public homepage sections, adds configurable section background images and a TAKARA project download file in admin settings, and applies an optional background image to the About Us page hero.

## Homepage section order

1. **Welcome** — content from fixed page slug `welcome`
2. **Sliders** — existing slider carousel data
3. **About Us** — fixed page slug `about-us` (+ existing profile cards when available)
4. **TAKARA Project** — translation-based title/description + optional download
5. **Products** (unchanged)
6. **History** (unchanged)
7. **Branches** (unchanged)
8. **Contact CTA** (unchanged)

The previous full-screen hero block was replaced by the Welcome section as the first block. Slider media is now rendered inside the dedicated Sliders section.

## New settings fields

All values are stored in the `settings` table (`key` / `value`) and uploaded files live under `public/uploads/settings/`.

| Key | Type | Usage |
|-----|------|--------|
| `home_welcome_background_image` | image (nullable) | Welcome section background |
| `home_sliders_background_image` | image (nullable) | Sliders section background |
| `home_about_background_image` | image (nullable) | About Us section background |
| `home_takara_background_image` | image (nullable) | TAKARA section background |
| `about_page_background_image` | image (nullable) | `/about-us` page hero background |
| `takara_project_file` | file (nullable) | Downloadable TAKARA project document |

### Validation

- **Images:** `nullable|image|mimes:jpg,jpeg,png,webp|max:5120` (5MB)
- **TAKARA file:** `nullable|file|mimes:pdf,ppt,pptx,doc,docx|max:51200` (50MB)

Validation is handled by `App\Http\Requests\Admin\Settings\UpdateRequest`.

### Admin UI

Settings → tab **Website Sections Assets** (`dashboard.website_sections_assets`).

- Image fields show a thumbnail preview when uploaded.
- TAKARA file field shows current filename and a download link.
- Replacing a file deletes the previous file from `public/uploads/settings/` (same behavior as existing settings uploads).

## Helpers

```php
settingBackgroundImageUrl('home_welcome_background_image');
settingFileUrl('takara_project_file');
getSettingValue('takara_project_file');
getSettingImageLink('home_welcome_background_image');
```

## TAKARA section behavior

- Title and description use translation keys (no new static page slug).
- Download button is shown only when `takara_project_file` is uploaded.
- Link uses `settingFileUrl()` with the `download` attribute set to the stored filename.

## About page background

`resources/views/web/pages/about.blade.php` passes `backgroundImage` to `web.partials.page-hero`.

The page hero partial supports an optional `backgroundImage` prop with overlay styling (`.mj-about-page-hero`).

## Blade / CSS

- Reusable component: `resources/views/components/web/background-section.blade.php` (`<x-web.background-section>`)
- Homepage slider partial: `resources/views/web/partials/home-sliders.blade.php`
- CSS classes: `mj-bg-section`, `mj-bg-section__overlay`, `mj-bg-section__content`, `mj-home-welcome`, `mj-home-sliders`, `mj-home-about`, `mj-home-takara`, `mj-about-page-hero`

## Translation keys added

### Dashboard (`resources/lang/{ar,en,ja}/dashboard.php`)

- `website_sections_assets`
- `home_welcome_background_image`
- `home_sliders_background_image`
- `home_about_background_image`
- `home_takara_background_image`
- `about_page_background_image`
- `takara_project_file`
- `current_file`
- `download_file`
- `replace_file`
- `upload_image`
- `upload_file`

### Website (`resources/lang/{ar,en,ja}/website.php`)

- `sliders`
- `download`
- `takara_project`
- `takara_project_description`
- `download_takara_project_file`

### Validation attributes

Added to `resources/lang/en/validation_attributes.php` and `resources/lang/{ar,ja}/dashboard_validation_attributes.php`.

## Seeder

`database/seeders/SettingsSeeder.php` uses `firstOrCreate` for the new keys so existing client values are not overwritten.

## Manual steps

1. Run `php artisan db:seed --class=SettingsSeeder` on environments that need the new keys (safe for production).
2. Upload section backgrounds and the TAKARA file from **Admin → Settings → Website Sections Assets**.
3. Ensure fixed page content for `welcome` and `about-us` is maintained in the Fixed Pages admin module.
4. Clear browser cache after deploy (CSS bumped to `mirajawa-website.css?v=11`).

## Assumptions

- TAKARA content uses translation files only (static pages remain fixed; no `takara-project` slug added).
- Existing `background_image` setting remains for slider fallback media only.
- RTL (Arabic) and LTR (English/Japanese) rely on existing layout `dir` handling and logical CSS properties (`inset-inline-*`).
