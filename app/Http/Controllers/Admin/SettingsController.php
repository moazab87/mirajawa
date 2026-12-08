<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Settings\UpdateRequest;
use App\Models\Settings;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings.index',
            [
                'title' => __('dashboard.settings.index'),
                'active' => 'settings',
                'settings' => Settings::get()->keyBy('key')->all(),
            ]);
    }

    public function update(UpdateRequest $request)
    {
        $inputs = $request->except(array_merge(['_token'], UpdateRequest::imageKeys(), UpdateRequest::fileKeys()));
        $imageKeys = UpdateRequest::imageKeys();
        $fileKeys = UpdateRequest::fileKeys();

        DB::beginTransaction();

        try {
            foreach ($inputs as $key => $value) {
                $setting = Settings::firstOrNew(['key' => $key]);
                $setting->value = $value;
                $setting->save();
            }

            foreach ($imageKeys as $key) {
                if ($request->hasFile($key)) {
                    $this->storeUploadedFile($key, $request->file($key));
                }
            }

            foreach ($fileKeys as $key) {
                if ($request->hasFile($key)) {
                    $this->storeUploadedFile($key, $request->file($key));
                }
            }

            DB::commit();

            session()->flash('success', __('dashboard.settings.updated_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', __('dashboard.messages.error'));
        }

        return back();
    }

    public function deleteSettingPhoto($key)
    {
        $setting = Settings::where('key', $key)->first();

        if ($setting != '') {
            deleteImage(public_path("uploads/settings/$setting->value"));
            $setting->value = '';
            $setting->update();
        }

        session()->flash('success', trans('common.successMessageText'));

        return back();
    }

    private function storeUploadedFile(string $key, $file): void
    {
        $setting = Settings::firstOrNew(['key' => $key]);

        if (! empty($setting->value)) {
            deleteImage(public_path("uploads/settings/{$setting->value}"));
        }

        $setting->value = uploadImage('settings', $file);
        $setting->save();
    }
}
