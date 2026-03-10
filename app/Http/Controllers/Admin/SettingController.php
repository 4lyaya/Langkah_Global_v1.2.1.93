<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domains\Setting\Actions\BulkUpdateSettingAction;
use App\Domains\Setting\DTOs\BulkUpdateSettingDTO;
use App\Domains\Setting\Services\SettingService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\BulkUpdateSettingRequest;

final class SettingController extends Controller
{
    public function __construct(
        private readonly SettingService           $settings,
        private readonly BulkUpdateSettingAction  $bulkUpdate,
    ) {}

    public function index()
    {
        $settings = $this->settings->all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(BulkUpdateSettingRequest $request)
    {
        $dto = BulkUpdateSettingDTO::fromRequest($request->validated());
        $this->bulkUpdate->execute($dto);
        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
    }
}
