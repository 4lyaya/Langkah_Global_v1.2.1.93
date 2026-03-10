<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domains\Setting\Services\SettingService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

final class LanguageController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
    ) {}

    public function switch(string $lang)
    {
        $supported = $this->settings->supportedLanguages();

        if (!in_array($lang, $supported, true)) abort(400, 'Language not supported.');

        Session::put('locale', $lang);
        App::setLocale($lang);

        return redirect()->back()->with('success', __('messages.language_changed'));
    }
}
