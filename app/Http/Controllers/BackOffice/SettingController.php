<?php
namespace App\Http\Controllers\BackOffice;

use App\Http\Requests\SettingRequest;
use App\Http\Controllers\Controller;
use App\Services\BackOffice\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Illuminate\Support\Facades\Gate;

class SettingController extends Controller
{
    protected SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index(): InertiaResponse
    {
        $themeSetting = $this->settingService->findTheme();
        $googleSEOSetting = $this->settingService->findGoogleSEO();
        return Inertia::render('back-office/settings/Index', [
            'themeSetting' => $themeSetting,
            'googleSEOSetting' => $googleSEOSetting,
        ]);
    }

    public function robotsTxtEdit(): InertiaResponse
    {
        $robotsTxt = $this->settingService->getRobotsTxt();

        return Inertia::render('back-office/settings/RobotsTxtEdit', [
            'robotsTxt' => $robotsTxt,
        ]);
    }

    public function adsTxtEdit(): InertiaResponse
    {
        $adsTxt = $this->settingService->getAdsTxt();

        return Inertia::render('back-office/settings/AdsTxtEdit', [
            'adsTxt' => $adsTxt,
        ]);
    }

    public function themeSettingEdit(): InertiaResponse
    {
        $setting = $this->settingService->findTheme();

        Gate::authorize('update', $setting);

        return Inertia::render('back-office/settings/ThemeEdit', [
            'setting' => $setting,
        ]);
    }

    public function googleSEOEdit(): InertiaResponse
    {
        $setting = $this->settingService->findGoogleSEO();

        Gate::authorize('update', $setting);

        return Inertia::render('back-office/settings/GoogleSEOEdit', [
            'setting' => $setting,
        ]);
    }

    public function queueStart(): RedirectResponse
    {
        if (! app()->environment('production')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueStart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueRestart(): RedirectResponse
    {
        if (! app()->environment('production')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueRestart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueClear(): RedirectResponse
    {
        if (! app()->environment('production')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueClear();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueFlush(): RedirectResponse
    {
        if (! app()->environment('production')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueFlush();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueMonitorStale(): RedirectResponse
    {
        if (! app()->environment('production')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueMonitorStale();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function queueMonitorPurge(): RedirectResponse
    {
        if (! app()->environment('production')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->queueMonitorPurge();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function scheduleStart(): RedirectResponse
    {
        if (! app()->environment('production')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->scheduleStart();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function scheduleStop(): RedirectResponse
    {
        if (! app()->environment('production')) {
            return redirect()->route('back-office.settings.index');
        }

        $result = $this->settingService->scheduleStop();

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function robotsTxtSave(Request $request): RedirectResponse
    {
        $result = $this->settingService->saveRobotsTxt($request);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function adsTxtSave(Request $request): RedirectResponse
    {
        $result = $this->settingService->saveAdsTxt($request);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function themeSettingSave(SettingRequest $request): RedirectResponse
    {
        $setting = $this->settingService->findTheme();

        Gate::authorize('update', $setting);

        $result = $this->settingService->saveThemeSetting($request, $setting);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }

    public function googleSEOSave(SettingRequest $request): RedirectResponse
    {
        $setting = $this->settingService->findGoogleSEO();

        Gate::authorize('update', $setting);

        $result = $this->settingService->saveGoogleSEOSetting($request, $setting);

        return to_route('back-office.settings.index')->with('flash_message', $result);
    }
}
