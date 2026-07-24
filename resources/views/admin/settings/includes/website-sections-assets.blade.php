@php
    $sectionBackgroundFields = [
        'home_welcome_background_image' => __('dashboard.home_welcome_background_image'),
        'home_sliders_background_image' => __('dashboard.home_sliders_background_image'),
        'home_about_background_image' => __('dashboard.home_about_background_image'),
        'home_takara_background_image' => __('dashboard.home_takara_background_image'),
        'about_page_background_image' => __('dashboard.about_page_background_image'),
    ];
@endphp

<div class="row">
    <div class="divider">
        <div class="divider-text">{{ __('dashboard.website_sections_assets') }}</div>
    </div>

    @foreach($sectionBackgroundFields as $fieldKey => $fieldLabel)
        <div class="col-12 col-md-6 mb-3">
            <label class="form-label" for="{{ $fieldKey }}">{{ $fieldLabel }}</label>
            <input type="file" name="{{ $fieldKey }}" id="{{ $fieldKey }}" class="form-control" accept="image/jpeg,image/png,image/webp">
            <small class="text-muted d-block mt-1">{{ __('dashboard.upload_image') }}</small>
            @if(getSettingValue($fieldKey))
                <div class="mt-2">
                    <img src="{{ asset('uploads/settings/' . getSettingValue($fieldKey)) }}" class="img-thumbnail" style="max-height:100px" alt="">
                </div>
            @endif
        </div>
    @endforeach

    @php
        $sectionFileFields = [
            'takara_project_file' => __('dashboard.takara_project_file'),
            'company_profile_file' => __('dashboard.company_profile_file'),
        ];
    @endphp

    @foreach($sectionFileFields as $fieldKey => $fieldLabel)
        <div class="col-12 col-md-6 mb-3">
            <label class="form-label" for="{{ $fieldKey }}">{{ $fieldLabel }}</label>
            <input type="file" name="{{ $fieldKey }}" id="{{ $fieldKey }}" class="form-control" accept=".pdf,.ppt,.pptx,.doc,.docx,application/pdf,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
            <small class="text-muted d-block mt-1">{{ __('dashboard.upload_file') }}</small>
            @if(getSettingValue($fieldKey))
                <div class="mt-2">
                    <span class="d-block small text-muted mb-1">{{ __('dashboard.current_file') }}:</span>
                    <a href="{{ settingFileUrl($fieldKey) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                        <i class="bx bx-download"></i> {{ __('dashboard.download_file') }}
                    </a>
                    <span class="d-block small mt-1">{{ getSettingValue($fieldKey) }}</span>
                </div>
            @endif
        </div>
    @endforeach
</div>
