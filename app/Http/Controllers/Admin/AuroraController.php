<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePlatformRequest;
use App\Models\Aurora;
use App\Traits\UploadImages;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AuroraController extends Controller
{

    use UploadImages;

    /**
     * Show platform settings form.
     */

    public function edit(): View
    {
        return view('admin.aurora.edit');
    }

    /**
     * Update platform settings.
     */

    public function update(UpdatePlatformRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $settings = Arr::except($data, ['logo_path']);

        foreach ($settings as $key => $value) {
            Aurora::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Handle logo upload separately.

        if ($request->hasFile('logo_path')) {

            $oldLogoPath = Aurora::where('key', 'logo_path')->value('value');

            $path = $this->uploadImage(
                file: $request->file('logo_path'),
                directory: 'aurora/logos',
                width: 240,
                height: 240,
                oldPath: $oldLogoPath
            );

            Aurora::updateOrCreate(
                ['key' => 'logo_path'],
                ['value' => $path]
            );

        }

        Cache::forget('platform_settings');

        return redirect()
            ->route('admin.aurora.edit')
            ->with('success', trans('messages.settings-updated'));
    }

}